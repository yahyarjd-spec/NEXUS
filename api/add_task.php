<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['titre'])) {
    echo json_encode(['success' => false, 'error' => 'Le titre est requis']);
    exit;
}

// Max order
$maxStmt = $pdo->query("SELECT MAX(ordre) as maxord FROM taches");
$maxOrd  = ($maxStmt->fetch()['maxord'] ?? -1) + 1;

$stmt = $pdo->prepare("
    INSERT INTO taches (titre, description, projet_id, priorite, date_echeance, ordre)
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->execute([
    trim($data['titre']),
    trim($data['description'] ?? ''),
    $data['projet_id'] ?: null,
    $data['priorite']    ?? 'normale',
    $data['date_echeance'] ?: null,
    $maxOrd
]);

echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
?>
