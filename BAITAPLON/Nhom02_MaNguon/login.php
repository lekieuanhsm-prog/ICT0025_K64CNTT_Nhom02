<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
if (isset($_GET['err']) && $_GET['err'] === 'locked') {
    $error = 'Tài khoản của bạn đã bị quản trị viên khóa!';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['ten_dang_nhap'] ?? '');
    $password = $_POST['mat_khau'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM nguoi_dung WHERE ten_dang_nhap = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['mat_khau'])) {
        if ($user['trang_thai'] == 0) {
            $error = 'Tài khoản này đang bị khóa. Vui lòng liên hệ Admin.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $pdo->prepare("UPDATE nguoi_dung SET lan_dang_nhap_cuoi = NOW() WHERE id = ?")->execute([$user['id']]);
            ghi_nhat_ky($pdo, $user['id'], 'Đăng nhập', 'Đăng nhập thành công vào hệ thống');
            header("Location: index.php");
            exit;
        }
    } else {
        $error = 'Tên đăng nhập hoặc mật khẩu không chính xác!';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - ContactPro CRM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-8 col-md-5 col-lg-4">
            <div class="card shadow border-0 rounded-4 p-4">
                <h4 class="text-center fw-bold text-primary mb-1">ContactPro CRM</h4>
                <p class="text-center text-muted small mb-4">Sổ địa chỉ - Danh bạ liên hệ</p>
                <?php if ($error): ?>
                    <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
                <?php endif; ?>
                <?php if (isset($_GET['registered'])): ?>
                    <div class="alert alert-success py-2 small">Đăng ký thành công! Vui lòng đăng nhập.</div>
                <?php endif; ?>
                <form method="POST" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Tên đăng nhập <span class="text-danger">*</span></label>
                        <input type="text" name="ten_dang_nhap" class="form-control" placeholder="Nhập tên đăng nhập..." autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" name="mat_khau" class="form-control" placeholder="Nhập mật khẩu..." autocomplete="new-password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Đăng nhập</button>
                </form>
                <div class="text-center mt-3 small">
                    Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
