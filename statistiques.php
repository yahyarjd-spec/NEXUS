<?php require_once 'includes/header.php'; ?>

<div class="nexus-hud">
    <div class="hud-title-section">
        <div class="hud-label">NEXUS // ANALYSE</div>
        <h1 class="hud-title">NEXUS <span>MAP</span></h1>
    </div>
</div>

<!-- Loading indicator -->
<div id="loadingIndicator" style="text-align: center; padding: 60px 20px; color: #00f5ff;">
    <div style="font-size: 48px; margin-bottom: 20px;">⚡</div>
    <h3 style="margin-bottom: 10px;">Chargement de NEXUS MAP...</h3>
    <p style="color: rgba(255,255,255,0.5); font-size: 14px;">Initialisation des systèmes...</p>
</div>

<!-- Metric row -->
<div class="metric-grid" id="metricRow" style="display: none;">
    <div class="metric-item metric-cyan">
        <div class="metric-value" id="statTotal">—</div>
        <div class="metric-label">MISSIONS TOTALES</div>
    </div>
    <div class="metric-item metric-green">
        <div class="metric-value" id="statDone">—</div>
        <div class="metric-label">TERMINÉES</div>
        <div class="metric-sub text-green" id="statDonePct"></div>
    </div>
    <div class="metric-item metric-pink">
        <div class="metric-value" id="statOverdue">—</div>
        <div class="metric-label">EN RETARD</div>
    </div>
    <div class="metric-item metric-gold">
        <div class="metric-value" id="statHigh">—</div>
        <div class="metric-label">PRIORITÉ HAUTE</div>
    </div>
</div>

<div class="stats-grid" id="statsGrid" style="display: none;">

    <!-- Neural Network -->
    <div class="stat-panel stats-full">
        <div class="stat-panel-header">
            <div class="stat-panel-title">
                <i class="bi bi-diagram-3"></i>
                RÉSEAU NEURONAL — CONNEXIONS DE TÂCHES
            </div>
            <div style="font-family:var(--font-mono);font-size:10px;color:var(--text-3)">
                Chaque nœud = une mission · Les arêtes = liens de projet
            </div>
        </div>
        <div class="stat-panel-body" style="padding:0">
            <div class="neural-canvas">
                <canvas id="neuralCanvas"></canvas>
            </div>
        </div>
    </div>

    <!-- Status doughnut -->
    <div class="stat-panel">
        <div class="stat-panel-header">
            <div class="stat-panel-title">
                <i class="bi bi-pie-chart"></i>
                RÉPARTITION PAR STATUT
            </div>
        </div>
        <div class="stat-panel-body" style="display:flex;align-items:center;justify-content:center;">
            <div style="position:relative;width:220px;height:220px;">
                <canvas id="chartStatus"></canvas>
                <div id="chartCenterLabel" style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;pointer-events:none">
                    <div style="font-family:var(--font-display);font-size:32px;font-weight:900;color:var(--cyan);" id="chartCenterVal">0</div>
                    <div style="font-family:var(--font-mono);font-size:9px;letter-spacing:2px;color:var(--text-3)">TOTAL</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Priority bar -->
    <div class="stat-panel">
        <div class="stat-panel-header">
            <div class="stat-panel-title">
                <i class="bi bi-bar-chart"></i>
                DISTRIBUTION PAR PRIORITÉ
            </div>
        </div>
        <div class="stat-panel-body">
            <canvas id="chartPriority" height="220"></canvas>
        </div>
    </div>

    <!-- Weekly activity -->
    <div class="stat-panel stats-full">
        <div class="stat-panel-header">
            <div class="stat-panel-title">
                <i class="bi bi-activity"></i>
                ACTIVITÉ — CRÉATIONS PAR PROJET
            </div>
        </div>
        <div class="stat-panel-body">
            <canvas id="chartProjects" height="100"></canvas>
        </div>
    </div>

</div>

