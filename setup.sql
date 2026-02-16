
-- NEXUS TASK CONTROL — SQL Setup


CREATE DATABASE IF NOT EXISTS todo_list CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE todo_list;

CREATE TABLE IF NOT EXISTS projets (
    id      INT PRIMARY KEY AUTO_INCREMENT,
    nom     VARCHAR(200) NOT NULL,
    couleur VARCHAR(7) DEFAULT '#007bff'
);

CREATE TABLE IF NOT EXISTS taches (
    id            INT PRIMARY KEY AUTO_INCREMENT,
    projet_id     INT,
    titre         VARCHAR(300) NOT NULL,
    description   TEXT,
    priorite      ENUM('basse', 'normale', 'haute') DEFAULT 'normale',
    statut        ENUM('a_faire', 'en_cours', 'termine') DEFAULT 'a_faire',
    date_echeance DATE,
    ordre         INT DEFAULT 0,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS etiquettes (
    id      INT PRIMARY KEY AUTO_INCREMENT,
    nom     VARCHAR(50) NOT NULL,
    couleur VARCHAR(7) DEFAULT '#6c757d'
);

CREATE TABLE IF NOT EXISTS taches_etiquettes (
    tache_id     INT,
    etiquette_id INT,
    PRIMARY KEY (tache_id, etiquette_id),
    FOREIGN KEY (tache_id)     REFERENCES taches(id)    ON DELETE CASCADE,
    FOREIGN KEY (etiquette_id) REFERENCES etiquettes(id) ON DELETE CASCADE
);

-- ── Sample Data 
INSERT INTO projets (nom, couleur) VALUES
    ('Interface NEXUS', '#00f5ff'),
    ('Backend API',     '#ff006e'),
    ('Design System',   '#9b5de5'),
    ('Performance',     '#39ff14');

INSERT INTO taches (projet_id, titre, description, priorite, statut, date_echeance, ordre) VALUES
    (1, 'Refonte du tableau de bord', 'Redesign complet avec les nouvelles specs', 'haute',   'en_cours', DATE_ADD(CURDATE(), INTERVAL 3 DAY),  0),
    (1, 'Animations de transitions',  'Micro-interactions pour les cartes',        'normale', 'a_faire',  DATE_ADD(CURDATE(), INTERVAL 7 DAY),  1),
    (2, 'Endpoint authentification',  'JWT + refresh tokens',                      'haute',   'a_faire',  DATE_ADD(CURDATE(), INTERVAL 1 DAY),  2),
    (2, 'Optimisation des requêtes',  'Indexation et cache Redis',                 'normale', 'termine',  NULL,                                  3),
    (3, 'Palette de couleurs',        'Variables CSS + dark mode',                 'basse',   'termine',  NULL,                                  4),
    (4, 'Lazy loading des assets',    'Images et scripts différés',               'normale', 'en_cours', DATE_SUB(CURDATE(), INTERVAL 1 DAY),  5),
    (1, 'Mode Vue Kanban',            'Drag & drop entre colonnes',               'haute',   'a_faire',  DATE_ADD(CURDATE(), INTERVAL 5 DAY),  6),
    (3, 'Composant boutons',          'Variantes primaires et secondaires',        'basse',   'a_faire',  NULL,                                  7);
