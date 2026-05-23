<?php
  session_start();
  $isIndex = 1;
  if(array_key_exists('teacher_id',$_SESSION) && isset($_SESSION['teacher_id'])) {
    header('Location: teacher.php');
  } else {
    if(!$isIndex) header('Location: index.php');
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attendance System — Faculty Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/login.js"></script>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --ink:        #0d1b2a;
      --ink-mid:    #344861;
      --ink-soft:   #7a8fa6;
      --line:       #d8e2ec;
      --bg:         #f0f4f8;
      --surface:    #ffffff;
      --accent:     #1c6ef3;
      --accent-dk:  #1455cc;
      --accent-lt:  #e8f0fe;
      --success:    #14a368;
      --danger:     #d94040;
      --warn:       #e07b1a;
      --panel-w:    420px;
      --left-bg:    var(--ink);
    }

    /* Dark theme overrides (toggle with data-theme="dark" on <html>) */
    [data-theme="dark"] {
      --ink:        #e6eef8;
      --ink-mid:    #cbd7e6;
      --ink-soft:   #9fb0c9;
      --line:       #1b2a3a;
      --bg:         #07121a;
      --surface:    #0b1720;
      --accent:     #74a6ff;
      --accent-dk:  #4d7be6;
      --accent-lt:  #071827;
      --success:    #17c38a;
      --danger:     #ff6b6b;
      --warn:       #f2a84b;
      --left-bg:    #071827;
    }

    html, body {
      height: 100%;
      font-family: 'DM Sans', sans-serif;
      background: var(--bg);
      color: var(--ink);
    }

    /* ── LAYOUT ─────────────────────────────────── */
    .page-wrap {
      min-height: 100vh;
      display: grid;
      grid-template-columns: 1fr var(--panel-w);
    }

    /* ── LEFT PANE ──────────────────────────────── */
    .left-pane {
      position: relative;
      overflow: hidden;
      background: var(--left-bg);
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 52px 56px;
    }
    .left-pane::before {
      content: '';
      position: absolute;
      inset: 0;
      background:
        radial-gradient(ellipse 80% 60% at 20% -10%, rgba(28,110,243,0.55) 0%, transparent 60%),
        radial-gradient(ellipse 60% 50% at 90% 110%, rgba(28,110,243,0.25) 0%, transparent 55%);
      pointer-events: none;
    }

    /* Dark-mode-specific dimming for left-pane overlays */
    [data-theme="dark"] .left-pane::before {
      background:
        radial-gradient(ellipse 80% 60% at 20% -10%, rgba(116,166,255,0.12) 0%, transparent 60%),
        radial-gradient(ellipse 60% 50% at 90% 110%, rgba(116,166,255,0.06) 0%, transparent 55%);
    }

    /* animated dot-grid */
    .dot-grid {
      position: absolute;
      inset: 0;
      background-image: radial-gradient(circle, rgba(255,255,255,0.10) 1px, transparent 1px);
      background-size: 32px 32px;
      animation: drift 22s linear infinite;
    }

    /* subtler dot-grid for dark theme */
    [data-theme="dark"] .dot-grid {
      background-image: radial-gradient(circle, rgba(255,255,255,0.04) 1px, transparent 1px);
    }

    @keyframes drift {
      from { background-position: 0 0; }
      to   { background-position: 32px 32px; }
    }

    .left-content {
      position: relative;
      z-index: 2;
    }

    .brand-logo {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 64px;
      text-decoration: none;
    }

    .brand-logo-icon {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: var(--accent);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
    }

    .brand-logo-name {
      font-family: 'DM Serif Display', serif;
      font-size: 20px;
      color: #fff;
      letter-spacing: 0.2px;
    }

    .left-headline {
      font-family: 'DM Serif Display', serif;
      font-size: clamp(32px, 3.5vw, 52px);
      line-height: 1.13;
      color: #fff;
      margin-bottom: 22px;
    }

    .left-headline em {
      font-style: italic;
      color: #7db5ff;
    }

    .left-sub {
      font-size: 15px;
      color: rgba(255,255,255,0.62);
      line-height: 1.65;
      max-width: 380px;
      margin-bottom: 48px;
    }

    .stats-row {
      display: flex;
      gap: 28px;
    }

    .stat-chip {
      background: rgba(255,255,255,0.07);
      border: 1px solid rgba(255,255,255,0.12);
      border-radius: 10px;
      padding: 14px 20px;
    }

    .stat-chip strong {
      display: block;
      font-size: 22px;
      font-family: 'DM Serif Display', serif;
      color: #fff;
      line-height: 1.1;
    }

    .stat-chip span {
      font-size: 11px;
      letter-spacing: 0.6px;
      text-transform: uppercase;
      color: rgba(255,255,255,0.45);
    }

    /* ── RIGHT PANE ─────────────────────────────── */
    .right-pane {
      background: var(--surface);
      display: flex;
      flex-direction: column;
      justify-content: center;
      overflow-y: auto;
      position: relative;
    }

    /* Theme toggle button */
    .theme-toggle {
      position: absolute;
      top: 12px;
      right: 12px;
      background: transparent;
      border: none;
      cursor: pointer;
      font-size: 18px;
      line-height: 1;
      padding: 6px 8px;
      border-radius: 6px;
      color: var(--ink-soft);
    }
    .theme-toggle:hover { color: var(--accent); }

    /* thin accent stripe at top */
    .right-pane::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--accent) 0%, #7db5ff 100%);
    }

    .auth-inner {
      padding: 48px 44px 52px;
    }

    /* ── TOAST ──────────────────────────────────── */
    .toast-area {
      margin-bottom: 24px;
    }

    .toast-msg {
      display: none;
      border-radius: 8px;
      padding: 12px 14px;
      font-size: 13.5px;
      font-weight: 500;
      line-height: 1.45;
      border: 1px solid transparent;
      position: relative;
    }

    .toast-msg.show { display: flex; align-items: flex-start; gap: 10px; }
    .toast-msg.t-warn   { background: #fff8ef; border-color: #f6d28e; color: var(--warn); }
    .toast-msg.t-danger { background: #fff0f0; border-color: #f4b3b3; color: var(--danger); }
    .toast-msg.t-ok     { background: #edfaf4; border-color: #a2e2c4; color: var(--success); }

    .toast-icon { font-size: 15px; flex-shrink: 0; margin-top: 1px; }

    .toast-close {
      margin-left: auto;
      background: none;
      border: none;
      cursor: pointer;
      font-size: 16px;
      color: inherit;
      opacity: 0.55;
      line-height: 1;
      padding: 0;
      flex-shrink: 0;
    }

    .toast-close:hover { opacity: 1; }

    /* ── TABS ───────────────────────────────────── */
    .auth-tabs {
      display: flex;
      border-bottom: 2px solid var(--line);
      margin-bottom: 30px;
    }

    .auth-tab {
      flex: 1;
      background: none;
      border: none;
      cursor: pointer;
      padding: 11px 0 13px;
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      font-weight: 500;
      color: var(--ink-soft);
      letter-spacing: 0.2px;
      position: relative;
      transition: color 0.2s;
    }

    .auth-tab::after {
      content: '';
      position: absolute;
      bottom: -2px; left: 50%; right: 50%;
      height: 2px;
      background: var(--accent);
      transition: left 0.25s ease, right 0.25s ease;
    }

    .auth-tab.active {
      color: var(--ink);
    }

    .auth-tab.active::after {
      left: 0; right: 0;
    }

    /* ── PANEL ──────────────────────────────────── */
    .auth-panel { display: none; }
    .auth-panel.active { display: block; }

    .panel-title {
      font-family: 'DM Serif Display', serif;
      font-size: 26px;
      color: var(--ink);
      margin-bottom: 6px;
    }

    .panel-sub {
      font-size: 13.5px;
      color: var(--ink-soft);
      margin-bottom: 28px;
    }

    /* ── FORM ───────────────────────────────────── */
    .field {
      margin-bottom: 18px;
    }

    .field label {
      display: block;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      color: var(--ink-mid);
      margin-bottom: 6px;
    }

    .field-wrap {
      position: relative;
    }

    .field-icon {
      position: absolute;
      left: 13px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--ink-soft);
      font-size: 14px;
      pointer-events: none;
    }

    .field input {
      width: 100%;
      height: 46px;
      border: 1.5px solid var(--line);
      border-radius: 8px;
      padding: 0 42px 0 38px;
      font-family: 'DM Sans', sans-serif;
      font-size: 14.5px;
      color: var(--ink);
      background: var(--bg);
      outline: none;
      transition: border-color 0.18s, box-shadow 0.18s, background 0.18s;
    }

    .field input:focus {
      border-color: var(--accent);
      background: #fff;
      box-shadow: 0 0 0 3px rgba(28,110,243,0.10);
    }

    .field input::placeholder { color: var(--ink-soft); }

    .eye-btn {
      position: absolute;
      right: 0; top: 0; bottom: 0;
      width: 42px;
      background: none;
      border: none;
      cursor: pointer;
      color: var(--ink-soft);
      font-size: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: color 0.15s;
    }

    .eye-btn:hover { color: var(--accent); }

    .help-text {
      font-size: 11.5px;
      color: var(--ink-soft);
      margin-top: 5px;
    }

    /* ── SUBMIT ─────────────────────────────────── */
    .submit-btn {
      width: 100%;
      height: 48px;
      border: none;
      border-radius: 8px;
      background: var(--accent);
      color: #fff;
      font-family: 'DM Sans', sans-serif;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      letter-spacing: 0.2px;
      margin-top: 6px;
      transition: background 0.18s, transform 0.12s, box-shadow 0.18s;
      box-shadow: 0 2px 12px rgba(28,110,243,0.28);
    }

    .submit-btn:hover {
      background: var(--accent-dk);
      box-shadow: 0 4px 18px rgba(28,110,243,0.38);
    }

    .submit-btn:active { transform: translateY(1px); }

    .submit-btn:disabled {
      opacity: 0.65;
      cursor: wait;
    }

    /* ── DIVIDER ────────────────────────────────── */
    .divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 22px 0;
    }

    .divider::before, .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--line);
    }

    .divider span {
      font-size: 11.5px;
      color: var(--ink-soft);
      letter-spacing: 0.3px;
    }

    /* ── STUDENT LINK ───────────────────────────── */
    .student-link {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      height: 46px;
      border-radius: 8px;
      border: 1.5px solid var(--line);
      background: var(--bg);
      color: var(--ink-mid);
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      font-weight: 500;
      text-decoration: none;
      transition: border-color 0.18s, color 0.18s, background 0.18s;
    }

    .student-link:hover {
      border-color: var(--accent);
      color: var(--accent);
      background: var(--accent-lt);
      text-decoration: none;
    }

    .student-link .glyphicon {
      font-size: 13px;
    }

    /* ── RESPONSIVE ─────────────────────────────── */
    @media (max-width: 860px) {
      .page-wrap {
        grid-template-columns: 1fr;
        grid-template-rows: auto 1fr;
      }
      .left-pane {
        padding: 36px 28px 32px;
        min-height: auto;
      }
      .left-pane::before {
        background: radial-gradient(ellipse 100% 160% at 50% -30%, rgba(28,110,243,0.55) 0%, transparent 60%);
      }
      .stats-row { gap: 14px; }
      .right-pane::before { display: none; }
      .auth-inner { padding: 36px 24px 44px; }
    }
  </style>
