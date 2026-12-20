<?php
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf($token = null) {
    $t = $token ?? ($_POST['csrf_token'] ?? '');
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $t)) {
        http_response_code(403);
        die("Yêu cầu không hợp lệ (Lỗi CSRF Token). Vui lòng tải lại trang và thử lại.");
    }
}

function is_valid_phone($phone) {
    return preg_match('/^(0|\+84)[0-9]{9,10}$/', $phone);
}

function is_valid_date_not_future($date) {
    if (!$date) return true;
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date) return false;
    return $date <= date('Y-m-d');
}

function ghi_nhat_ky($pdo, $nguoi_dung_id, $hanh_dong, $chi_tiet = '') {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    $stmt = $pdo->prepare("INSERT INTO nhat_ky_he_thong (nguoi_dung_id, hanh_dong, chi_tiet, dia_chi_ip) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nguoi_dung_id, $hanh_dong, $chi_tiet, $ip]);
}

function format_date($date) {
    if (!$date) return '---';
    return date('d/m/Y', strtotime($date));
}

function format_datetime($datetime) {
    if (!$datetime) return '---';
    return date('d/m/Y H:i', strtotime($datetime));
}

function upload_image($file, $prefix = 'img_') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if ($file['size'] > 2 * 1024 * 1024) { // Giới hạn 2MB
        return null;
    }
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_ext)) {
        return null;
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    $allowed_mime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($mime, $allowed_mime)) {
        return null;
    }

    $upload_dir = __DIR__ . '/../uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    $filename = $prefix . uniqid('', true) . '.' . $ext;
    if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
        return $filename;
    }
    return null;
}

function dem_nhac_nho_chua_xong($pdo, $uid) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM nhac_nho WHERE nguoi_dung_id = ? AND trang_thai = 'Chưa xong'");
    $stmt->execute([$uid]);
    return (int)$stmt->fetchColumn();
}

function dem_thung_rac($pdo, $uid) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM lien_he WHERE nguoi_dung_id = ? AND da_xoa = 1");
    $stmt->execute([$uid]);
    return (int)$stmt->fetchColumn();
}
?>
