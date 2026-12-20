<?php
require_once 'includes/auth_check.php';
$uid = $current_user['id'];
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT lh.*, nh.ten_nhom, nh.mau_sac AS mau_nhom 
    FROM lien_he lh 
    LEFT JOIN nhom_lien_he nh ON lh.nhom_id = nh.id 
    WHERE lh.id = ? AND lh.nguoi_dung_id = ?
");
$stmt->execute([$id, $uid]);
$contact = $stmt->fetch();
if (!$contact) die("Không tìm thấy liên hệ!");

// Thêm lịch sử tương tác
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_interaction'])) {
    verify_csrf();
    $loai = $_POST['loai_tuong_tac'];
    $noi_dung = trim($_POST['noi_dung']);
    if ($noi_dung !== '') {
        $pdo->prepare("INSERT INTO lich_su_tuong_tac (lien_he_id, nguoi_dung_id, loai_tuong_tac, noi_dung) VALUES (?, ?, ?, ?)")
            ->execute([$id, $uid, $loai, $noi_dung]);
        ghi_nhat_ky($pdo, $uid, 'Thêm lịch sử tương tác', "Ghi nhận ($loai) với " . $contact['ho_ten']);
    }
    header("Location: contact_detail.php?id=$id");
    exit;
}

// Thêm nhắc nhở nhanh cho liên hệ này
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_reminder'])) {
    verify_csrf();
    $tieu_de = trim($_POST['tieu_de']);
    $thoi_gian = $_POST['thoi_gian_nhac'];
    if ($tieu_de !== '' && $thoi_gian !== '') {
        $pdo->prepare("INSERT INTO nhac_nho (nguoi_dung_id, lien_he_id, tieu_de, thoi_gian_nhac) VALUES (?, ?, ?, ?)")
            ->execute([$uid, $id, $tieu_de, $thoi_gian]);
        ghi_nhat_ky($pdo, $uid, 'Tạo nhắc nhở', "Nhắc nhở: $tieu_de");
    }
    header("Location: contact_detail.php?id=$id");
    exit;
}

// Lấy tags
$stmt_tags = $pdo->prepare("SELECT t.* FROM the_tag t JOIN lien_he_tag lht ON t.id = lht.tag_id WHERE lht.lien_he_id = ?");
$stmt_tags->execute([$id]);
$tags = $stmt_tags->fetchAll();

// Lấy lịch sử tương tác
$stmt_hist = $pdo->prepare("SELECT * FROM lich_su_tuong_tac WHERE lien_he_id = ? ORDER BY thoi_gian_tuong_tac DESC");
$stmt_hist->execute([$id]);
$history = $stmt_hist->fetchAll();

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Hồ sơ Liên hệ</h3>
    <div>
        <a href="contact_form.php?id=<?= $id ?>" class="btn btn-primary me-1"><i class="bi bi-pencil"></i> Sửa hồ sơ</a>
        <a href="contacts.php" class="btn btn-outline-secondary">Danh sách</a>
    </div>
</div>

<div class="row g-4">
    <!-- Cột trái: Thông tin chi tiết -->
    <div class="col-md-4">
        <div class="card p-4 text-center mb-3">
            <div class="mx-auto mb-3">
                <?php if ($contact['anh_dai_dien'] && file_exists('uploads/' . $contact['anh_dai_dien'])): ?>
                    <img src="uploads/<?= e($contact['anh_dai_dien']) ?>" style="width:90px;height:90px;border-radius:50%;object-fit:cover;">
                <?php else: ?>
                    <div class="avatar-circle mx-auto" style="width:80px;height:80px;font-size:2rem;"><?= mb_substr($contact['ho_ten'], 0, 1) ?></div>
                <?php endif; ?>
            </div>
            <h5 class="fw-bold mb-1"><?= e($contact['ho_ten']) ?></h5>
            <p class="text-muted small mb-2"><?= e($contact['chuc_vu']) ?> <?= $contact['cong_ty'] ? 'tại ' . e($contact['cong_ty']) : '' ?></p>
            <?php if ($contact['ten_nhom']): ?>
                <div><span class="badge" style="background-color: <?= e($contact['mau_nhom']) ?>"><?= e($contact['ten_nhom']) ?></span></div>
            <?php endif; ?>
            <div class="mt-2">
                <?php foreach ($tags as $t): ?>
                    <span class="badge bg-light text-dark border">#<?= e($t['ten_the']) ?></span>
                <?php endforeach; ?>
            </div>
            <hr>
            <div class="text-start small">
                <p class="mb-2"><i class="bi bi-telephone text-primary me-2"></i> <strong><?= e($contact['so_dien_thoai']) ?></strong></p>
                <p class="mb-2"><i class="bi bi-envelope text-primary me-2"></i> <?= e($contact['email'] ?: 'Chưa cập nhật') ?></p>
                <p class="mb-2"><i class="bi bi-cake text-primary me-2"></i> <?= format_date($contact['ngay_sinh']) ?></p>
                <p class="mb-0"><i class="bi bi-geo-alt text-primary me-2"></i> <?= e($contact['dia_chi'] ?: 'Chưa cập nhật') ?></p>
            </div>
        </div>

        <!-- Tạo nhắc nhở nhanh -->
        <div class="card p-3">
            <h6 class="fw-bold mb-2"><i class="bi bi-alarm text-warning me-1"></i> Đặt lịch nhắc nhở</h6>
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="add_reminder" value="1">
                <div class="mb-2">
                    <input type="text" name="tieu_de" class="form-control form-control-sm" placeholder="VD: Gọi lại chốt hợp đồng..." required>
                </div>
                <div class="mb-2">
                    <input type="datetime-local" name="thoi_gian_nhac" class="form-control form-control-sm" required>
                </div>
                <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold">Tạo nhắc nhở</button>
            </form>
        </div>
    </div>

    <!-- Cột phải: Nhật ký tương tác -->
    <div class="col-md-8">
        <div class="card p-4 mb-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-chat-left-text text-primary me-1"></i> Ghi nhận Lịch sử Tương tác / Ghi chú</h6>
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="add_interaction" value="1">
                <div class="row g-2 mb-2">
                    <div class="col-md-4">
                        <select name="loai_tuong_tac" class="form-select">
                            <option value="Ghi chú">Ghi chú</option>
                            <option value="Cuộc gọi">Cuộc gọi</option>
                            <option value="Gặp mặt">Gặp mặt</option>
                            <option value="Email">Email</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <input type="text" name="noi_dung" class="form-control" placeholder="Nhập nội dung cuộc trao đổi, ghi chú quan trọng..." required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Lưu lịch sử</button>
            </form>
        </div>

        <div class="card p-4">
            <h6 class="fw-bold mb-3">Dòng thời gian tương tác (<?= count($history) ?>)</h6>
            <?php if (empty($history)): ?>
                <p class="text-muted small">Chưa có lịch sử tương tác nào với liên hệ này.</p>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($history as $h): ?>
                        <div class="list-group-item px-0">
                            <div class="d-flex justify-content-between">
                                <span class="badge bg-info text-dark"><?= e($h['loai_tuong_tac']) ?></span>
                                <small class="text-muted"><?= format_datetime($h['thoi_gian_tuong_tac']) ?></small>
                            </div>
                            <p class="mt-2 mb-0"><?= nl2br(e($h['noi_dung'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
