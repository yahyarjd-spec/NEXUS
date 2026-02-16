/* NEXUS TASK CONTROL — MAIN JS  */

'use strict';

// ── State 
const state = {
    tasks: [],
    projects: [],
    filters: { status: 'all', priority: 'all', search: '' },
    editingId: null
};

// ── Init 
document.addEventListener('DOMContentLoaded', () => {
    initParticles();
    initCursor();
    initClock();
    initModal();
    initVoice();
    loadProjects();
    loadTasks();
    initFilters();
    animateOrbs();
});

/* PARTICLE BACKGROUND */
function initParticles() {
    const canvas = document.getElementById('particle-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let W, H, particles = [], mouse = { x: -9999, y: -9999 };

    const resize = () => {
        W = canvas.width  = window.innerWidth;
        H = canvas.height = window.innerHeight;
    };

    resize();
    window.addEventListener('resize', resize);
    document.addEventListener('mousemove', e => { mouse.x = e.clientX; mouse.y = e.clientY; });

    // Create particles
    for (let i = 0; i < 90; i++) {
        particles.push({
            x: Math.random() * W,
            y: Math.random() * H,
            vx: (Math.random() - 0.5) * 0.4,
            vy: (Math.random() - 0.5) * 0.4,
            r: Math.random() * 1.5 + 0.5,
            alpha: Math.random() * 0.5 + 0.1,
            hue: Math.random() > 0.7 ? 'pink' : 'cyan'
        });
    }

    function drawLine(a, b, dist, maxDist) {
        const alpha = (1 - dist / maxDist) * 0.25;
        ctx.beginPath();
        ctx.moveTo(a.x, a.y);
        ctx.lineTo(b.x, b.y);
        ctx.strokeStyle = a.hue === 'cyan'
            ? `rgba(0,245,255,${alpha})`
            : `rgba(255,0,110,${alpha * 0.6})`;
        ctx.lineWidth = 0.5;
        ctx.stroke();
    }

    function frame() {
        ctx.clearRect(0, 0, W, H);

        particles.forEach(p => {
            // Move
            p.x += p.vx;
            p.y += p.vy;
            if (p.x < 0) p.x = W;
            if (p.x > W) p.x = 0;
            if (p.y < 0) p.y = H;
            if (p.y > H) p.y = 0;

            // Mouse attraction
            const dx = mouse.x - p.x;
            const dy = mouse.y - p.y;
            const d  = Math.sqrt(dx * dx + dy * dy);
            if (d < 150) {
                p.vx += dx / d * 0.03;
                p.vy += dy / d * 0.03;
            }

            // Speed limit
            const spd = Math.sqrt(p.vx * p.vx + p.vy * p.vy);
            if (spd > 1.5) { p.vx = (p.vx / spd) * 1.5; p.vy = (p.vy / spd) * 1.5; }

            // Draw dot
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = p.hue === 'cyan'
                ? `rgba(0,245,255,${p.alpha})`
                : `rgba(255,0,110,${p.alpha})`;
            ctx.fill();
        });

        // Connect nearby
        const MAX = 120;
        for (let i = 0; i < particles.length; i++) {
            for (let j = i + 1; j < particles.length; j++) {
                const dx = particles[i].x - particles[j].x;
                const dy = particles[i].y - particles[j].y;
                const d  = Math.sqrt(dx * dx + dy * dy);
                if (d < MAX) drawLine(particles[i], particles[j], d, MAX);
            }
        }

        requestAnimationFrame(frame);
    }

    frame();
}

/*   CUSTOM CURSOR  */
function initCursor() {
    const ring = document.getElementById('cursorRing');
    const dot  = document.getElementById('cursorDot');
    if (!ring || !dot) return;

    let rx = 0, ry = 0, mx = 0, my = 0;

    document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; });

    function animCursor() {
        rx += (mx - rx) * 0.12;
        ry += (my - ry) *.12;
        ring.style.left = rx + 'px';
        ring.style.top  = ry + 'px';
        dot.style.left  = mx + 'px';
        dot.style.top   = my + 'px';
        requestAnimationFrame(animCursor);
    }

    animCursor();

    document.addEventListener('mousedown', () => {
        ring.style.transform = 'translate(-50%,-50%) scale(0.75)';
    });
    document.addEventListener('mouseup', () => {
        ring.style.transform = 'translate(-50%,-50%) scale(1)';
    });
}

