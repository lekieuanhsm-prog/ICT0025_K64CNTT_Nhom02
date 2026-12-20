<?php
require_once 'includes/auth_check.php';
$uid = $current_user['id'];

if (isset($_GET['restore'])) {
    $id = (int)$_GET['restore'];
    $pdo->prepare("UPDATE lien_he SET da_xoa = 0, ngay_xoa = NULL WHERE id = ? AND nguoi_dung_id = ?")->execute([$id, $uid]);
    ghi_nhat_ky($pdo, $uid, 'Khôi phục liên hệ', "Khôi phục liên hệ ID #$id từ thùng rác");
    header("Location: trash.php?msg=restored");
    exit;
}

if (isset($_GET['destroy'])) {
    $id = (int)$_GET['destroy'];
    $pdo->prepare("DELETE FROM lien_he WHERE id = ? AND nguoi_dung_id = ?")->execute([$id, $uid]);
    ghi_nhat_ky($pdo, $uid, 'Xóa vĩnh viễn', "Xóa vĩnh viễn liên hệ ID #$id");
    header("Location: trash.php?msg=destroyed");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM lien_he WHERE nguoi_dung_id = ? AND da_xoa = 1 ORDER BY ngay_xoa DESC");
$stmt->execute([$uid]);
$trashed = $stmt->fetchAll();

include 'includes/header.php';
?>

<h3 class="fw-bold mb-2">Thùng rác (<?= count($trashed) ?>)</h3>
<p class="text-muted small mb-4">Các liên hệ đã xóa tạm thời. Bạn có thể khôi phục lại danh bạ hoặc xóa vĩnh viễn.</p>

<div class="card p-3">
    <?php if (empty($trashed)): ?>
        <p class="text-center text-muted py-4 mb-0">Thùng rác trống.</p>
    <?php else: ?>
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Họ tên</th>
                    <th>Số điện thoại</th>
                    <th>Ngày xóa</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trashed as $t): ?>
                    <tr>
                        <td class="fw-bold"><?= e($t['ho_ten']) ?></td>
                        <td><?= e($t['so_dien_thoai']) ?></td>
                        <td><?= format_datetime($t['ngay_xoa']) ?></td>
                        <td class="text-end">
                            <a href="trash.php?restore=<?= $t['id'] ?>" class="btn btn-sm btn-success"><i class="bi bi-arrow-counterclockwise"></i> Khôi phục</a>
                            <a href="trash.php?destroy=<?= $t['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa vĩnh viễn không thể khôi phục?')">Xóa hẳn</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
