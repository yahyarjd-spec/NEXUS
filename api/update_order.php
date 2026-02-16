<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt = $pdo->prepare("UPDATE taches SET ordre = ? WHERE id = ?");
foreach ($data as $item) {
    if (isset($item['id'], $item['ordre'])) {
        $stmt->execute([(int)$item['ordre'], (int)$item['id']]);
    }
}

echo json_encode(['success' => true]);
?>
