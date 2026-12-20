<?php
$uid = $current_user['id'];
$so_nhac_nho = dem_nhac_nho_chua_xong($pdo, $uid);
$so_thung_rac = dem_thung_rac($pdo, $uid);
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title>ContactPro CRM - Hệ thống Quản lý Danh bạ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; background: #1e293b; color: #fff; }
        .sidebar a { color: #cbd5e1; text-decoration: none; padding: 11px 16px; display: block; border-radius: 8px; margin-bottom: 4px; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background: #3b82f6; color: #fff; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
        .star-btn { cursor: pointer; font-size: 1.2rem; transition: transform 0.15s; }
        .star-btn:hover { transform: scale(1.2); }
        .avatar-circle { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; background: #e2e8f0; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; color: #475569; flex-shrink: 0; }
        @media (max-width: 767.98px) {
            .sidebar { min-height: auto; }
        }
    </style>
</head>
<body>
<!-- Mobile Header -->
<nav class="navbar navbar-dark bg-dark d-md-none px-3">
    <span class="navbar-brand fw-bold"><i class="bi bi-person-lines-fill text-primary me-1"></i> ContactPro</span>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mobileSidebar">
        <span class="navbar-toggler-icon"></span>
    </button>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 collapse d-md-block sidebar p-3" id="mobileSidebar">
            <div class="d-none d-md-flex align-items-center mb-4 px-2">
                <i class="bi bi-person-lines-fill fs-3 text-primary me-2"></i>
                <span class="fs-5 fw-bold">ContactPro</span>
            </div>
            <div class="small text-uppercase text-secondary px-2 mb-2">Menu Chính</div>
            <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Tổng quan
            </a>
            <a href="contacts.php" class="<?= in_array($current_page, ['contacts.php', 'contact_form.php', 'contact_detail.php']) ? 'active' : '' ?>">
                <i class="bi bi-people me-2"></i> Danh bạ liên hệ
            </a>
            <a href="groups_tags.php" class="<?= $current_page == 'groups_tags.php' ? 'active' : '' ?>">
                <i class="bi bi-tags me-2"></i> Nhóm & Thẻ (Tags)
            </a>
            <a href="reminders.php" class="<?= $current_page == 'reminders.php' ? 'active' : '' ?>">
                <i class="bi bi-bell me-2"></i> Nhắc nhở
                <?php if($so_nhac_nho > 0): ?>
                    <span class="badge bg-danger float-end"><?= $so_nhac_nho ?></span>
                <?php endif; ?>
            </a>
            <a href="duplicates.php" class="<?= $current_page == 'duplicates.php' ? 'active' : '' ?>">
                <i class="bi bi-intersect me-2"></i> Lọc trùng lặp
            </a>
            <a href="csv_tools.php" class="<?= $current_page == 'csv_tools.php' ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-spreadsheet me-2"></i> Nhập / Xuất CSV
            </a>
            <a href="trash.php" class="<?= $current_page == 'trash.php' ? 'active' : '' ?>">
                <i class="bi bi-trash me-2"></i> Thùng rác
                <?php if($so_thung_rac > 0): ?>
                    <span class="badge bg-secondary float-end"><?= $so_thung_rac ?></span>
                <?php endif; ?>
            </a>

            <?php if ($current_user['vai_tro'] === 'admin'): ?>
                <div class="small text-uppercase text-secondary px-2 mt-4 mb-2">Quản trị hệ thống</div>
                <a href="admin_users.php" class="<?= $current_page == 'admin_users.php' ? 'active' : '' ?>">
                    <i class="bi bi-shield-lock me-2"></i> Quản lý Tài khoản
                </a>
                <a href="admin_logs.php" class="<?= $current_page == 'admin_logs.php' ? 'active' : '' ?>">
                    <i class="bi bi-journal-text me-2"></i> Nhật ký hệ thống
                </a>
            <?php endif; ?>

            <hr class="border-secondary my-4">
            <div class="px-2">
                <div class="small text-light fw-bold"><?= e($current_user['ho_ten']) ?></div>
                <div class="small text-secondary mb-2"><?= $current_user['vai_tro'] === 'admin' ? 'Quản trị viên' : 'Thành viên' ?></div>
                <a href="logout.php" class="btn btn-outline-danger btn-sm w-100 text-center text-white">
                    <i class="bi bi-box-arrow-right"></i> Đăng xuất
                </a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
