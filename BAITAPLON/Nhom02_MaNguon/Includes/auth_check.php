<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id, ten_dang_nhap, ho_ten, email, vai_tro, trang_thai, avatar FROM nguoi_dung WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$current_user = $stmt->fetch();

if (!$current_user || $current_user['trang_thai'] == 0) {
    session_destroy();
    header("Location: login.php?err=locked");
    exit;
}

function require_admin() {
    global $current_user;
    if ($current_user['vai_tro'] !== 'admin') {
        http_response_code(403);
        die("<div style='padding:20px;font-family:sans-serif;color:red;'>403 Forbidden - Bạn không có quyền truy cập khu vực Quản trị viên! <a href='index.php'>Quay lại</a></div>");
    }
}
?>
