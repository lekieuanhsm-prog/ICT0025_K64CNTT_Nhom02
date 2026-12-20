<?php
require_once 'includes/auth_check.php';
header('Content-Type: application/json');

$token = $_POST['csrf_token'] ?? '';
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'CSRF token invalid']);
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$uid = $current_user['id'];

$stmt = $pdo->prepare("SELECT yeu_thich FROM lien_he WHERE id = ? AND nguoi_dung_id = ?");
$stmt->execute([$id, $uid]);
$row = $stmt->fetch();

if ($row) {
    $new_val = $row['yeu_thich'] ? 0 : 1;
    $pdo->prepare("UPDATE lien_he SET yeu_thich = ? WHERE id = ? AND nguoi_dung_id = ?")->execute([$new_val, $id, $uid]);
    echo json_encode(['success' => true, 'yeu_thich' => $new_val]);
} else {
    echo json_encode(['success' => false]);
}
