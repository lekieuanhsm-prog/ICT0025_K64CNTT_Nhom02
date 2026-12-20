<?php
require_once 'includes/auth_check.php';
$uid = $current_user['id'];

$stmt = $pdo->prepare("
    SELECT lh.*, nh.ten_nhom
    FROM lien_he lh
    LEFT JOIN nhom_lien_he nh ON lh.nhom_id = nh.id
    WHERE lh.nguoi_dung_id = ? AND lh.da_xoa = 0
      AND lh.so_dien_thoai IN (
          SELECT so_dien_thoai FROM lien_he 
          WHERE nguoi_dung_id = ? AND da_xoa = 0 
          GROUP BY so_dien_thoai HAVING COUNT(*) > 1
      )
    ORDER BY lh.so_dien_thoai ASC, lh.ngay_tao ASC
");
$stmt->execute([$uid, $uid]);
$dups = $stmt->fetchAll();

include 'includes/header.php';
?>

<h3 class="fw-bold mb-2">Kiểm tra Liên hệ Trùng lặp</h3>
<p class="text-muted small mb-4">Hệ thống tự động quét các liên hệ có cùng số điện thoại để bạn dễ dàng dọn dẹp danh bạ.</p>

<div class="card p-3">
    <?php if (empty($dups)): ?>
        <div class="text-center py-4 text-success fw-bold">
            <i class="bi bi-check-circle fs-3 d-block mb-2"></i>
            Danh bạ của bạn rất sạch sẽ! Không có số điện thoại nào bị trùng lặp.
        </div>
    <?php else: ?>
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Số điện thoại trùng</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Nhóm</th>
                    <th class="text-end">Xử lý</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dups as $d): ?>
                    <tr>
                        <td class="fw-bold text-danger"><?= e($d['so_dien_thoai']) ?></td>
                        <td><?= e($d['ho_ten']) ?></td>
                        <td><?= e($d['email']) ?></td>
                        <td><?= e($d['ten_nhom'] ?: '---') ?></td>
                        <td class="text-end">
                            <a href="contact_form.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-primary">Sửa</a>
                            <a href="contacts.php?delete=<?= $d['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Chuyển bản ghi thừa này vào thùng rác?')">Xóa bớt</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
