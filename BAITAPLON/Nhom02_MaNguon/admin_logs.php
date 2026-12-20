<?php
require_once 'includes/auth_check.php';
require_admin();

$logs = $pdo->query("
    SELECT nk.*, nd.ten_dang_nhap, nd.ho_ten 
    FROM nhat_ky_he_thong nk 
    LEFT JOIN nguoi_dung nd ON nk.nguoi_dung_id = nd.id
    ORDER BY nk.thoi_gian DESC LIMIT 100
")->fetchAll();

include 'includes/header.php';
?>

<h3 class="fw-bold mb-4">Nhật ký Hoạt động Hệ thống (Audit Logs)</h3>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Thời gian</th>
                    <th>Người thực hiện</th>
                    <th>Hành động</th>
                    <th>Chi tiết</th>
                    <th>Địa chỉ IP</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $l): ?>
                    <tr>
                        <td class="small text-muted"><?= format_datetime($l['thoi_gian']) ?></td>
                        <td><?= $l['ho_ten'] ? e($l['ho_ten']) . ' (@' . e($l['ten_dang_nhap']) . ')' : 'Hệ thống' ?></td>
                        <td><span class="badge bg-secondary"><?= e($l['hanh_dong']) ?></span></td>
                        <td class="small"><?= e($l['chi_tiet']) ?></td>
                        <td class="small text-muted"><code><?= e($l['dia_chi_ip']) ?></code></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
