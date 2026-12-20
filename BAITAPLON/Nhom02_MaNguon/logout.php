<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
if (isset($_SESSION['user_id'])) {
    ghi_nhat_ky($pdo, $_SESSION['user_id'], 'Đăng xuất', 'Người dùng đăng xuất khỏi hệ thống');
}
session_destroy();
header("Location: login.php");
exit;
