<?php require_once 'includes/header.php'; ?>

<!-- HUD Header -->
<div class="nexus-hud">
    <div class="hud-title-section">
        <div class="hud-label">NEXUS // TABLEAU DE BORD</div>
        <h1 class="hud-title">MISSION <span>CONTROL</span></h1>
    </div>

    <!-- Stat Orbs -->
    <div class="hud-stats">
        <div class="stat-orb orb-cyan" id="orbTotal">
            <svg viewBox="0 0 90 90">
                <circle class="ring-bg"   cx="45" cy="45" r="35"/>
                <circle class="ring-fill" cx="45" cy="45" r="35" stroke-dasharray="220" stroke-dashoffset="220"/>
            </svg>
            <span class="orb-value">0</span>
            <span class="orb-label">TOTAL</span>
        </div>
        <div class="stat-orb orb-pink" id="orbOngoing">
            <svg viewBox="0 0 90 90">
                <circle class="ring-bg"   cx="45" cy="45" r="35"/>
                <circle class="ring-fill" cx="45" cy="45" r="35" stroke-dasharray="220" stroke-dashoffset="220"/>
            </svg>
            <span class="orb-value">0</span>
            <span class="orb-label">ACTIVES</span>
        </div>
        <div class="stat-orb orb-green" id="orbDone">
            <svg viewBox="0 0 90 90">
                <circle class="ring-bg"   cx="45" cy="45" r="35"/>
                <circle class="ring-fill" cx="45" cy="45" r="35" stroke-dasharray="220" stroke-dashoffset="220"/>
            </svg>
            <span class="orb-value">0</span>
            <span class="orb-label">DONE</span>
        </div>
        <div class="stat-orb orb-gold" id="orbOverdue">
            <svg viewBox="0 0 90 90">
                <circle class="ring-bg"   cx="45" cy="45" r="35"/>
                <circle class="ring-fill" cx="45" cy="45" r="35" stroke-dasharray="220" stroke-dashoffset="220"/>
            </svg>
            <span class="orb-value">0</span>
            <span class="orb-label">RETARD</span>
        </div>
    </div>
</div>

<!-- FILTER BAR -->
<div class="filter-bar">
    <span class="filter-label">FILTRES</span>
    
    <div class="filter-chips">
        <!-- Status -->
        <button class="filter-chip active" data-filter="status" data-value="all">
            <i class="bi bi-grid"></i> TOUS
        </button>
        <button class="filter-chip" data-filter="status" data-value="a_faire">
            <i class="bi bi-circle"></i> À FAIRE
        </button>
        <button class="filter-chip" data-filter="status" data-value="en_cours">
            <i class="bi bi-arrow-repeat"></i> EN COURS
        </button>
        <button class="filter-chip" data-filter="status" data-value="termine">
            <i class="bi bi-check-circle"></i> TERMINÉ
        </button>
        
        <div style="width:1px;height:20px;background:var(--border);margin:0 4px;"></div>
        
        <!-- Priority -->
        <button class="filter-chip active" data-filter="priority" data-value="all">
            ⬡ TOUT
        </button>
        <button class="filter-chip priority-haute" data-filter="priority" data-value="haute">
            ▲ HAUTE
        </button>
        <button class="filter-chip priority-normale" data-filter="priority" data-value="normale">
            ● NORMALE
        </button>
        <button class="filter-chip priority-basse" data-filter="priority" data-value="basse">
            ▼ BASSE
        </button>
    </div>

    <div class="filter-search">
        <input type="text" id="filterSearch" placeholder="Rechercher une mission...">
        <i class="bi bi-search"></i>
    </div>
</div>

<!-- TASK GRID -->
<div class="task-grid" id="taskContainer">
    <div class="nexus-loader"></div>
</div>

<?php require_once 'includes/footer.php'; ?>
