<?php
$isDashboard = $isAdministratorDashboardRoute;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/icon.png">
    <title><?php echo $isDashboard ? 'Administrator Dashboard' : 'Administrator Login'; ?> - TechnoShine</title>
    <script>
    (function () {
        var saved = null;
        try { saved = localStorage.getItem('technoshine_theme'); } catch (_) {}
        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.dataset.theme = saved || (prefersDark ? 'dark' : 'light');
    })();
    </script>
    <style>
        :root { font-family: Inter, Segoe UI, Arial, sans-serif; color: #172033; background: #f4f7fb;
            --accent-ring: rgba(22,119,255,.16);
            --toast-bg: #ffffff; --toast-border: rgba(180,35,24,.25); --toast-text: #b42318;
            --toast-accent: #e5484d; --toast-shadow: 0 16px 40px rgba(27,59,111,.22);
            --success-bg: #ecfdf3; --success-border: rgba(18,161,80,.3); --success-text: #0f7a3d;
            --success-accent: #16a34a; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 28px; }
        .brand-mark { width: 44px; height: 44px; object-fit: contain; }
        h1 { margin: 0 0 8px; font-size: 28px; }
        .subtitle { margin: 0 0 24px; color: #69758a; }
        label { display: block; margin: 16px 0 7px; font-size: 14px; font-weight: 700; }
        input { width: 100%; height: 48px; border: 1px solid #dbe3ef; border-radius: 10px; padding: 0 14px;
            font: inherit; outline: none; }
        input:focus { border-color: #1677ff; box-shadow: 0 0 0 3px rgba(22,119,255,.12); }
        button { border: 0; border-radius: 10px; font-weight: 800; cursor: pointer; }
        .primary { width: 100%; height: 48px; background: #1677ff; color: #fff; }
        .primary:disabled { opacity: .65; cursor: wait; }
        .notice { display: none; margin: 14px 0; border-radius: 10px; padding: 12px 14px;
            background: #fff1f0; color: #b42318; font-size: 14px; }
        .notice.show { display: block; }
        .login-shell {
            --bg-a: #e4efff; --bg-b: #ffffff; --bg-c: #e2f7f0;
            --orb-1: rgba(22,119,255,.22); --orb-2: rgba(20,184,166,.18);
            --card-bg: rgba(255,255,255,.88); --card-border: rgba(27,59,111,.34);
            --card-shadow: 0 24px 60px rgba(27,59,111,.22), 0 8px 20px rgba(27,59,111,.12), 0 1px 3px rgba(27,59,111,.10);
            --text: #172033; --muted: #6b7890;
            --field-bg: #f7faff; --field-border: #dbe3ef; --field-icon: #8a97ad;
            --accent: #1677ff; --accent-2: #0b5fe0; --accent-ring: rgba(22,119,255,.16);
            --notice-bg: #fff1f0; --notice-text: #b42318; --notice-border: #ffd6d2;
            --toast-bg: #ffffff; --toast-border: rgba(180,35,24,.25); --toast-text: #b42318;
            --toast-accent: #e5484d; --toast-shadow: 0 16px 40px rgba(27,59,111,.22);
            --toggle-bg: rgba(255,255,255,.8); --toggle-border: #dbe3ef; --toggle-icon: #3d4a61;
            min-height: 100vh; display: grid; place-items: center; padding: 24px; color: var(--text);
            background:
                radial-gradient(620px 420px at 12% 12%, var(--orb-1), transparent 62%),
                radial-gradient(540px 400px at 88% 88%, var(--orb-2), transparent 62%),
                linear-gradient(135deg, var(--bg-a) 0%, var(--bg-b) 55%, var(--bg-c) 100%);
            transition: background .3s ease, color .3s ease;
        }
        html[data-theme="dark"] .login-shell {
            color-scheme: dark;
            --bg-a: #0a1222; --bg-b: #0d1628; --bg-c: #08141a;
            --orb-1: rgba(56,139,253,.20); --orb-2: rgba(45,212,191,.13);
            --card-bg: rgba(17,26,46,.82); --card-border: rgba(255,255,255,.14);
            --card-shadow: 0 28px 80px rgba(0,0,0,.55);
            --text: #e8eef9; --muted: #92a0b8;
            --field-bg: rgba(9,15,29,.72); --field-border: #24314a; --field-icon: #7c8aa3;
            --accent: #4d9fff; --accent-2: #2f7df0; --accent-ring: rgba(77,159,255,.22);
            --notice-bg: rgba(248,81,73,.12); --notice-text: #ff9b93; --notice-border: rgba(248,81,73,.3);
            --toast-bg: #1a2338; --toast-border: rgba(248,81,73,.35); --toast-text: #ffb4ae;
            --toast-accent: #ff6b61; --toast-shadow: 0 18px 44px rgba(0,0,0,.5);
            --success-bg: #12281f; --success-border: rgba(52,211,153,.35); --success-text: #8ff0bb;
            --success-accent: #34d399;
            --toggle-bg: rgba(17,26,46,.82); --toggle-border: rgba(255,255,255,.12); --toggle-icon: #dbe6f7;
        }
        .theme-toggle { width: 44px; height: 44px; border-radius: 12px;
            display: grid; place-items: center; background: var(--toggle-bg); border: 1px solid var(--toggle-border);
            color: var(--toggle-icon); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            transition: transform .15s ease, background .3s ease, border-color .3s ease, color .3s ease; }
        .login-shell .theme-toggle { position: fixed; top: 22px; right: 22px; }
        .theme-toggle:hover { transform: translateY(-1px) scale(1.05); color: var(--accent); }
        .theme-toggle svg { width: 20px; height: 20px; }
        html[data-theme="dark"] .theme-toggle .icon-moon,
        html:not([data-theme="dark"]) .theme-toggle .icon-sun { display: none; }
        .login-card { position: relative; width: min(420px, 100%); background: var(--card-bg);
            border: 1px solid var(--card-border); border-radius: 22px; box-shadow: var(--card-shadow);
            padding: 38px 36px 34px; backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);
            transition: background .3s ease, border-color .3s ease, box-shadow .3s ease; }
        .login-card .brand { margin-bottom: 24px; }
        .brand-text { display: flex; flex-direction: column; line-height: 1.25; }
        .brand-text strong { font-size: 17px; }
        .brand-text span { font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase;
            color: var(--muted); }
        .login-card h1 { font-size: 26px; letter-spacing: -.02em; }
        .login-card .subtitle { margin-bottom: 22px; color: var(--muted); font-size: 14.5px; }
        .login-card label { color: var(--text); margin: 15px 0 7px; font-size: 13.5px; }
        .field { position: relative; }
        .field > svg { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 18px;
            height: 18px; color: var(--field-icon); pointer-events: none; }
        .field input { background: var(--field-bg); border-color: var(--field-border); color: var(--text);
            padding-left: 42px; transition: border-color .2s, box-shadow .2s, background .3s, color .3s; }
        .field input::placeholder { color: var(--field-icon); }
        .field input:focus { border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-ring); }
        .field.has-toggle input { padding-right: 46px; }
        .password-toggle { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); width: 34px;
            height: 34px; display: grid; place-items: center; background: transparent; border-radius: 8px;
            color: var(--field-icon); transition: color .2s, background .2s; }
        .password-toggle:hover { color: var(--accent); background: var(--accent-ring); }
        .password-toggle svg { width: 18px; height: 18px; }
        .password-toggle .icon-eye-off,
        .password-toggle.visible .icon-eye { display: none; }
        .password-toggle.visible .icon-eye-off { display: block; }
        .login-card label.remember { display: flex; align-items: center; gap: 8px; margin: 16px 0;
            color: var(--muted); font-weight: 500; font-size: 13.5px; cursor: pointer; user-select: none; }
        .remember input { width: 16px; height: 16px; accent-color: var(--accent); cursor: pointer; }
        .login-card .primary { height: 50px; font-size: 15px; letter-spacing: .01em;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            box-shadow: 0 10px 24px rgba(22,119,255,.30);
            transition: transform .15s ease, box-shadow .2s ease, filter .2s ease; }
        .login-card .primary:hover:not(:disabled) { filter: brightness(1.06); transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(22,119,255,.36); }
        .login-card .primary:active:not(:disabled) { transform: translateY(0); }
        .login-card .notice { background: var(--notice-bg); color: var(--notice-text);
            border: 1px solid var(--notice-border); }
        .toast { position: fixed; top: 22px; left: 50%; z-index: 100; display: flex; align-items: center;
            gap: 10px; width: fit-content; min-width: 260px; max-width: min(460px, calc(100vw - 32px));
            padding: 13px 14px; border-radius: 14px; background: var(--toast-bg); color: var(--toast-text);
            border: 1px solid var(--toast-border); box-shadow: var(--toast-shadow);
            font-size: 14px; font-weight: 600; line-height: 1.4;
            transform: translate(-50%, -160%); opacity: 0; pointer-events: none;
            transition: transform .35s cubic-bezier(.21,1.02,.73,1), opacity .25s ease;
            backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); }
        .toast.show { transform: translate(-50%, 0); opacity: 1; pointer-events: auto; }
        .toast-icon { flex: 0 0 auto; width: 20px; height: 20px; color: var(--toast-accent); }
        .toast .toast-success-icon { display: none; }
        .toast.success { background: var(--success-bg); color: var(--success-text); border-color: var(--success-border); }
        .toast.success .toast-icon { color: var(--success-accent); }
        .toast.success .toast-error-icon { display: none; }
        .toast.success .toast-success-icon { display: block; }
        .toast-close { flex: 0 0 auto; width: 26px; height: 26px; margin-left: auto; display: grid;
            place-items: center; background: transparent; color: inherit; opacity: .65; border-radius: 7px;
            transition: opacity .2s, background .2s; }
        .toast-close:hover { opacity: 1; background: var(--accent-ring); }
        .toast-close svg { width: 15px; height: 15px; }
        html[data-theme="dark"] .login-card input:-webkit-autofill {
            -webkit-text-fill-color: var(--text);
            -webkit-box-shadow: 0 0 0 1000px #0d1628 inset;
            transition: background-color 9999s ease;
        }
        .dashboard {
            --db-bg: #f4f7fb; --db-text: #172033; --db-muted: #69758a;
            --db-sidebar-bg: #10213d; --db-sidebar-text: #cbd7ea; --db-sidebar-active: rgba(255,255,255,.12);
            --db-logout-bg: #e8eef8; --db-logout-text: #17304f;
            --db-surface: #ffffff; --db-border: #a3b6d1; --db-row-border: #c2d1e4; --db-table-head-bg: #eef3fa;
            --db-row-hover: #f0f6ff;
            --db-notice-bg: #fff4e5; --db-notice-text: #9a6700;
            --db-error-bg: #fff1f0; --db-error-text: #b42318; --db-error-border: #f0a9a3;
            --accent: #1677ff; --accent-ring: rgba(22,119,255,.16);
            --toggle-bg: rgba(255,255,255,.8); --toggle-border: #dbe3ef; --toggle-icon: #3d4a61;
            min-height: 100vh; display: grid; grid-template-columns: 230px 1fr;
            background: var(--db-bg); color: var(--db-text);
            transition: background .3s ease, color .3s ease;
        }
        html[data-theme="dark"] { background: #0b1222; }
        html[data-theme="dark"] .dashboard {
            color-scheme: dark;
            --db-bg: #0b1222; --db-text: #e8eef9; --db-muted: #92a0b8;
            --db-sidebar-bg: #0f1a2e; --db-sidebar-text: #a9b8cf; --db-sidebar-active: rgba(255,255,255,.10);
            --db-logout-bg: rgba(255,255,255,.08); --db-logout-text: #e8eef9;
            --db-surface: #111a2e; --db-border: #2b3b58; --db-row-border: #22314d; --db-table-head-bg: #0d1628;
            --db-row-hover: rgba(255,255,255,.04);
            --db-notice-bg: rgba(255,196,0,.12); --db-notice-text: #ffd27a;
            --db-error-bg: rgba(248,81,73,.12); --db-error-text: #ff9b93; --db-error-border: rgba(248,81,73,.3);
            --accent: #4d9fff; --accent-ring: rgba(77,159,255,.22);
            --toggle-bg: rgba(17,26,46,.82); --toggle-border: rgba(255,255,255,.12); --toggle-icon: #dbe6f7;
            --toast-bg: #1a2338; --toast-border: rgba(248,81,73,.35); --toast-text: #ffb4ae;
            --toast-accent: #ff6b61; --toast-shadow: 0 18px 44px rgba(0,0,0,.5);
            --success-bg: #12281f; --success-border: rgba(52,211,153,.35); --success-text: #8ff0bb;
            --success-accent: #34d399;
        }
        .sidebar { background: var(--db-sidebar-bg); color: #fff; padding: 24px 18px;
            position: sticky; top: 0; height: 100dvh; display: flex; flex-direction: column;
            transition: background .3s ease; }
        .sidebar .brand { margin-bottom: 22px; }
        .sidebar nav { min-height: 0; overflow-y: auto; scrollbar-width: thin; }
        .sidebar h2 { margin: 0 12px 6px; font-size: 10px; letter-spacing: .14em; text-transform: uppercase;
            color: var(--db-sidebar-text); }
        .sidebar section + section { margin-top: 12px; border-top: 1px solid var(--db-sidebar-active); padding-top: 14px; }
        .nav-button { width: 100%; display: block; margin: 2px 0; padding: 8px 12px;
            text-align: left; color: var(--db-sidebar-text); background: transparent; }
        .nav-button:hover { background: var(--db-sidebar-active); }
        .nav-button.active { color: #fff; background: var(--db-sidebar-active); }
        .logout { width: 100%; margin-top: 16px; padding: 11px; background: var(--db-logout-bg);
            color: var(--db-logout-text); transition: background .3s ease, color .3s ease; }
        .main { min-width: 0; }
        .topbar { height: 70px; background: var(--db-surface); border-bottom: 1px solid var(--db-border);
            display: flex; align-items: center; justify-content: space-between; padding: 0 30px;
            transition: background .3s ease, border-color .3s ease; }
        .topbar strong { font-size: 16px; }
        .topbar-actions { display: flex; align-items: center; gap: 14px; }
        .topbar-actions #accountLabel { color: var(--db-muted); font-size: 14px; }
        .topbar-actions .theme-toggle { width: 38px; height: 38px; border-radius: 10px; }
        .topbar-actions .theme-toggle svg { width: 18px; height: 18px; }
        .content { padding: 28px 30px; }
        .metrics { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; }
        .metric { background: var(--db-surface); border: 1px solid var(--db-border); border-radius: 14px; padding: 18px;
            box-shadow: 0 3px 10px rgba(15,23,42,.08);
            transition: background .3s ease, border-color .3s ease; }
        .metric.clickable { display: block; width: 100%; text-align: left; font: inherit; color: var(--db-text);
            cursor: pointer; transition: background .3s ease, border-color .2s ease, box-shadow .2s ease, transform .15s ease; }
        .metric.clickable:hover { border-color: var(--accent); box-shadow: 0 8px 20px var(--accent-ring); transform: translateY(-2px); }
        .metric.clickable:focus-visible { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-ring); }
        .metric.clickable:active { transform: translateY(0); }
        .metric span { display: block; color: var(--db-muted); font-size: 13px; margin-bottom: 8px; }
        .metric strong { font-size: 28px; }
        .metric-api { grid-column: 1 / -1; }
        .api-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 8px 12px; margin-top: 14px; }
        .api-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 9px 12px;
            border: 1px solid var(--db-border); border-radius: 9px; background: var(--db-table-head-bg);
            color: var(--db-text); font: inherit; text-align: left; }
        .api-row.clickable { cursor: pointer; transition: border-color .2s ease, background .3s ease; }
        .api-row.clickable:hover { border-color: var(--accent); }
        .api-row.clickable:focus-visible { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-ring); }
        .api-path { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12.5px;
            color: var(--db-muted); word-break: break-all; }
        .api-row b { font-size: 13px; font-weight: 700; white-space: nowrap; }
        .metric-api-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .api-logs-link { padding: 9px 14px; border-radius: 10px; background: var(--accent); color: #fff;
            font-size: 13px; font-weight: 700; white-space: nowrap; }
        .api-logs-link:hover { filter: brightness(1.08); }
        .log-filter { display: inline-flex; align-items: center; gap: 8px; margin: 0; font-size: 13px;
            font-weight: 600; color: var(--db-muted); cursor: pointer; }
        .log-filter[hidden] { display: none; }
        .log-filter input { width: 16px; height: 16px; padding: 0; border: 0; accent-color: var(--accent); }
        .log-message { min-width: 200px; max-width: 420px; word-break: break-word; }
        .metric small { display: block; margin-top: 6px; font-size: 12.5px; font-weight: 600; color: var(--db-muted); }
        .section-heading { margin: 24px 0 12px; font-size: 15px; font-weight: 700; color: var(--db-text); }
        .panel { margin-top: 18px; background: var(--db-surface); border: 1px solid var(--db-border);
            border-radius: 14px; overflow: hidden; box-shadow: 0 4px 18px rgba(15,23,42,.07);
            transition: background .3s ease, border-color .3s ease; }
        .panel-head { display: flex; justify-content: space-between; align-items: center; gap: 12px;
            padding: 16px 22px; border-bottom: 1px solid var(--db-border); flex-wrap: wrap; }
        .panel-title-wrap { display: flex; align-items: baseline; gap: 10px; flex-wrap: wrap; }
        .panel h2 { margin: 0; font-size: 17px; }
        .add-user-button, .modal-button.create-user {
            padding: 10px 16px; background: #0b62cf; color: #fff; font-size: 14px; font-weight: 700;
        }
        .add-user-button:hover, .modal-button.create-user:hover:not(:disabled) { background: #084fa9; }
        .user-dialog { width: min(460px, calc(100% - 32px)); text-align: left; }
        .user-dialog::backdrop { background: rgba(10,18,34,.58); backdrop-filter: blur(4px); }
        .user-dialog h2 { margin: 0 0 18px; font-size: 21px; }
        .user-dialog input, .user-dialog select {
            width: 100%; height: 42px; padding: 0 12px; border: 1px solid var(--db-border);
            border-radius: 9px; background: var(--db-surface); color: var(--db-text); font: inherit;
        }
        .user-dialog :is(input,select):focus { outline: 2px solid var(--accent); outline-offset: 1px; }
        .user-dialog small { display: block; margin-top: 6px; font-size: 13px; line-height: 1.45; color: var(--db-muted); }
        .user-dialog label span { font-weight: 400; color: var(--db-muted); }
        .user-dialog .modal-actions { margin-top: 22px; justify-content: flex-end; flex-wrap: wrap; }
        .user-dialog .modal-error { margin: 16px 0 0; }
        .table-meta { font-size: 12.5px; font-weight: 600; color: var(--db-muted); }
        .table-wrap { overflow-x: auto; padding: 16px; }
        .table-frame { border: 1px solid var(--db-border); border-radius: 12px; overflow-x: auto;
            background: var(--db-surface); }
        .table-pager { display: flex; align-items: center; justify-content: space-between; gap: 12px;
            flex-wrap: wrap; padding: 0 16px 16px; }
        .table-pager[hidden] { display: none; }
        .pager-range { font-size: 12.5px; font-weight: 600; color: var(--db-muted); }
        .pager-controls { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .pager-button { min-width: 34px; height: 34px; padding: 0 10px; border-radius: 8px;
            border: 1px solid var(--db-border); background: var(--db-surface); color: var(--db-text);
            font-size: 13px; font-weight: 600; cursor: pointer;
            transition: background .2s ease, border-color .2s ease, color .2s ease; }
        .pager-button:hover:not(:disabled) { background: var(--db-row-hover); border-color: var(--accent); }
        .pager-button.active { background: var(--accent); border-color: var(--accent); color: #fff; }
        .pager-button:disabled { opacity: .45; cursor: not-allowed; }
        .pager-button:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .pager-ellipsis { padding: 0 4px; color: var(--db-muted); font-weight: 700; }
        .pager-size { display: inline-flex; align-items: center; gap: 8px; margin: 0; font-size: 12.5px;
            font-weight: 600; color: var(--db-muted); }
        .pager-size select { padding: 6px 10px; border-radius: 8px; border: 1px solid var(--db-border);
            background: var(--db-surface); color: var(--db-text); font-size: 13px; font-weight: 600; cursor: pointer; }
        .actions-head, .actions-cell { text-align: right; white-space: nowrap; width: 1%; }
        .row-delete { display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px; border-radius: 8px;
            border: 1px solid var(--db-error-border); background: var(--db-error-bg); color: var(--db-error-text);
            font-size: 12.5px; font-weight: 700; cursor: pointer;
            transition: filter .2s ease, border-color .2s ease, background .2s ease; }
        .row-delete:hover:not(:disabled) { filter: brightness(.97); border-color: var(--db-error-text); }
        .row-delete:focus-visible { outline: 2px solid var(--db-error-text); outline-offset: 2px; }
        .row-delete:disabled { opacity: .55; cursor: not-allowed; }
        .row-delete svg { width: 14px; height: 14px; flex-shrink: 0; }
        .controls-sections { display: flex; flex-direction: column; gap: 26px; }
        .controls-section-head { margin-bottom: 12px; }
        .controls-section-head h2 { margin: 0; font-size: 18px; }
        .controls-section-head p { margin: 4px 0 0; font-size: 13px; color: var(--db-muted); line-height: 1.5; }
        .controls-list { display: flex; flex-direction: column; gap: 10px; }
        .control-card { display: flex; align-items: flex-start; justify-content: space-between; gap: 18px;
            padding: 16px 18px; border-radius: 14px; background: var(--db-surface); border: 1px solid var(--db-border);
            box-shadow: 0 3px 10px rgba(15,23,42,.06); transition: background .3s ease, border-color .3s ease, box-shadow .2s ease; }
        .control-card:hover { box-shadow: 0 6px 18px rgba(15,23,42,.10); }
        .control-card.master { background: var(--db-table-head-bg); }
        .control-card.blocked { border-color: var(--db-error-border); }
        .control-card-main { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 8px; }
        .control-card-head { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .control-card h3 { margin: 0; font-size: 15.5px; }
        .control-card p { margin: 0; font-size: 13px; line-height: 1.5; color: var(--db-muted); }
        .control-path { align-self: flex-start; padding: 3px 8px; border-radius: 6px; background: var(--db-surface);
            border: 1px solid var(--db-row-border); color: var(--db-muted); font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 12px; }
        .control-card-side { display: flex; flex-direction: column; align-items: flex-end; gap: 6px; flex-shrink: 0; padding-top: 2px; }
        .control-toggle { display: inline-flex; align-items: center; gap: 9px; padding: 5px 10px 5px 8px; border-radius: 999px;
            border: 1px solid var(--db-border); background: var(--db-surface); color: var(--db-muted); cursor: pointer;
            font: inherit; font-size: 12px; font-weight: 800; letter-spacing: .02em;
            transition: border-color .2s ease, background .2s ease, color .2s ease, opacity .2s ease; }
        .control-toggle:hover:not(:disabled) { border-color: var(--accent); }
        .control-toggle:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .control-toggle:disabled { opacity: .6; cursor: not-allowed; }
        .control-toggle-track { position: relative; width: 38px; height: 22px; border-radius: 999px;
            background: #cbd5e1; transition: background .2s ease; flex-shrink: 0; }
        .control-toggle-thumb { position: absolute; top: 3px; left: 3px; width: 16px; height: 16px; border-radius: 50%;
            background: #fff; box-shadow: 0 1px 3px rgba(15,23,42,.35); transition: transform .2s ease; }
        .control-toggle[aria-checked="true"] { border-color: var(--success-border); background: var(--success-bg); color: var(--success-text); }
        .control-toggle[aria-checked="true"] .control-toggle-track { background: #16a34a; }
        .control-toggle[aria-checked="true"] .control-toggle-thumb { transform: translateX(16px); }
        .control-toggle[aria-checked="false"] { border-color: var(--db-error-border); background: var(--db-error-bg); color: var(--db-error-text); }
        .control-toggle[aria-checked="false"] .control-toggle-track { background: #d92d20; }
        .control-toggle-state { min-width: 24px; text-align: left; }
        .control-toggle-note { font-size: 11px; font-weight: 600; color: var(--db-muted); text-align: right; }
        .control-message-details { margin-top: 2px; }
        .control-message-details summary { cursor: pointer; font-size: 12.5px; font-weight: 700; color: var(--db-muted);
            user-select: none; width: fit-content; }
        .control-message-details summary:hover { color: var(--accent); }
        .control-message-details summary:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; border-radius: 4px; }
        .control-message-body { display: flex; flex-direction: column; gap: 6px; margin-top: 8px; max-width: 720px; }
        .control-message-field { display: flex; flex-direction: column; gap: 6px; font-size: 12px; font-weight: 700;
            color: var(--db-muted); }
        .control-message { width: 100%; min-height: 64px; resize: vertical; padding: 9px 10px; border-radius: 8px;
            border: 1px solid var(--db-border); background: var(--db-surface); color: var(--db-text);
            font: inherit; font-size: 13px; font-weight: 500; line-height: 1.45; }
        .control-message:focus { outline: 2px solid var(--accent); outline-offset: 1px; border-color: var(--accent); }
        .control-message-hint { font-size: 11.5px; font-weight: 500; line-height: 1.45; color: var(--db-muted); }
        .control-save { align-self: flex-start; padding: 8px 14px; border-radius: 9px; font-size: 12.5px;
            font-weight: 700; border: 1px solid var(--db-border); background: var(--db-surface); color: var(--db-text); cursor: pointer;
            transition: filter .2s ease, border-color .2s ease, background .2s ease; }
        .control-save:hover:not(:disabled) { filter: brightness(.97); }
        .control-save:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .control-save:disabled { opacity: .55; cursor: not-allowed; }
        @media (max-width: 640px) {
            .control-card { flex-direction: column; gap: 12px; }
            .control-card-side { align-items: flex-start; padding-top: 0; }
            .control-toggle-note { text-align: left; }
        }


        .modal-overlay { position: fixed; inset: 0; z-index: 200; display: grid; place-items: center; padding: 20px; background: rgba(10,18,34,.58); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); }
        .modal-overlay[hidden] { display: none; }
        .modal { max-height: calc(100vh - 40px); overflow-y: auto; padding: 26px 24px 22px; border-radius: 16px; background: var(--db-surface); border: 1px solid var(--db-border); color: var(--db-text); box-shadow: 0 24px 60px rgba(9,18,38,.32); animation: modalPop .16s ease-out; }
        .modal-overlay .modal { width: min(430px, 100%); text-align: center; }
        @keyframes modalPop { from { opacity: 0; transform: translateY(8px) scale(.97); } to { opacity: 1; transform: none; } }
        .modal-icon { width: 54px; height: 54px; margin: 0 auto 16px; border-radius: 50%; display: grid; place-items: center; border: 1px solid var(--db-error-border); background: var(--db-error-bg); color: var(--db-error-text); }
        .modal-icon svg { width: 26px; height: 26px; }
        .modal-overlay[data-tone="success"] .modal-icon { border-color: var(--success-border); background: var(--success-bg); color: var(--success-accent); }
        .modal h3 { margin: 0 0 8px; font-size: 18px; }
        .modal p { margin: 0 0 18px; font-size: 13.5px; line-height: 1.55; color: var(--db-muted); }
        .modal-error { margin: 0 0 16px; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--db-error-border); background: var(--db-error-bg); color: var(--db-error-text); font-size: 12.5px; font-weight: 600; line-height: 1.45; text-align: left; }
        .modal-error[hidden] { display: none; }
        .modal-actions { display: flex; justify-content: center; gap: 10px; }
        .modal-button { min-width: 110px; padding: 10px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 700; border: 1px solid transparent; cursor: pointer; transition: filter .2s ease, background .2s ease, border-color .2s ease; }
        .modal-button.secondary { background: var(--db-surface); color: var(--db-text); border-color: var(--db-border); }
        .modal-button.secondary:hover:not(:disabled) { background: var(--db-row-hover); }
        .modal-button.primary { background: #d92d20; color: #fff; box-shadow: 0 6px 16px rgba(217,45,32,.28); }
        .modal-overlay[data-tone="success"] .modal-button.primary { background: #0f8a43; box-shadow: 0 6px 16px rgba(15,138,67,.28); }
        .modal-button:hover:not(:disabled) { filter: brightness(1.05); }
        .modal-button:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .modal-button:disabled { opacity: .65; cursor: wait; filter: none; }

        table { width: 100%; border-collapse: collapse; }
        thead th { text-align: left; padding: 12px 18px; background: var(--db-table-head-bg); color: var(--db-muted);
            font-size: 12px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; white-space: nowrap;
            border-bottom: 1px solid var(--db-border); border-right: 1px solid var(--db-border); }
        tbody td { padding: 14px 18px; border-bottom: 1px solid var(--db-row-border); border-right: 1px solid var(--db-row-border);
            font-size: 14px; color: var(--db-text); vertical-align: middle; }
        thead th:last-child, tbody td:last-child { border-right: 0; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover td { background: var(--db-row-hover); }
        thead th:first-child, tbody td:first-child { padding-left: 22px; }
        thead th:last-child, tbody td:last-child { padding-right: 22px; }
        .cell-strong { font-weight: 600; }
        .cell-empty { color: var(--db-muted); }
        .cell-code { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12.5px;
            color: var(--db-muted); background: var(--db-table-head-bg); padding: 3px 7px; border-radius: 6px;
            word-break: break-word; }
        .cell-truncate { display: block; max-width: 340px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .cell-wrap { white-space: normal; word-break: break-word; }
        .date-cell { display: flex; flex-direction: column; gap: 2px; line-height: 1.25; white-space: nowrap; }
        .date-cell small { font-size: 12px; color: var(--db-muted); }
        .badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px;
            font-size: 12px; font-weight: 700; line-height: 1.2; white-space: nowrap; border: 1px solid transparent; }
        .badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
        .badge.success { background: var(--success-bg); color: var(--success-text); border-color: var(--success-border); }
        .badge.info { background: var(--accent-ring); color: var(--accent); }
        .badge.muted { background: var(--db-table-head-bg); color: var(--db-muted); border-color: var(--db-border); }
        .badge.warn { background: var(--db-notice-bg); color: var(--db-notice-text); }
        .badge.danger { background: var(--db-error-bg); color: var(--db-error-text); border-color: var(--db-error-border); }
        .empty-state { display: flex; flex-direction: column; align-items: center; gap: 8px;
            padding: 42px 18px; color: var(--db-muted); }
        .empty-state svg { width: 34px; height: 34px; opacity: .65; }
        .empty-state p { margin: 0; font-size: 14px; }
        .dashboard-notice { display: none; margin-bottom: 16px; padding: 12px 14px; border-radius: 10px;
            background: var(--db-notice-bg); color: var(--db-notice-text); }
        .dashboard-notice.show { display: block; }
        @media (max-width: 760px) {
            .login-shell { padding-top: 76px; }
            .login-shell .theme-toggle { top: 16px; right: 16px; }
            .toast { top: 16px; }
            .login-card { padding: 30px 24px 26px; }
            .dashboard { grid-template-columns: minmax(0, 1fr); grid-template-rows: auto 1fr; }
            .sidebar { position: static; height: auto; flex-direction: row; flex-wrap: wrap; align-items: center; gap: 8px; padding: 14px; }
            .sidebar .brand { margin: 0 auto 0 0; }
            .sidebar nav { order: 3; width: 100%; max-height: 48vh; }
            .sidebar section { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); }
            .sidebar h2 { grid-column: 1 / -1; }
            .logout { width: auto; margin: 0; }
            .content { padding: 20px 16px; }
            .topbar { padding: 0 16px; gap: 10px; }
            .topbar-actions { gap: 8px; }
            .topbar-actions #accountLabel { font-size: 12.5px; overflow-wrap: anywhere; }
        }
    </style>
</head>
<body>
<?php if (!$isDashboard): ?>
<main class="login-shell">
    <button id="themeToggle" class="theme-toggle" type="button" aria-label="Toggle dark mode" title="Toggle dark mode">
        <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
    </button>
    <div id="toast" class="toast" role="alert" aria-live="assertive">
        <svg class="toast-icon toast-error-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <svg class="toast-icon toast-success-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <span id="toastMessage"></span>
        <button id="toastClose" class="toast-close" type="button" aria-label="Dismiss notification">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>
    <section class="login-card">
        <div class="brand">
            <img class="brand-mark" src="/icon.png" alt="">
            <div class="brand-text"><strong>TechnoShine</strong><span>Admin Portal</span></div>
        </div>
        <h1>Welcome back</h1>
        <p class="subtitle">Sign in to access the dashboard.</p>
        <form id="loginForm">
            <label for="email">Email address</label>
            <div class="field">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <input id="email" name="email" type="email" autocomplete="username" placeholder="you@technoshine.com" required>
            </div>
            <label for="password">Password</label>
            <div class="field has-toggle">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required>
                <button id="togglePassword" class="password-toggle" type="button" aria-label="Show password">
                    <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                </button>
            </div>
            <label class="remember"><input id="remember" type="checkbox" checked> Keep me signed in</label>
            <button id="loginButton" class="primary" type="submit">Sign in</button>
        </form>
    </section>
</main>
<script>
const sessionKey = 'technoshine_administrator_session';
const flashKey = 'technoshine_administrator_flash';
const query = new URLSearchParams(location.search);
const existing = localStorage.getItem(sessionKey);
let existingSessionNotice = query.get('access') === 'denied'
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
const button = document.getElementById('loginButton');
const emailInput = document.getElementById('email');
const rememberInput = document.getElementById('remember');
const toast = document.getElementById('toast');
const toastMessage = document.getElementById('toastMessage');
let toastTimer;
function hideToast() {
    toast.classList.remove('show');
    clearTimeout(toastTimer);
}
function showToast(message, type = 'error', duration = 4500) {
    toastMessage.textContent = message;
    toast.classList.toggle('success', type === 'success');
    toast.classList.remove('show');
    void toast.offsetWidth;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(hideToast, duration);
}
document.getElementById('toastClose').addEventListener('click', hideToast);
const emailKey = 'technoshine_administrator_email';
const savedEmail = localStorage.getItem(emailKey);
if (savedEmail) {
    emailInput.value = savedEmail;
    rememberInput.checked = true;
}
if (existingSessionNotice) {
    showToast(existingSessionNotice);
}
if (query.get('logged_out') === '1') {
    showToast('You have been signed out successfully.', 'success');
    history.replaceState(null, '', location.pathname);
}
if (query.get('session_ended') === '1') {
    showToast('Your session has ended because you signed out on another device or your session expired. Please sign in again.', 'error', 6000);
    history.replaceState(null, '', location.pathname);
}
document.getElementById('themeToggle').addEventListener('click', () => {
    const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = next;
    localStorage.setItem('technoshine_theme', next);
});
const passwordInput = document.getElementById('password');
const passwordToggle = document.getElementById('togglePassword');
passwordToggle.addEventListener('click', () => {
    const show = passwordInput.type === 'password';
    passwordInput.type = show ? 'text' : 'password';
    passwordToggle.classList.toggle('visible', show);
    passwordToggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
});
form.addEventListener('submit', async (event) => {
    event.preventDefault();
    hideToast();
    button.disabled = true;
    button.textContent = 'Signing in...';
    const email = emailInput.value.trim();
    try {
        const response = await fetch('/api/login', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
            body: JSON.stringify({
                email: email,
                password: document.getElementById('password').value,
                remember_me: rememberInput.checked,
                administrator_portal: true
            })
        });
        const payload = await response.json();
        if (!response.ok) throw new Error(payload.error || payload.description || 'Login failed.');
        const data = payload.data;
        if (data.user?.role !== 'superadmin') {
            throw new Error('Superadmin role is required to access the administrator portal.');
        }
        if (rememberInput.checked) {
            localStorage.setItem(emailKey, email);
        } else {
            localStorage.removeItem(emailKey);
        }
        localStorage.setItem(sessionKey, JSON.stringify({
            token: data.token,
            expires_at: data.expires_at,
            user: data.user
        }));
        sessionStorage.setItem(flashKey, 'welcome');
        location.replace('/administrator/dashboard');
    } catch (error) {
        showToast(error.message || 'Login failed.');
    } finally {
        button.disabled = false;
        button.textContent = 'Sign in';
    }
});
</script>
<?php else: ?>
<main class="dashboard">
    <div id="toast" class="toast" role="status" aria-live="polite">
        <svg class="toast-icon toast-error-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <svg class="toast-icon toast-success-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <span id="toastMessage"></span>
        <button id="toastClose" class="toast-close" type="button" aria-label="Dismiss notification">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>
    <aside class="sidebar">
        <div class="brand"><img class="brand-mark" src="/icon.png" alt=""><strong>TechnoShine</strong></div>
        <nav aria-label="Workspace">
            <section aria-label="Admin">
                <h2>Admin</h2>
                <button class="nav-button active">Overview</button>
                <button class="nav-button" data-resource="users" data-admin-only="true">Users</button>
                <button class="nav-button" data-resource="audit-logs" data-admin-only="true">Audit Logs</button>
                <button class="nav-button" data-resource="api-logs" data-admin-only="true">API Logs</button>
                <button class="nav-button" data-resource="api-controls" data-admin-only="true">API Controls</button>
            </section>
            <section aria-label="Main Page">
                <h2>Main Page</h2>
                <button class="nav-button" data-resource="services">Services</button>
                <button class="nav-button" data-resource="content-sections">Content Sections</button>
                <button class="nav-button" data-resource="employees">Employees</button>
                <button class="nav-button" data-resource="gallery-images">Gallery</button>
                <button class="nav-button" data-resource="service-images">Service Images</button>
                <button class="nav-button" data-resource="social-reels">Social Reels</button>
            </section>
            <section aria-label="Products">
                <h2>Products</h2>
                <button class="nav-button" data-resource="product-catalog">Product Catalog</button>
                <button class="nav-button" data-resource="product-categories">Product Categories</button>
                <button class="nav-button" data-resource="product-items">Product Items</button>
                <button class="nav-button" data-resource="product-guides">Product Guides</button>
                <button class="nav-button" data-resource="product-variants">Product Variants</button>
                <button class="nav-button" data-resource="product-price">Product Prices</button>
            </section>
        </nav>
        <button id="logoutButton" class="logout" type="button">Sign out</button>
    </aside>
    <section class="main">
        <header class="topbar">
            <strong id="pageTitle">Dashboard Overview</strong>
            <div class="topbar-actions">
                <span id="accountLabel">Loading account...</span>
                <button id="themeToggle" class="theme-toggle" type="button" aria-label="Toggle dark mode" title="Toggle dark mode">
                    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </button>
            </div>
        </header>
        <div class="content">
            <div id="dashboardNotice" class="dashboard-notice" role="alert"></div>
            <div id="overviewWrap">
                <div id="metrics" class="metrics"></div>
                <div id="analyticsWrap" hidden>
                    <h2 class="section-heading">Last 30 days</h2>
                    <div id="analytics" class="metrics"></div>
                </div>
            </div>
            <div id="controlsWrap" hidden>
                <div id="controlsGrid" class="controls-sections"></div>
            </div>
            <section class="panel" id="tablePanel">
                <div class="panel-head">
                    <div class="panel-title-wrap">
                        <h2 id="tableTitle">Recent activity</h2>
                        <span id="tableMeta" class="table-meta"></span>
                    </div>
                    <button type="button" class="add-user-button" id="addUserButton" aria-haspopup="dialog" hidden>+ Add User</button>
                    <label class="log-filter" id="logFilterWrap" hidden>
                        <input type="checkbox" id="logErrorsOnly"> Errors only
                    </label>
                </div>
                <div id="tableWrap" class="table-wrap"></div>
                <div id="tablePager" class="table-pager" hidden></div>
            </section>
        </div>
    </section>
    <dialog id="userDialog" class="modal user-dialog" aria-labelledby="userDialogTitle">
        <form id="userForm" method="dialog">
            <h2 id="userDialogTitle">Add User</h2>
            <label for="newUserName">Name <span>(optional)</span></label>
            <input id="newUserName" name="name" maxlength="120" autocomplete="off" autofocus>
            <label for="newUserEmail">Email address</label>
            <input id="newUserEmail" name="email" type="email" maxlength="190" autocomplete="off" required>
            <label for="newUserRole">Role</label>
            <select id="newUserRole" name="role" aria-describedby="newUserRoleHint" required>
                <option value="" selected disabled>Select a role</option>
                <?php foreach (UserController::CREATABLE_ROLES as $role => $label): ?>
                    <option value="<?= $role ?>"><?= $label ?></option>
                <?php endforeach; ?>
            </select>
            <small id="newUserRoleHint">This account signs in through the separate admin app.</small>
            <label for="newUserPassword">Password</label>
            <input id="newUserPassword" name="password" type="password" autocomplete="new-password"
                   aria-describedby="newUserPasswordHint" required>
            <small id="newUserPasswordHint">Use 12–72 bytes with uppercase and lowercase letters, a number and a special character.</small>
            <label for="confirmUserPassword">Confirm password</label>
            <input id="confirmUserPassword" type="password" autocomplete="new-password" required>
            <div id="userFormError" class="modal-error" role="alert" hidden></div>
            <div class="modal-actions">
                <button type="button" class="modal-button secondary" id="cancelUserButton">Cancel</button>
                <button type="submit" class="modal-button create-user" id="createUserButton">Create User</button>
            </div>
        </form>
    </dialog>
    <div id="confirmModal" class="modal-overlay" hidden data-tone="danger">
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle" aria-describedby="confirmModalMessage">
            <div class="modal-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <h3 id="confirmModalTitle">Confirm</h3>
            <p id="confirmModalMessage"></p>
            <p id="confirmModalError" class="modal-error" role="alert" hidden></p>
            <div class="modal-actions">
                <button type="button" class="modal-button secondary" id="confirmModalNo">No</button>
                <button type="button" class="modal-button primary" id="confirmModalYes">Confirm</button>
            </div>
        </div>
    </div>
</main>
<script>
const sessionKey = 'technoshine_administrator_session';
const flashKey = 'technoshine_administrator_flash';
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
if (session?.user) {
    document.getElementById('accountLabel').textContent =
        `${session.user.name || session.user.email} (${session.user.role})`;
}
const notice = document.getElementById('dashboardNotice');
const toast = document.getElementById('toast');
const toastMessage = document.getElementById('toastMessage');
let toastTimer;
function hideToast() {
    toast.classList.remove('show');
    clearTimeout(toastTimer);
}
function showToast(message, type = 'error', duration = 4500) {
    toastMessage.textContent = message;
    toast.classList.toggle('success', type === 'success');
    toast.classList.remove('show');
    void toast.offsetWidth;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(hideToast, duration);
}
document.getElementById('toastClose').addEventListener('click', hideToast);
document.getElementById('themeToggle').addEventListener('click', () => {
    const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = next;
    localStorage.setItem('technoshine_theme', next);
});
if (!session) {
    localStorage.removeItem(sessionKey);
    location.replace('/administrator/login?access=denied');
}
if (session && sessionStorage.getItem(flashKey) === 'welcome') {
    sessionStorage.removeItem(flashKey);
    const displayName = session.user.name || session.user.email;
    showToast(`Welcome back, ${displayName}! You are signed in as superadmin.`, 'success', 6000);
}
async function apiRequest(path, options = {}) {
    const method = options.method || 'GET';
    const hasBody = options.body !== undefined;
    const response = await fetch('/api/' + path, {
        method,
        headers: {
            'Accept': 'application/json',
            'Authorization': 'Bearer ' + session.token,
            ...(hasBody ? { 'Content-Type': 'application/json' } : {})
        },
        ...(hasBody ? { body: JSON.stringify(options.body) } : {})
    });
    let payload = {};
    try { payload = await response.json(); } catch (_) {}
    if (response.status === 401) {
        localStorage.removeItem(sessionKey);
        location.replace('/administrator/login?session_ended=1');
        throw new Error('Your session ended. Please sign in again.');
    }
    if (!response.ok) throw new Error(payload.error || payload.description || 'Request failed.');
    return payload;
}
async function api(path) {
    const payload = await apiRequest(path);
    return payload.data;
}
async function apiDelete(path) {
    return apiRequest(path, { method: 'DELETE' });
}
async function apiSend(path, data, method = 'POST') {
    const payload = await apiRequest(path, { method, body: data });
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
function renderMetrics(counts, apiUsage) {
    const isAdmin = session.user.role === 'superadmin';
    const apiResourceMap = {
        '/api/services': 'services',
        '/api/content-sections': 'content-sections',
        '/api/employees': 'employees',
        '/api/gallery-images': 'gallery-images',
        '/api/service-images': 'service-images',
        '/api/social-reels': 'social-reels',
        '/api/audit-logs': 'audit-logs',
        '/api/users': 'users',
        '/api/api-logs': 'api-logs'
    };
    const metrics = [
        ['Services', counts.services, null, 'services'],
        ['Employees', counts.employees, `${counts.active_employees ?? 0} active`, 'employees'],
        ['Content Sections', counts.content_sections, null, 'content-sections'],
        ['Gallery', counts.gallery_images, `${counts.published_gallery_images ?? 0} published`, 'gallery-images'],
        ['Service Images', counts.service_images, null, 'service-images'],
        ['Social Reels', counts.social_reels, `${counts.published_social_reels ?? 0} published`, 'social-reels']
    ];
    if (isAdmin) {
        metrics.push(
            ['Users', counts.users, null, 'users'],
            ['Audit Logs', counts.audit_logs, null, 'audit-logs'],
            ['Visitor Events', counts.visitor_events],
            ['Visitor Sessions', counts.visitor_sessions]
        );
    }
    const metricsHtml = metrics.map(([label, value, sub, resource]) => {
        const body = `<span>${escapeHtml(label)}</span><strong>${escapeHtml(value ?? 0)}</strong>${sub ? `<small>${escapeHtml(sub)}</small>` : ''}`;
        if (!resource) {
            return `<article class="metric">${body}</article>`;
        }
        return `<button type="button" class="metric clickable" data-resource="${escapeHtml(resource)}" aria-label="Open ${escapeHtml(label)}">${body}</button>`;
    }).join('');
    let apiCardHtml = '';
    if (isAdmin) {
        const endpointRows = (apiUsage?.endpoints || []).map((item) => {
            const resource = apiResourceMap[item.endpoint] || null;
            const content = `<code class="api-path">${escapeHtml(item.endpoint)}</code><b>${escapeHtml(Number(item.hit_count || 0).toLocaleString())}</b>`;
            if (resource) {
                return `<button type="button" class="api-row clickable" data-resource="${escapeHtml(resource)}" aria-label="Open page for ${escapeHtml(item.endpoint)}">${content}</button>`;
            }
            return `<div class="api-row">${content}</div>`;
        }).join('');
        apiCardHtml = `<article class="metric metric-api">` +
            `<div class="metric-api-head"><div><span>API Requests</span>` +
            `<strong>${escapeHtml(Number(apiUsage?.total_requests || 0).toLocaleString())}</strong></div>` +
            `<button type="button" class="api-logs-link">View API logs</button></div>` +
            (endpointRows ? `<div class="api-list">${endpointRows}</div>` : '<small>No API requests yet</small>') +
            `</article>`;
    }
    document.getElementById('metrics').innerHTML = metricsHtml + apiCardHtml;
}
function renderAnalytics(analytics) {
    const wrap = document.getElementById('analyticsWrap');
    const last30 = analytics?.last_30_days;
    if (!last30) {
        wrap.hidden = true;
        return;
    }
    const items = [
        ['Visitor Events', last30.visitor_events],
        ['Page Views', last30.page_views],
        ['Heartbeats', last30.heartbeats]
    ];
    document.getElementById('analytics').innerHTML = items.map(([label, value]) =>
        `<article class="metric"><span>${escapeHtml(label)}</span><strong>${escapeHtml(value ?? 0)}</strong></article>`
    ).join('');
    wrap.hidden = false;
}
function escapeAttr(value) {
    return escapeHtml(value).replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}
function badgeHtml(label, tone) {
    return `<span class="badge ${tone || 'muted'}">${escapeHtml(label)}</span>`;
}
function renderDate(value) {
    if (value === null || value === undefined || value === '') {
        return '<span class="cell-empty">—</span>';
    }
    const date = new Date(String(value).replace(' ', 'T'));
    if (Number.isNaN(date.getTime())) {
        return `<span class="cell-code">${escapeHtml(value)}</span>`;
    }
    const dateText = date.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
    const timeText = date.toLocaleTimeString(undefined, { hour: 'numeric', minute: '2-digit' });
    return `<span class="date-cell" title="${escapeAttr(value)}"><span>${escapeHtml(dateText)}</span><small>${escapeHtml(timeText)}</small></span>`;
}
function renderCell(value, type) {
    const isEmpty = value === null || value === undefined || value === '';
    if (type === 'datetime') {
        return renderDate(value);
    }
    if (type === 'published') {
        const published = value === 1 || value === '1' || value === true || value === 'true';
        return badgeHtml(published ? 'Published' : 'Draft', published ? 'success' : 'muted');
    }
    if (isEmpty) {
        return '<span class="cell-empty">—</span>';
    }
    if (type === 'status') {
        const text = String(value);
        const normalized = text.toLowerCase();
        const tone = normalized === 'active' ? 'success'
            : ['inactive', 'archived'].includes(normalized) ? 'muted' : 'warn';
        const label = text.replace(/[_-]+/g, ' ').replace(/\b\w/g, (char) => char.toUpperCase());
        return badgeHtml(label, tone);
    }
    if (type === 'role') {
        const normalized = String(value).toLowerCase();
        const tone = normalized === 'superadmin' ? 'info' : normalized === 'admin' ? 'success' : 'muted';
        const label = normalized === 'superadmin' ? 'Super Admin'
            : normalized.replace(/_/g, ' ').replace(/\b\w/g, (char) => char.toUpperCase());
        return badgeHtml(label, tone);
    }
    if (type === 'audit-action') {
        const normalized = String(value).toLowerCase();
        const tone = normalized === 'created' ? 'success'
            : normalized === 'updated' ? 'info' : normalized === 'deleted' ? 'danger' : 'muted';
        return badgeHtml(String(value), tone);
    }
    if (type === 'method') {
        const normalized = String(value).toUpperCase();
        const tone = normalized === 'GET' ? 'info' : normalized === 'POST' ? 'success'
            : normalized === 'DELETE' ? 'danger' : 'warn';
        return badgeHtml(normalized, tone);
    }
    if (type === 'mono') {
        return `<code class="cell-code">${escapeHtml(value)}</code>`;
    }
    if (type === 'strong') {
        return `<span class="cell-strong">${escapeHtml(value)}</span>`;
    }
    if (type === 'truncate') {
        const text = String(value);
        return `<span class="cell-truncate" title="${escapeAttr(text)}">${escapeHtml(text)}</span>`;
    }
    if (type === 'wrap') {
        return `<span class="cell-wrap">${escapeHtml(value)}</span>`;
    }
    return escapeHtml(value);
}
function emptyStateHtml(message) {
    return `<div class="empty-state">` +
        `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">` +
        `<path d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>` +
        `<path d="M3 12h5l2 3h4l2-3h5"/></svg>` +
        `<p>${escapeHtml(message)}</p></div>`;
}
const pageSizeStorageKey = 'technoshine_table_page_size';
const pageSizeOptions = [10, 25, 50];
function readPageSize() {
    const saved = Number(localStorage.getItem(pageSizeStorageKey));
    return pageSizeOptions.includes(saved) ? saved : 10;
}
let tableState = {
    records: [],
    headHtml: '',
    renderRow: null,
    emptyMessage: 'No records found.',
    singular: 'record',
    plural: 'records',
    page: 1,
    pageSize: readPageSize()
};
function setTableMeta(count, singular, plural) {
    const meta = document.getElementById('tableMeta');
    if (meta) {
        meta.textContent = `${count.toLocaleString()} ${count === 1 ? singular : plural}`;
    }
}
function pageRangeLabel(current, totalPages) {
    const pages = [];
    if (totalPages <= 7) {
        for (let i = 1; i <= totalPages; i += 1) pages.push(i);
        return pages;
    }
    pages.push(1);
    let start = Math.max(2, current - 1);
    let end = Math.min(totalPages - 1, current + 1);
    if (current <= 3) {
        start = 2;
        end = 4;
    }
    if (current >= totalPages - 2) {
        start = totalPages - 3;
        end = totalPages - 1;
    }
    if (start > 2) pages.push('…');
    for (let i = start; i <= end; i += 1) pages.push(i);
    if (end < totalPages - 1) pages.push('…');
    pages.push(totalPages);
    return pages;
}
function renderPager(total, totalPages, start, shown) {
    const pager = document.getElementById('tablePager');
    const pageSize = tableState.pageSize;
    const page = tableState.page;
    const optionsHtml = pageSizeOptions.map((size) =>
        `<option value="${size}"${size === pageSize ? ' selected' : ''}>${size}</option>`
    ).join('');
    const pageButtons = pageRangeLabel(page, totalPages).map((item) => {
        if (item === '…') return '<span class="pager-ellipsis" aria-hidden="true">…</span>';
        const current = item === page;
        return `<button type="button" class="pager-button${current ? ' active' : ''}" data-page="${item}"${current ? ' aria-current="page"' : ''}>${item}</button>`;
    }).join('');
    const range = total ? `${start + 1}–${start + shown}` : '0';
    pager.innerHTML =
        `<span class="pager-range">Showing ${range} of ${total.toLocaleString()}</span>` +
        `<div class="pager-controls">` +
            `<button type="button" class="pager-button" data-page="${page - 1}"${page <= 1 ? ' disabled' : ''} aria-label="Previous page">Prev</button>` +
            pageButtons +
            `<button type="button" class="pager-button" data-page="${page + 1}"${page >= totalPages ? ' disabled' : ''} aria-label="Next page">Next</button>` +
        `</div>` +
        `<label class="pager-size">Show <select id="pageSizeSelect">${optionsHtml}</select> rows</label>`;
    pager.hidden = false;
}
function renderTablePage() {
    const wrap = document.getElementById('tableWrap');
    const pager = document.getElementById('tablePager');
    const { records, headHtml, renderRow, emptyMessage, singular, plural, pageSize } = tableState;
    const total = records.length;
    setTableMeta(total, singular, plural);
    if (!total) {
        wrap.innerHTML = `<div class="table-frame">${emptyStateHtml(emptyMessage)}</div>`;
        pager.hidden = true;
        pager.innerHTML = '';
        return;
    }
    const totalPages = Math.max(1, Math.ceil(total / pageSize));
    tableState.page = Math.min(Math.max(1, tableState.page), totalPages);
    const start = (tableState.page - 1) * pageSize;
    const pageRecords = records.slice(start, start + pageSize);
    const body = pageRecords.map(renderRow).join('');
    wrap.innerHTML = `<div class="table-frame"><table><thead><tr>${headHtml}</tr></thead><tbody>${body}</tbody></table></div>`;
    renderPager(total, totalPages, start, pageRecords.length);
}
function renderPagedTable(records, headHtml, renderRow, options = {}) {
    tableState = {
        records,
        headHtml,
        renderRow,
        emptyMessage: options.emptyMessage || 'No records found.',
        singular: options.singular || 'record',
        plural: options.plural || 'records',
        page: 1,
        pageSize: readPageSize()
    };
    renderTablePage();
}
function deleteButtonHtml(resource, id, label) {
    return `<button type="button" class="row-delete" data-resource="${escapeAttr(resource)}" data-id="${escapeAttr(id)}" data-label="${escapeAttr(label)}" aria-label="Delete ${escapeAttr(label)}" title="Delete ${escapeAttr(label)}">` +
        `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">` +
        `<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>` +
        `<path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>` +
        `<span>Delete</span></button>`;
}
function renderTable(records, columns, options = {}) {
    const resource = options.resource || '';
    const deleteLabel = options.deleteLabel || ((record) => String(record.id ?? ''));
    const headHtml = columns.map(([label]) => `<th>${escapeHtml(label)}</th>`).join('') +
        (resource ? '<th class="actions-head">Actions</th>' : '');
    const renderRow = (record) => {
        const cells = columns.map(([, key, type]) => `<td>${renderCell(record[key], type)}</td>`).join('');
        const actionCell = resource
            ? `<td class="actions-cell">${deleteButtonHtml(resource, record.id, deleteLabel(record))}</td>`
            : '';
        return `<tr>${cells}${actionCell}</tr>`;
    };
    renderPagedTable(records, headHtml, renderRow, { emptyMessage: 'No records found.' });
}
async function loadOverview() {
    try {
        const data = await api('dashboard');
        if (resourceFromLocation()) return;
        renderMetrics(data.counts, data.api_usage);
        renderAnalytics(data.analytics);
        document.getElementById('accountLabel').textContent =
            `${data.user.name || data.user.email} (${data.user.role})`;
        document.getElementById('tableTitle').textContent = 'Recent activity';
        renderTable(data.recent_activity || [], [
            ['Action', 'action', 'audit-action'], ['Resource', 'resource', 'mono'], ['Record', 'resource_id', 'mono'],
            ['User', 'email'], ['Date', 'created_at', 'datetime']
        ]);
    } catch (error) {
        showError(error.message);
    }
}
async function loadResource(resource) {
    const label = document.querySelector(`.nav-button[data-resource="${resource}"]`).textContent;
    document.getElementById('tableTitle').textContent = label;
    document.getElementById('pageTitle').textContent = label;
    if (resource === 'api-logs') {
        await loadApiLogs(document.getElementById('logErrorsOnly').checked);
        return;
    }
    if (resource === 'api-controls') {
        await loadApiControls();
        return;
    }
    try {
        const records = await api(resource);
        if (resourceFromLocation() !== resource) return;
        const commonColumns = {
            'product-catalog': [['Code','product_code','mono'],['Product','product_name','strong'],['Size','size_label'],['Category','category_name'],['Price','price'],['Currency','currency'],['Variant slug','variant_slug','mono']],
            'product-categories': [['Slug','category_slug','mono'],['Category','category_name','strong'],['Scene','scene'],['Order','sort_order']],
            'product-items': [['Code','product_code','mono'],['Product','product_name','strong'],['Category','category_slug'],['Type','product_type'],['Tagline','tagline','truncate']],
            'product-guides': [['Code','product_code','mono'],['Instructions','instructions','truncate'],['Specifications','specifications','truncate'],['Caution','caution','truncate'],['First aid','first_aid','truncate'],['Storage','storage','truncate']],
            'product-variants': [['Slug','slug','mono'],['Code','product_code','mono'],['Size','size_label'],['Manufactured','manufactured_on'],['Expires','expires_on'],['Order','sort_order']],
            'product-price': [['Variant slug','variant_slug','mono'],['Price','price'],['Currency','currency']],
            'services': [['Slug','slug','mono'],['Title','title','strong'],['Summary','summary','truncate']],
            'content-sections': [['ID','id','mono'],['Section Key','section_key','mono'],['Title','title','strong']],
            'employees': [['Employee ID','employee_id','mono'],['Name','name','strong'],['Position','position'],['Status','status','status']],
            'gallery-images': [['ID','id','mono'],['Title','title','strong'],['Location','location'],['Published','is_published','published']],
            'service-images': [['ID','id','mono'],['Service','service_slug','mono'],['Alt Text','alt_text','truncate'],['Caption','caption','truncate']],
            'social-reels': [['ID','id','mono'],['Title','title','strong'],['Published','is_published','published']],
            'audit-logs': [['Action','action','audit-action'],['Resource','resource','mono'],['Record','resource_id','mono'],['User','user_email'],['Date','created_at','datetime']],
            'users': [['ID','id','mono'],['Name','name','strong'],['Email','email'],['Role','role','role'],['Created','created_at','datetime']]
        };
        const deleteLabels = {
            'services': (record) => record.title || record.slug || record.id,
            'content-sections': (record) => record.title || record.section_key || record.id,
            'employees': (record) => record.name || record.employee_id || record.id,
            'gallery-images': (record) => record.title || record.id,
            'service-images': (record) => record.caption || record.alt_text || `#${record.id}`,
            'social-reels': (record) => record.title || record.id
        };
        renderTable(records, commonColumns[resource], deleteLabels[resource]
            ? { resource, deleteLabel: deleteLabels[resource] }
            : {});
        addUserButton.hidden = resource !== 'users' || session?.user.role !== 'superadmin';
    } catch (error) {
        showError(error.message);
    }
}
async function loadApiLogs(errorsOnly) {
    try {
        const records = await api('api-logs' + (errorsOnly ? '?errors=1' : ''));
        if (resourceFromLocation() !== 'api-logs') return;
        renderApiLogs(records, errorsOnly);
    } catch (error) {
        showError(error.message);
    }
}
async function loadApiControls() {
    try {
        const data = await api('system-controls');
        renderApiControls(data);
    } catch (error) {
        document.getElementById('controlsGrid').innerHTML = '';
        showError(error.message);
    }
}
function renderControlCard(control) {
    const key = control.key || '';
    const side = control.side || '';
    const label = control.label || key;
    const path = control.path || '';
    const ownBlocked = Boolean(control.blocked);
    const blockedByMaster = Boolean(control.blocked_by_master);
    const effectiveBlocked = Boolean(control.effective_blocked);
    const message = typeof control.message === 'string' ? control.message : '';
    const defaultMessage = control.default_message || '';
    const badge = effectiveBlocked
        ? badgeHtml(blockedByMaster ? 'Blocked by master' : 'Blocked', blockedByMaster ? 'warn' : 'danger')
        : badgeHtml('Active', 'success');
    const hint = control.is_master
        ? 'Default message for this side when an endpoint has no custom message.'
        : 'Shown when this endpoint is blocked. Leave empty to use the default.';
    const masterNote = blockedByMaster ? ' Currently blocked by the master switch for this side.' : '';
    const toggleDisabled = blockedByMaster && !ownBlocked;
    const toggleChecked = !effectiveBlocked;
    const toggleTitle = toggleDisabled
        ? 'Unblock the master switch first'
        : (toggleChecked ? `Turn off ${label} (block)` : `Turn on ${label} (unblock)`);
    const toggleNote = toggleDisabled ? 'Blocked by master' : (control.is_master ? 'Master switch' : '');
    const toggle = `<button type="button" class="control-toggle" role="switch" ` +
        `aria-checked="${toggleChecked ? 'true' : 'false'}" ` +
        `aria-label="${escapeAttr(`Toggle ${label}: ${toggleChecked ? 'On' : 'Off'}`)}" ` +
        `title="${escapeAttr(toggleTitle)}" ` +
        `data-control-key="${escapeAttr(key)}" data-side="${escapeAttr(side)}" data-label="${escapeAttr(label)}" ` +
        `data-path="${escapeAttr(path)}" data-master="${control.is_master ? '1' : '0'}" ` +
        `data-blocked="${ownBlocked ? '1' : '0'}"${toggleDisabled ? ' disabled' : ''}>` +
        `<span class="control-toggle-track" aria-hidden="true"><span class="control-toggle-thumb"></span></span>` +
        `<span class="control-toggle-state">${toggleChecked ? 'ON' : 'OFF'}</span>` +
    `</button>`;
    return `<article class="control-card${effectiveBlocked ? ' blocked' : ''}${control.is_master ? ' master' : ''}">` +
        `<div class="control-card-main">` +
            `<div class="control-card-head"><h3>${escapeHtml(label)}</h3>${badge}</div>` +
            `<code class="control-path">${escapeHtml(path)}</code>` +
            `<p>${escapeHtml(control.description || '')}</p>` +
            `<details class="control-message-details">` +
                `<summary>Custom message${message.trim() !== '' ? ' (set)' : ''}</summary>` +
                `<div class="control-message-body">` +
                    `<label class="control-message-field">Custom message` +
                        `<textarea class="control-message" rows="2" maxlength="500" placeholder="${escapeAttr(defaultMessage)}">${escapeHtml(message)}</textarea>` +
                        `<span class="control-message-hint">${escapeHtml(hint + masterNote)}</span>` +
                    `</label>` +
                    `<button type="button" class="control-save" data-save-key="${escapeAttr(key)}" data-label="${escapeAttr(label)}">Save message</button>` +
                `</div>` +
            `</details>` +
        `</div>` +
        `<div class="control-card-side">` +
            toggle +
            (toggleNote ? `<span class="control-toggle-note">${escapeHtml(toggleNote)}</span>` : '') +
        `</div>` +
    `</article>`;
}
function renderApiControls(states) {
    const controls = Array.isArray(states?.controls) ? states.controls : [];
    const sections = [
        {
            side: 'admin',
            title: 'Admin API',
            description: 'Use the ON/OFF switch on the right of each endpoint to block or allow it. Login, logout, and API Controls stay exempt from the master switch.'
        },
        {
            side: 'public',
            title: 'Public API (Frontend / Website)',
            description: 'Use the ON/OFF switch on the right of each endpoint to block or allow it. When off, visitors see the maintenance page and API clients get a 503 response with your custom message.'
        }
    ];
    document.getElementById('controlsGrid').innerHTML = sections.map((section) => {
        const items = controls.filter((control) => control.side === section.side);
        if (items.length === 0) return '';
        return `<section class="controls-section">` +
            `<div class="controls-section-head"><h2>${escapeHtml(section.title)}</h2>` +
            `<p>${escapeHtml(section.description)}</p></div>` +
            `<div class="controls-list">${items.map((control) => renderControlCard(control)).join('')}</div>` +
        `</section>`;
    }).join('');
}

function renderApiLogs(records, errorsOnly) {
    const headHtml = ['Time', 'Status', 'Method', 'Endpoint', 'Path', 'Error'].map((label) => `<th>${escapeHtml(label)}</th>`).join('');
    const renderRow = (record) => {
        const status = Number(record.status_code || 0);
        const tone = status >= 500 ? 'danger' : status >= 400 ? 'warn' : 'success';
        return `<tr>` +
            `<td>${renderDate(record.requested_at)}</td>` +
            `<td>${badgeHtml(status, tone)}</td>` +
            `<td>${renderCell(record.method, 'method')}</td>` +
            `<td>${renderCell(record.endpoint, 'mono')}</td>` +
            `<td>${renderCell(record.path, 'mono')}</td>` +
            `<td class="log-message">${renderCell(record.error_message, 'wrap')}</td>` +
            `</tr>`;
    };
    renderPagedTable(records, headHtml, renderRow, {
        emptyMessage: errorsOnly ? 'No API errors found.' : 'No API requests logged yet.',
        singular: 'request',
        plural: 'requests'
    });
}
const dashboardBasePath = (() => {
    const match = location.pathname.match(/^(.*\/administrator\/dashboard)(?:\/[^/]*)?\/?$/);
    return match ? match[1] : '/administrator/dashboard';
})();
function resourceFromLocation() {
    const match = location.pathname.match(/\/administrator\/dashboard\/([a-z-]+)\/?$/);
    return match ? match[1] : '';
}
function dashboardUrlFor(resource) {
    return resource ? `${dashboardBasePath}/${resource}` : dashboardBasePath;
}
async function selectView(button, options = {}) {
    const resource = button?.dataset.resource || '';
    addUserButton.hidden = true;
    if (userDialog.open) userDialog.close();
    document.querySelectorAll('.nav-button').forEach((item) => item.classList.remove('active'));
    if (button) button.classList.add('active');
    notice.classList.remove('show');
    document.getElementById('overviewWrap').hidden = resource !== '';
    document.getElementById('controlsWrap').hidden = resource !== 'api-controls';
    document.getElementById('tablePanel').hidden = resource === 'api-controls';
    document.getElementById('logFilterWrap').hidden = resource !== 'api-logs';
    const targetUrl = dashboardUrlFor(resource);
    if (options.push !== false && location.pathname !== targetUrl) {
        history.pushState({ resource }, '', targetUrl);
    }
    if (!resource) {
        document.getElementById('pageTitle').textContent = 'Dashboard Overview';
        await loadOverview();
    } else {
        await loadResource(resource);
    }
}
document.querySelectorAll('.nav-button').forEach((button) => {
    button.addEventListener('click', () => selectView(button));
});
const addUserButton = document.getElementById('addUserButton');
const userDialog = document.getElementById('userDialog');
const userForm = document.getElementById('userForm');
const userFormError = document.getElementById('userFormError');
const createUserButton = document.getElementById('createUserButton');
const cancelUserButton = document.getElementById('cancelUserButton');
const confirmPassword = document.getElementById('confirmUserPassword');
const newUserRole = document.getElementById('newUserRole');
const roleHint = document.getElementById('newUserRoleHint');
const defaultRoleHint = roleHint.textContent;
const roleDescriptions = {
    admin: 'Can view, add, edit and delete content, manage users and read logs.',
    editor: 'Can view, add, edit and delete content.',
    product_manager: 'Product tables only. Can view the catalog and add or edit product records.',
    product_encoder: 'Can view and add content.',
    viewer: 'Can view content only.'
};
newUserRole.addEventListener('change', () => {
    roleHint.textContent = roleDescriptions[newUserRole.value] || defaultRoleHint;
});
addUserButton.addEventListener('click', () => {
    hideToast();
    userDialog.showModal();
});
cancelUserButton.addEventListener('click', () => userDialog.close());
userDialog.addEventListener('cancel', (event) => {
    if (createUserButton.disabled) event.preventDefault();
});
userDialog.addEventListener('close', () => {
    userForm.reset();
    roleHint.textContent = defaultRoleHint;
    userFormError.hidden = true;
    userFormError.textContent = '';
});
userForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (createUserButton.disabled) return;
    userFormError.hidden = true;
    const data = Object.fromEntries(new FormData(userForm));
    if (data.password !== confirmPassword.value) {
        userFormError.textContent = 'Passwords do not match.';
        userFormError.hidden = false;
        confirmPassword.focus();
        return;
    }
    createUserButton.disabled = cancelUserButton.disabled = true;
    createUserButton.textContent = 'Creating...';
    try {
        const user = await apiSend('users', data);
        userDialog.close();
        showToast(`Created ${user.email} successfully.`, 'success');
    } catch (error) {
        userFormError.textContent = error.message;
        userFormError.hidden = false;
        return;
    } finally {
        createUserButton.disabled = cancelUserButton.disabled = false;
        createUserButton.textContent = 'Create User';
    }
    if (resourceFromLocation() === 'users') await loadResource('users');
});
document.getElementById('logErrorsOnly').addEventListener('change', () => {
    loadApiLogs(document.getElementById('logErrorsOnly').checked);
});
document.getElementById('tablePager').addEventListener('click', (event) => {
    const button = event.target.closest('.pager-button');
    if (!button || button.disabled) return;
    const nextPage = Number(button.dataset.page);
    if (!Number.isFinite(nextPage) || nextPage === tableState.page) return;
    tableState.page = nextPage;
    renderTablePage();
});
document.getElementById('tablePager').addEventListener('change', (event) => {
    if (event.target.id !== 'pageSizeSelect') return;
    const size = Number(event.target.value);
    if (!pageSizeOptions.includes(size)) return;
    localStorage.setItem(pageSizeStorageKey, String(size));
    tableState.pageSize = size;
    tableState.page = 1;
    renderTablePage();
});
document.getElementById('tableWrap').addEventListener('click', async (event) => {
    const button = event.target.closest('.row-delete');
    if (!button || button.disabled) return;
    const { resource, id, label } = button.dataset;
    if (!resource || !id) return;
    const name = label || id;
    if (!window.confirm(`Delete "${name}"? This action cannot be undone.`)) return;
    button.disabled = true;
    try {
        await apiDelete(`${resource}/${encodeURIComponent(id)}`);
        showToast(`Deleted "${name}" successfully.`, 'success', 4000);
        await loadResource(resource);
    } catch (error) {
        showError(error.message);
        showToast(error.message, 'error');
        button.disabled = false;
    }
});
const confirmModalEl = document.getElementById('confirmModal');
const confirmModalTitleEl = document.getElementById('confirmModalTitle');
const confirmModalMessageEl = document.getElementById('confirmModalMessage');
const confirmModalErrorEl = document.getElementById('confirmModalError');
const confirmModalNoEl = document.getElementById('confirmModalNo');
const confirmModalYesEl = document.getElementById('confirmModalYes');
let confirmModalResolver = null;
let confirmModalPreviousFocus = null;
let confirmModalBusy = false;
let confirmModalAction = null;
let confirmModalBusyLabel = 'Working...';
let confirmModalConfirmLabel = 'Confirm';
function setConfirmModalBusy(busy) {
    confirmModalBusy = busy;
    confirmModalNoEl.disabled = busy;
    confirmModalYesEl.disabled = busy;
    confirmModalYesEl.textContent = busy ? confirmModalBusyLabel : confirmModalConfirmLabel;
    confirmModalYesEl.setAttribute('aria-busy', busy ? 'true' : 'false');
}
function closeConfirmModal(result) {
    if (!confirmModalResolver) return;
    if (confirmModalBusy && result === false) return;
    const resolve = confirmModalResolver;
    confirmModalResolver = null;
    confirmModalAction = null;
    confirmModalBusy = false;
    confirmModalNoEl.disabled = false;
    confirmModalYesEl.disabled = false;
    confirmModalYesEl.textContent = confirmModalConfirmLabel;
    confirmModalYesEl.setAttribute('aria-busy', 'false');
    confirmModalEl.hidden = true;
    document.removeEventListener('keydown', handleConfirmModalKeydown);
    if (confirmModalPreviousFocus
        && confirmModalPreviousFocus.isConnected !== false
        && typeof confirmModalPreviousFocus.focus === 'function') {
        confirmModalPreviousFocus.focus();
    }
    confirmModalPreviousFocus = null;
    resolve(result);
}
function handleConfirmModalKeydown(event) {
    if (event.key === 'Escape') {
        event.preventDefault();
        closeConfirmModal(false);
    }
}
function openConfirmModal({
    title,
    message,
    confirmLabel = 'Confirm',
    tone = 'danger',
    busyLabel = 'Working...',
    onConfirm = null
}) {
    if (confirmModalResolver) closeConfirmModal(false);
    confirmModalPreviousFocus = document.activeElement;
    confirmModalTitleEl.textContent = title;
    confirmModalMessageEl.textContent = message;
    confirmModalConfirmLabel = confirmLabel;
    confirmModalBusyLabel = busyLabel || confirmLabel;
    confirmModalBusy = false;
    confirmModalAction = typeof onConfirm === 'function' ? onConfirm : null;
    confirmModalYesEl.textContent = confirmLabel;
    confirmModalNoEl.disabled = false;
    confirmModalYesEl.disabled = false;
    confirmModalYesEl.setAttribute('aria-busy', 'false');
    confirmModalEl.dataset.tone = tone;
    confirmModalErrorEl.hidden = true;
    confirmModalErrorEl.textContent = '';
    confirmModalEl.hidden = false;
    document.addEventListener('keydown', handleConfirmModalKeydown);
    confirmModalYesEl.focus();
    return new Promise((resolve) => {
        confirmModalResolver = resolve;
    });
}
async function handleConfirmModalConfirm() {
    if (confirmModalBusy || !confirmModalResolver) return;
    if (!confirmModalAction) {
        closeConfirmModal(true);
        return;
    }
    confirmModalErrorEl.hidden = true;
    confirmModalErrorEl.textContent = '';
    setConfirmModalBusy(true);
    try {
        await confirmModalAction();
        setConfirmModalBusy(false);
        closeConfirmModal(true);
    } catch (error) {
        setConfirmModalBusy(false);
        confirmModalErrorEl.textContent = error?.message || 'Request failed. Please try again.';
        confirmModalErrorEl.hidden = false;
        confirmModalYesEl.focus();
    }
}
confirmModalNoEl.addEventListener('click', () => closeConfirmModal(false));
confirmModalYesEl.addEventListener('click', handleConfirmModalConfirm);
confirmModalEl.addEventListener('click', (event) => {
    if (event.target === confirmModalEl) closeConfirmModal(false);
});
function controlMessageFor(button) {
    const card = button.closest('.control-card');
    const textarea = card ? card.querySelector('.control-message') : null;
    return textarea ? textarea.value : null;
}
function blockDialogFor({ key, side, isMaster, label, path }) {
    let message;
    if (key === 'admin:login') {
        message = `All non-superadmin requests to ${path} will return 503 Service Unavailable with your custom message. Superadmin login stays exempt so you can always sign in to unblock it.`;
    } else if (isMaster) {
        message = side === 'admin'
            ? 'All protected admin endpoints will return 503 Service Unavailable until unblocked. Login, logout, and API Controls stay exempt.'
            : 'All public endpoints will return 503 and website visitors will see the maintenance page with your custom message until unblocked.';
    } else if (side === 'admin') {
        message = `${path} will return 503 Service Unavailable with your custom message until unblocked.`;
    } else {
        message = `${path} will return 503 and website visitors will see the maintenance page with your custom message until unblocked.`;
    }
    return { title: `Block ${label}?`, message, tone: 'danger' };
}
function unblockDialogFor({ side, isMaster, label, path }) {
    let message;
    if (isMaster) {
        message = side === 'admin'
            ? 'All admin endpoints will be available again immediately. Individual endpoint blocks still apply.'
            : 'The public API will be available again immediately. Individual endpoint blocks still apply.';
    } else {
        message = `${path || label} requests will be allowed again immediately.`;
    }
    return { title: `Unblock ${label}?`, message, tone: 'success' };
}
document.getElementById('controlsWrap').addEventListener('click', async (event) => {
    const saveButton = event.target.closest('[data-save-key]');
    if (saveButton && !saveButton.disabled) {
        const key = saveButton.dataset.saveKey;
        const label = saveButton.dataset.label || key;
        const message = controlMessageFor(saveButton);
        if (message === null) return;
        saveButton.disabled = true;
        try {
            const data = await apiSend('system-controls', { key, message });
            renderApiControls(data);
            showToast(message.trim() === '' ? `${label} message reset to default.` : `${label} message saved.`, 'success', 4000);
        } catch (error) {
            showError(error.message);
            showToast(error.message, 'error');
            saveButton.disabled = false;
        }
        return;
    }

    const button = event.target.closest('.control-toggle');
    if (!button || button.disabled) return;
    const key = button.dataset.controlKey;
    const side = button.dataset.side;
    const label = button.dataset.label || key;
    const path = button.dataset.path || '';
    const isMaster = button.dataset.master === '1';
    const nextBlocked = button.dataset.blocked !== '1';
    const message = controlMessageFor(button);
    const dialog = nextBlocked
        ? blockDialogFor({ key, side, isMaster, label, path })
        : unblockDialogFor({ side, isMaster, label, path });
    openConfirmModal({
        ...dialog,
        busyLabel: nextBlocked ? 'Blocking...' : 'Unblocking...',
        onConfirm: async () => {
            button.disabled = true;
            try {
                const payload = { key, blocked: nextBlocked };
                if (message !== null) payload.message = message;
                const data = await apiSend('system-controls', payload);
                renderApiControls(data);
                showToast(`${label} ${nextBlocked ? 'blocked' : 'unblocked'} successfully.`, 'success', 4000);
            } catch (error) {
                button.disabled = false;
                throw error;
            }
        }
    });
});

document.getElementById('metrics').addEventListener('click', (event) => {
    if (event.target.closest('.api-logs-link')) {
        const navButton = document.querySelector('.nav-button[data-resource="api-logs"]');
        if (navButton) selectView(navButton);
        return;
    }
    const apiRow = event.target.closest('.api-row.clickable');
    if (apiRow) {
        const navButton = document.querySelector(`.nav-button[data-resource="${apiRow.dataset.resource}"]`);
        if (navButton) selectView(navButton);
        return;
    }
    const card = event.target.closest('.metric.clickable');
    if (!card) return;
    const navButton = document.querySelector(`.nav-button[data-resource="${card.dataset.resource}"]`);
    if (navButton) selectView(navButton);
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
        location.replace('/administrator/login?logged_out=1');
    }
});
let sessionCheckTimer;
let sessionCheckInFlight = false;
async function checkSession() {
    if (!session || sessionCheckInFlight) return;
    sessionCheckInFlight = true;
    try {
        await api('');
    } catch (_) {
    } finally {
        sessionCheckInFlight = false;
    }
    scheduleSessionCheck();
}
function scheduleSessionCheck() {
    clearTimeout(sessionCheckTimer);
    if (document.visibilityState === 'visible') {
        sessionCheckTimer = setTimeout(checkSession, 2000);
    }
}
document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'visible') {
        checkSession();
    } else {
        clearTimeout(sessionCheckTimer);
    }
});
window.addEventListener('popstate', () => {
    const resource = resourceFromLocation();
    const button = resource
        ? document.querySelector(`.nav-button[data-resource="${resource}"]`)
        : document.querySelector('.nav-button:not([data-resource])');
    if (button) {
        selectView(button, { push: false });
        return;
    }
    history.replaceState({}, '', dashboardBasePath);
    const overviewButton = document.querySelector('.nav-button:not([data-resource])');
    if (overviewButton) selectView(overviewButton, { push: false });
});
window.addEventListener('storage', (event) => {
    if (event.key === null || event.key === sessionKey) {
        if (!event.newValue) {
            clearTimeout(sessionCheckTimer);
            location.replace('/administrator/login?session_ended=1');
        }
    }
});
scheduleSessionCheck();
const initialResource = resourceFromLocation();
let initialButton = initialResource
    ? document.querySelector(`.nav-button[data-resource="${initialResource}"]`)
    : document.querySelector('.nav-button:not([data-resource])');
if (!initialButton) {
    history.replaceState({}, '', dashboardBasePath);
    initialButton = document.querySelector('.nav-button:not([data-resource])');
}
selectView(initialButton, { push: false });
</script>
<?php endif; ?>
</body>
</html>
