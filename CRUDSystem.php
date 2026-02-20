<?php
// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $action = $_POST['action'] ?? '';

    // Session-based storage simulation
    session_start();
    if (!isset($_SESSION['students'])) {
        $_SESSION['students'] = [];
        $_SESSION['next_id'] = 1;
    }

    if ($action === 'add') {
        $id = $_SESSION['next_id']++;
        $name = htmlspecialchars(trim($_POST['name'] ?? 'New Student'));
        $_SESSION['students'][$id] = ['id' => $id, 'name' => $name];
        echo json_encode(['success' => true, 'id' => $id, 'name' => $name]);
        exit;
    }

    if ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $name = htmlspecialchars(trim($_POST['name'] ?? ''));
        if (isset($_SESSION['students'][$id]) && $name) {
            $_SESSION['students'][$id]['name'] = $name;
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if (isset($_SESSION['students'][$id])) {
            unset($_SESSION['students'][$id]);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
        exit;
    }

    if ($action === 'fetch') {
        echo json_encode(['students' => array_values($_SESSION['students'])]);
        exit;
    }

    echo json_encode(['success' => false, 'error' => 'Unknown action']);
    exit;
}

session_start();
if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
    $_SESSION['next_id'] = 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records — CRUD Module</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:        #0d0f14;
            --surface:   #13161e;
            --card:      #181c26;
            --border:    #242836;
            --accent:    #4f8ef7;
            --accent2:   #7c5cfc;
            --danger:    #f75a5a;
            --success:   #3dd68c;
            --text:      #e8eaf0;
            --muted:     #6b7080;
            --glow:      rgba(79,142,247,0.18);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 40px 24px;
            background-image:
                radial-gradient(ellipse 60% 40% at 80% 10%, rgba(79,142,247,0.08) 0%, transparent 60%),
                radial-gradient(ellipse 40% 30% at 10% 80%, rgba(124,92,252,0.07) 0%, transparent 60%);
        }

        /* ── WRAPPER ── */
        .wrapper {
            max-width: 860px;
            margin: 0 auto;
        }

        /* ── HEADER ── */
        header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 36px;
            gap: 16px;
            flex-wrap: wrap;
        }

        .header-left h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(1.5rem, 4vw, 2.2rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.1;
            background: linear-gradient(135deg, #e8eaf0 30%, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-left p {
            color: var(--muted);
            font-size: 0.88rem;
            margin-top: 6px;
            font-weight: 300;
        }

        /* ── ADD BUTTON ── */
        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #fff;
            font-family: 'Syne', sans-serif;
            font-size: 0.88rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 4px 24px rgba(79,142,247,0.35), 0 1px 3px rgba(0,0,0,0.4);
            transition: transform 0.18s, box-shadow 0.18s;
            white-space: nowrap;
            flex-shrink: 0;
            align-self: flex-start;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(79,142,247,0.45), 0 2px 6px rgba(0,0,0,0.4);
        }

        .btn-add:active { transform: translateY(0); }

        .btn-add svg { width: 16px; height: 16px; stroke: white; flex-shrink: 0; }

        /* ── STATS BAR ── */
        .stats-bar {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .stat-pill {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: 6px 16px;
            font-size: 0.8rem;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .stat-pill span {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--accent);
        }

        /* ── TABLE CARD ── */
        .table-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(0,0,0,0.4);
        }

        .table-card table {
            width: 100%;
            border-collapse: collapse;
        }

        /* ── TABLE HEAD ── */
        thead tr {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        thead th {
            padding: 16px 24px;
            text-align: left;
            font-family: 'Syne', sans-serif;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--muted);
        }

        thead th:last-child { text-align: center; }

        /* ── TABLE BODY ── */
        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
            animation: rowIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }

        @keyframes rowIn {
            from { opacity: 0; transform: translateY(-10px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: rgba(255,255,255,0.025); }

        tbody td {
            padding: 16px 24px;
            font-size: 0.92rem;
            vertical-align: middle;
        }

        /* ── STUDENT ID ── */
        .student-id-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(79,142,247,0.15), rgba(124,92,252,0.15));
            border: 1px solid rgba(79,142,247,0.25);
            color: var(--accent);
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 0.05em;
            width: 44px;
            height: 28px;
            border-radius: 6px;
        }

        /* ── NAME CELL ── */
        .name-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 0.78rem;
            color: #fff;
            flex-shrink: 0;
        }

        .name-text { font-weight: 500; }

        /* ── ACTIONS ── */
        .actions-cell { text-align: center; }

        .action-group {
            display: inline-flex;
            gap: 8px;
            align-items: center;
        }

        .btn-edit, .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 14px;
            border: none;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s, opacity 0.15s;
        }

        .btn-edit {
            background: rgba(79,142,247,0.12);
            color: var(--accent);
            border: 1px solid rgba(79,142,247,0.25);
        }

        .btn-edit:hover {
            background: rgba(79,142,247,0.22);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79,142,247,0.2);
        }

        .btn-delete {
            background: rgba(247,90,90,0.1);
            color: var(--danger);
            border: 1px solid rgba(247,90,90,0.2);
        }

        .btn-delete:hover {
            background: rgba(247,90,90,0.2);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(247,90,90,0.2);
        }

        .btn-edit svg, .btn-delete svg {
            width: 13px;
            height: 13px;
        }

        /* ── EMPTY STATE ── */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 24px;
            gap: 12px;
            color: var(--muted);
            text-align: center;
        }

        .empty-icon {
            width: 56px;
            height: 56px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 4px;
        }

        .empty-icon svg { opacity: 0.4; }
        .empty-state h3 { font-family: 'Syne', sans-serif; font-size: 1rem; color: var(--text); font-weight: 700; }
        .empty-state p { font-size: 0.85rem; max-width: 240px; line-height: 1.5; }

        /* ── MODAL ── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.65);
            backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
            padding: 24px;
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        .modal {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 32px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 24px 80px rgba(0,0,0,0.6);
            transform: translateY(16px) scale(0.97);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modal-overlay.active .modal {
            transform: translateY(0) scale(1);
        }

        .modal h2 {
            font-family: 'Syne', sans-serif;
            font-size: 1.2rem;
            font-weight: 800;
            margin-bottom: 24px;
            background: linear-gradient(135deg, #e8eaf0, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--muted);
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
        }

        .form-group input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,142,247,0.15);
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 28px;
        }

        .btn-cancel {
            padding: 10px 20px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--muted);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.88rem;
            cursor: pointer;
            transition: border-color 0.15s, color 0.15s;
        }

        .btn-cancel:hover { border-color: var(--muted); color: var(--text); }

        .btn-save {
            padding: 10px 24px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border: none;
            border-radius: 10px;
            color: #fff;
            font-family: 'Syne', sans-serif;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(79,142,247,0.35);
            transition: transform 0.15s, box-shadow 0.15s;
        }

        .btn-save:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(79,142,247,0.4);
        }

        /* ── TOAST ── */
        .toast {
            position: fixed;
            bottom: 28px;
            right: 28px;
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
            z-index: 1000;
            transform: translateY(12px);
            opacity: 0;
            transition: transform 0.3s, opacity 0.3s;
            pointer-events: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast.success { background: rgba(61,214,140,0.15); border: 1px solid rgba(61,214,140,0.3); color: var(--success); }
        .toast.error   { background: rgba(247,90,90,0.15);  border: 1px solid rgba(247,90,90,0.3);  color: var(--danger); }

        /* ── DELETE CONFIRM ── */
        .confirm-modal .modal { max-width: 360px; }
        .confirm-modal .modal p { color: var(--muted); font-size: 0.9rem; margin-bottom: 24px; line-height: 1.5; }
        .btn-confirm-delete {
            padding: 10px 24px;
            background: var(--danger);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-family: 'Syne', sans-serif;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(247,90,90,0.3);
            transition: transform 0.15s;
        }
        .btn-confirm-delete:hover { transform: translateY(-1px); }

        /* ── ROW DELETE ANIMATION ── */
        tr.removing {
            animation: rowOut 0.35s forwards;
        }

        @keyframes rowOut {
            to { opacity: 0; transform: translateX(20px); max-height: 0; }
        }
    </style>
</head>
<body>

<div class="wrapper">

    <!-- HEADER -->
    <header>
        <div class="header-left">
            <h1>Student Records</h1>
            <p>Manage student information with ease</p>
        </div>
        <button class="btn-add" onclick="openAddModal()">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            ADD NEW RECORD
        </button>
    </header>

    <!-- STATS BAR -->
    <div class="stats-bar">
        <div class="stat-pill">Total Students: <span id="total-count">0</span></div>
    </div>

    <!-- TABLE CARD -->
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="student-tbody">
                <!-- Rows injected by JS -->
            </tbody>
        </table>
        <div id="empty-state" class="empty-state">
            <div class="empty-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 9h6M9 12h6M9 15h4"/>
                </svg>
            </div>
            <h3>No records yet</h3>
            <p>Click "Add New Record" to create your first student entry.</p>
        </div>
    </div>

</div>

<!-- ADD / EDIT MODAL -->
<div class="modal-overlay" id="record-modal">
    <div class="modal">
        <h2 id="modal-title">Add New Student</h2>
        <input type="hidden" id="edit-id">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" id="student-name" placeholder="e.g. Alex Johnson" autocomplete="off">
        </div>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal('record-modal')">Cancel</button>
            <button class="btn-save" onclick="saveRecord()">Save Record</button>
        </div>
    </div>
</div>

<!-- DELETE CONFIRM MODAL -->
<div class="modal-overlay confirm-modal" id="delete-modal">
    <div class="modal">
        <h2>Delete Student?</h2>
        <p>This will permanently remove <strong id="delete-name"></strong> from the records. This action cannot be undone.</p>
        <input type="hidden" id="delete-id">
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal('delete-modal')">Cancel</button>
            <button class="btn-confirm-delete" onclick="confirmDelete()">Delete</button>
        </div>
    </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast"></div>

<script>
    const AVATARS = [
        '#4f8ef7','#7c5cfc','#f75a7a','#3dd68c','#f7a85a','#5af7e0','#e85af7','#f7d65a'
    ];

    let students = [];

    function getInitials(name) {
        return name.split(' ').map(w => w[0]).join('').slice(0,2).toUpperCase();
    }

    function getColor(id) {
        return AVATARS[(id - 1) % AVATARS.length];
    }

    function renderTable() {
        const tbody = document.getElementById('student-tbody');
        const empty = document.getElementById('empty-state');
        const count = document.getElementById('total-count');
        count.textContent = students.length;

        if (students.length === 0) {
            tbody.innerHTML = '';
            empty.style.display = 'flex';
            return;
        }
        empty.style.display = 'none';
        tbody.innerHTML = students.map(s => `
            <tr id="row-${s.id}">
                <td><span class="student-id-badge">#${String(s.id).padStart(3,'0')}</span></td>
                <td>
                    <div class="name-cell">
                        <div class="avatar" style="background: linear-gradient(135deg, ${getColor(s.id)}, ${getColor(s.id + 3)})">${getInitials(s.name)}</div>
                        <span class="name-text">${s.name}</span>
                    </div>
                </td>
                <td class="actions-cell">
                    <div class="action-group">
                        <button class="btn-edit" onclick="openEditModal(${s.id}, '${s.name.replace(/'/g,"\\'")}')">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                            Edit
                        </button>
                        <button class="btn-delete" onclick="openDeleteModal(${s.id}, '${s.name.replace(/'/g,"\\'")}')">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                <path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/>
                            </svg>
                            Delete
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    function openAddModal() {
        document.getElementById('modal-title').textContent = 'Add New Student';
        document.getElementById('student-name').value = '';
        document.getElementById('edit-id').value = '';
        openModal('record-modal');
        setTimeout(() => document.getElementById('student-name').focus(), 100);
    }

    function openEditModal(id, name) {
        document.getElementById('modal-title').textContent = 'Edit Student';
        document.getElementById('student-name').value = name;
        document.getElementById('edit-id').value = id;
        openModal('record-modal');
        setTimeout(() => document.getElementById('student-name').focus(), 100);
    }

    function openDeleteModal(id, name) {
        document.getElementById('delete-id').value = id;
        document.getElementById('delete-name').textContent = name;
        openModal('delete-modal');
    }

    function openModal(id) {
        document.getElementById(id).classList.add('active');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('active');
    }

    async function saveRecord() {
        const name = document.getElementById('student-name').value.trim();
        const id = document.getElementById('edit-id').value;
        if (!name) { showToast('Please enter a student name.', 'error'); return; }

        const fd = new FormData();
        if (id) {
            fd.append('action', 'edit');
            fd.append('id', id);
            fd.append('name', name);
        } else {
            fd.append('action', 'add');
            fd.append('name', name);
        }

        const res = await fetch('', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
            if (id) {
                const s = students.find(s => s.id == id);
                if (s) s.name = name;
                showToast('Record updated successfully!', 'success');
            } else {
                students.push({ id: data.id, name: data.name });
                showToast('New student added!', 'success');
            }
            renderTable();
            closeModal('record-modal');
        }
    }

    async function confirmDelete() {
        const id = document.getElementById('delete-id').value;
        const fd = new FormData();
        fd.append('action', 'delete');
        fd.append('id', id);

        const row = document.getElementById('row-' + id);
        if (row) row.classList.add('removing');

        const res = await fetch('', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
            students = students.filter(s => s.id != id);
            setTimeout(() => { renderTable(); }, 350);
            showToast('Student deleted.', 'success');
            closeModal('delete-modal');
        }
    }

    function showToast(msg, type) {
        const t = document.getElementById('toast');
        t.textContent = msg;
        t.className = 'toast ' + type + ' show';
        clearTimeout(t._timer);
        t._timer = setTimeout(() => t.classList.remove('show'), 2800);
    }

    // Close modal on overlay click
    document.querySelectorAll('.modal-overlay').forEach(el => {
        el.addEventListener('click', e => { if (e.target === el) el.classList.remove('active'); });
    });

    // Enter key in modal
    document.getElementById('student-name').addEventListener('keydown', e => {
        if (e.key === 'Enter') saveRecord();
    });

    // Initial render
    renderTable();
</script>
</body>
</html>