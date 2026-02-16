<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUS - Vérification Installation</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', monospace;
            background: #020509;
            color: #00f5ff;
            padding: 40px;
            line-height: 1.6;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(5, 13, 21, 0.8);
            border: 2px solid #00f5ff;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 0 40px rgba(0, 245, 255, 0.2);
        }
        h1 {
            font-size: 32px;
            margin-bottom: 30px;
            text-align: center;
            text-shadow: 0 0 20px rgba(0, 245, 255, 0.5);
        }
        .check-item {
            padding: 15px;
            margin: 10px 0;
            background: rgba(0, 0, 0, 0.3);
            border-left: 4px solid #666;
            border-radius: 4px;
        }
        .check-item.success {
            border-left-color: #39ff14;
            color: #39ff14;
        }
        .check-item.error {
            border-left-color: #ff006e;
            color: #ff006e;
        }
        .check-item.warning {
            border-left-color: #ffd60a;
            color: #ffd60a;
        }
        .icon {
            display: inline-block;
            width: 20px;
            height: 20px;
            margin-right: 10px;
            font-weight: bold;
        }
        .details {
            margin-top: 8px;
            font-size: 14px;
            opacity: 0.7;
            padding-left: 30px;
        }
        .summary {
            margin-top: 40px;
            padding: 20px;
            background: rgba(0, 245, 255, 0.1);
            border-radius: 8px;
            text-align: center;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin-top: 20px;
            background: #00f5ff;
            color: #020509;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn:hover {
            box-shadow: 0 0 20px rgba(0, 245, 255, 0.6);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>⬡ NEXUS INSTALLATION CHECK ⬡</h1>
        
        <?php
        $errors = 0;
        $warnings = 0;
        $success = 0;
        
        // Check PHP version
        echo '<div class="check-item ' . (version_compare(PHP_VERSION, '7.4.0') >= 0 ? 'success' : 'error') . '">';
        echo '<span class="icon">' . (version_compare(PHP_VERSION, '7.4.0') >= 0 ? '✓' : '✗') . '</span>';
        echo 'PHP Version: ' . PHP_VERSION;
        if (version_compare(PHP_VERSION, '7.4.0') >= 0) {
            $success++;
        } else {
            $errors++;
            echo '<div class="details">❌ PHP 7.4 ou supérieur requis</div>';
        }
        echo '</div>';
        
        // Check extensions
        $extensions = ['pdo', 'pdo_mysql', 'json'];
        foreach ($extensions as $ext) {
            $loaded = extension_loaded($ext);
            echo '<div class="check-item ' . ($loaded ? 'success' : 'error') . '">';
            echo '<span class="icon">' . ($loaded ? '✓' : '✗') . '</span>';
            echo "Extension PHP: $ext";
            if ($loaded) {
                $success++;
            } else {
                $errors++;
                echo "<div class='details'>❌ Extension $ext non installée</div>";
            }
            echo '</div>';
        }
        
        // Check config file
        $config_exists = file_exists('config/database.php');
        echo '<div class="check-item ' . ($config_exists ? 'success' : 'error') . '">';
        echo '<span class="icon">' . ($config_exists ? '✓' : '✗') . '</span>';
        echo 'Fichier de configuration';
        if ($config_exists) {
            $success++;
        } else {
            $errors++;
            echo '<div class="details">❌ config/database.php introuvable</div>';
        }
        echo '</div>';
        
        // Check database connection
        $db_ok = false;
        if ($config_exists) {
            try {
                require_once 'config/database.php';
                $db_ok = isset($pdo) && $pdo instanceof PDO;
                echo '<div class="check-item ' . ($db_ok ? 'success' : 'error') . '">';
                echo '<span class="icon">' . ($db_ok ? '✓' : '✗') . '</span>';
                echo 'Connexion Base de données';
                if ($db_ok) {
                    $success++;
                    echo '<div class="details">✓ Connecté à ' . DB_NAME . '</div>';
                } else {
                    $errors++;
                }
            } catch (Exception $e) {
                $errors++;
                echo '<div class="check-item error">';
                echo '<span class="icon">✗</span>';
                echo 'Connexion Base de données';
                echo '<div class="details">❌ ' . $e->getMessage() . '</div>';
            }
            echo '</div>';
            
            // Check tables
            if ($db_ok) {
                try {
                    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
                    $required_tables = ['taches', 'projets'];
                    $tables_ok = count(array_intersect($required_tables, $tables)) === count($required_tables);
                    
                    echo '<div class="check-item ' . ($tables_ok ? 'success' : 'error') . '">';
                    echo '<span class="icon">' . ($tables_ok ? '✓' : '✗') . '</span>';
                    echo 'Tables de la base de données';
                    if ($tables_ok) {
                        $success++;
                        echo '<div class="details">✓ Tables trouvées: ' . implode(', ', $tables) . '</div>';
                    } else {
                        $errors++;
                        echo '<div class="details">❌ Exécutez setup.sql pour créer les tables</div>';
                    }
                    echo '</div>';
                    
                    // Check data
                    if ($tables_ok) {
                        $count_projets = $pdo->query("SELECT COUNT(*) FROM projets")->fetchColumn();
                        $count_taches = $pdo->query("SELECT COUNT(*) FROM taches")->fetchColumn();
                        
                        echo '<div class="check-item ' . ($count_projets > 0 ? 'success' : 'warning') . '">';
                        echo '<span class="icon">' . ($count_projets > 0 ? '✓' : '⚠') . '</span>';
                        echo "Données: $count_projets projet(s), $count_taches tâche(s)";
                        if ($count_projets > 0) {
                            $success++;
                        } else {
                            $warnings++;
                            echo '<div class="details">⚠️ Aucune donnée. Créez des projets et des tâches pour commencer.</div>';
                        }
                        echo '</div>';
                    }
                } catch (Exception $e) {
                    $errors++;
                    echo '<div class="check-item error">';
                    echo '<span class="icon">✗</span>';
                    echo 'Vérification des tables';
                    echo '<div class="details">❌ ' . $e->getMessage() . '</div>';
                    echo '</div>';
                }
            }
        }
        
        // Check directories
        $dirs = ['api', 'css', 'js', 'includes', 'config'];
        foreach ($dirs as $dir) {
            $exists = is_dir($dir);
            echo '<div class="check-item ' . ($exists ? 'success' : 'error') . '">';
            echo '<span class="icon">' . ($exists ? '✓' : '✗') . '</span>';
            echo "Dossier: $dir/";
            if ($exists) {
                $success++;
            } else {
                $errors++;
            }
            echo '</div>';
        }
        
        // Check files
        $files = ['index.php', 'kanban.php', 'statistiques.php', 'css/style.css', 'js/main.js'];
        foreach ($files as $file) {
            $exists = file_exists($file);
            echo '<div class="check-item ' . ($exists ? 'success' : 'error') . '">';
            echo '<span class="icon">' . ($exists ? '✓' : '✗') . '</span>';
            echo "Fichier: $file";
            if ($exists) {
                $success++;
            } else {
                $errors++;
            }
            echo '</div>';
        }
        
        // Summary
        $total = $success + $warnings + $errors;
        echo '<div class="summary">';
        echo "<h2>RÉSULTAT</h2>";
        echo "<p style='font-size:20px; margin:20px 0;'>";
        echo "✓ Succès: <strong style='color:#39ff14'>$success</strong> | ";
        echo "⚠ Avertissements: <strong style='color:#ffd60a'>$warnings</strong> | ";
        echo "✗ Erreurs: <strong style='color:#ff006e'>$errors</strong>";
        echo "</p>";
        
        if ($errors === 0 && $warnings === 0) {
            echo "<p style='color:#39ff14; font-size:18px; margin-top:20px;'>";
            echo "🎉 INSTALLATION PARFAITE !";
            echo "</p>";
            echo "<a href='index.php' class='btn'>LANCER NEXUS →</a>";
        } elseif ($errors === 0) {
            echo "<p style='color:#ffd60a; font-size:18px; margin-top:20px;'>";
            echo "✓ Installation OK avec quelques avertissements";
            echo "</p>";
            echo "<a href='index.php' class='btn'>LANCER NEXUS →</a>";
        } else {
            echo "<p style='color:#ff006e; font-size:18px; margin-top:20px;'>";
            echo "❌ Veuillez corriger les erreurs avant de continuer";
            echo "</p>";
            echo "<p style='margin-top:15px; font-size:14px; color:#fff;'>";
            echo "Consultez INSTALL.md pour plus d'informations";
            echo "</p>";
        }
        echo '</div>';
        ?>
        
        <div style="margin-top:40px; text-align:center; color:#666; font-size:12px;">
            <p>NEXUS Task Control v2.0 • Installation Check</p>
            <p>Rafraîchissez la page après avoir corrigé les problèmes</p>
        </div>
    </div>
</body>
</html>
