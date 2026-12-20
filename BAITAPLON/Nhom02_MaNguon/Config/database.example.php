<?php
// Sao chép file này thành database.php và điền thông số MySQL của bạn
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', 1);
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on'
    ]);
    session_start();
}

$host = 'localhost';          // Trên InfinityFree: sql10x.infinityfree.com
$dbname = 'quan_ly_danh_ba';  // Trên InfinityFree: if0_xxxxxxxx_danhba
$username = 'root';           // Trên InfinityFree: if0_xxxxxxxx
$password = '';               // Mật khẩu CSDL hosting

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    die("Lỗi kết nối CSDL.");
}
?>
