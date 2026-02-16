<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['id'])) {
    echo json_encode(['success' => false, 'error' => 'ID manquant']);
    exit;
}

$stmt = $pdo->prepare("DELETE FROM taches WHERE id = ?");
$stmt->execute([(int)$data['id']]);

echo json_encode(['success' => true]);
?>