/*  CLOCK  */
function initClock() {
    function tick() {
        const now = new Date();
        const time = now.toLocaleTimeString('fr-FR', { hour12: false });
        const navClock = document.getElementById('navClock');
        const footClock = document.getElementById('footerClock');
        if (navClock)  navClock.textContent  = time;
        if (footClock) footClock.textContent = time;
    }
    tick();
    setInterval(tick, 1000);
}

/*  MODAL  */
function initModal() {
    const overlay = document.getElementById('taskModalOverlay');
    const openBtn  = document.getElementById('openTaskModal');
    const closeBtn = document.getElementById('closeTaskModal');
    const cancelBtn = document.getElementById('cancelTask');
    const submitBtn = document.getElementById('submitTask');

    if (!overlay) return;

    openBtn && openBtn.addEventListener('click', openModal);
    closeBtn  && closeBtn.addEventListener('click', closeModal);
    cancelBtn && cancelBtn.addEventListener('click', closeModal);

    overlay.addEventListener('click', e => {
        if (e.target === overlay) closeModal();
    });

    submitBtn && submitBtn.addEventListener('click', submitTask);

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeModal();
    });
}

function openModal(editData = null) {
    const overlay = document.getElementById('taskModalOverlay');
    if (!overlay) return;

    if (editData) {
        state.editingId = editData.id;
        document.getElementById('taskTitle').value       = editData.titre || '';
        document.getElementById('taskDescription').value = editData.description || '';
        document.getElementById('taskDate').value        = editData.date_echeance || '';
        document.getElementById('taskProject').value    = editData.projet_id || '';
        const radioVal = editData.priorite || 'normale';
        const radio = document.querySelector(`input[name="priority"][value="${radioVal}"]`);
        if (radio) radio.checked = true;
        document.querySelector('.modal-title-nexus').textContent = 'MODIFIER LA MISSION';
        document.querySelector('#submitTask .btn-text').textContent = 'SAUVEGARDER';
    } else {
        state.editingId = null;
        document.getElementById('taskTitle').value       = '';
        document.getElementById('taskDescription').value = '';
        document.getElementById('taskDate').value        = '';
        const radio = document.querySelector('input[name="priority"][value="normale"]');
        if (radio) radio.checked = true;
        document.querySelector('.modal-title-nexus').textContent = 'CRÉER UNE MISSION';
        document.querySelector('#submitTask .btn-text').textContent = 'LANCER LA MISSION';
    }

    overlay.classList.add('open');
    setTimeout(() => {
        const titleInput = document.getElementById('taskTitle');
        if (titleInput) titleInput.focus();
    }, 300);
}

function closeModal() {
    const overlay = document.getElementById('taskModalOverlay');
    if (overlay) overlay.classList.remove('open');
    state.editingId = null;
}

