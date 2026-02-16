# 🎯 NEXUS TASK CONTROL

Système de gestion de tâches avec une interface cyberpunk futuriste.

![NEXUS](https://img.shields.io/badge/Version-2.0-00f5ff?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=for-the-badge&logo=mysql)

## ✨ Fonctionnalités

- 📊 **Tableau de bord dynamique** avec statistiques en temps réel
- 📋 **Vue Kanban** avec drag & drop
- 📈 **NEXUS MAP** - Visualisation réseau neuronal des tâches
- 🎨 **Interface cyberpunk** avec animations et effets visuels
- 🎤 **Saisie vocale** pour créer des tâches
- 🔍 **Filtres avancés** par statut, priorité et recherche
- 🌐 **Responsive** et optimisé mobile

## 🚀 Installation

### Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx)
- Navigateur moderne (Chrome, Firefox, Edge)

### Étapes d'installation

1. **Configurer la base de données**
   ```sql
   CREATE DATABASE todo_list CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   mysql -u root -p todo_list < setup.sql
   ```

2. **Configurer `config/database.php`**
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'todo_list');
   define('DB_USER', 'root');
   define('DB_PASS', 'votre_mot_de_passe');
   ```

3. **Accéder à l'application**
   ```
   http://localhost/nexus
   ```

## 📁 Structure

```
nexus/
├── api/              # API REST
├── config/           # Configuration BDD
├── css/              # Styles
├── js/               # JavaScript
├── includes/         # Header/Footer
├── index.php         # Tableau de bord
├── kanban.php        # Vue Kanban
└── statistiques.php  # NEXUS MAP
```

## 🎮 Utilisation

### Créer une tâche
1. Cliquer sur "NOUVELLE MISSION"
2. Remplir le formulaire
3. Utiliser 🎤 pour saisie vocale

### NEXUS MAP
- Métriques globales
- Réseau neuronal interactif
- Graphiques statistiques

## 🛠️ Technologies

- PHP 8.0 + MySQL
- Vanilla JavaScript
- Bootstrap 5 + Chart.js
- Web Speech API

## 🎨 Personnalisation

Modifier les couleurs dans `css/style.css`:
```css
:root {
    --cyan: #00f5ff;
    --pink: #ff006e;
    --gold: #ffd60a;
}
```

## 🐛 Dépannage

- **Page blanche** : Vérifier logs PHP + connexion BDD
- **Pas de tâches** : Console navigateur (F12)
- **Vocal ne fonctionne pas** : Nécessite HTTPS (sauf localhost)

## 📄 Licence

MIT License

---

**NEXUS** • Mission Control 🚀
