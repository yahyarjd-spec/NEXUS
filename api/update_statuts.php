<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

$allowed = ['a_faire', 'en_cours', 'termine'];
if (empty($data['id']) || !in_array($data['statut'], $allowed)) {
    echo json_encode(['success' => false, 'error' => 'Données invalides']);
    exit;
}

$stmt = $pdo->prepare("UPDATE taches SET statut = ? WHERE id = ?");
$stmt->execute([$data['statut'], (int)$data['id']]);

echo json_encode(['success' => true]);
?>
