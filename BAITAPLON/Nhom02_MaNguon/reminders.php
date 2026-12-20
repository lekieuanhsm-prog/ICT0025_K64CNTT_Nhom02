<?php
require_once 'includes/auth_check.php';
$uid = $current_user['id'];

if (isset($_POST['add_reminder'])) {
    verify_csrf();
    $tieu_de = trim($_POST['tieu_de']);
    $lien_he_id = $_POST['lien_he_id'] !== '' ? (int)$_POST['lien_he_id'] : null;
    $thoi_gian = $_POST['thoi_gian_nhac'];
    if ($tieu_de !== '' && $thoi_gian !== '') {
        $pdo->prepare("INSERT INTO nhac_nho (nguoi_dung_id, lien_he_id, tieu_de, thoi_gian_nhac) VALUES (?, ?, ?, ?)")
            ->execute([$uid, $lien_he_id, $tieu_de, $thoi_gian]);
    }
    header("Location: reminders.php");
    exit;
}

if (isset($_GET['done'])) {
    $pdo->prepare("UPDATE nhac_nho SET trang_thai = 'Đã xong' WHERE id = ? AND nguoi_dung_id = ?")->execute([(int)$_GET['done'], $uid]);
    header("Location: reminders.php");
    exit;
}

if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM nhac_nho WHERE id = ? AND nguoi_dung_id = ?")->execute([(int)$_GET['del'], $uid]);
    header("Location: reminders.php");
    exit;
}

$reminders = $pdo->prepare("
    SELECT nn.*, lh.ho_ten 
    FROM nhac_nho nn 
    LEFT JOIN lien_he lh ON nn.lien_he_id = lh.id
    WHERE nn.nguoi_dung_id = ?
    ORDER BY nn.trang_thai ASC, nn.thoi_gian_nhac ASC
");
$reminders->execute([$uid]);
$reminders = $reminders->fetchAll();

$contacts = $pdo->prepare("SELECT id, ho_ten FROM lien_he WHERE nguoi_dung_id = ? AND da_xoa = 0 ORDER BY ho_ten ASC");
$contacts->execute([$uid]);
$contacts = $contacts->fetchAll();

include 'includes/header.php';
?>

<h3 class="fw-bold mb-4">Quản lý Lịch hẹn & Nhắc nhở</h3>

<div class="card p-3 mb-4">
    <form method="POST" class="row g-2">
        <?= csrf_field() ?>
        <input type="hidden" name="add_reminder" value="1">
        <div class="col-md-4">
            <input type="text" name="tieu_de" class="form-control" placeholder="Nội dung nhắc nhở..." required>
        </div>
        <div class="col-md-3">
            <select name="lien_he_id" class="form-select">
                <option value="">-- Liên quan đến ai (tùy chọn) --</option>
                <?php foreach ($contacts as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= e($c['ho_ten']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <input type="datetime-local" name="thoi_gian_nhac" class="form-control" required>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Thêm nhắc nhở</button>
        </div>
    </form>
</div>

<div class="card p-3">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>Nội dung</th>
                <th>Liên hệ</th>
                <th>Thời gian</th>
                <th>Trạng thái</th>
                <th class="text-end">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reminders as $r): ?>
                <tr class="<?= $r['trang_thai'] === 'Đã xong' ? 'table-light text-muted' : '' ?>">
                    <td class="fw-semibold"><?= e($r['tieu_de']) ?></td>
                    <td><?= $r['ho_ten'] ? e($r['ho_ten']) : '---' ?></td>
                    <td><?= format_datetime($r['thoi_gian_nhac']) ?></td>
                    <td>
                        <span class="badge <?= $r['trang_thai'] === 'Đã xong' ? 'bg-success' : 'bg-warning text-dark' ?>">
                            <?= e($r['trang_thai']) ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <?php if ($r['trang_thai'] === 'Chưa xong'): ?>
                            <a href="reminders.php?done=<?= $r['id'] ?>" class="btn btn-sm btn-success">Hoàn thành</a>
                        <?php endif; ?>
                        <a href="reminders.php?del=<?= $r['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa nhắc nhở này?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
