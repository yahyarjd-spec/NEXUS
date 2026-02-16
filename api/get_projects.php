<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    require_once '../config/database.php';
    
    $stmt = $pdo->query("SELECT * FROM projets ORDER BY nom ASC");
    $projects = $stmt->fetchAll();
    
    // Retourner un tableau vide si pas de projets
    echo json_encode($projects ?: []);
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Erreur lors de la récupération des projets',
        'message' => $e->getMessage()
    ]);
}
?>