<script>
(function() {
    'use strict';
    
    console.log('🔷 NEXUS MAP - Initialisation...');
    
    // Attendre que tout soit chargé
    window.addEventListener('load', function() {
        console.log('📦 Window loaded');
        
        // Vérifier Chart.js
        if (typeof Chart === 'undefined') {
            console.error('❌ Chart.js non disponible');
            showError('Chart.js n\'est pas chargé. Vérifiez votre connexion internet.');
            return;
        }
        
        console.log('✅ Chart.js version:', Chart.version);
        
        // Configuration Chart.js
        Chart.defaults.color = 'rgba(255,255,255,0.4)';
        Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';
        Chart.defaults.font.family = "'JetBrains Mono', monospace";
        Chart.defaults.font.size = 11;
        
        // Lancer le chargement
        setTimeout(loadStats, 500); // Petit délai pour s'assurer que tout est prêt
    });
    
    let neuralAnim;
    
    // Fonction principale
    async function loadStats() {
        try {
            console.log('🔄 Chargement des données...');
            
            // Fetch des données
            const [tasksRes, projRes] = await Promise.all([
                fetch('api/get_tasks.php'),
                fetch('api/get_projects.php')
            ]);
            
            console.log('📡 Réponses API:', {
                tasks: tasksRes.status,
                projects: projRes.status
            });
            
            // Vérifier les réponses
            if (!tasksRes.ok) {
                throw new Error(`API tasks: HTTP ${tasksRes.status}`);
            }
            if (!projRes.ok) {
                throw new Error(`API projects: HTTP ${projRes.status}`);
            }
            
            const tasks = await tasksRes.json();
            const projects = await projRes.json();
            
            console.log('📊 Données reçues:', {
                tasks: Array.isArray(tasks) ? tasks.length : 'ERROR',
                projects: Array.isArray(projects) ? projects.length : 'ERROR'
            });
            
            // Vérifier les erreurs API
            if (tasks.error) {
                throw new Error('API Tasks: ' + tasks.message);
            }
            if (projects.error) {
                throw new Error('API Projects: ' + projects.message);
            }
            
            // Vérifier qu'on a des données
            if (!Array.isArray(tasks) || tasks.length === 0) {
                showEmpty('Aucune tâche trouvée. Créez votre première mission !');
                return;
            }
            if (!Array.isArray(projects) || projects.length === 0) {
                showEmpty('Aucun projet trouvé. Ajoutez des projets via phpMyAdmin.');
                return;
            }
            
            // Afficher les conteneurs
            hideLoading();
            
            // Calculer les métriques
            const total = tasks.length;
            const done = tasks.filter(t => t.statut === 'termine').length;
            const today = new Date().toISOString().split('T')[0];
            const overdue = tasks.filter(t => t.date_echeance && t.statut !== 'termine' && t.date_echeance < today).length;
            const high = tasks.filter(t => t.priorite === 'haute').length;
            
            // Afficher les métriques
            document.getElementById('statTotal').textContent = total;
            document.getElementById('statDone').textContent = done;
            document.getElementById('statOverdue').textContent = overdue;
            document.getElementById('statHigh').textContent = high;
            document.getElementById('statDonePct').textContent = total > 0 ? Math.round(done/total*100) + '%' : '0%';
            document.getElementById('chartCenterVal').textContent = total;
            
            // Créer les graphiques
            createCharts(tasks, projects);
            
            // Créer le réseau neuronal
            initNeuralNetwork(tasks, projects);
            
            console.log('✅ NEXUS MAP chargé avec succès !');
            
        } catch (error) {
            console.error('❌ Erreur:', error);
            showError(error.message);
        }
    }
    
    function createCharts(tasks, projects) {
        // Status donut
        const a_faire = tasks.filter(t => t.statut === 'a_faire').length;
        const en_cours = tasks.filter(t => t.statut === 'en_cours').length;
        const done = tasks.filter(t => t.statut === 'termine').length;
        
        new Chart(document.getElementById('chartStatus'), {
            type: 'doughnut',
            data: {
                labels: ['À FAIRE', 'EN COURS', 'TERMINÉ'],
                datasets: [{
                    data: [a_faire, en_cours, done],
                    backgroundColor: ['rgba(100,100,130,0.6)', 'rgba(0,245,255,0.6)', 'rgba(57,255,20,0.6)'],
                    borderColor: ['rgba(100,100,130,1)', 'rgba(0,245,255,1)', 'rgba(57,255,20,1)'],
                    borderWidth: 1,
                    hoverOffset: 6
                }]
            },
            options: {
                cutout: '70%',
                plugins: { legend: { position: 'bottom', labels: { padding: 16, boxWidth: 12 } } }
            }
        });
        
        // Priority bar
        const basse = tasks.filter(t => t.priorite === 'basse').length;
        const normale = tasks.filter(t => t.priorite === 'normale').length;
        const haute = tasks.filter(t => t.priorite === 'haute').length;
        
        new Chart(document.getElementById('chartPriority'), {
            type: 'bar',
            data: {
                labels: ['HAUTE', 'NORMALE', 'BASSE'],
                datasets: [{
                    label: 'Missions',
                    data: [haute, normale, basse],
                    backgroundColor: ['rgba(255,0,110,0.5)', 'rgba(255,214,10,0.5)', 'rgba(57,255,20,0.5)'],
                    borderColor: ['#ff006e', '#ffd60a', '#39ff14'],
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { color: 'rgba(255,255,255,0.04)' } },
                    y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { stepSize: 1 } }
                }
            }
        });
        
        // Projects bar
        const projData = projects.map(p => ({
            label: p.nom,
            count: tasks.filter(t => t.projet_id == p.id).length,
            color: p.couleur
        }));
        
        new Chart(document.getElementById('chartProjects'), {
            type: 'bar',
            data: {
                labels: projData.map(p => p.label),
                datasets: [{
                    label: 'Tâches',
                    data: projData.map(p => p.count),
                    backgroundColor: projData.map(p => p.color + '88'),
                    borderColor: projData.map(p => p.color),
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { color: 'rgba(255,255,255,0.04)' } },
                    y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { stepSize: 1 } }
                }
            }
        });
    }
    
    function initNeuralNetwork(tasks, projects) {
        const canvas = document.getElementById('neuralCanvas');
        const ctx = canvas.getContext('2d');
        const wrap = canvas.parentElement;
        
        function resize() {
            canvas.width = wrap.offsetWidth;
            canvas.height = wrap.offsetHeight;
        }
        resize();
        window.addEventListener('resize', resize);
        
        const nodes = [];
        const colorMap = {};
        projects.forEach(p => { colorMap[p.id] = p.couleur; });
        
        // Project nodes (large)
        projects.forEach((p, i) => {
            const angle = (i / projects.length) * Math.PI * 2;
            const r = Math.min(canvas.width, canvas.height) * 0.28;
            nodes.push({
                x: canvas.width/2 + Math.cos(angle) * r,
                y: canvas.height/2 + Math.sin(angle) * r,
                vx: 0, vy: 0,
                type: 'project',
                label: p.nom,
                color: p.couleur,
                id: p.id,
                radius: 18
            });
        });
        
        // Task nodes (small)
        tasks.slice(0, 60).forEach((t) => {
            const parent = nodes.find(n => n.type === 'project' && n.id == t.projet_id);
            const base = parent || { x: canvas.width/2, y: canvas.height/2 };
            nodes.push({
                x: base.x + (Math.random() - 0.5) * 100,
                y: base.y + (Math.random() - 0.5) * 100,
                vx: (Math.random() - 0.5) * 0.5,
                vy: (Math.random() - 0.5) * 0.5,
                type: 'task',
                label: t.titre.substring(0, 20),
                color: colorMap[t.projet_id] || '#00f5ff',
                projId: t.projet_id,
                statut: t.statut,
                priorite: t.priorite,
                radius: t.priorite === 'haute' ? 9 : t.priorite === 'normale' ? 7 : 5
            });
        });
        
        let mouse = { x: -9999, y: -9999 };
        canvas.addEventListener('mousemove', e => {
            const r = canvas.getBoundingClientRect();
            mouse.x = e.clientX - r.left;
            mouse.y = e.clientY - r.top;
        });
        
        function drawFrame() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            // Physics
            nodes.forEach(n => {
                if (n.type === 'project') return;
                
                // Attract to parent
                const parent = nodes.find(p => p.type === 'project' && p.id == n.projId);
                if (parent) {
                    const dx = parent.x - n.x;
                    const dy = parent.y - n.y;
                    const d = Math.sqrt(dx*dx + dy*dy) || 1;
                    const force = (d - 80) * 0.002;
                    n.vx += (dx / d) * force;
                    n.vy += (dy / d) * force;
                }
                
                // Mouse repel
                const mdx = n.x - mouse.x;
                const mdy = n.y - mouse.y;
                const md = Math.sqrt(mdx*mdx + mdy*mdy) || 1;
                if (md < 100) {
                    n.vx += (mdx / md) * (100 - md) * 0.03;
                    n.vy += (mdy / md) * (100 - md) * 0.03;
                }
                
                // Repel others
                nodes.forEach(other => {
                    if (other === n) return;
                    const dx = n.x - other.x;
                    const dy = n.y - other.y;
                    const d = Math.sqrt(dx*dx + dy*dy) || 1;
                    const minD = (n.radius + other.radius) * 2;
                    if (d < minD) {
                        n.vx += (dx/d) * (minD - d) * 0.02;
                        n.vy += (dy/d) * (minD - d) * 0.02;
                    }
                });
                
                // Boundaries
                const margin = n.radius + 10;
                if (n.x < margin) n.vx += 0.5;
                if (n.x > canvas.width - margin) n.vx -= 0.5;
                if (n.y < margin) n.vy += 0.5;
                if (n.y > canvas.height - margin) n.vy -= 0.5;
                
                n.vx *= 0.92;
                n.vy *= 0.92;
                n.x += n.vx;
                n.y += n.vy;
            });
            
            // Draw edges
            nodes.forEach(n => {
                if (n.type !== 'task') return;
                const parent = nodes.find(p => p.type === 'project' && p.id == n.projId);
                if (!parent) return;
                
                ctx.beginPath();
                ctx.moveTo(n.x, n.y);
                ctx.lineTo(parent.x, parent.y);
                ctx.strokeStyle = n.color + '30';
                ctx.lineWidth = 0.8;
                ctx.stroke();
            });
            
            // Draw nodes
            nodes.forEach(n => {
                // Glow
                const grd = ctx.createRadialGradient(n.x, n.y, 0, n.x, n.y, n.radius * 2.5);
                grd.addColorStop(0, n.color + '50');
                grd.addColorStop(1, 'transparent');
                ctx.beginPath();
                ctx.arc(n.x, n.y, n.radius * 2.5, 0, Math.PI * 2);
                ctx.fillStyle = grd;
                ctx.fill();
                
                // Circle
                ctx.beginPath();
                ctx.arc(n.x, n.y, n.radius, 0, Math.PI * 2);
                ctx.fillStyle = n.type === 'project'
                    ? n.color + 'aa'
                    : (n.statut === 'termine' ? '#39ff1480' : n.color + '66');
                ctx.fill();
                ctx.strokeStyle = n.color;
                ctx.lineWidth = n.type === 'project' ? 2 : 1;
                ctx.stroke();
                
                // Label
                if (n.type === 'project') {
                    ctx.fillStyle = '#ffffff99';
                    ctx.font = `bold 11px 'JetBrains Mono'`;
                    ctx.textAlign = 'center';
                    ctx.fillText(n.label.substring(0, 12), n.x, n.y + n.radius + 16);
                }
            });
            
            neuralAnim = requestAnimationFrame(drawFrame);
        }
        
        drawFrame();
    }
    
    function hideLoading() {
        document.getElementById('loadingIndicator').style.display = 'none';
        document.getElementById('metricRow').style.display = 'grid';
        document.getElementById('statsGrid').style.display = 'grid';
    }
    
    function showEmpty(message) {
        document.getElementById('loadingIndicator').innerHTML = `
            <div style="font-size: 48px; margin-bottom: 20px;">📊</div>
            <h3 style="color: #00f5ff; margin-bottom: 10px;">Aucune donnée</h3>
            <p style="color: rgba(255,255,255,0.5); margin-bottom: 30px;">${message}</p>
            <a href="index.php" style="display: inline-block; padding: 12px 24px; background: #00f5ff; color: #000; text-decoration: none; border-radius: 6px; font-weight: bold;">
                Retour à l'accueil
            </a>
        `;
    }
    
    function showError(message) {
        document.getElementById('loadingIndicator').innerHTML = `
            <div style="font-size: 48px; margin-bottom: 20px;">⚠️</div>
            <h3 style="color: #ff006e; margin-bottom: 10px;">Erreur de chargement</h3>
            <p style="color: rgba(255,255,255,0.5); margin-bottom: 10px;">${message}</p>
            <p style="color: rgba(255,255,255,0.3); font-size: 12px; margin-bottom: 30px;">Consultez la console (F12) pour plus de détails</p>
            <button onclick="location.reload()" style="padding: 12px 24px; background: #00f5ff; color: #000; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
                Réessayer
            </button>
        `;
    }
    
})();
</script>

<?php require_once 'includes/footer.php'; ?>
