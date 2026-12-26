<?php
$isDashboard = ($path === '/administrator/dashboard');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $isDashboard ? 'Administrator Dashboard' : 'Administrator Login'; ?> - TechnoShine</title>
    <style>
        :root { font-family: Inter, Segoe UI, Arial, sans-serif; color: #172033; background: #f4f7fb; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }
        .login-shell { min-height: 100vh; display: grid; place-items: center; padding: 24px;
            background: linear-gradient(135deg, #edf5ff 0%, #fff 60%, #eefaf7 100%); }
        .login-card { width: min(420px, 100%); background: #fff; border-radius: 18px;
            box-shadow: 0 18px 55px rgba(27, 59, 111, .12); padding: 38px; }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 28px; }
        .brand-mark { width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center;
            color: #fff; background: #1677ff; font-weight: 800; font-size: 20px; }
        h1 { margin: 0 0 8px; font-size: 28px; }
        .subtitle { margin: 0 0 24px; color: #69758a; }
        label { display: block; margin: 16px 0 7px; font-size: 14px; font-weight: 700; }
        input { width: 100%; height: 48px; border: 1px solid #dbe3ef; border-radius: 10px; padding: 0 14px;
            font: inherit; outline: none; }
        input:focus { border-color: #1677ff; box-shadow: 0 0 0 3px rgba(22,119,255,.12); }
        .remember { display: flex; align-items: center; gap: 8px; margin: 16px 0; color: #69758a; }
        .remember input { width: 16px; height: 16px; }
        button { border: 0; border-radius: 10px; font-weight: 800; cursor: pointer; }
        .primary { width: 100%; height: 48px; background: #1677ff; color: #fff; }
        .primary:disabled { opacity: .65; cursor: wait; }
        .notice { display: none; margin: 14px 0; border-radius: 10px; padding: 12px 14px;
            background: #fff1f0; color: #b42318; font-size: 14px; }
        .notice.show { display: block; }
        .dashboard { min-height: 100vh; display: grid; grid-template-columns: 230px 1fr; }
        .sidebar { background: #10213d; color: #fff; padding: 24px 18px; }
        .sidebar .brand { margin-bottom: 34px; }
        .nav-button { width: 100%; display: block; margin: 4px 0; padding: 12px 14px;
            text-align: left; color: #cbd7ea; background: transparent; }
        .nav-button.active { color: #fff; background: rgba(255,255,255,.12); }
        .logout { width: 100%; margin-top: 28px; padding: 11px; background: #e8eef8; color: #17304f; }
        .main { min-width: 0; }
        .topbar { height: 70px; background: #fff; border-bottom: 1px solid #edf0f5;
            display: flex; align-items: center; justify-content: space-between; padding: 0 30px; }
        .topbar strong { font-size: 16px; }
        .content { padding: 28px 30px; }
        .metrics { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; }
        .metric { background: #fff; border: 1px solid #edf0f5; border-radius: 14px; padding: 18px; }
        .metric span { display: block; color: #69758a; font-size: 13px; margin-bottom: 8px; }
        .metric strong { font-size: 28px; }
        .panel { margin-top: 18px; background: #fff; border: 1px solid #edf0f5; border-radius: 14px; overflow: hidden; }
        .panel-head { display: flex; justify-content: space-between; align-items: center; padding: 16px 18px;
            border-bottom: 1px solid #edf0f5; }
        .panel h2 { margin: 0; font-size: 17px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 18px; border-bottom: 1px solid #f0f3f7; font-size: 14px; }
        th { color: #69758a; background: #fafbfc; }
        .dashboard-notice { display: none; margin-bottom: 16px; padding: 12px 14px; border-radius: 10px;
            background: #fff4e5; color: #9a6700; }
        .dashboard-notice.show { display: block; }
        @media (max-width: 760px) {
            .dashboard { grid-template-columns: 1fr; }
            .sidebar { display: flex; align-items: center; gap: 8px; }
            .sidebar .brand { margin: 0 auto 0 0; }
            .sidebar nav { display: none; }
            .logout { width: auto; margin: 0; }
            .content { padding: 20px 16px; }
        }
    </style>
</head>
<body>
<?php if (!$isDashboard): ?>
<main class="login-shell">
    <section class="login-card">
        <div class="brand"><div class="brand-mark">TS</div><strong>TechnoShine</strong></div>
        <h1>Admin Portal</h1>
        <p class="subtitle">Sign in to access the dashboard.</p>
        <div id="loginNotice" class="notice" role="alert"></div>
        <form id="loginForm">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" autocomplete="username" required>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <label class="remember"><input id="remember" type="checkbox" checked> Keep me signed in</label>
            <button id="loginButton" class="primary" type="submit">Sign in</button>
        </form>
    </section>
</main>
<script>
const sessionKey = 'technoshine_administrator_session';
const existing = localStorage.getItem(sessionKey);
let existingSessionNotice = new URLSearchParams(location.search).get('access') === 'denied'
    ? 'Access denied. Only a superadmin account can access this portal.'
    : '';
if (existing) {
    try {
        const session = JSON.parse(existing);
        if (session.user?.role !== 'superadmin') {
            localStorage.removeItem(sessionKey);
            existingSessionNotice = 'Only a superadmin account can access this portal. Please sign in with your superadmin account.';
        } else if (session.token && (session.expires_at === null || Date.parse(session.expires_at) > Date.now())) {
            location.replace('/administrator/dashboard');
        }
    } catch (_) {
        localStorage.removeItem(sessionKey);
    }
}
const form = document.getElementById('loginForm');
const notice = document.getElementById('loginNotice');
const button = document.getElementById('loginButton');
if (existingSessionNotice) {
    notice.textContent = existingSessionNotice;
    notice.classList.add('show');
}
form.addEventListener('submit', async (event) => {
    event.preventDefault();
    notice.classList.remove('show');
    button.disabled = true;
    button.textContent = 'Signing in...';
    try {
        const response = await fetch('/api/login', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
            body: JSON.stringify({
                email: document.getElementById('email').value.trim(),
                password: document.getElementById('password').value,
                remember_me: document.getElementById('remember').checked,
                administrator_portal: true
            })
        });
        const payload = await response.json();
        if (!response.ok) throw new Error(payload.error || payload.description || 'Login failed.');
        const data = payload.data;
        if (data.user?.role !== 'superadmin') {
            throw new Error('Superadmin role is required to access the administrator portal.');
        }
        localStorage.setItem(sessionKey, JSON.stringify({
            token: data.token,
            expires_at: data.expires_at,
            user: data.user
        }));
        location.replace('/administrator/dashboard');
    } catch (error) {
        notice.textContent = error.message;
        notice.classList.add('show');
    } finally {
        button.disabled = false;
        button.textContent = 'Sign in';
    }
});
</script>
<?php else: ?>
<main class="dashboard">
    <aside class="sidebar">
        <div class="brand"><div class="brand-mark">TS</div><strong>TechnoShine</strong></div>
        <nav>
            <button class="nav-button active">Overview</button>
            <button class="nav-button" data-resource="services">Services</button>
            <button class="nav-button" data-resource="employees">Employees</button>
            <button class="nav-button" data-resource="gallery-images">Gallery</button>
            <button class="nav-button" data-resource="service-images">Service Images</button>
            <button class="nav-button" data-resource="social-reels">Social Reels</button>
            <button class="nav-button" data-resource="audit-logs" data-admin-only="true">Audit Logs</button>
        </nav>
        <button id="logoutButton" class="logout" type="button">Sign out</button>
    </aside>
    <section class="main">
        <header class="topbar">
            <strong id="pageTitle">Dashboard Overview</strong>
            <span id="accountLabel">Loading account...</span>
        </header>
        <div class="content">
            <div id="dashboardNotice" class="dashboard-notice" role="alert"></div>
            <div id="metrics" class="metrics"></div>
            <section class="panel">
                <div class="panel-head"><h2 id="tableTitle">Recent activity</h2></div>
                <div id="tableWrap" style="overflow-x:auto"></div>
            </section>
        </div>
    </section>
</main>
<script>
const sessionKey = 'technoshine_administrator_session';
function readSession() {
    try {
        const session = JSON.parse(localStorage.getItem(sessionKey));
        if (!session?.token || !session?.user) return null;
        if (session.user.role !== 'superadmin') return null;
        if (session.expires_at !== null && Date.parse(session.expires_at) <= Date.now()) {
            localStorage.removeItem(sessionKey);
            return null;
        }
        return session;
    } catch (_) {
        localStorage.removeItem(sessionKey);
        return null;
    }
}
const session = readSession();
const notice = document.getElementById('dashboardNotice');
if (!session) {
    localStorage.removeItem(sessionKey);
    location.replace('/administrator/login?access=denied');
}
async function api(path) {
    const response = await fetch('/api/' + path, {
        headers: {
            'Accept': 'application/json',
            'Authorization': 'Bearer ' + session.token
        }
    });
    let payload = {};
    try { payload = await response.json(); } catch (_) {}
    if (response.status === 401) {
        localStorage.removeItem(sessionKey);
        location.replace('/administrator/login');
        throw new Error('Your session expired. Please sign in again.');
    }
    if (!response.ok) throw new Error(payload.error || payload.description || 'Request failed.');
    return payload.data;
}
function escapeHtml(value) {
    const element = document.createElement('span');
    element.textContent = value == null ? '' : String(value);
    return element.innerHTML;
}
function showError(message) {
    notice.textContent = message;
    notice.classList.add('show');
}
function renderMetrics(counts) {
    const isAdmin = session.user.role === 'superadmin';
    const metrics = [
        ['Services', counts.services],
        ['Employees', counts.employees],
        ['Gallery', counts.gallery_images],
        ['Service Images', counts.service_images],
        ['Social Reels', counts.social_reels]
    ];
    if (isAdmin) metrics.push(['Users', counts.users], ['Audit Logs', counts.audit_logs], ['Visitor Events', counts.visitor_events]);
    document.getElementById('metrics').innerHTML = metrics.map(([label, value]) =>
        `<article class="metric"><span>${escapeHtml(label)}</span><strong>${escapeHtml(value ?? 0)}</strong></article>`
    ).join('');
}
function renderTable(records, columns) {
    const wrap = document.getElementById('tableWrap');
    if (!records.length) {
        wrap.innerHTML = '<p style="padding:18px;color:#69758a">No records found.</p>';
        return;
    }
    const head = columns.map(([label]) => `<th>${escapeHtml(label)}</th>`).join('');
    const body = records.slice(0, 20).map(record =>
        `<tr>${columns.map(([, key]) => `<td>${escapeHtml(record[key])}</td>`).join('')}</tr>`
    ).join('');
    wrap.innerHTML = `<table><thead><tr>${head}</tr></thead><tbody>${body}</tbody></table>`;
}
async function loadOverview() {
    try {
        const data = await api('dashboard');
        renderMetrics(data.counts);
        document.getElementById('accountLabel').textContent =
            `${data.user.email} (${data.user.role})`;
        document.getElementById('tableTitle').textContent = 'Recent activity';
        renderTable(data.recent_activity || [], [
            ['Action', 'action'], ['Resource', 'resource'], ['Record', 'resource_id'],
            ['User', 'email'], ['Date', 'created_at']
        ]);
    } catch (error) {
        showError(error.message);
    }
}
async function loadResource(resource) {
    const labels = {
        'services': 'Services',
        'employees': 'Employees',
        'gallery-images': 'Gallery Images',
        'service-images': 'Service Images',
        'social-reels': 'Social Reels',
        'audit-logs': 'Audit Logs'
    };
    document.getElementById('tableTitle').textContent = labels[resource];
    document.getElementById('pageTitle').textContent = labels[resource];
    try {
        const records = await api(resource);
        const commonColumns = {
            'services': [['Slug','slug'],['Title','title'],['Summary','summary']],
            'employees': [['Employee ID','employee_id'],['Name','name'],['Position','position'],['Status','status']],
            'gallery-images': [['ID','id'],['Title','title'],['Location','location'],['Published','is_published']],
            'service-images': [['ID','id'],['Service','service_slug'],['Alt Text','alt_text'],['Caption','caption']],
            'social-reels': [['ID','id'],['Title','title'],['Published','is_published']],
            'audit-logs': [['Action','action'],['Resource','resource'],['Record','resource_id'],['Date','created_at']]
        };
        renderTable(records, commonColumns[resource]);
    } catch (error) {
        showError(error.message);
    }
}
document.querySelectorAll('.nav-button').forEach((button) => {
    button.addEventListener('click', async () => {
        document.querySelectorAll('.nav-button').forEach((item) => item.classList.remove('active'));
        button.classList.add('active');
        notice.classList.remove('show');
        if (!button.dataset.resource) {
            document.getElementById('pageTitle').textContent = 'Dashboard Overview';
            await loadOverview();
        } else {
            await loadResource(button.dataset.resource);
        }
    });
});
document.querySelectorAll('[data-admin-only="true"]').forEach((button) => {
    if (session?.user?.role !== 'superadmin') button.remove();
});
document.getElementById('logoutButton').addEventListener('click', async () => {
    try {
        await fetch('/api/logout', {
            method: 'POST',
            headers: {'Authorization': 'Bearer ' + session.token}
        });
    } finally {
        localStorage.removeItem(sessionKey);
        location.replace('/administrator/login');
    }
});
loadOverview();
</script>
<?php endif; ?>
</body>
</html>
