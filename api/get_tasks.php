<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    require_once '../config/database.php';
    
    $stmt = $pdo->prepare("
        SELECT t.*, p.nom as projet_nom, p.couleur 
        FROM taches t
        LEFT JOIN projets p ON t.projet_id = p.id
        ORDER BY t.ordre ASC, t.date_creation DESC
    ");
    $stmt->execute();
    $tasks = $stmt->fetchAll();
    
    // Retourner un tableau vide si pas de tâches au lieu d'une erreur
    echo json_encode($tasks ?: []);
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Erreur lors de la récupération des tâches',
        'message' => $e->getMessage()
    ]);
}
?>
