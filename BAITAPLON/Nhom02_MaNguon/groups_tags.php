<?php
require_once 'includes/auth_check.php';
$uid = $current_user['id'];

// Thêm Nhóm
if (isset($_POST['add_group'])) {
    verify_csrf();
    $ten = trim($_POST['ten_nhom']);
    $mo_ta = trim($_POST['mo_ta']);
    $mau = $_POST['mau_sac'] ?? '#0d6efd';
    if ($ten !== '') {
        $pdo->prepare("INSERT INTO nhom_lien_he (nguoi_dung_id, ten_nhom, mo_ta, mau_sac) VALUES (?, ?, ?, ?)")
            ->execute([$uid, $ten, $mo_ta, $mau]);
        ghi_nhat_ky($pdo, $uid, 'Thêm nhóm', "Tạo nhóm liên hệ: $ten");
    }
    header("Location: groups_tags.php");
    exit;
}

// Xóa Nhóm
if (isset($_GET['del_group'])) {
    $pdo->prepare("DELETE FROM nhom_lien_he WHERE id = ? AND nguoi_dung_id = ?")->execute([(int)$_GET['del_group'], $uid]);
    header("Location: groups_tags.php");
    exit;
}

// Thêm Tag
if (isset($_POST['add_tag'])) {
    verify_csrf();
    $ten = trim($_POST['ten_the']);
    $mau = $_POST['mau_the'] ?? '#6c757d';
    if ($ten !== '') {
        $pdo->prepare("INSERT INTO the_tag (nguoi_dung_id, ten_the, mau_the) VALUES (?, ?, ?)")
            ->execute([$uid, $ten, $mau]);
    }
    header("Location: groups_tags.php");
    exit;
}

// Xóa Tag
if (isset($_GET['del_tag'])) {
    $pdo->prepare("DELETE FROM the_tag WHERE id = ? AND nguoi_dung_id = ?")->execute([(int)$_GET['del_tag'], $uid]);
    header("Location: groups_tags.php");
    exit;
}

$groups = $pdo->prepare("SELECT nh.*, COUNT(lh.id) AS so_lien_he FROM nhom_lien_he nh LEFT JOIN lien_he lh ON nh.id = lh.nhom_id AND lh.da_xoa = 0 WHERE nh.nguoi_dung_id = ? GROUP BY nh.id");
$groups->execute([$uid]);
$groups = $groups->fetchAll();

$tags = $pdo->prepare("SELECT t.*, COUNT(lht.lien_he_id) AS so_lien_he FROM the_tag t LEFT JOIN lien_he_tag lht ON t.id = lht.tag_id WHERE t.nguoi_dung_id = ? GROUP BY t.id");
$tags->execute([$uid]);
$tags = $tags->fetchAll();

include 'includes/header.php';
?>

<h3 class="fw-bold mb-4">Quản lý Nhóm & Thẻ phân loại (Tags)</h3>

<div class="row g-4">
    <!-- Quản lý Nhóm -->
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-3 text-primary">Nhóm Liên hệ</h5>
            <form method="POST" class="mb-4">
                <?= csrf_field() ?>
                <input type="hidden" name="add_group" value="1">
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="ten_nhom" class="form-control" placeholder="Tên nhóm mới..." required>
                    </div>
                    <div class="col-md-3">
                        <input type="color" name="mau_sac" class="form-control form-control-color w-100" value="#0d6efd">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Thêm</button>
                    </div>
                    <div class="col-12">
                        <input type="text" name="mo_ta" class="form-control form-control-sm" placeholder="Mô tả ngắn (không bắt buộc)">
                    </div>
                </div>
            </form>

            <ul class="list-group list-group-flush">
                <?php foreach ($groups as $g): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <span class="badge me-2" style="background-color: <?= e($g['mau_sac']) ?>">&nbsp;</span>
                            <strong><?= e($g['ten_nhom']) ?></strong>
                            <span class="text-muted small">(<?= $g['so_lien_he'] ?> liên hệ)</span>
                            <div class="small text-muted"><?= e($g['mo_ta']) ?></div>
                        </div>
                        <a href="groups_tags.php?del_group=<?= $g['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa nhóm này?')"><i class="bi bi-trash"></i></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <!-- Quản lý Thẻ (Tags) -->
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-3 text-success">Thẻ linh hoạt (Tags)</h5>
            <form method="POST" class="mb-4">
                <?= csrf_field() ?>
                <input type="hidden" name="add_tag" value="1">
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="ten_the" class="form-control" placeholder="Tên thẻ (VD: VIP, Đối tác)..." required>
                    </div>
                    <div class="col-md-3">
                        <input type="color" name="mau_the" class="form-control form-control-color w-100" value="#198754">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-success w-100">Thêm thẻ</button>
                    </div>
                </div>
            </form>

            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($tags as $t): ?>
                    <div class="border rounded-pill px-3 py-1 bg-light d-flex align-items-center">
                        <span class="fw-semibold me-2" style="color: <?= e($t['mau_the']) ?>">#<?= e($t['ten_the']) ?></span>
                        <span class="badge bg-secondary rounded-pill me-2"><?= $t['so_lien_he'] ?></span>
                        <a href="groups_tags.php?del_tag=<?= $t['id'] ?>" class="text-danger text-decoration-none fw-bold" onclick="return confirm('Xóa thẻ này?')">&times;</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
