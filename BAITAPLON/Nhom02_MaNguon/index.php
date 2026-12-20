<?php
require_once 'includes/auth_check.php';
include 'includes/header.php';

$uid = $current_user['id'];

// Thống kê tổng quan
$total_contacts = $pdo->prepare("SELECT COUNT(*) FROM lien_he WHERE nguoi_dung_id = ? AND da_xoa = 0");
$total_contacts->execute([$uid]);
$total_contacts = $total_contacts->fetchColumn();

$fav_contacts = $pdo->prepare("SELECT COUNT(*) FROM lien_he WHERE nguoi_dung_id = ? AND da_xoa = 0 AND yeu_thich = 1");
$fav_contacts->execute([$uid]);
$fav_contacts = $fav_contacts->fetchColumn();

$total_groups = $pdo->prepare("SELECT COUNT(*) FROM nhom_lien_he WHERE nguoi_dung_id = ?");
$total_groups->execute([$uid]);
$total_groups = $total_groups->fetchColumn();

// Dữ liệu biểu đồ phân bố theo nhóm
$stmt_chart = $pdo->prepare("
    SELECT COALESCE(nh.ten_nhom, 'Chưa phân nhóm') AS ten_nhom, 
           COALESCE(nh.mau_sac, '#94a3b8') AS mau_sac, 
           COUNT(lh.id) AS so_luong
    FROM lien_he lh
    LEFT JOIN nhom_lien_he nh ON lh.nhom_id = nh.id
    WHERE lh.nguoi_dung_id = ? AND lh.da_xoa = 0
    GROUP BY nh.id, nh.ten_nhom, nh.mau_sac
");
$stmt_chart->execute([$uid]);
$chart_data = $stmt_chart->fetchAll();

// Sinh nhật sắp tới trong 7 ngày
$stmt_bday = $pdo->prepare("
    SELECT id, ho_ten, so_dien_thoai, ngay_sinh,
           DATEDIFF(
               DATE_ADD(ngay_sinh, INTERVAL YEAR(CURDATE()) - YEAR(ngay_sinh) + 
               IF(DAYOFYEAR(CURDATE()) > DAYOFYEAR(ngay_sinh), 1, 0) YEAR),
               CURDATE()
           ) AS so_ngay_con_lai
    FROM lien_he
    WHERE nguoi_dung_id = ? AND da_xoa = 0 AND ngay_sinh IS NOT NULL
    HAVING so_ngay_con_lai BETWEEN 0 AND 7
    ORDER BY so_ngay_con_lai ASC
");
$stmt_bday->execute([$uid]);
$birthdays = $stmt_bday->fetchAll();

// Nhắc nhở sắp tới
$stmt_rem = $pdo->prepare("
    SELECT nn.*, lh.ho_ten 
    FROM nhac_nho nn 
    LEFT JOIN lien_he lh ON nn.lien_he_id = lh.id
    WHERE nn.nguoi_dung_id = ? AND nn.trang_thai = 'Chưa xong'
    ORDER BY nn.thoi_gian_nhac ASC LIMIT 5
");
$stmt_rem->execute([$uid]);
$reminders = $stmt_rem->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Bảng điều khiển (Dashboard)</h3>
    <a href="contact_form.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Thêm liên hệ mới</a>
</div>

<!-- 4 Thẻ thống kê -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-primary">
            <div class="text-muted small">Tổng số liên hệ</div>
            <div class="fs-3 fw-bold"><?= $total_contacts ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-warning">
            <div class="text-muted small">Liên hệ yêu thích</div>
            <div class="fs-3 fw-bold text-warning"><?= $fav_contacts ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-success">
            <div class="text-muted small">Nhóm liên hệ</div>
            <div class="fs-3 fw-bold text-success"><?= $total_groups ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-danger">
            <div class="text-muted small">Nhắc nhở chưa xong</div>
            <div class="fs-3 fw-bold text-danger"><?= $so_nhac_nho ?></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Biểu đồ nhóm -->
    <div class="col-md-5">
        <div class="card p-3 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart me-1 text-primary"></i> Phân bố liên hệ theo nhóm</h6>
            <canvas id="groupChart" height="220"></canvas>
        </div>
    </div>

    <!-- Sinh nhật & Nhắc nhở -->
    <div class="col-md-7">
        <div class="card p-3 mb-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-cake2 me-1 text-danger"></i> Sinh nhật sắp tới (7 ngày tới)</h6>
            <?php if (empty($birthdays)): ?>
                <p class="text-muted small mb-0">Không có liên hệ nào sinh nhật trong 7 ngày tới.</p>
            <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($birthdays as $b): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <a href="contact_detail.php?id=<?= $b['id'] ?>" class="fw-bold text-decoration-none"><?= e($b['ho_ten']) ?></a>
                                <span class="text-muted small ms-2">(<?= format_date($b['ngay_sinh']) ?>)</span>
                            </div>
                            <span class="badge bg-danger rounded-pill">
                                <?= $b['so_ngay_con_lai'] == 0 ? 'Hôm nay!' : 'Còn ' . $b['so_ngay_con_lai'] . ' ngày' ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-alarm me-1 text-warning"></i> Công việc & Nhắc nhở sắp tới</h6>
                <a href="reminders.php" class="small text-decoration-none">Xem tất cả</a>
            </div>
            <?php if (empty($reminders)): ?>
                <p class="text-muted small mb-0">Tuyệt vời! Bạn không có nhắc nhở nào đang chờ.</p>
            <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($reminders as $r): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <div class="fw-semibold"><?= e($r['tieu_de']) ?></div>
                                <small class="text-muted">
                                    <?= $r['ho_ten'] ? 'Liên hệ: ' . e($r['ho_ten']) . ' • ' : '' ?>
                                    Hạn: <?= format_datetime($r['thoi_gian_nhac']) ?>
                                </small>
                            </div>
                            <a href="reminders.php?done=<?= $r['id'] ?>" class="btn btn-sm btn-outline-success">Xong</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('groupChart');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($chart_data, 'ten_nhom')) ?>,
        datasets: [{
            data: <?= json_encode(array_column($chart_data, 'so_luong')) ?>,
            backgroundColor: <?= json_encode(array_column($chart_data, 'mau_sac')) ?>
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
});
</script>

<?php include 'includes/footer.php'; ?>
