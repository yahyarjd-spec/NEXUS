# 🚀 GUIDE D'INSTALLATION RAPIDE - NEXUS TASK CONTROL

## Installation en 5 minutes

### 1️⃣ Base de données

```bash
# Se connecter à MySQL
mysql -u root -p

# Créer la base de données
CREATE DATABASE todo_list CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;

# Importer le schéma
mysql -u root -p todo_list < setup.sql
```

### 2️⃣ Configuration

Éditer `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'todo_list');
define('DB_USER', 'root');
define('DB_PASS', 'votre_mot_de_passe');
```

### 3️⃣ Serveur Web

**Option A: PHP Built-in Server (développement uniquement)**
```bash
php -S localhost:8000
```
Accès: http://localhost:8000

**Option B: Apache/Nginx**
Placer le dossier dans `/var/www/html/nexus`
Accès: http://localhost/nexus

### 4️⃣ Vérification

Ouvrir votre navigateur:
- ✅ Page d'accueil s'affiche
- ✅ Pas d'erreur dans la console (F12)
- ✅ Créer une tâche de test

## 🎯 Données de démonstration

Pour ajouter des données de test:

```sql
-- Insérer des projets
INSERT INTO projets (nom, couleur) VALUES 
('Développement Web', '#00f5ff'),
('Marketing', '#ff006e'),
('Administration', '#ffd60a');

-- Insérer des tâches
INSERT INTO taches (titre, description, statut, priorite, projet_id, date_echeance) VALUES
('Créer la page d accueil', 'Design et intégration', 'en_cours', 'haute', 1, '2026-02-20'),
('Rédiger article de blog', 'Article sur les nouveautés', 'a_faire', 'normale', 2, '2026-02-25'),
('Mise à jour serveur', 'Appliquer les patches de sécurité', 'termine', 'haute', 3, '2026-02-15');
```

## 🐛 Problèmes courants

### Erreur de connexion à la base de données
```
SQLSTATE[HY000] [1045] Access denied
```
➡️ Vérifier les identifiants dans `config/database.php`

### Page blanche
➡️ Activer l'affichage des erreurs:
```php
// En haut de index.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Tâches ne s'affichent pas
➡️ Ouvrir la console (F12) et vérifier:
- Erreurs JavaScript
- Réponses API (onglet Network)

### Les styles ne se chargent pas
➡️ Vérifier le chemin des fichiers CSS/JS:
```html
<!-- Dans includes/header.php -->
<link rel="stylesheet" href="css/style.css">
<script src="js/main.js"></script>
```

## 📱 Test sur mobile

1. Trouver votre IP locale:
```bash
# Linux/Mac
ifconfig | grep inet

# Windows
ipconfig
```

2. Sur mobile, accéder à:
```
http://VOTRE_IP:8000
```

## 🔐 Sécurité en production

Avant de mettre en production:

1. **Désactiver l'affichage des erreurs**
```php
error_reporting(0);
ini_set('display_errors', 0);
```

2. **Utiliser HTTPS**
```apache
# Dans .htaccess
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

3. **Mots de passe forts**
- Utiliser un mot de passe complexe pour MySQL
- Ajouter un système d'authentification

4. **Sauvegardes**
```bash
# Sauvegarder la base de données
mysqldump -u root -p todo_list > backup_$(date +%Y%m%d).sql
```

## 🎨 Personnalisation rapide

### Changer les couleurs
`css/style.css` ligne 10-18:
```css
:root {
    --cyan: #00f5ff;  /* Votre couleur principale */
    --pink: #ff006e;  /* Couleur d'accent */
}
```

### Ajouter un logo
Remplacer le contenu SVG dans `includes/header.php` ligne 43-47

### Modifier le titre
`includes/header.php` ligne 6:
```html
<title>Votre Titre — Gestionnaire</title>
```

## 📊 Monitoring

Vérifier que tout fonctionne:

```bash
# Logs Apache
tail -f /var/log/apache2/error.log

# Logs PHP
tail -f /var/log/php_errors.log
```

## ✅ Checklist de mise en ligne

- [ ] Base de données créée et schéma importé
- [ ] Configuration BDD correcte
- [ ] Permissions fichiers (755/644)
- [ ] HTTPS activé
- [ ] Erreurs PHP désactivées
- [ ] Sauvegardes automatiques configurées
- [ ] Tests de charge effectués
- [ ] Documentation à jour

---

**Support**: Créer une issue sur GitHub
**Version**: 2.0
**Date**: Février 2026
