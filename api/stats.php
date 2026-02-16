<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$today = date('Y-m-d');

$stats = [];

// Total
$stats['total'] = $pdo->query("SELECT COUNT(*) FROM taches")->fetchColumn();

// By status
$stmt = $pdo->query("SELECT statut, COUNT(*) as cnt FROM taches GROUP BY statut");
foreach ($stmt->fetchAll() as $row) {
    $stats['by_status'][$row['statut']] = (int)$row['cnt'];
}

// By priority
$stmt = $pdo->query("SELECT priorite, COUNT(*) as cnt FROM taches GROUP BY priorite");
foreach ($stmt->fetchAll() as $row) {
    $stats['by_priority'][$row['priorite']] = (int)$row['cnt'];
}

// Overdue
$stmt = $pdo->prepare("SELECT COUNT(*) FROM taches WHERE date_echeance < ? AND statut != 'termine'");
$stmt->execute([$today]);
$stats['overdue'] = (int)$stmt->fetchColumn();

// By project
$stmt = $pdo->query("
    SELECT p.nom, p.couleur, COUNT(t.id) as cnt
    FROM projets p
    LEFT JOIN taches t ON t.projet_id = p.id
    GROUP BY p.id
");
$stats['by_project'] = $stmt->fetchAll();

// Completion rate
$done = $stats['by_status']['termine'] ?? 0;
$stats['completion_rate'] = $stats['total'] > 0
    ? round($done / $stats['total'] * 100)
    : 0;

echo json_encode($stats);
?>
