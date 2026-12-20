<?php
require_once 'includes/auth_check.php';

$uid = $current_user['id'];

// Xử lý xóa mềm (chuyển vào thùng rác)
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("UPDATE lien_he SET da_xoa = 1, ngay_xoa = NOW() WHERE id = ? AND nguoi_dung_id = ?");
    $stmt->execute([$del_id, $uid]);
    ghi_nhat_ky($pdo, $uid, 'Xóa tạm liên hệ', "Chuyển liên hệ ID #$del_id vào thùng rác");
    header("Location: contacts.php?msg=trashed");
    exit;
}

include 'includes/header.php';

// Bộ lọc
$q = trim($_GET['q'] ?? '');
$nhom_id = $_GET['nhom_id'] ?? '';
$tag_id = $_GET['tag_id'] ?? '';
$only_fav = isset($_GET['fav']) ? 1 : 0;

$sql = "
    SELECT lh.*, nh.ten_nhom, nh.mau_sac AS mau_nhom,
           GROUP_CONCAT(CONCAT(t.ten_the, ':', t.mau_the) SEPARATOR '|') AS tags_info
    FROM lien_he lh
    LEFT JOIN nhom_lien_he nh ON lh.nhom_id = nh.id
    LEFT JOIN lien_he_tag lht ON lh.id = lht.lien_he_id
    LEFT JOIN the_tag t ON lht.tag_id = t.id
    WHERE lh.nguoi_dung_id = :uid AND lh.da_xoa = 0
";
$params = [':uid' => $uid];

if ($q !== '') {
    $sql .= " AND (lh.ho_ten LIKE :q OR lh.so_dien_thoai LIKE :q OR lh.email LIKE :q OR lh.cong_ty LIKE :q)";
    $params[':q'] = "%$q%";
}
if ($nhom_id !== '') {
    $sql .= " AND lh.nhom_id = :nhom_id";
    $params[':nhom_id'] = (int)$nhom_id;
}
if ($only_fav) {
    $sql .= " AND lh.yeu_thich = 1";
}
if ($tag_id !== '') {
    $sql .= " AND lh.id IN (SELECT lien_he_id FROM lien_he_tag WHERE tag_id = :tag_id)";
    $params[':tag_id'] = (int)$tag_id;
}

$sql .= " GROUP BY lh.id ORDER BY lh.yeu_thich DESC, lh.ngay_tao DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$contacts = $stmt->fetchAll();

// Lấy danh sách nhóm & tag cho dropdown lọc
$groups = $pdo->prepare("SELECT * FROM nhom_lien_he WHERE nguoi_dung_id = ?");
$groups->execute([$uid]);
$groups = $groups->fetchAll();

$tags = $pdo->prepare("SELECT * FROM the_tag WHERE nguoi_dung_id = ?");
$tags->execute([$uid]);
$tags = $tags->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Danh bạ liên hệ (<?= count($contacts) ?>)</h3>
    <div>
        <a href="csv_tools.php" class="btn btn-outline-secondary me-1"><i class="bi bi-download"></i> CSV</a>
        <a href="contact_form.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Thêm liên hệ</a>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success py-2 small">Thao tác thành công!</div>
<?php endif; ?>

<!-- Form Tìm kiếm & Bộ lọc -->
<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <input type="text" name="q" class="form-control" placeholder="Tìm tên, SĐT, email, công ty..." value="<?= e($q) ?>">
        </div>
        <div class="col-md-3">
            <select name="nhom_id" class="form-select">
                <option value="">-- Tất cả nhóm --</option>
                <?php foreach ($groups as $g): ?>
                    <option value="<?= $g['id'] ?>" <?= $nhom_id == $g['id'] ? 'selected' : '' ?>><?= e($g['ten_nhom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="tag_id" class="form-select">
                <option value="">-- Tất cả thẻ --</option>
                <?php foreach ($tags as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= $tag_id == $t['id'] ? 'selected' : '' ?>>#<?= e($t['ten_the']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <div class="form-check pt-2">
                <input class="form-check-input" type="checkbox" name="fav" id="favCheck" <?= $only_fav ? 'checked' : '' ?>>
                <label class="form-check-label small" for="favCheck">Yêu thích</label>
            </div>
            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-search"></i> Lọc</button>
            <a href="contacts.php" class="btn btn-light">Đặt lại</a>
        </div>
    </form>
</div>

<!-- Bảng Danh bạ -->
<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="40"></th>
                    <th>Họ tên & Công ty</th>
                    <th>Số điện thoại / Email</th>
                    <th>Nhóm & Thẻ (Tags)</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($contacts)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Không tìm thấy liên hệ nào phù hợp.</td></tr>
                <?php else: ?>
                    <?php foreach ($contacts as $c): ?>
                        <tr>
                            <td>
                                <i class="bi <?= $c['yeu_thich'] ? 'bi-star-fill text-warning' : 'bi-star text-secondary' ?> star-btn"
                                   onclick="toggleFavorite(<?= $c['id'] ?>, this)" title="Đánh dấu yêu thích"></i>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if ($c['anh_dai_dien'] && file_exists('uploads/' . $c['anh_dai_dien'])): ?>
                                        <img src="uploads/<?= e($c['anh_dai_dien']) ?>" class="avatar-circle me-2">
                                    <?php else: ?>
                                        <div class="avatar-circle me-2"><?= mb_substr($c['ho_ten'], 0, 1) ?></div>
                                    <?php endif; ?>
                                    <div>
                                        <a href="contact_detail.php?id=<?= $c['id'] ?>" class="fw-bold text-dark text-decoration-none">
                                            <?= e($c['ho_ten']) ?>
                                        </a>
                                        <?php if ($c['cong_ty'] || $c['chuc_vu']): ?>
                                            <div class="small text-muted"><?= e($c['chuc_vu']) ?> <?= $c['cong_ty'] ? '• ' . e($c['cong_ty']) : '' ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-primary"><?= e($c['so_dien_thoai']) ?></div>
                                <div class="small text-muted"><?= e($c['email']) ?></div>
                            </td>
                            <td>
                                <?php if ($c['ten_nhom']): ?>
                                    <span class="badge mb-1" style="background-color: <?= e($c['mau_nhom']) ?>"><?= e($c['ten_nhom']) ?></span><br>
                                <?php endif; ?>
                                <?php if ($c['tags_info']): 
                                    foreach (explode('|', $c['tags_info']) as $tag_item):
                                        list($t_name, $t_color) = explode(':', $tag_item); ?>
                                        <span class="badge rounded-pill border text-dark bg-light" style="border-color: <?= e($t_color) ?> !important;">#<?= e($t_name) ?></span>
                                    <?php endforeach;
                                endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="contact_detail.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-info" title="Chi tiết & Lịch sử"><i class="bi bi-eye"></i></a>
                                <a href="contact_form.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i></a>
                                <a href="contacts.php?delete=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Chuyển liên hệ này vào thùng rác?')" title="Xóa"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleFavorite(id, el) {
    fetch('ajax_favorite.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id=' + id + '&csrf_token=' + encodeURIComponent(document.querySelector('meta[name="csrf-token"]').content)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if (data.yeu_thich == 1) {
                el.classList.remove('bi-star', 'text-secondary');
                el.classList.add('bi-star-fill', 'text-warning');
            } else {
                el.classList.remove('bi-star-fill', 'text-warning');
                el.classList.add('bi-star', 'text-secondary');
            }
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>
