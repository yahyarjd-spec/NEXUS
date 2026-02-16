# 📝 CHANGELOG - NEXUS TASK CONTROL

Toutes les modifications notables de ce projet seront documentées dans ce fichier.

## [2.0.1] - 2026-02-15

### 🐛 Corrections
- **Layout statistiques** : Correction du positionnement des éléments sur la page NEXUS MAP
- **Espacement** : Amélioration des margins et paddings pour une meilleure lisibilité
- **Responsive** : Ajustements pour tablettes et mobiles
- **Z-index** : Correction des problèmes de superposition d'éléments

### ✨ Améliorations
- Ajout d'un fichier CSS de corrections (`css/fixes.css`)
- Meilleure gestion du responsive sur les métriques
- Optimisation de l'affichage du canvas neural

### 📚 Documentation
- Ajout de `INSTALL.md` - Guide d'installation détaillé
- Ajout de `check.php` - Script de vérification de l'installation
- Amélioration du README avec instructions complètes
- Ajout de `.htaccess` avec règles de sécurité

## [2.0.0] - 2026-02-14

### 🎉 Sortie initiale

#### ✨ Fonctionnalités principales
- Tableau de bord avec vue grille des tâches
- Vue Kanban avec drag & drop (SortableJS)
- Page statistiques NEXUS MAP :
  - Métriques en temps réel
  - Réseau neuronal interactif avec Canvas
  - Graphiques Chart.js (doughnut, bar)
- Système de filtres (statut, priorité, recherche)
- Création/édition/suppression de tâches
- Gestion des projets avec codes couleur

#### 🎨 Design
- Interface cyberpunk avec thème sombre
- Animations de particules en arrière-plan
- Curseur personnalisé
- Effets de glow et néon
- Polices : Orbitron, Rajdhani, JetBrains Mono

#### 🔧 Technique
- Backend PHP 8.0+ avec PDO
- Base de données MySQL/MariaDB
- Frontend Vanilla JavaScript (ES6+)
- Bootstrap 5 pour la grille
- Chart.js pour les graphiques
- Web Speech API pour reconnaissance vocale
- Responsive design

#### 🎤 Reconnaissance vocale
- Saisie vocale pour créer des tâches
- Indicateur visuel d'écoute active
- Support Chrome/Edge

#### 📊 Statistiques
- Compteurs animés (orbs circulaires)
- Graphiques interactifs
- Visualisation réseau neuronal
- Métriques par projet
- Distribution par priorité et statut

#### 🔐 Sécurité
- Requêtes préparées PDO
- Protection contre injections SQL
- Headers de sécurité HTTP
- Validation des données

## Types de modifications

- 🎉 **Sortie** : Nouvelle version majeure
- ✨ **Ajout** : Nouvelles fonctionnalités
- 🐛 **Correction** : Bugs corrigés
- 📚 **Documentation** : Changements dans la documentation
- 🔧 **Technique** : Modifications techniques internes
- 🎨 **Design** : Changements visuels
- ⚡ **Performance** : Améliorations de performance
- 🔐 **Sécurité** : Correctifs de sécurité

---

## Roadmap (à venir)

### [2.1.0] - Prévu
- [ ] Système d'authentification (login/logout)
- [ ] Gestion multi-utilisateurs
- [ ] Notifications push
- [ ] Export PDF des statistiques
- [ ] API REST complète avec JWT
- [ ] Mode sombre/clair switchable
- [ ] Sous-tâches (tâches imbriquées)
- [ ] Tags personnalisés
- [ ] Pièces jointes aux tâches

### [2.2.0] - Prévu
- [ ] Application mobile (PWA)
- [ ] Collaboration temps réel
- [ ] Commentaires sur les tâches
- [ ] Historique des modifications
- [ ] Webhooks
- [ ] Intégrations (Slack, Discord, Email)
- [ ] Calendrier vue mensuelle
- [ ] Timeline (Gantt chart)

### [3.0.0] - Vision long terme
- [ ] Intelligence artificielle pour suggestions
- [ ] Analyse prédictive des délais
- [ ] Automatisations avancées
- [ ] Tableaux de bord personnalisables
- [ ] Plugins/extensions
- [ ] API GraphQL
- [ ] Mode offline complet

---

**Versionnage** : Nous utilisons [SemVer](https://semver.org/) (Semantic Versioning)
- MAJEUR.MINEUR.CORRECTIF
- MAJEUR : Changements incompatibles de l'API
- MINEUR : Ajout de fonctionnalités rétrocompatibles
- CORRECTIF : Corrections de bugs rétrocompatibles

**Pour contribuer** : Voir CONTRIBUTING.md (à venir)
