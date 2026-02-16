<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['id']) || empty($data['titre'])) {
    echo json_encode(['success' => false, 'error' => 'Données manquantes']);
    exit;
}

$stmt = $pdo->prepare("
    UPDATE taches SET
        titre = ?,
        description = ?,
        projet_id = ?,
        priorite = ?,
        date_echeance = ?
    WHERE id = ?
");

$stmt->execute([
    trim($data['titre']),
    trim($data['description'] ?? ''),
    $data['projet_id'] ?: null,
    $data['priorite'] ?? 'normale',
    $data['date_echeance'] ?: null,
    (int)$data['id']
]);

echo json_encode(['success' => true]);
?>