</head>
<body>

<div class="page-wrap">

  <!-- ── LEFT ───────────────────────────────── -->
  <div class="left-pane">
    <div class="dot-grid"></div>
    <div class="left-content">

      <a href="index.php" class="brand-logo">
        <div class="brand-logo-icon"></div>
        <span class="brand-logo-name">AttendanceIQ</span>
      </a>

      <h1 class="left-headline">
        Track every<br>session,<br><em>effortlessly.</em>
      </h1>
      <p class="left-sub">
        A smarter way for faculty to manage attendance records, monitor class participation, and share insights with students — all in one place.
      </p>

      <div class="stats-row">
        <div class="stat-chip">
          <strong>Real-time</strong>
          <span>Attendance Logs</span>
        </div>
        <div class="stat-chip">
          <strong>Instant</strong>
          <span>Student Reports</span>
        </div>
        <div class="stat-chip">
          <strong>Secure</strong>
          <span>Encrypted Auth</span>
        </div>
      </div>

    </div>
  </div>

  <!-- ── RIGHT ──────────────────────────────── -->
  <div class="right-pane">
    <button id="theme-toggle" class="theme-toggle" title="Toggle dark / light theme">🌙</button>
    <div class="auth-inner">

      <div class="toast-area">
        <div class="toast-msg t-warn" id="toast">
          <span class="toast-icon">⚠</span>
          <span class="toast-text"></span>
          <button class="toast-close" onclick="hideToast()">×</button>
        </div>
      </div>

      <div class="auth-tabs">
        <button class="auth-tab active" data-panel="login">Sign In</button>
        <button class="auth-tab" data-panel="signup">Create Account</button>
      </div>

      <!-- LOGIN -->
      <div class="auth-panel active" id="panel-login">
        <p class="panel-title">Welcome back</p>
        <p class="panel-sub">Sign in to your faculty account to continue.</p>

        <form id="login" autocomplete="off">
          <div class="field">
            <label>Email Address</label>
            <div class="field-wrap">
              <span class="field-icon glyphicon glyphicon-envelope"></span>
              <input type="email" name="email" placeholder="you@university.edu" autocomplete="username">
            </div>
          </div>
          <div class="field">
            <label>Password</label>
            <div class="field-wrap">
              <span class="field-icon glyphicon glyphicon-lock"></span>
              <input type="password" name="password" id="lp" placeholder="Your password" autocomplete="current-password">
              <button type="button" class="eye-btn" data-target="lp">
                <span class="glyphicon glyphicon-eye-open"></span>
              </button>
            </div>
          </div>
          <button type="submit" class="submit-btn">Sign In</button>
        </form>

        <div class="divider"><span>or</span></div>
        <a href="student.php" class="student-link">
          <span class="glyphicon glyphicon-user"></span>
          Access as Student
        </a>
      </div>

      <!-- SIGNUP -->
      <div class="auth-panel" id="panel-signup">
        <p class="panel-title">Create account</p>
        <p class="panel-sub">Register a new faculty account below.</p>

        <form id="signup" autocomplete="off">
          <div class="field">
            <label>Full Name</label>
            <div class="field-wrap">
              <span class="field-icon glyphicon glyphicon-user"></span>
              <input type="text" name="name" placeholder="Dr. Full Name">
            </div>
          </div>
          <div class="field">
            <label>Phone Number</label>
            <div class="field-wrap">
              <span class="field-icon glyphicon glyphicon-phone"></span>
              <input type="text" name="phone" placeholder="10-digit number">
            </div>
          </div>
          <div class="field">
            <label>Email Address</label>
            <div class="field-wrap">
              <span class="field-icon glyphicon glyphicon-envelope"></span>
              <input type="email" name="email" placeholder="you@university.edu" autocomplete="username">
            </div>
          </div>
          <div class="field">
            <label>Password</label>
            <div class="field-wrap">
              <span class="field-icon glyphicon glyphicon-lock"></span>
              <input type="password" name="password" id="sp" placeholder="Min. 6 characters" autocomplete="new-password">
              <button type="button" class="eye-btn" data-target="sp">
                <span class="glyphicon glyphicon-eye-open"></span>
              </button>
            </div>
            <p class="help-text">Must be at least 6 characters long.</p>
          </div>
          <div class="field">
            <label>Confirm Password</label>
            <div class="field-wrap">
              <span class="field-icon glyphicon glyphicon-lock"></span>
              <input type="password" name="password2" id="sp2" placeholder="Repeat password" autocomplete="new-password">
              <button type="button" class="eye-btn" data-target="sp2">
                <span class="glyphicon glyphicon-eye-open"></span>
              </button>
            </div>
          </div>
          <button type="submit" class="submit-btn">Create Account</button>
        </form>

        <div class="divider"><span>or</span></div>
        <a href="student.php" class="student-link">
          <span class="glyphicon glyphicon-user"></span>
          Access as Student
        </a>
      </div>

    </div>
  </div><!-- right-pane -->
