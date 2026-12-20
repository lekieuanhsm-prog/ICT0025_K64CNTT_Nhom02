<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $ho_ten = trim($_POST['ho_ten'] ?? '');
    $username = trim($_POST['ten_dang_nhap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['mat_khau'] ?? '';

    if ($ho_ten === '' || $username === '' || $email === '') {
        $error = 'Vui lòng điền đầy đủ thông tin bắt buộc.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email không đúng định dạng.';
    } elseif (strlen($password) < 6) {
        $error = 'Mật khẩu phải có ít nhất 6 ký tự.';
    } else {
        $check = $pdo->prepare("SELECT id FROM nguoi_dung WHERE ten_dang_nhap = ? OR email = ?");
        $check->execute([$username, $email]);
        if ($check->fetch()) {
            $error = 'Tên đăng nhập hoặc Email đã tồn tại!';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, ho_ten, email) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $hash, $ho_ten, $email]);
            $new_id = $pdo->lastInsertId();

            $pdo->prepare("INSERT INTO nhom_lien_he (nguoi_dung_id, ten_nhom, mau_sac) VALUES (?, 'Gia đình', '#198754'), (?, 'Công việc', '#0d6efd'), (?, 'Bạn bè', '#fd7e14')")
                ->execute([$new_id, $new_id, $new_id]);

            ghi_nhat_ky($pdo, $new_id, 'Đăng ký tài khoản', "Tạo tài khoản mới: $username");
            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - ContactPro CRM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-8 col-md-5 col-lg-4">
            <div class="card shadow border-0 rounded-4 p-4">
                <h4 class="text-center fw-bold text-primary mb-3">Đăng ký Tài khoản</h4>
                <?php if ($error): ?>
                    <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
                <?php endif; ?>
                <form method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" name="ho_ten" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Tên đăng nhập <span class="text-danger">*</span></label>
                        <input type="text" name="ten_dang_nhap" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" name="mat_khau" class="form-control" minlength="6" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold">Tạo tài khoản</button>
                </form>
                <div class="text-center mt-3 small">
                    Đã có tài khoản? <a href="login.php">Đăng nhập</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
