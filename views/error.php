<?php
/**
 * @var array{code:int,status_text:string,title:string,description:string,hint:string,message:string,method:string,url:string,time:string} $error
 */
$e = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $e($error['status_text']); ?> - TechnoShine</title>
    <script>
    (function () {
        var saved = null;
        try { saved = localStorage.getItem('technoshine_theme'); } catch (_) {}
        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.dataset.theme = saved || (prefersDark ? 'dark' : 'light');
    })();
    </script>
    <style>
        :root { font-family: Inter, Segoe UI, Arial, sans-serif; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }
        button { font: inherit; border: 0; cursor: pointer; }
        .error-shell {
            --bg-a: #e4efff; --bg-b: #ffffff; --bg-c: #e2f7f0;
            --orb-1: rgba(22,119,255,.22); --orb-2: rgba(20,184,166,.18);
            --card-bg: rgba(255,255,255,.88); --card-border: rgba(255,255,255,.75);
            --card-shadow: 0 24px 70px rgba(27,59,111,.16);
            --text: #172033; --muted: #6b7890;
            --accent: #1677ff; --accent-2: #0b5fe0; --accent-ring: rgba(22,119,255,.16);
            --code-a: #ff7a59; --code-b: #e5484d;
            --message-bg: #fff1f0; --message-text: #b42318; --message-border: #ffd6d2;
            --detail-bg: #f7faff; --detail-border: #dbe3ef;
            --hint-bg: #f0f7ff; --hint-border: #bcd8ff;
            --toggle-bg: rgba(255,255,255,.8); --toggle-border: #dbe3ef; --toggle-icon: #3d4a61;
            min-height: 100vh; display: grid; place-items: center; padding: 24px; color: var(--text);
            background:
                radial-gradient(620px 420px at 12% 12%, var(--orb-1), transparent 62%),
                radial-gradient(540px 400px at 88% 88%, var(--orb-2), transparent 62%),
                linear-gradient(135deg, var(--bg-a) 0%, var(--bg-b) 55%, var(--bg-c) 100%);
            transition: background .3s ease, color .3s ease;
        }
        html[data-theme="dark"] .error-shell {
            color-scheme: dark;
            --bg-a: #0a1222; --bg-b: #0d1628; --bg-c: #08141a;
            --orb-1: rgba(56,139,253,.20); --orb-2: rgba(45,212,191,.13);
            --card-bg: rgba(17,26,46,.84); --card-border: rgba(255,255,255,.08);
            --card-shadow: 0 28px 80px rgba(0,0,0,.55);
            --text: #e8eef9; --muted: #92a0b8;
            --accent: #4d9fff; --accent-2: #2f7df0; --accent-ring: rgba(77,159,255,.22);
            --code-a: #ff8a7a; --code-b: #ff5c52;
            --message-bg: rgba(248,81,73,.12); --message-text: #ffb4ae; --message-border: rgba(248,81,73,.3);
            --detail-bg: rgba(9,15,29,.72); --detail-border: #24314a;
            --hint-bg: rgba(56,139,253,.10); --hint-border: rgba(77,159,255,.35);
            --toggle-bg: rgba(17,26,46,.82); --toggle-border: rgba(255,255,255,.12); --toggle-icon: #dbe6f7;
        }
        .theme-toggle { position: fixed; top: 22px; right: 22px; width: 44px; height: 44px; border-radius: 12px;
            display: grid; place-items: center; background: var(--toggle-bg); border: 1px solid var(--toggle-border);
            color: var(--toggle-icon); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            transition: transform .15s ease, background .3s ease, border-color .3s ease, color .3s ease; }
        .theme-toggle:hover { transform: translateY(-1px) scale(1.05); color: var(--accent); }
        .theme-toggle svg { width: 20px; height: 20px; }
        html[data-theme="dark"] .theme-toggle .icon-moon,
        html:not([data-theme="dark"]) .theme-toggle .icon-sun { display: none; }
        .error-card { position: relative; width: min(560px, 100%); background: var(--card-bg);
            border: 1px solid var(--card-border); border-radius: 22px; box-shadow: var(--card-shadow);
            padding: 34px 34px 30px; backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);
            transition: background .3s ease, border-color .3s ease, box-shadow .3s ease; }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; }
        .brand-mark { width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center;
            color: #fff; background: linear-gradient(135deg, #3b9dff, #1677ff 55%, #0b5fe0);
            font-weight: 800; font-size: 20px; box-shadow: 0 8px 20px rgba(22,119,255,.35); }
        .brand-text { display: flex; flex-direction: column; line-height: 1.25; }
        .brand-text strong { font-size: 17px; }
        .brand-text span { font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase;
            color: var(--muted); }
        .error-code { font-size: clamp(64px, 14vw, 92px); font-weight: 800; line-height: 1; letter-spacing: -.04em;
            background: linear-gradient(135deg, var(--code-a), var(--code-b));
            -webkit-background-clip: text; background-clip: text; color: transparent; margin-bottom: 4px; }
        h1 { margin: 0 0 12px; font-size: 24px; letter-spacing: -.02em; }
        .error-message { margin: 0 0 8px; padding: 11px 13px; border-radius: 10px; background: var(--message-bg);
            border: 1px solid var(--message-border); color: var(--message-text); font-weight: 700;
            font-size: 14px; line-height: 1.45; word-break: break-word; }
        .error-description { margin: 0 0 16px; color: var(--muted); font-size: 14px; line-height: 1.5; }
        .details { display: grid; gap: 8px; margin: 0 0 14px; }
        .details div { display: flex; gap: 12px; align-items: baseline; padding: 9px 12px; border-radius: 10px;
            background: var(--detail-bg); border: 1px solid var(--detail-border); font-size: 13px; }
        .details dt { flex: 0 0 108px; color: var(--muted); font-weight: 700; }
        .details dd { margin: 0; font-weight: 600; word-break: break-all; }
        .hint { padding: 12px 14px; border-radius: 12px; background: var(--hint-bg);
            border: 1px dashed var(--hint-border); font-size: 13.5px; }
        .hint strong { display: block; margin-bottom: 4px; }
        .hint p { margin: 0; color: var(--muted); line-height: 1.55; }
        .actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 18px; }
        .actions button, .actions a { display: grid; place-items: center; height: 46px; border-radius: 10px;
            font-weight: 800; font-size: 14px; text-decoration: none; transition: transform .15s ease, filter .2s ease; }
        .actions .primary { color: #fff; background: linear-gradient(135deg, var(--accent), var(--accent-2));
            box-shadow: 0 10px 24px rgba(22,119,255,.30); }
        .actions .primary:hover { filter: brightness(1.06); transform: translateY(-1px); }
        .actions .secondary { color: var(--text); background: var(--detail-bg); border: 1px solid var(--detail-border); }
        .actions .secondary:hover { border-color: var(--accent); color: var(--accent); }
        @media (max-width: 560px) {
            .error-shell { padding: 76px 16px 24px; }
            .theme-toggle { top: 16px; right: 16px; }
            .error-card { padding: 26px 20px 22px; }
            .details div { flex-direction: column; gap: 2px; }
            .details dt { flex: none; }
            .actions { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<main class="error-shell">
    <button id="themeToggle" class="theme-toggle" type="button" aria-label="Toggle dark mode" title="Toggle dark mode">
        <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
    </button>
    <section class="error-card">
        <div class="brand">
            <div class="brand-mark">TS</div>
            <div class="brand-text"><strong>TechnoShine</strong><span>Error Report</span></div>
        </div>
        <div class="error-code"><?php echo $e((string) $error['code']); ?></div>
        <h1><?php echo $e($error['title']); ?></h1>
        <p class="error-message"><?php echo $e($error['message']); ?></p>
        <p class="error-description"><?php echo $e($error['description']); ?></p>
        <dl class="details">
            <div><dt>Status</dt><dd><?php echo $e($error['status_text']); ?></dd></div>
            <div><dt>Method</dt><dd><?php echo $e($error['method']); ?></dd></div>
            <div><dt>Requested URL</dt><dd><?php echo $e($error['url']); ?></dd></div>
            <div><dt>Time</dt><dd><?php echo $e($error['time']); ?></dd></div>
        </dl>
        <div class="hint">
            <strong>What to check</strong>
            <p><?php echo $e($error['hint']); ?></p>
        </div>
        <div class="actions">
            <button id="backButton" class="primary" type="button">Go back</button>
            <a class="secondary" href="/administrator/login">Admin portal</a>
        </div>
    </section>
</main>
<script>
document.getElementById('themeToggle').addEventListener('click', () => {
    const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = next;
    localStorage.setItem('technoshine_theme', next);
});
document.getElementById('backButton').addEventListener('click', () => {
    if (history.length > 1) {
        history.back();
    } else {
        location.href = '/administrator/login';
    }
});
</script>
</body>
</html>
