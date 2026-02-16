<?php require_once 'includes/header.php'; ?>

<!-- HUD Header -->
<div class="nexus-hud" style="margin-bottom:32px">
    <div class="hud-title-section">
        <div class="hud-label">NEXUS // VUE KANBAN</div>
        <h1 class="hud-title">KANBAN <span>FLOW</span></h1>
    </div>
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

<!-- KANBAN BOARD -->
<div class="kanban-board">

    <!-- À faire -->
    <div class="kanban-col col-todo">
        <div class="kanban-col-header">
            <div class="col-title">
                <i class="bi bi-circle"></i>
                À FAIRE
            </div>
            <div class="col-count" id="count-todo">0</div>
        </div>
        <div class="kanban-col-body" id="col-todo">
            <div class="nexus-loader" style="width:24px;height:24px;margin:20px auto;"></div>
        </div>
    </div>

    <!-- En cours -->
    <div class="kanban-col col-ongoing">
        <div class="kanban-col-header">
            <div class="col-title">
                <i class="bi bi-arrow-repeat"></i>
                EN COURS
            </div>
            <div class="col-count" id="count-ongoing">0</div>
        </div>
        <div class="kanban-col-body" id="col-ongoing">
            <div class="nexus-loader" style="width:24px;height:24px;margin:20px auto;"></div>
        </div>
    </div>

    <!-- Terminé -->
    <div class="kanban-col col-done">
        <div class="kanban-col-header">
            <div class="col-title">
                <i class="bi bi-check-circle"></i>
                TERMINÉ
            </div>
            <div class="col-count" id="count-done">0</div>
        </div>
        <div class="kanban-col-body" id="col-done">
            <div class="nexus-loader" style="width:24px;height:24px;margin:20px auto;"></div>
        </div>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
