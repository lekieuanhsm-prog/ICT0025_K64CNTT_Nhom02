<?php
require_once 'includes/auth_check.php';
$uid = $current_user['id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$errors = [];

$contact = [
    'ho_ten' => '', 'so_dien_thoai' => '', 'email' => '', 'nhom_id' => '',
    'cong_ty' => '', 'chuc_vu' => '', 'ngay_sinh' => '', 'dia_chi' => '',
    'yeu_thich' => 0, 'anh_dai_dien' => 'contact-default.png'
];
$selected_tags = [];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM lien_he WHERE id = ? AND nguoi_dung_id = ?");
    $stmt->execute([$id, $uid]);
    $contact = $stmt->fetch();
    if (!$contact) {
        http_response_code(404);
        die("Không tìm thấy liên hệ!");
    }

    $stmt_t = $pdo->prepare("SELECT tag_id FROM lien_he_tag WHERE lien_he_id = ?");
    $stmt_t->execute([$id]);
    $selected_tags = $stmt_t->fetchAll(PDO::FETCH_COLUMN);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $ho_ten = trim($_POST['ho_ten'] ?? '');
    $sdt = trim($_POST['so_dien_thoai'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $nhom_id = ($_POST['nhom_id'] ?? '') !== '' ? (int)$_POST['nhom_id'] : null;
    $cong_ty = trim($_POST['cong_ty'] ?? '');
    $chuc_vu = trim($_POST['chuc_vu'] ?? '');
    $ngay_sinh = ($_POST['ngay_sinh'] ?? '') !== '' ? $_POST['ngay_sinh'] : null;
    $dia_chi = trim($_POST['dia_chi'] ?? '');
    $yeu_thich = isset($_POST['yeu_thich']) ? 1 : 0;
    $post_tags = $_POST['tags'] ?? [];

    if ($ho_ten === '') {
        $errors[] = 'Họ và tên không được để trống.';
    }
    if (!is_valid_phone($sdt)) {
        $errors[] = 'Số điện thoại không đúng định dạng Việt Nam (10-11 số, bắt đầu bằng 0 hoặc +84).';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không đúng định dạng.';
    }
    if (!is_valid_date_not_future($ngay_sinh)) {
        $errors[] = 'Ngày sinh không hợp lệ hoặc lớn hơn ngày hiện tại.';
    }

    // Kiểm tra trùng SĐT
    if (empty($errors)) {
        $dup_stmt = $pdo->prepare("SELECT id FROM lien_he WHERE nguoi_dung_id = ? AND so_dien_thoai = ? AND da_xoa = 0 AND id != ?");
        $dup_stmt->execute([$uid, $sdt, $id]);
        if ($dup_stmt->fetch()) {
            $errors[] = "Số điện thoại $sdt đã tồn tại trong danh bạ của bạn.";
        }
    }

    $contact = array_merge($contact, [
        'ho_ten' => $ho_ten, 'so_dien_thoai' => $sdt, 'email' => $email,
        'nhom_id' => $nhom_id, 'cong_ty' => $cong_ty, 'chuc_vu' => $chuc_vu,
        'ngay_sinh' => $ngay_sinh, 'dia_chi' => $dia_chi, 'yeu_thich' => $yeu_thich
    ]);
    $selected_tags = $post_tags;

    if (empty($errors)) {
        $avatar_file = $contact['anh_dai_dien'];
        $uploaded = upload_image($_FILES['anh_dai_dien'] ?? null, 'contact_');
        if ($uploaded) {
            $avatar_file = $uploaded;
        }

        if ($id > 0) {
            $sql = "UPDATE lien_he SET nhom_id=?, ho_ten=?, so_dien_thoai=?, email=?, cong_ty=?, chuc_vu=?, ngay_sinh=?, dia_chi=?, anh_dai_dien=?, yeu_thich=? WHERE id=? AND nguoi_dung_id=?";
            $pdo->prepare($sql)->execute([$nhom_id, $ho_ten, $sdt, $email, $cong_ty, $chuc_vu, $ngay_sinh, $dia_chi, $avatar_file, $yeu_thich, $id, $uid]);
            ghi_nhat_ky($pdo, $uid, 'Cập nhật liên hệ', "Sửa thông tin liên hệ: $ho_ten");
        } else {
            $sql = "INSERT INTO lien_he (nguoi_dung_id, nhom_id, ho_ten, so_dien_thoai, email, cong_ty, chuc_vu, ngay_sinh, dia_chi, anh_dai_dien, yeu_thich) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([$uid, $nhom_id, $ho_ten, $sdt, $email, $cong_ty, $chuc_vu, $ngay_sinh, $dia_chi, $avatar_file, $yeu_thich]);
            $id = $pdo->lastInsertId();
            ghi_nhat_ky($pdo, $uid, 'Thêm liên hệ', "Thêm mới liên hệ: $ho_ten ($sdt)");
        }

        $pdo->prepare("DELETE FROM lien_he_tag WHERE lien_he_id = ?")->execute([$id]);
        $ins_tag = $pdo->prepare("INSERT INTO lien_he_tag (lien_he_id, tag_id) VALUES (?, ?)");
        foreach ($post_tags as $tid) {
            $ins_tag->execute([$id, (int)$tid]);
        }

        header("Location: contacts.php?msg=saved");
        exit;
    }
}

$groups = $pdo->prepare("SELECT * FROM nhom_lien_he WHERE nguoi_dung_id = ?");
$groups->execute([$uid]);
$groups = $groups->fetchAll();

$tags = $pdo->prepare("SELECT * FROM the_tag WHERE nguoi_dung_id = ?");
$tags->execute([$uid]);
$tags = $tags->fetchAll();

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold"><?= $id > 0 ? 'Cập nhật Liên hệ' : 'Thêm Liên hệ Mới' ?></h3>
    <a href="contacts.php" class="btn btn-outline-secondary">Quay lại</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card p-4">
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                <input type="text" name="ho_ten" class="form-control" required value="<?= e($contact['ho_ten']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                <input type="text" name="so_dien_thoai" class="form-control" required value="<?= e($contact['so_dien_thoai']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($contact['email']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Nhóm liên hệ</label>
                <select name="nhom_id" class="form-select">
                    <option value="">-- Chọn nhóm --</option>
                    <?php foreach ($groups as $g): ?>
                        <option value="<?= $g['id'] ?>" <?= $contact['nhom_id'] == $g['id'] ? 'selected' : '' ?>><?= e($g['ten_nhom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Công ty / Cơ quan</label>
                <input type="text" name="cong_ty" class="form-control" value="<?= e($contact['cong_ty']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Chức vụ</label>
                <input type="text" name="chuc_vu" class="form-control" value="<?= e($contact['chuc_vu']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Ngày sinh</label>
                <input type="date" name="ngay_sinh" class="form-control" max="<?= date('Y-m-d') ?>" value="<?= e($contact['ngay_sinh']) ?>">
            </div>
            <div class="col-md-12">
                <label class="form-label">Địa chỉ</label>
                <input type="text" name="dia_chi" class="form-control" value="<?= e($contact['dia_chi']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Gắn thẻ (Tags)</label>
                <div class="border rounded p-2 bg-light">
                    <?php if (empty($tags)): ?>
                        <span class="small text-muted">Chưa có thẻ nào. Tạo thẻ ở mục Nhóm & Thẻ.</span>
                    <?php else: ?>
                        <?php foreach ($tags as $t): ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="tags[]" value="<?= $t['id'] ?>" id="tag_<?= $t['id'] ?>"
                                    <?= in_array($t['id'], $selected_tags) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="tag_<?= $t['id'] ?>">#<?= e($t['ten_the']) ?></label>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Ảnh đại diện (JPG/PNG/WEBP ≤ 2MB)</label>
                <input type="file" name="anh_dai_dien" class="form-control" accept="image/*">
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="yeu_thich" id="yeuThich" <?= $contact['yeu_thich'] ? 'checked' : '' ?>>
                    <label class="form-check-label fw-bold text-warning" for="yeuThich"><i class="bi bi-star-fill"></i> Đánh dấu là liên hệ yêu thích</label>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary px-4 fw-bold">Lưu thông tin</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
