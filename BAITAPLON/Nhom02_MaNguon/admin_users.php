<?php
require_once 'includes/auth_check.php';
require_admin();

// Khóa / Mở khóa tài khoản
if (isset($_GET['toggle'])) {
    $target_id = (int)$_GET['toggle'];
    if ($target_id !== $current_user['id']) {
        $pdo->prepare("UPDATE nguoi_dung SET trang_thai = IF(trang_thai=1, 0, 1) WHERE id = ?")->execute([$target_id]);
        ghi_nhat_ky($pdo, $current_user['id'], 'Admin khóa/mở user', "Đổi trạng thái tài khoản ID #$target_id");
    }
    header("Location: admin_users.php");
    exit;
}

$users = $pdo->query("
    SELECT nd.*, COUNT(lh.id) AS tong_lien_he 
    FROM nguoi_dung nd 
    LEFT JOIN lien_he lh ON nd.id = lh.nguoi_dung_id AND lh.da_xoa = 0
    GROUP BY nd.id
    ORDER BY nd.id ASC
")->fetchAll();

include 'includes/header.php';
?>

<h3 class="fw-bold mb-4">Quản trị Tài khoản Người dùng</h3>

<div class="card p-3">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Họ tên & Tài khoản</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Số liên hệ</th>
                <th>Đăng nhập cuối</th>
                <th>Trạng thái</th>
                <th class="text-end">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td>#<?= $u['id'] ?></td>
                    <td>
                        <strong><?= e($u['ho_ten']) ?></strong><br>
                        <small class="text-muted">@<?= e($u['ten_dang_nhap']) ?></small>
                    </td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="badge <?= $u['vai_tro'] === 'admin' ? 'bg-danger' : 'bg-primary' ?>"><?= e($u['vai_tro']) ?></span></td>
                    <td><?= $u['tong_lien_he'] ?></td>
                    <td><small><?= format_datetime($u['lan_dang_nhap_cuoi']) ?></small></td>
                    <td>
                        <span class="badge <?= $u['trang_thai'] ? 'bg-success' : 'bg-secondary' ?>">
                            <?= $u['trang_thai'] ? 'Hoạt động' : 'Bị khóa' ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <?php if ($u['id'] !== $current_user['id']): ?>
                            <a href="admin_users.php?toggle=<?= $u['id'] ?>" class="btn btn-sm <?= $u['trang_thai'] ? 'btn-outline-danger' : 'btn-outline-success' ?>">
                                <?= $u['trang_thai'] ? 'Khóa' : 'Mở khóa' ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted small">Đang dùng</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