</div>

<script>
/* ── Tabs ───────────────────────────── */
document.querySelectorAll('.auth-tab').forEach(function(tab) {
  tab.addEventListener('click', function() {
    var target = this.dataset.panel;
    document.querySelectorAll('.auth-tab').forEach(function(t){ t.classList.remove('active'); });
    document.querySelectorAll('.auth-panel').forEach(function(p){ p.classList.remove('active'); });
    this.classList.add('active');
    document.getElementById('panel-' + target).classList.add('active');
    hideToast();
  });
});

/* ── Password Toggle ─────────────────── */
document.querySelectorAll('.eye-btn').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var input = document.getElementById(this.dataset.target);
    var icon  = this.querySelector('.glyphicon');
    if (input.type === 'password') {
      input.type = 'text';
      icon.className = 'glyphicon glyphicon-eye-close';
    } else {
      input.type = 'password';
      icon.className = 'glyphicon glyphicon-eye-open';
    }
  });
});

/* ── Toast helpers ───────────────────── */
function showToast(msg, type) {
  var toast = document.getElementById('toast');
  toast.className = 'toast-msg show ' + (type || 't-warn');
  toast.querySelector('.toast-icon').textContent = type === 't-ok' ? '✓' : type === 't-danger' ? '✕' : '⚠';
  toast.querySelector('.toast-text').innerHTML = msg;
  toast.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function hideToast() {
  document.getElementById('toast').className = 'toast-msg t-warn';
}

/* ── Override login.js alert calls with our toast ── */
window.showToast = showToast;
window.hideToast = hideToast;
</script>

<script>
// Theme toggle: persists in localStorage and respects system preference
(function(){
  var btn = document.getElementById('theme-toggle');
  function applyTheme(t) {
    if(t === 'dark') {
      document.documentElement.setAttribute('data-theme','dark');
      if(btn) btn.textContent = '☀️';
    } else {
      document.documentElement.removeAttribute('data-theme');
      if(btn) btn.textContent = '🌙';
    }
    try { localStorage.setItem('theme', t); } catch(e) {}
  }
  if(!btn) return;
  btn.addEventListener('click', function(){
    var cur = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    applyTheme(cur);
  });
  var saved = null;
  try { saved = localStorage.getItem('theme'); } catch(e) {}
  if(saved) applyTheme(saved);
  else {
    var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyTheme(prefersDark ? 'dark' : 'light');
  }
})();
</script>

<!-- hidden alert element that login.js writes to — we read it and show our own toast -->
<div class="alert alert-warning hidden" style="display:none !important;">
  <span></span>
</div>

</body>
</html>
