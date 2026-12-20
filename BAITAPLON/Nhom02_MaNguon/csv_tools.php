<?php
require_once 'includes/auth_check.php';
$uid = $current_user['id'];

// Xuất CSV UTF-8 có BOM để mở bằng Excel không lỗi tiếng Việt
if (isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=danh_ba_' . date('Ymd_His') . '.csv');
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

    fputcsv($output, ['Ho ten', 'So dien thoai', 'Email', 'Cong ty', 'Chuc vu', 'Ngay sinh', 'Dia chi', 'Nhom']);

    $stmt = $pdo->prepare("
        SELECT lh.ho_ten, lh.so_dien_thoai, lh.email, lh.cong_ty, lh.chuc_vu, lh.ngay_sinh, lh.dia_chi, nh.ten_nhom
        FROM lien_he lh
        LEFT JOIN nhom_lien_he nh ON lh.nhom_id = nh.id
        WHERE lh.nguoi_dung_id = ? AND lh.da_xoa = 0
    ");
    $stmt->execute([$uid]);
    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        fputcsv($output, $row);
    }
    fclose($output);
    ghi_nhat_ky($pdo, $uid, 'Xuất CSV', 'Xuất danh sách liên hệ ra file CSV');
    exit;
}

// Nhập CSV
$import_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    verify_csrf();
    if ($_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
        $handle = fopen($_FILES['csv_file']['tmp_name'], 'r');
        // Bỏ qua BOM nếu có
        $bom = fread($handle, 3);
        if ($bom !== "ï»¿") {
            rewind($handle);
        }
        $header = fgetcsv($handle); // Bỏ dòng tiêu đề
        $added = 0;
        $skipped = 0;

        $check_stmt = $pdo->prepare("SELECT id FROM lien_he WHERE nguoi_dung_id = ? AND so_dien_thoai = ? AND da_xoa = 0");
        $ins_stmt = $pdo->prepare("INSERT INTO lien_he (nguoi_dung_id, ho_ten, so_dien_thoai, email, cong_ty, chuc_vu, dia_chi) VALUES (?, ?, ?, ?, ?, ?, ?)");

        while (($data = fgetcsv($handle)) !== false) {
            if (count($data) < 2) continue;
            $ho_ten = trim($data[0]);
            $sdt = trim($data[1]);
            $email = trim($data[2] ?? '');
            $cong_ty = trim($data[3] ?? '');
            $chuc_vu = trim($data[4] ?? '');
            $dia_chi = trim($data[6] ?? '');

            if ($ho_ten === '' || $sdt === '') continue;

            $check_stmt->execute([$uid, $sdt]);
            if ($check_stmt->fetch()) {
                $skipped++;
            } else {
                $ins_stmt->execute([$uid, $ho_ten, $sdt, $email, $cong_ty, $chuc_vu, $dia_chi]);
                $added++;
            }
        }
        fclose($handle);
        ghi_nhat_ky($pdo, $uid, 'Nhập CSV', "Import thành công $added liên hệ, bỏ qua $skipped trùng SĐT");
        $import_msg = "Hoàn tất nhập CSV: Thêm mới <strong>$added</strong> liên hệ, bỏ qua <strong>$skipped</strong> số điện thoại đã tồn tại.";
    }
}

include 'includes/header.php';
?>

<h3 class="fw-bold mb-4">Nhập / Xuất Dữ liệu CSV (UTF-8)</h3>

<?php if ($import_msg): ?>
    <div class="alert alert-success"><?= $import_msg ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold text-success mb-2"><i class="bi bi-file-earmark-arrow-down"></i> Xuất Danh bạ ra CSV</h5>
            <p class="text-muted small">Tải toàn bộ danh bạ hiện có về máy tính dưới dạng file CSV chuẩn UTF-8 BOM (mở trực tiếp trên Microsoft Excel không bị lỗi font tiếng Việt).</p>
            <a href="csv_tools.php?export=1" class="btn btn-success mt-auto"><i class="bi bi-download"></i> Tải file CSV ngay</a>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold text-primary mb-2"><i class="bi bi-file-earmark-arrow-up"></i> Nhập Danh bạ từ CSV</h5>
            <p class="text-muted small">Chọn file CSV có các cột theo thứ tự: <code>Họ tên, Số điện thoại, Email, Công ty, Chức vụ, Ngày sinh, Địa chỉ</code>. Hệ thống tự động bỏ qua số điện thoại bị trùng.</p>
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="file" name="csv_file" class="form-control mb-3" accept=".csv" required>
                <a href="mau_danh_ba.csv" download class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-file-earmark-text"></i> Tải tệp CSV mẫu</a>
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-upload"></i> Tải lên & Nhập dữ liệu</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
