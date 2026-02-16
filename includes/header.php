<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUS — Gestionnaire de Tâches</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700;900&family=JetBrains+Mono:wght@300;400;500&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/fixes.css">
    <link rel="stylesheet" href="css/stats-fixes.css">
    
    <!-- Favicon SVG inline -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⬡</text></svg>">
</head>
<body>

<!-- Animated background -->
<div class="nexus-bg">
    <canvas id="particle-canvas"></canvas>
    <div class="grid-overlay"></div>
    <div class="scanline"></div>
</div>

<!-- Custom cursor -->
<div class="cursor-ring" id="cursorRing"></div>
<div class="cursor-dot" id="cursorDot"></div>

<!-- NAVBAR -->
<nav class="nexus-nav" id="mainNav">
    <div class="nav-inner">
        <!-- Logo -->
        <a class="nexus-logo" href="index.php">
            <div class="logo-hex">
                <svg viewBox="0 0 60 60" width="40" height="40">
                    <polygon points="30,2 55,16 55,44 30,58 5,44 5,16" fill="none" stroke="#00f5ff" stroke-width="2"/>
                    <polygon points="30,10 47,20 47,40 30,50 13,40 13,20" fill="rgba(0,245,255,0.1)" stroke="#00f5ff" stroke-width="1" opacity="0.5"/>
                    <text x="50%" y="55%" dominant-baseline="middle" text-anchor="middle" fill="#00f5ff" font-family="Orbitron" font-size="14" font-weight="900">N</text>
                </svg>
            </div>
            <div class="logo-text">
                <span class="logo-main">NEXUS</span>
                <span class="logo-sub">TASK CONTROL</span>
            </div>
        </a>

        <!-- System status -->
        <div class="nav-status d-none d-lg-flex">
            <div class="status-item">
                <div class="status-dot pulse-cyan"></div>
                <span class="status-label">SYSTÈME</span>
                <span class="status-value" id="systemStatus">ONLINE</span>
            </div>
            <div class="status-sep"></div>
            <div class="status-item">
                <div class="status-dot pulse-pink"></div>
                <span class="status-label">SYNC</span>
                <span class="status-value" id="syncStatus">LIVE</span>
            </div>
            <div class="status-sep"></div>
            <div class="status-item">
                <span class="status-label">HEURE</span>
                <span class="status-value" id="navClock">--:--:--</span>
            </div>
        </div>

        <!-- Navigation links -->
        <div class="nav-links">
            <a href="index.php" class="nav-link-item <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                <i class="bi bi-grid-3x3-gap"></i>
                <span>TABLEAU</span>
            </a>
            <a href="kanban.php" class="nav-link-item <?= basename($_SERVER['PHP_SELF']) == 'kanban.php' ? 'active' : '' ?>">
                <i class="bi bi-kanban"></i>
                <span>KANBAN</span>
            </a>
            <a href="statistiques.php" class="nav-link-item <?= basename($_SERVER['PHP_SELF']) == 'statistiques.php' ? 'active' : '' ?>">
                <i class="bi bi-activity"></i>
                <span>NEXUS MAP</span>
            </a>
        </div>

        <!-- Add task button -->
        <button class="btn-nexus-add" id="openTaskModal">
            <i class="bi bi-plus-lg"></i>
            <span>NOUVELLE MISSION</span>
            <div class="btn-glow"></div>
        </button>
    </div>
</nav>

<!-- TASK MODAL -->
<div class="nexus-modal-overlay" id="taskModalOverlay">
    <div class="nexus-modal" id="taskModal">
        <div class="modal-hex-corner tl"></div>
        <div class="modal-hex-corner tr"></div>
        <div class="modal-hex-corner bl"></div>
        <div class="modal-hex-corner br"></div>
        
        <div class="modal-header-nexus">
            <div class="modal-title-wrap">
                <div class="modal-icon-hex">
                    <i class="bi bi-plus-circle"></i>
                </div>
                <div>
                    <h3 class="modal-title-nexus">CRÉER UNE MISSION</h3>
                    <p class="modal-subtitle">Initialisation d'une nouvelle tâche système</p>
                </div>
            </div>
            <button class="modal-close" id="closeTaskModal">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="modal-body-nexus">
            <!-- Voice input indicator -->
            <div class="voice-indicator" id="voiceIndicator">
                <div class="voice-waves">
                    <span></span><span></span><span></span><span></span><span></span>
                </div>
                <span>Écoute vocale active...</span>
                <button class="voice-stop" id="voiceStop"><i class="bi bi-stop-fill"></i></button>
            </div>

            <div class="form-row-nexus">
                <div class="form-group-nexus">
                    <label class="label-nexus">
                        <i class="bi bi-terminal"></i> TITRE DE LA MISSION
                    </label>
                    <div class="input-wrapper">
                        <input type="text" id="taskTitle" class="input-nexus" placeholder="Entrez le titre..." autocomplete="off">
                        <button class="voice-btn" id="voiceBtn" title="Saisie vocale">
                            <i class="bi bi-mic"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="form-row-nexus">
                <div class="form-group-nexus">
                    <label class="label-nexus">
                        <i class="bi bi-card-text"></i> DESCRIPTION
                    </label>
                    <textarea id="taskDescription" class="input-nexus textarea-nexus" placeholder="Description détaillée de la mission..." rows="3"></textarea>
                </div>
            </div>

            <div class="form-row-nexus two-col">
                <div class="form-group-nexus">
                    <label class="label-nexus">
                        <i class="bi bi-folder2"></i> PROJET
                    </label>
                    <select id="taskProject" class="input-nexus select-nexus">
                        <option value="">— Sélectionner —</option>
                    </select>
                </div>
                <div class="form-group-nexus">
                    <label class="label-nexus">
                        <i class="bi bi-calendar-event"></i> ÉCHÉANCE
                    </label>
                    <input type="date" id="taskDate" class="input-nexus">
                </div>
            </div>

            <div class="form-row-nexus">
                <div class="form-group-nexus">
                    <label class="label-nexus">
                        <i class="bi bi-lightning-charge"></i> NIVEAU DE PRIORITÉ
                    </label>
                    <div class="priority-selector">
                        <label class="priority-opt low">
                            <input type="radio" name="priority" value="basse">
                            <div class="priority-card">
                                <div class="priority-ring"></div>
                                <span class="priority-icon">▼</span>
                                <span>BASSE</span>
                            </div>
                        </label>
                        <label class="priority-opt normal">
                            <input type="radio" name="priority" value="normale" checked>
                            <div class="priority-card">
                                <div class="priority-ring"></div>
                                <span class="priority-icon">●</span>
                                <span>NORMALE</span>
                            </div>
                        </label>
                        <label class="priority-opt high">
                            <input type="radio" name="priority" value="haute">
                            <div class="priority-card">
                                <div class="priority-ring"></div>
                                <span class="priority-icon">▲</span>
                                <span>HAUTE</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer-nexus">
            <button class="btn-nexus-secondary" id="cancelTask">ANNULER</button>
            <button class="btn-nexus-primary" id="submitTask">
                <span class="btn-text">LANCER LA MISSION</span>
                <div class="btn-scanner"></div>
                <i class="bi bi-send-fill"></i>
            </button>
        </div>
    </div>
</div>

<!-- Toast notification -->
<div class="nexus-toast" id="nexusToast">
    <div class="toast-icon" id="toastIcon"></div>
    <div class="toast-msg" id="toastMsg"></div>
    <div class="toast-bar" id="toastBar"></div>
</div>

<main class="nexus-main">