async function submitTask() {
    const title = document.getElementById('taskTitle')?.value.trim();
    if (!title) {
        showToast('Le titre est requis', 'error');
        document.getElementById('taskTitle').focus();
        return;
    }

    const data = {
        titre: title,
        description: document.getElementById('taskDescription')?.value.trim(),
        projet_id: document.getElementById('taskProject')?.value || null,
        date_echeance: document.getElementById('taskDate')?.value || null,
        priorite: document.querySelector('input[name="priority"]:checked')?.value || 'normale'
    };

    const submitBtn = document.getElementById('submitTask');
    if (submitBtn) { submitBtn.disabled = true; submitBtn.style.opacity = '0.6'; }

    try {
        let url, method;
        if (state.editingId) {
            url    = 'api/update_task.php';
            method = 'PUT';
            data.id = state.editingId;
        } else {
            url    = 'api/add_task.php';
            method = 'POST';
        }

        const res = await fetch(url, {
            method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        const json = await res.json();

        if (json.success) {
            showToast(state.editingId ? '✓ Mission mise à jour' : '✓ Mission créée', 'success');
            closeModal();
            loadTasks();
        } else {
            showToast(json.error || 'Erreur lors de la sauvegarde', 'error');
        }
    } catch (err) {
        showToast('Erreur réseau', 'error');
    }

    if (submitBtn) { submitBtn.disabled = false; submitBtn.style.opacity = '1'; }
}

/*  VOICE INPUT  */
function initVoice() {
    const voiceBtn  = document.getElementById('voiceBtn');
    const voiceStop = document.getElementById('voiceStop');
    const indicator = document.getElementById('voiceIndicator');

    if (!voiceBtn) return;

    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SpeechRecognition) {
        voiceBtn.style.display = 'none';
        return;
    }

    const recognition = new SpeechRecognition();
    recognition.lang = 'fr-FR';
    recognition.continuous = false;
    recognition.interimResults = false;

    voiceBtn.addEventListener('click', () => {
        recognition.start();
        voiceBtn.classList.add('active');
        indicator?.classList.add('active');
    });

    voiceStop && voiceStop.addEventListener('click', () => {
        recognition.stop();
    });

    recognition.onresult = e => {
        const transcript = e.results[0][0].transcript;
        const titleInput = document.getElementById('taskTitle');
        if (titleInput) titleInput.value = transcript;
    };

    recognition.onend = () => {
        voiceBtn.classList.remove('active');
        indicator?.classList.remove('active');
    };
}

/*  PROJECT  */
async function loadProjects() {
    try {
        const res  = await fetch('api/get_projects.php');
        const data = await res.json();
        state.projects = data;

        const sel = document.getElementById('taskProject');
        if (sel) {
            sel.innerHTML = '<option value="">— Sélectionner —</option>' +
                data.map(p => `<option value="${p.id}">${p.nom}</option>`).join('');
        }
    } catch {}
}

function getProjectColor(id) {
    const proj = state.projects.find(p => p.id == id);
    return proj ? proj.couleur : '#00f5ff';
}

function getProjectName(id) {
    const proj = state.projects.find(p => p.id == id);
    return proj ? proj.nom : 'Aucun projet';
}

/*  TASKS — LOAD & RENDER  */
async function loadTasks() {
    const container = document.getElementById('taskContainer');
    const kanbanCols = document.querySelectorAll('.kanban-col-body');

    if (container) {
        container.innerHTML = '<div class="nexus-loader"></div>';
    }

    try {
        const res  = await fetch('api/get_tasks.php');
        state.tasks = await res.json();
        renderTasks();
        updateOrbStats();
    } catch (err) {
        showToast('Erreur de chargement', 'error');
    }
}

function renderTasks() {
    const container = document.getElementById('taskContainer');

    // Main grid view
    if (container) {
        const filtered = filterTasks();

        if (filtered.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <div class="empty-hex">
                        <svg viewBox="0 0 100 100">
                            <polygon points="50,5 90,27.5 90,72.5 50,95 10,72.5 10,27.5" fill="none" stroke="#00f5ff" stroke-width="2"/>
                            <text x="50%" y="58%" text-anchor="middle" dominant-baseline="middle" fill="#00f5ff" font-family="Orbitron" font-size="32" font-weight="900">0</text>
                        </svg>
                    </div>
                    <h3 class="empty-title">AUCUNE MISSION</h3>
                    <p class="empty-sub">Créez votre première mission pour commencer</p>
                </div>`;
            return;
        }

        container.innerHTML = filtered.map(t => buildTaskCard(t)).join('');
        initDragGrid();
        init3DTilt();
    }

    // Kanban columns
    const cols = {
        'a_faire': document.getElementById('col-todo'),
        'en_cours': document.getElementById('col-ongoing'),
        'termine':  document.getElementById('col-done')
    };

    if (cols['a_faire']) {
        Object.entries(cols).forEach(([status, col]) => {
            if (!col) return;
            const tasks = state.tasks.filter(t => t.statut === status);
            const countEl = col.closest('.kanban-col')?.querySelector('.col-count');
            if (countEl) countEl.textContent = tasks.length;

            col.innerHTML = tasks.length === 0
                ? `<div style="padding:20px;text-align:center;font-family:var(--font-mono);font-size:11px;color:var(--text-3)">— VIDE —</div>`
                : tasks.map(t => buildKanbanCard(t)).join('');
        });

        initDragKanban();
    }
}

function filterTasks() {
    return state.tasks.filter(t => {
        if (state.filters.status   !== 'all' && t.statut   !== state.filters.status)   return false;
        if (state.filters.priority !== 'all' && t.priorite !== state.filters.priority) return false;
        if (state.filters.search) {
            const q = state.filters.search.toLowerCase();
            if (!t.titre.toLowerCase().includes(q) &&
                !(t.description || '').toLowerCase().includes(q)) return false;
        }
        return true;
    });
}

function buildTaskCard(task) {
    const today    = new Date().toISOString().split('T')[0];
    const overdue  = task.date_echeance && task.statut !== 'termine' && task.date_echeance < today;
    const color    = getProjectColor(task.projet_id);
    const projName = getProjectName(task.projet_id);

    const priorityClass = `priority-${task.priorite}`;

    const dateStr = task.date_echeance
        ? `<span class="tc-date ${overdue ? 'overdue' : ''}">
               <i class="bi bi-calendar${overdue ? '-x' : ''}"></i>
               ${overdue ? 'EN RETARD · ' : ''}${task.date_echeance}
           </span>`
        : '';

    const statusBadge = {
        'a_faire':  `<span class="tc-status-badge badge-a_faire"><i class="bi bi-circle"></i> À FAIRE</span>`,
        'en_cours': `<span class="tc-status-badge badge-en_cours"><i class="bi bi-arrow-repeat"></i> EN COURS</span>`,
        'termine':  `<span class="tc-status-badge badge-termine"><i class="bi bi-check-circle"></i> TERMINÉ</span>`
    }[task.statut] || '';

    return `
    <div class="task-card ${overdue ? 'overdue' : ''} ${priorityClass}"
         id="task-${task.id}"
         style="--project-color: ${color}"
         data-id="${task.id}">
        <div class="tc-header">
            <div class="tc-priority-ring ${priorityClass}">
                <svg viewBox="0 0 36 36">
                    <circle class="ring-track" cx="18" cy="18" r="14"/>
                    <circle class="ring-fill"  cx="18" cy="18" r="14"/>
                    <circle class="ring-center" cx="18" cy="18" r="10"/>
                </svg>
            </div>
            <div class="tc-title-wrap">
                <div class="tc-title">${escHtml(task.titre)}</div>
                ${task.projet_id ? `<div class="tc-project">${escHtml(projName)}</div>` : ''}
            </div>
        </div>
        ${task.description ? `<div class="tc-body"><div class="tc-description">${escHtml(task.description)}</div></div>` : ''}
        <div class="tc-footer">
            ${statusBadge}
            <div style="display:flex;align-items:center;gap:8px;margin-left:auto;">
                ${dateStr}
                <div class="tc-actions">
                    <button class="tc-btn edit" onclick="editTask(${task.id})" title="Modifier">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="tc-btn" onclick="cycleStatus(${task.id}, '${task.statut}')" title="Changer statut">
                        <i class="bi bi-arrow-repeat"></i>
                    </button>
                    <button class="tc-btn" onclick="deleteTask(${task.id})" title="Supprimer">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>`;
}

function buildKanbanCard(task) {
    const color = getProjectColor(task.projet_id);
    return `
    <div class="kanban-card" id="ktask-${task.id}" style="--project-color:${color}" data-id="${task.id}">
        <div class="kanban-card-title">${escHtml(task.titre)}</div>
        <div class="kanban-card-meta">
            <span class="kanban-priority kp-${task.priorite}">${task.priorite.toUpperCase()}</span>
            <div class="kanban-card-actions">
                <button class="tc-btn edit" onclick="editTask(${task.id})" style="width:24px;height:24px;font-size:11px">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="tc-btn" onclick="deleteTask(${task.id})" style="width:24px;height:24px;font-size:11px">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </div>`;
}

/*  3D TILT EFFECT  */
function init3DTilt() {
    document.querySelectorAll('.task-card').forEach(card => {
        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width  - 0.5;
            const y = (e.clientY - rect.top)  / rect.height - 0.5;
            card.style.transform = `
                translateY(-4px)
                scale(1.01)
                rotateY(${x * 6}deg)
                rotateX(${-y * 6}deg)`;
            card.style.setProperty('--mouse-x', (e.clientX - rect.left) + 'px');
            card.style.setProperty('--mouse-y', (e.clientY - rect.top)  + 'px');
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });
}

/*  DRAG & DROP  */
function initDragGrid() {
    const container = document.getElementById('taskContainer');
    if (!container || typeof Sortable === 'undefined') return;

    new Sortable(container, {
        animation: 150,
        ghostClass: 'sortable-ghost',
        onEnd() {
            const order = [];
            container.querySelectorAll('.task-card').forEach((el, idx) => {
                const id = el.dataset.id;
                if (id) order.push({ id: parseInt(id), ordre: idx });
            });
            fetch('api/update_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(order)
            }).catch(() => {});
        }
    });
}

function initDragKanban() {
    if (typeof Sortable === 'undefined') return;

    const statusMap = {
        'col-todo':    'a_faire',
        'col-ongoing': 'en_cours',
        'col-done':    'termine'
    };

    Object.entries(statusMap).forEach(([colId, status]) => {
        const col = document.getElementById(colId);
        if (!col) return;

        new Sortable(col, {
            group: 'kanban',
            animation: 150,
            onAdd(evt) {
                const taskId = evt.item.dataset.id;
                if (!taskId) return;
                updateStatus(taskId, status);
            }
        });
    });
}

/*  ACTIONS  */
async function deleteTask(id) {
    if (!confirm('Supprimer cette mission ?')) return;

    try {
        const res  = await fetch('api/delete_task.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });
        const json = await res.json();
        if (json.success) {
            // Animate out
            const el = document.getElementById(`task-${id}`) ||
                       document.getElementById(`ktask-${id}`);
            if (el) {
                el.style.transition = 'transform 0.3s, opacity 0.3s';
                el.style.transform  = 'scale(0.8)';
                el.style.opacity    = '0';
                setTimeout(() => loadTasks(), 300);
            } else {
                loadTasks();
            }
            showToast('✓ Mission supprimée', 'success');
        } else {
            showToast(json.error || 'Erreur de suppression', 'error');
        }
    } catch {
        showToast('Erreur réseau', 'error');
    }
}

function editTask(id) {
    const task = state.tasks.find(t => t.id == id);
    if (task) openModal(task);
}

const STATUS_CYCLE = { 'a_faire': 'en_cours', 'en_cours': 'termine', 'termine': 'a_faire' };

async function cycleStatus(id, current) {
    const next = STATUS_CYCLE[current] || 'a_faire';
    await updateStatus(id, next);
}

async function updateStatus(id, status) {
    try {
        const res  = await fetch('api/update_statuts.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, statut: status })
        });
        const json = await res.json();
        if (json.success) {
            const task = state.tasks.find(t => t.id == id);
            if (task) task.statut = status;
            renderTasks();
            updateOrbStats();
            const labels = { 'a_faire': 'À FAIRE', 'en_cours': 'EN COURS', 'termine': 'TERMINÉ' };
            showToast(`✓ Statut → ${labels[status] || status}`, 'success');
        }
    } catch {
        showToast('Erreur réseau', 'error');
    }
}

/*  FILTERS  */
function initFilters() {
    document.querySelectorAll('[data-filter]').forEach(btn => {
        btn.addEventListener('click', () => {
            const type = btn.dataset.filter;
            const val  = btn.dataset.value;

            if (type === 'status') {
                state.filters.status = val;
                document.querySelectorAll('[data-filter="status"]').forEach(b => b.classList.remove('active'));
            } else if (type === 'priority') {
                state.filters.priority = val;
                document.querySelectorAll('[data-filter="priority"]').forEach(b => b.classList.remove('active'));
            }

            btn.classList.add('active');
            renderTasks();
        });
    });

    const search = document.getElementById('filterSearch');
    if (search) {
        search.addEventListener('input', e => {
            state.filters.search = e.target.value.trim();
            renderTasks();
        });
    }
}

/*  ORB STATS  */
function updateOrbStats() {
    const total    = state.tasks.length;
    const done     = state.tasks.filter(t => t.statut === 'termine').length;
    const ongoing  = state.tasks.filter(t => t.statut === 'en_cours').length;
    const today    = new Date().toISOString().split('T')[0];
    const overdue  = state.tasks.filter(t =>
        t.date_echeance && t.statut !== 'termine' && t.date_echeance < today
    ).length;

    setOrb('orbTotal',   total,   total,   220);
    setOrb('orbDone',    done,    total,   220);
    setOrb('orbOngoing', ongoing, total,   220);
    setOrb('orbOverdue', overdue, Math.max(overdue, 1), 220);
}

function setOrb(id, value, max, dash) {
    const el = document.getElementById(id);
    if (!el) return;
    el.querySelector('.orb-value').textContent = value;
    const ring = el.querySelector('.ring-fill');
    if (ring) {
        const pct = max > 0 ? value / max : 0;
        ring.style.strokeDashoffset = dash * (1 - pct);
    }
}

function animateOrbs() {
    document.querySelectorAll('.ring-fill').forEach(r => {
        r.style.strokeDashoffset = '220';
    });
    setTimeout(updateOrbStats, 200);
}

/*  TOAST */
function showToast(msg, type = 'success') {
    const toast = document.getElementById('nexusToast');
    if (!toast) return;

    toast.classList.remove('show', 'error');
    void toast.offsetWidth; // force reflow

    document.getElementById('toastIcon').textContent = type === 'success' ? '✓' : '✕';
    document.getElementById('toastMsg').textContent  = msg;

    if (type === 'error') toast.classList.add('error');
    toast.classList.add('show');

    setTimeout(() => toast.classList.remove('show'), 3800);
}

/*  HELPER  */
function escHtml(str) {
    if (!str) return '';
    return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

// Expose globally for inline onclick handlers
window.deleteTask = deleteTask;
window.editTask   = editTask;
window.cycleStatus = cycleStatus;
window.loadTasks   = loadTasks;
window.openModal   = openModal;
