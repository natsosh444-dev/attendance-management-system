<?php
  session_start();
  $isIndex = 0;
  if(!(array_key_exists('teacher_id',$_SESSION) && isset($_SESSION['teacher_id']))) {
    session_destroy();
    if(!$isIndex) header('Location: index.php');
  }
?>
<?php include 'php/node_class.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — AttendanceIQ</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/teacher.js"></script>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --ink:        #0a1628;
      --ink-mid:    #2d4057;
      --ink-soft:   #7a8fa6;
      --line:       #1e3351;
      --line-lt:    #243d5e;
      --bg:         #0d1f35;
      --surface:    #122338;
      --surface-hi: #172d47;
      --accent:     #3b82f6;
      --accent-dk:  #2563eb;
      --accent-glow:rgba(59,130,246,0.28);
      --accent-lt:  rgba(59,130,246,0.12);
      --teal:       #14b8a6;
      --teal-lt:    rgba(20,184,166,0.12);
      --amber:      #f59e0b;
      --amber-lt:   rgba(245,158,11,0.12);
      --danger:     #ef4444;
      --danger-lt:  rgba(239,68,68,0.12);
      --success:    #22c55e;
      --nav-h:      62px;
      --sidebar-w:  230px;
    }

    html { font-size: 16px; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--bg);
      color: #e2eaf4;
      min-height: 100vh;
    }

    /* ══════════════════════════════════
       NAVBAR
    ══════════════════════════════════ */
    .navbar {
      border-radius: 0;
      border: 0;
      border-bottom: 1px solid var(--line);
      height: var(--nav-h);
      margin-bottom: 0;
      background: var(--ink) !important;
      box-shadow: 0 1px 24px rgba(0,0,0,0.45);
      z-index: 9999;
    }

    .navbar-brand {
      color: #fff !important;
      font-family: 'DM Serif Display', serif;
      font-size: 19px !important;
      height: var(--nav-h);
      line-height: var(--nav-h);
      padding: 0 20px;
      display: flex;
      align-items: center;
      gap: 9px;
      letter-spacing: 0.2px;
    }

    .brand-dot {
      width: 8px; height: 8px;
      border-radius: 50%;
      background: var(--accent);
      box-shadow: 0 0 10px var(--accent-glow);
      animation: pulse-dot 2.8s ease-in-out infinite;
      flex-shrink: 0;
    }

    @keyframes pulse-dot {
      0%,100% { opacity: 1; box-shadow: 0 0 8px var(--accent-glow); }
      50%      { opacity: 0.6; box-shadow: 0 0 18px var(--accent-glow); }
    }

    .navbar-nav > li > a {
      color: rgba(226,234,244,0.6) !important;
      font-size: 13px;
      font-weight: 500;
      height: var(--nav-h);
      line-height: var(--nav-h);
      padding-top: 0;
      padding-bottom: 0;
      letter-spacing: 0.2px;
      transition: color 0.15s;
    }

    .navbar-nav > li > a:hover,
    .navbar-nav > li.active > a {
      color: #fff !important;
      background: transparent !important;
    }

    .navbar-nav > li.active > a {
      position: relative;
    }

    .navbar-nav > li.active > a::after {
      content: '';
      position: absolute;
      bottom: 0; left: 12px; right: 12px;
      height: 2px;
      background: var(--accent);
      box-shadow: 0 0 8px var(--accent-glow);
      border-radius: 2px 2px 0 0;
    }

    .navbar-nav .logout-link > a {
      color: rgba(239,68,68,0.75) !important;
    }

    .navbar-nav .logout-link > a:hover { color: var(--danger) !important; }

    .navbar-toggle {
      border-color: rgba(255,255,255,0.15) !important;
      margin-top: 13px;
    }
    .navbar-toggle .icon-bar { background-color: rgba(255,255,255,0.6) !important; }

    /* ══════════════════════════════════
       PAGE SHELL
    ══════════════════════════════════ */
    .page-shell {
      padding-top: var(--nav-h);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .page-main {
      flex: 1;
      padding: 44px 0 80px;
    }

    /* ══════════════════════════════════
       DASHBOARD HEADER
    ══════════════════════════════════ */
    .dash-header {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      margin-bottom: 48px;
      gap: 20px;
      flex-wrap: wrap;
    }

    .dash-greeting {
      display: inline-block;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--accent);
      background: var(--accent-lt);
      border: 1px solid rgba(59,130,246,0.22);
      padding: 5px 14px;
      border-radius: 100px;
      margin-bottom: 14px;
    }

    .dash-title {
      font-family: 'DM Serif Display', serif;
      font-size: clamp(26px, 3vw, 38px);
      color: #fff;
      line-height: 1.12;
      margin-bottom: 8px;
    }

    .dash-sub {
      font-size: 14px;
      color: var(--ink-soft);
    }

    .dash-add-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--accent);
      color: #fff !important;
      border: none;
      border-radius: 10px;
      padding: 12px 22px;
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none !important;
      transition: background 0.18s, box-shadow 0.18s, transform 0.12s;
      box-shadow: 0 4px 20px var(--accent-glow);
      white-space: nowrap;
      flex-shrink: 0;
    }

    .dash-add-btn:hover {
      background: var(--accent-dk);
      box-shadow: 0 6px 28px var(--accent-glow);
    }

    .dash-add-btn:active { transform: translateY(1px); }

    .dash-add-btn .plus-icon {
      font-size: 18px;
      line-height: 1;
      font-weight: 300;
    }

    /* ══════════════════════════════════
       SECTION LABEL
    ══════════════════════════════════ */
    .section-label {
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 1.3px;
      text-transform: uppercase;
      color: var(--ink-soft);
      margin-bottom: 20px;
      padding-bottom: 10px;
      border-bottom: 1px solid var(--line);
    }

    /* ══════════════════════════════════
       WRAPPER (JS hook — preserved)
       Now a CSS grid
    ══════════════════════════════════ */
    .wrapper {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
      gap: 18px;
      align-items: start;
    }

    /* ══════════════════════════════════
       CLASS CARD (JS hook — .class preserved)
    ══════════════════════════════════ */
    .class {
      background: var(--surface);
      border: 1px solid var(--line);
      border-radius: 14px;
      padding: 24px 22px 20px;
      position: relative;
      cursor: pointer;
      transition: border-color 0.22s, box-shadow 0.22s, transform 0.18s;
      overflow: hidden;
      /* Reset old float */
      float: none;
      width: auto;
      margin: 0;
      text-align: left;
    }

    .class::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--accent) 0%, var(--teal) 100%);
      opacity: 0;
      transition: opacity 0.22s;
    }

    .class:hover {
      border-color: var(--line-lt);
      box-shadow: 0 8px 36px rgba(0,0,0,0.5), 0 0 0 1px rgba(59,130,246,0.18);
      transform: translateY(-3px);
    }

    .class:hover::before { opacity: 1; }

    /* Subject code badge */
    .class-code-badge {
      display: inline-flex;
      align-items: center;
      background: var(--accent-lt);
      border: 1px solid rgba(59,130,246,0.22);
      color: #7eb3ff;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.5px;
      padding: 4px 10px;
      border-radius: 6px;
      margin-bottom: 14px;
      font-family: 'DM Sans', sans-serif;
    }

    /* The no-decoration link wrapper */
    .no-decoration {
      text-decoration: none !important;
      color: inherit !important;
      display: block;
    }

    .no-decoration:hover { text-decoration: none !important; color: inherit !important; }

    /* Card rows — keep the strong/span structure JS reads */
    .class > a > div,
    .class div > div {
      font-size: 13px;
      color: rgba(226,234,244,0.55);
      margin-bottom: 6px;
      line-height: 1.4;
    }

    .class strong {
      color: rgba(226,234,244,0.38);
      font-size: 10.5px;
      font-weight: 600;
      letter-spacing: 0.6px;
      text-transform: uppercase;
    }

    /* The actual value spans */
    .class .code,
    .class .section,
    .class .year {
      color: #e2eaf4;
      font-weight: 500;
      font-size: 14px;
    }

    .class .code {
      font-family: 'DM Serif Display', serif;
      font-size: 16px;
      color: #fff;
    }

    /* Classes count row — styled as a small chip at bottom */
    .class .classes-count-row {
      margin-top: 14px;
      padding-top: 12px;
      border-top: 1px solid var(--line);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .class .classes-count-row .count-label {
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      color: var(--ink-soft);
    }

    .class .classes-count-row .count-val {
      background: var(--teal-lt);
      color: #4dd9cc;
      border: 1px solid rgba(20,184,166,0.2);
      font-size: 12px;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 20px;
    }

    /* Arrow hint */
    .card-arrow {
      position: absolute;
      bottom: 18px; right: 18px;
      width: 28px; height: 28px;
      border-radius: 50%;
      background: var(--accent-lt);
      color: var(--accent);
      display: flex; align-items: center; justify-content: center;
      font-size: 13px;
      opacity: 0;
      transform: translateX(-6px);
      transition: opacity 0.2s, transform 0.2s;
    }

    .class:hover .card-arrow {
      opacity: 1;
      transform: translateX(0);
    }

    /* ══════════════════════════════════
       DELETE BUTTON (JS hook preserved)
    ══════════════════════════════════ */
    .delete-class-warning {
      position: absolute;
      top: 12px; right: 12px;
      width: 28px; height: 28px;
      border-radius: 50%;
      border: 1px solid rgba(239,68,68,0.25) !important;
      background: var(--danger-lt) !important;
      color: var(--danger) !important;
      font-size: 14px;
      line-height: 1;
      padding: 0;
      display: flex; align-items: center; justify-content: center;
      opacity: 0;
      transition: opacity 0.18s, background 0.18s;
      z-index: 10;
    }

    .class:hover .delete-class-warning { opacity: 1; }

    .delete-class-warning:hover {
      background: rgba(239,68,68,0.25) !important;
    }

    /* ══════════════════════════════════
       ADD CLASS TILE (JS hook — #addClass preserved)
    ══════════════════════════════════ */
    #addClass {
      background: transparent;
      border: 2px dashed var(--line-lt);
      border-radius: 14px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 180px;
      cursor: pointer;
      transition: border-color 0.22s, background 0.22s;
      font-size: 80px; /* reset from original */
      padding: 10px;
    }

    #addClass:hover {
      border-color: var(--accent);
      background: var(--accent-lt);
    }

    #addClass .add-icon-wrap {
      width: 52px; height: 52px;
      border-radius: 50%;
      border: 2px solid var(--line-lt);
      display: flex; align-items: center; justify-content: center;
      font-size: 22px;
      color: var(--ink-soft);
      margin-bottom: 12px;
      transition: border-color 0.22s, color 0.22s;
    }

    #addClass:hover .add-icon-wrap {
      border-color: var(--accent);
      color: var(--accent);
    }

    #addClass .add-label {
      font-size: 13px;
      font-weight: 600;
      color: var(--ink-soft);
      letter-spacing: 0.2px;
      transition: color 0.22s;
    }

    #addClass:hover .add-label { color: var(--accent); }

    /* ══════════════════════════════════
       EMPTY STATE (.no-classes preserved)
    ══════════════════════════════════ */
    .no-classes {
      grid-column: 1 / -1;
      text-align: center;
      padding: 48px 20px;
      color: var(--ink-soft);
      font-size: 15px;
      font-weight: 400;
    }

    /* ══════════════════════════════════
       MODALS
    ══════════════════════════════════ */
    .modal-backdrop { background: rgba(5, 14, 27, 0.85); }

    .modal-dialog { margin: 60px auto; }

    .modal-content {
      background: var(--surface);
      border: 1px solid var(--line-lt);
      border-radius: 16px !important;
      box-shadow: 0 24px 64px rgba(0,0,0,0.7);
      padding-bottom: 8px;
      text-align: left;
    }

    .modal-inner-header {
      padding: 28px 32px 20px;
      border-bottom: 1px solid var(--line);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .modal-inner-header h2 {
      font-family: 'DM Serif Display', serif;
      font-size: 22px;
      color: #fff;
      margin: 0;
    }

    .modal-close {
      width: 32px; height: 32px;
      border-radius: 50%;
      background: var(--surface-hi);
      border: 1px solid var(--line-lt);
      color: var(--ink-soft);
      font-size: 16px;
      cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      transition: color 0.15s, background 0.15s;
    }

    .modal-close:hover { color: #fff; background: var(--line-lt); }

    .modal-body-inner {
      padding: 24px 32px 28px;
    }

    /* Form fields inside modal */
    #add_class_form .form-control {
      background: var(--surface-hi);
      border: 1.5px solid var(--line-lt);
      border-radius: 8px;
      color: #e2eaf4;
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      height: 44px;
      padding: 0 14px;
      margin: 0 0 12px !important;
      width: 100% !important;
      transition: border-color 0.18s, box-shadow 0.18s;
    }

    #add_class_form .form-control:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
      background: var(--surface-hi);
      outline: none;
      color: #fff;
    }

    #add_class_form .form-control option {
      background: var(--ink);
      color: #e2eaf4;
    }

    .form-grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0 12px;
    }

    .field-label {
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 0.6px;
      text-transform: uppercase;
      color: var(--ink-soft);
      margin-bottom: 6px;
    }

    .field-group { margin-bottom: 0; }

    .modal-actions {
      display: flex;
      gap: 10px;
      padding-top: 6px;
    }

    /* #add and #cancel IDs preserved */
    #add {
      flex: 1;
      height: 46px;
      border: none;
      border-radius: 8px;
      background: var(--accent);
      color: #fff;
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 0 2px 12px var(--accent-glow);
      transition: background 0.18s, transform 0.12s;
    }

    #add:hover { background: var(--accent-dk); }
    #add:active { transform: translateY(1px); }

    #cancel {
      height: 46px;
      padding: 0 22px;
      border: 1.5px solid var(--line-lt);
      border-radius: 8px;
      background: transparent;
      color: var(--ink-soft);
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: color 0.15s, border-color 0.15s;
    }

    #cancel:hover { color: #e2eaf4; border-color: var(--ink-soft); }

    /* ── DELETE MODAL ─── */
    .delete-modal-icon {
      width: 56px; height: 56px;
      border-radius: 50%;
      background: var(--danger-lt);
      border: 1px solid rgba(239,68,68,0.2);
      color: var(--danger);
      font-size: 24px;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 18px;
    }

    .delete-modal-content {
      padding: 32px 28px;
      text-align: center;
    }

    .delete-modal-content h2 {
      font-family: 'DM Serif Display', serif;
      font-size: 20px;
      color: #fff;
      margin-bottom: 10px;
      line-height: 1.3;
    }

    .delete-modal-content p {
      font-size: 13.5px;
      color: var(--ink-soft);
      line-height: 1.6;
      margin-bottom: 24px;
    }

    .warning-class {
      color: #ff9f9f;
      font-weight: 600;
    }

    .delete-modal-actions {
      display: flex;
      gap: 10px;
      justify-content: center;
    }

    /* .delete-class-code preserved */
    .delete-class-code {
      height: 44px;
      padding: 0 24px;
      border: none;
      border-radius: 8px;
      background: var(--danger);
      color: #fff;
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.18s;
    }

    .delete-class-code:hover { background: #dc2626; }

    .delete-cancel-btn {
      height: 44px;
      padding: 0 24px;
      border: 1.5px solid var(--line-lt);
      border-radius: 8px;
      background: transparent;
      color: var(--ink-soft);
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: color 0.15s;
    }

    .delete-cancel-btn:hover { color: #e2eaf4; }

    /* ══════════════════════════════════
       FOOTER
    ══════════════════════════════════ */
    footer {
      background: var(--ink);
      color: rgba(226,234,244,0.45);
      padding: 36px 0 24px;
      border-top: 1px solid var(--line);
      font-size: 13px;
    }

    footer h5 {
      font-family: 'DM Serif Display', serif;
      font-size: 14px;
      font-weight: 400;
      color: rgba(226,234,244,0.75);
      margin-bottom: 12px;
    }

    footer a { color: rgba(226,234,244,0.4); text-decoration: none; transition: color 0.15s; }
    footer a:hover { color: rgba(226,234,244,0.8); }
    footer ul { list-style: none; padding: 0; }
    footer ul li { margin-bottom: 6px; }
    footer hr { border-color: var(--line); margin: 18px 0; }
    .copy { font-size: 11.5px; color: rgba(226,234,244,0.2); text-align: center; }
    footer .col-border { border-right: 1px solid var(--line); }

    /* ══════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════ */
    @media (max-width: 767px) {
      .dash-header { flex-direction: column; align-items: flex-start; }
      .form-grid-2 { grid-template-columns: 1fr; }
      .modal-body-inner, .modal-inner-header { padding-left: 20px; padding-right: 20px; }
    }
  </style>
</head>
<body>

<!-- ══ NAVBAR ══════════════════════════════ -->
<nav class="navbar navbar-fixed-top">
  <div class="container-fluid" style="padding: 0 24px;">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="teacher.php">
        <span class="brand-dot"></span>
        AttendanceIQ
      </a>
    </div>
    <div id="navbar" class="navbar-collapse collapse">
      <ul class="nav navbar-nav navbar-right">
        <li class="active"><a href="teacher.php">Dashboard</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="statistics.php">Statistics</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li class="logout-link"><a href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ══ PAGE SHELL ══════════════════════════ -->
<div class="page-shell">
<div class="page-main">
<div class="container">

<?php
  $name       = htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8');
  $classes    = $_SESSION['classes'];
  $teacher_id = $_SESSION['teacher_id'];

  // First name only for greeting
  $firstName = explode(' ', $name)[0];
?>

  <!-- ── DASHBOARD HEADER ──────────────── -->
  <div class="dash-header">
    <div>
      <span class="dash-greeting">Faculty Dashboard</span>
      <h1 class="dash-title">Welcome back, <?php echo $firstName; ?></h1>
      <p class="dash-sub">Manage your classes and track attendance from here.</p>
    </div>
    <button class="dash-add-btn" data-toggle="modal" data-target=".bs-example-modal-lg">
      <span class="plus-icon">+</span> New Class
    </button>
  </div>

  <!-- ── CLASS GRID ────────────────────── -->
  <p class="section-label">Your Classes</p>

  <div class="wrapper">
<?php
  $n = new Node;

  if (!$classes) {
    echo '<p class="no-classes">You haven\'t added any classes yet. Hit <strong>New Class</strong> to get started.</p>';
  } else {
    echo '<h3 class="no-classes" style="display:none;">Click on a class to take attendance.</h3>';
    foreach ($classes as $class_id) {
      $node    = $n->retrieveObjecti($class_id, $teacher_id) or die("No such record");
      $code    = htmlspecialchars($node->getCode(),    ENT_QUOTES, 'UTF-8');
      $section = htmlspecialchars($node->getSection(), ENT_QUOTES, 'UTF-8');
      $year    = htmlspecialchars($node->getYear(),    ENT_QUOTES, 'UTF-8');
      $numClasses = $node->getDays();
      $link    = 'take.php?cN=' . $class_id;

      echo '
      <div class="class">
        <button class="btn delete-class-warning" data-toggle="modal" data-target=".delete-warning">&times;</button>
        <a class="no-decoration" href="' . $link . '">
          <div><strong>Code</strong> <span class="code">' . $code . '</span></div>
          <div><strong>Section</strong> <span class="section">' . $section . '</span></div>
          <div><strong>Year</strong> <span class="year">' . $year . '</span></div>
          <div><strong>Classes</strong> ' . $numClasses . '</div>
          <span class="card-arrow">&#8599;</span>
        </a>
      </div>';
    }
  }
?>

    <!-- ADD CLASS TILE -->
    <div class="class" id="addClass" data-toggle="modal" data-target=".bs-example-modal-lg">
      <div class="add-icon-wrap">&#43;</div>
      <span class="add-label">Add New Class</span>
    </div>

  </div><!-- /.wrapper -->

</div><!-- /.container -->
</div><!-- /.page-main -->

<!-- ══ FOOTER ══════════════════════════════ -->
<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-5 col-border">
        <h5>&#128203; AttendanceIQ</h5>
        <p>Attendance management system for educational institutions.</p>
      </div>
      <div class="col-md-3 col-md-offset-1">
        <h5>Quick Links</h5>
        <ul>
          <li><a href="teacher.php">Dashboard</a></li>
          <li><a href="profile.php">Profile</a></li>
          <li><a href="statistics.php">Statistics</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
    <hr>
    <p class="copy">&copy; 2026 AttendanceIQ &mdash; Developed by Information Science Students.</p>
  </div>
</footer>

</div><!-- /.page-shell -->

<!-- ══ ADD CLASS MODAL (.bs-example-modal-lg preserved) ══ -->
<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="addClass" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-inner-header">
        <h2>Add New Class</h2>
        <button class="modal-close" data-dismiss="modal" aria-label="Close">&#215;</button>
      </div>

      <div class="modal-body-inner">
        <div id="add_class_form">

          <div class="form-grid-2">
            <div class="field-group">
              <p class="field-label">Academic Year</p>
              <select class="form-control" name="year">
                <?php foreach(range(date('Y',time()),1983) as $r) echo '<option>'.$r.'</option>'; ?>
              </select>
            </div>
            <div class="field-group">
              <p class="field-label">Course Code</p>
              <input class="form-control" name="code" placeholder="e.g. INSY-3082">
            </div>
          </div>

          <div class="form-grid-2">
            <div class="field-group">
              <p class="field-label">Section</p>
              <select class="form-control" name="section">
                <option value="-1">Choose Section</option>
                <?php foreach(range(1,3) as $r) echo '<option>'.$r.'</option>'; ?>
              </select>
            </div>
            <div class="field-group">
              <p class="field-label">Semester</p>
              <select class="form-control" name="semester">
                <option value="-1">Choose Semester</option>
                <?php foreach(range(1,8) as $r) echo '<option>'.$r.'</option>'; ?>
              </select>
            </div>
          </div>

          <div class="form-grid-2">
            <div class="field-group">
              <p class="field-label">Start Roll Number</p>
              <input class="form-control" name="start" placeholder="e.g. 1/INSY/16">
            </div>
            <div class="field-group">
              <p class="field-label">End Roll Number</p>
              <input class="form-control" name="end" placeholder="e.g. 10/INSY/16">
            </div>
          </div>

          <div class="modal-actions">
            <button class="btn" id="add">Add Class</button>
            <button class="btn" id="cancel">Cancel</button>
          </div>

        </div><!-- /#add_class_form -->
      </div>

    </div>
  </div>
</div>

<!-- ══ DELETE WARNING MODAL (.delete-warning preserved) ══ -->
<div class="modal fade delete-warning" tabindex="-1" role="dialog" aria-labelledby="delete-warning" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="delete-modal-content">
        <div class="delete-modal-icon">&#128465;</div>
        <h2>Delete Class?</h2>
        <p>
          You're about to delete <span class="warning-class"></span>.<br>
          This action cannot be undone.
        </p>
        <div class="delete-modal-actions">
          <button class="delete-class-code">Delete</button>
          <button class="delete-cancel-btn" onclick="$('.delete-warning').modal('hide');">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>