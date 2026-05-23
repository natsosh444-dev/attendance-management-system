<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About — AttendanceIQ</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="css/bootstrap.min.css">

  <!-- Scripts -->
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>

  <style>

    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
    }

    :root{

      --bg:#0d1f35;
      --surface:#122338;
      --surface-hi:#172d47;

      --ink:#0a1628;
      --line:#1e3351;
      --line-lt:#243d5e;

      --text:#e2eaf4;
      --text-soft:#7a8fa6;

      --accent:#3b82f6;
      --accent-dark:#2563eb;

      --accent-glow:rgba(59,130,246,.28);
      --accent-light:rgba(59,130,246,.12);

      --nav-h:62px;

    }

    html{
      font-size:16px;
    }

    body{
      background:var(--bg);
      color:var(--text);
      font-family:'DM Sans',sans-serif;
      min-height:100vh;
      overflow-x:hidden;
    }

    /* =========================================
       NAVBAR
    ========================================= */

    .navbar{
      height:var(--nav-h);
      border:none;
      border-bottom:1px solid var(--line);
      background:var(--ink)!important;
      box-shadow:0 1px 24px rgba(0,0,0,.45);
      margin-bottom:0;
    }

    .navbar-brand{
      color:#fff!important;
      font-family:'DM Serif Display',serif;
      font-size:20px!important;
      height:var(--nav-h);
      display:flex;
      align-items:center;
      gap:10px;
      padding:0 20px;
      letter-spacing:.2px;
    }

    .brand-dot{
      width:8px;
      height:8px;
      border-radius:50%;
      background:var(--accent);
      box-shadow:0 0 12px var(--accent-glow);
      animation:pulse 2.5s infinite;
    }

    @keyframes pulse{
      0%,100%{
        opacity:1;
      }
      50%{
        opacity:.45;
      }
    }

    .navbar-nav > li > a{
      height:var(--nav-h);
      line-height:var(--nav-h);
      padding-top:0;
      padding-bottom:0;
      color:rgba(226,234,244,.62)!important;
      font-size:13px;
      font-weight:500;
      transition:.2s;
      position:relative;
    }

    .navbar-nav > li > a:hover,
    .navbar-nav > li.active > a{
      color:#fff!important;
      background:transparent!important;
    }

    .navbar-nav > li.active > a::after{
      content:'';
      position:absolute;
      left:12px;
      right:12px;
      bottom:0;
      height:2px;
      border-radius:4px;
      background:var(--accent);
      box-shadow:0 0 12px var(--accent-glow);
    }

    .navbar-toggle{
      border-color:rgba(255,255,255,.15)!important;
      margin-top:13px;
    }

    .navbar-toggle .icon-bar{
      background:rgba(255,255,255,.75)!important;
    }

    /* =========================================
       PAGE
    ========================================= */

    .page-shell{
      padding-top:var(--nav-h);
      min-height:100vh;
      position:relative;
      overflow:hidden;
    }

    .page-shell::before{
      content:'';
      position:absolute;
      width:560px;
      height:560px;
      border-radius:50%;
      background:rgba(59,130,246,.10);
      filter:blur(120px);
      top:-180px;
      right:-120px;
      pointer-events:none;
    }

    .page-shell::after{
      content:'';
      position:absolute;
      width:460px;
      height:460px;
      border-radius:50%;
      background:rgba(20,184,166,.08);
      filter:blur(130px);
      bottom:-140px;
      left:-140px;
      pointer-events:none;
    }

    .page-main{
      position:relative;
      z-index:2;
      padding:60px 0 90px;
    }

    /* =========================================
       HERO
    ========================================= */

    .hero-wrap{
      text-align:center;
      margin-bottom:60px;
    }

    .hero-badge{
      display:inline-flex;
      align-items:center;
      gap:8px;
      background:var(--accent-light);
      border:1px solid rgba(59,130,246,.22);
      color:#8dbbff;
      padding:7px 16px;
      border-radius:100px;
      font-size:11px;
      font-weight:700;
      letter-spacing:1.4px;
      text-transform:uppercase;
      margin-bottom:24px;
    }

    .hero-title{
      font-family:'DM Serif Display',serif;
      font-size:clamp(38px,5vw,68px);
      line-height:1.05;
      margin-bottom:18px;
      color:#fff;
    }

    .hero-title span{
      color:#7fb2ff;
      font-style:italic;
    }

    .hero-sub{
      max-width:760px;
      margin:0 auto;
      color:var(--text-soft);
      font-size:16px;
      line-height:1.9;
    }

    /* =========================================
       GLASS CARD
    ========================================= */

    .glass-card{
      background:linear-gradient(
        180deg,
        rgba(23,45,71,.96),
        rgba(18,35,56,.96)
      );

      border:1px solid var(--line);
      border-radius:28px;

      box-shadow:
      0 24px 70px rgba(0,0,0,.42),
      inset 0 1px 0 rgba(255,255,255,.03);

      position:relative;
      overflow:hidden;
    }

    .glass-card::before{
      content:'';
      position:absolute;
      top:0;
      left:0;
      right:0;
      height:4px;
      background:linear-gradient(
        90deg,
        #3b82f6,
        #14b8a6,
        #3b82f6
      );
    }

    /* =========================================
       SECTION LABEL
    ========================================= */

    .section-label{
      font-size:11px;
      font-weight:700;
      letter-spacing:1.4px;
      text-transform:uppercase;
      color:var(--text-soft);
      margin-bottom:26px;
      padding-bottom:14px;
      border-bottom:1px solid var(--line);
    }

    /* =========================================
       STATS
    ========================================= */

    .stats-panel{
      padding:34px;
      margin-bottom:34px;
    }

    .stat-grid{
      display:grid;
      grid-template-columns:repeat(3,1fr);
      gap:18px;
    }

    .stat-card{
      background:rgba(255,255,255,.02);
      border:1px solid rgba(255,255,255,.05);
      border-radius:22px;
      padding:30px 26px;
      position:relative;
      overflow:hidden;
      transition:.25s;
    }

    .stat-card:hover{
      transform:translateY(-4px);
      border-color:rgba(59,130,246,.22);
      box-shadow:0 18px 40px rgba(0,0,0,.25);
    }

    .stat-card::after{
      content:'';
      position:absolute;
      width:120px;
      height:120px;
      border-radius:50%;
      background:rgba(59,130,246,.08);
      top:-50px;
      right:-40px;
    }

    .stat-number{
      font-family:'DM Serif Display',serif;
      font-size:48px;
      color:#fff;
      margin-bottom:10px;
      position:relative;
      z-index:2;
    }

    .stat-text{
      color:var(--text-soft);
      font-size:14px;
      line-height:1.7;
      position:relative;
      z-index:2;
    }

    /* =========================================
       FEATURE GRID
    ========================================= */

    .feature-panel{
      padding:34px;
      margin-bottom:34px;
    }

    .feature-grid{
      display:grid;
      grid-template-columns:repeat(2,1fr);
      gap:22px;
    }

    .feature-card{
      background:rgba(255,255,255,.02);
      border:1px solid rgba(255,255,255,.04);
      border-radius:24px;
      padding:30px;
      transition:.25s;
      position:relative;
      overflow:hidden;
    }

    .feature-card:hover{
      transform:translateY(-4px);
      border-color:rgba(59,130,246,.22);
      box-shadow:0 20px 50px rgba(0,0,0,.28);
    }

    .feature-icon{
      width:60px;
      height:60px;
      border-radius:18px;
      background:linear-gradient(
        135deg,
        rgba(59,130,246,.2),
        rgba(20,184,166,.18)
      );

      display:flex;
      align-items:center;
      justify-content:center;

      font-size:24px;

      margin-bottom:22px;

      border:1px solid rgba(59,130,246,.18);
    }

    .feature-card h3{
      font-size:22px;
      font-weight:700;
      color:#fff;
      margin-bottom:18px;
    }

    .feature-card ul{
      list-style:none;
      padding:0;
      margin:0;
    }

    .feature-card ul li{
      position:relative;
      padding-left:22px;
      color:var(--text-soft);
      font-size:14px;
      line-height:1.8;
      margin-bottom:10px;
    }

    .feature-card ul li::before{
      content:'';
      position:absolute;
      left:0;
      top:11px;
      width:8px;
      height:8px;
      border-radius:50%;
      background:var(--accent);
      box-shadow:0 0 10px var(--accent-glow);
    }

    /* =========================================
       STEPS
    ========================================= */

    .steps-panel{
      padding:34px;
      margin-bottom:34px;
    }

    .steps-grid{
      display:grid;
      grid-template-columns:repeat(4,1fr);
      gap:18px;
    }

    .step-card{
      background:rgba(255,255,255,.02);
      border:1px solid rgba(255,255,255,.04);
      border-radius:22px;
      padding:28px 24px;
      position:relative;
      overflow:hidden;
      transition:.25s;
    }

    .step-card:hover{
      transform:translateY(-4px);
      border-color:rgba(59,130,246,.22);
    }

    .step-number{
      width:48px;
      height:48px;
      border-radius:50%;
      background:linear-gradient(
        135deg,
        #3b82f6,
        #2563eb
      );

      display:flex;
      align-items:center;
      justify-content:center;

      font-weight:700;
      font-size:18px;

      margin-bottom:20px;

      box-shadow:0 10px 25px rgba(59,130,246,.35);
    }

    .step-card h4{
      color:#fff;
      font-size:17px;
      font-weight:700;
      margin-bottom:12px;
    }

    .step-card p{
      color:var(--text-soft);
      font-size:13px;
      line-height:1.8;
      margin:0;
    }

    /* =========================================
       SECURITY
    ========================================= */

    .security-panel{
      padding:34px;
      margin-bottom:34px;
    }

    .security-grid{
      display:grid;
      grid-template-columns:repeat(4,1fr);
      gap:18px;
    }

    .security-card{
      background:rgba(255,255,255,.02);
      border:1px solid rgba(255,255,255,.04);
      border-radius:22px;
      padding:26px 18px;
      text-align:center;
      transition:.25s;
    }

    .security-card:hover{
      transform:translateY(-4px);
      border-color:rgba(59,130,246,.22);
    }

    .security-icon{
      font-size:34px;
      margin-bottom:16px;
    }

    .security-card p{
      color:var(--text-soft);
      font-size:13px;
      line-height:1.7;
      margin:0;
    }

    /* =========================================
       CTA
    ========================================= */

    .cta-banner{
      padding:60px 40px;
      text-align:center;
      margin-top:8px;
    }

    .cta-banner h2{
      font-family:'DM Serif Display',serif;
      font-size:44px;
      color:#fff;
      margin-bottom:14px;
    }

    .cta-banner p{
      color:var(--text-soft);
      font-size:16px;
      margin-bottom:30px;
    }

    .cta-actions{
      display:flex;
      justify-content:center;
      gap:16px;
      flex-wrap:wrap;
    }

    .btn-primary-glow{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      height:56px;
      padding:0 30px;
      border-radius:16px;
      text-decoration:none!important;
      background:linear-gradient(
        135deg,
        #3b82f6,
        #2563eb
      );

      color:#fff!important;
      font-weight:700;
      font-size:14px;

      box-shadow:0 14px 40px rgba(59,130,246,.35);

      transition:.25s;
    }

    .btn-primary-glow:hover{
      transform:translateY(-2px);
      box-shadow:0 18px 50px rgba(59,130,246,.42);
    }

    .btn-ghost{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      height:56px;
      padding:0 30px;
      border-radius:16px;
      text-decoration:none!important;

      background:rgba(255,255,255,.04);

      border:1px solid rgba(255,255,255,.08);

      color:#fff!important;
      font-weight:600;
      font-size:14px;

      transition:.25s;
    }

    .btn-ghost:hover{
      background:rgba(255,255,255,.08);
      transform:translateY(-2px);
    }

    /* =========================================
       FOOTER
    ========================================= */

    footer{
      background:var(--ink);
      border-top:1px solid var(--line);
      padding:40px 0 26px;
      color:rgba(226,234,244,.45);
      margin-top:80px;
    }

    footer h5{
      font-family:'DM Serif Display',serif;
      color:rgba(226,234,244,.88);
      margin-bottom:14px;
    }

    footer p,
    footer li{
      font-size:13px;
      line-height:1.8;
    }

    footer ul{
      list-style:none;
      padding:0;
    }

    footer a{
      color:rgba(226,234,244,.45);
      text-decoration:none;
      transition:.2s;
    }

    footer a:hover{
      color:#fff;
    }

    footer hr{
      border-color:var(--line);
      margin:22px 0;
    }

    .copy{
      text-align:center;
      font-size:12px;
      color:rgba(226,234,244,.25);
    }

    .col-border{
      border-right:1px solid var(--line);
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media(max-width:991px){

      .feature-grid,
      .steps-grid,
      .security-grid,
      .stat-grid{
        grid-template-columns:1fr 1fr;
      }

    }

    @media(max-width:767px){

      .feature-grid,
      .steps-grid,
      .security-grid,
      .stat-grid{
        grid-template-columns:1fr;
      }

      .hero-title{
        font-size:42px;
      }

      .stats-panel,
      .feature-panel,
      .steps-panel,
      .security-panel,
      .cta-banner{
        padding:24px;
      }

      .cta-banner h2{
        font-size:34px;
      }

    }

  </style>
</head>

<body>

<!-- =========================================
     NAVBAR
========================================= -->

<nav class="navbar navbar-fixed-top">

  <div class="container-fluid" style="padding:0 24px;">

    <div class="navbar-header">

      <button type="button"
              class="navbar-toggle collapsed"
              data-toggle="collapse"
              data-target="#navbar">

        <span class="sr-only">Toggle navigation</span>

        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>

      </button>

      <a class="navbar-brand" href="index.php">
        <span class="brand-dot"></span>
        AttendanceIQ
      </a>

    </div>

    <div id="navbar" class="navbar-collapse collapse">

      <ul class="nav navbar-nav navbar-right">

        <li><a href="index.php">Home</a></li>

        <li class="active"><a href="about.php">About</a></li>

        <li><a href="contact.php">Contact</a></li>

      </ul>

    </div>

  </div>

</nav>

<!-- =========================================
     PAGE
========================================= -->

<div class="page-shell">

  <div class="page-main">

    <div class="container">

      <!-- HERO -->

      <div class="hero-wrap">

        <div class="hero-badge">
          Platform Overview
        </div>

        <h1 class="hero-title">
          Built for <span>modern</span><br>
          attendance intelligence
        </h1>

        <p class="hero-sub">
          AttendanceIQ transforms traditional attendance workflows into a
          modern real-time digital experience — helping faculty manage
          classrooms faster while giving students instant visibility into
          their attendance records and performance.
        </p>

      </div>

      <!-- STATS -->

      <div class="glass-card stats-panel">

        <div class="section-label">
          Platform Highlights
        </div>

        <div class="stat-grid">

          <div class="stat-card">

            <div class="stat-number">
              100%
            </div>

            <div class="stat-text">
              Fully web-based experience with responsive multi-device support.
            </div>

          </div>

          <div class="stat-card">

            <div class="stat-number">
              BCrypt
            </div>

            <div class="stat-text">
              Secure password hashing and authentication protection.
            </div>

          </div>

          <div class="stat-card">

            <div class="stat-number">
              MVC
            </div>

            <div class="stat-text">
              Structured object-oriented architecture for scalability.
            </div>

          </div>

        </div>

      </div>

      <!-- FEATURES -->

      <div class="glass-card feature-panel">

        <div class="section-label">
          Core Features
        </div>

        <div class="feature-grid">

          <!-- Faculty -->

          <div class="feature-card">

            <div class="feature-icon">
              👨‍🏫
            </div>

            <h3>
              Faculty Experience
            </h3>

            <ul>

              <li>
                One-click attendance management per session
              </li>

              <li>
                Create and manage multiple classrooms instantly
              </li>

              <li>
                Interactive statistics and visual analytics
              </li>

              <li>
                Real-time profile and account management
              </li>

            </ul>

          </div>

          <!-- Student -->

          <div class="feature-card">

            <div class="feature-icon">
              🎓
            </div>

            <h3>
              Student Experience
            </h3>

            <ul>

              <li>
                Roll-number based attendance access system
              </li>

              <li>
                Real-time attendance percentage tracking
              </li>

              <li>
                Full session-by-session attendance history
              </li>

              <li>
                Dynamic chart visualizations and reporting
              </li>

            </ul>

          </div>

        </div>

      </div>

      <!-- STEPS -->

      <div class="glass-card steps-panel">

        <div class="section-label">
          Workflow Process
        </div>

        <div class="steps-grid">

          <div class="step-card">

            <div class="step-number">
              1
            </div>

            <h4>
              Register
            </h4>

            <p>
              Faculty members create their account using secure credentials.
            </p>

          </div>

          <div class="step-card">

            <div class="step-number">
              2
            </div>

            <h4>
              Configure
            </h4>

            <p>
              Set up classes, subjects, sections, and student roll ranges.
            </p>

          </div>

          <div class="step-card">

            <div class="step-number">
              3
            </div>

            <h4>
              Track
            </h4>

            <p>
              Mark and manage attendance records in real time during sessions.
            </p>

          </div>

          <div class="step-card">

            <div class="step-number">
              4
            </div>

            <h4>
              Analyze
            </h4>

            <p>
              Access insights, charts, attendance history, and statistics.
            </p>

          </div>

        </div>

      </div>

      <!-- SECURITY -->

      <div class="glass-card security-panel">

        <div class="section-label">
          Security Infrastructure
        </div>

        <div class="security-grid">

          <div class="security-card">

            <div class="security-icon">
              🔒
            </div>

            <p>
              BCrypt password hashing system
            </p>

          </div>

          <div class="security-card">

            <div class="security-icon">
              🛡
            </div>

            <p>
              SQL injection prevention with prepared statements
            </p>

          </div>

          <div class="security-card">

            <div class="security-icon">
              📘
            </div>

            <p>
              Secure session-based authentication management
            </p>

          </div>

          <div class="security-card">

            <div class="security-icon">
              ✅
            </div>

            <p>
              XSS protection using htmlspecialchars sanitization
            </p>

          </div>

        </div>

      </div>

      <!-- CTA -->

      <div class="glass-card cta-banner">

        <h2>
          Ready to experience AttendanceIQ?
        </h2>

        <p>
          Access your dashboard, manage attendance, and track academic insights instantly.
        </p>

        <div class="cta-actions">

          <a href="index.php" class="btn-primary-glow">
            Faculty Login
          </a>

          <a href="student.php" class="btn-ghost">
            Student Portal
          </a>

        </div>

      </div>

    </div>

  </div>

  <!-- =========================================
       FOOTER
  ========================================= -->

  <footer>

    <div class="container">

      <div class="row">

        <div class="col-md-5 col-border">

          <h5>
            📘 AttendanceIQ
          </h5>

          <p>
            Modern attendance management platform designed for educational institutions and academic efficiency.
          </p>

        </div>

        <div class="col-md-3 col-md-offset-1">

          <h5>
            Quick Links
          </h5>

          <ul>

            <li>
              <a href="index.php">Home</a>
            </li>

            <li>
              <a href="about.php">About</a>
            </li>

            <li>
              <a href="contact.php">Contact</a>
            </li>

            <li>
              <a href="student.php">Student Portal</a>
            </li>

          </ul>

        </div>

      </div>

      <hr>

      <p class="copy">
        &copy; 2026 AttendanceIQ — Developed by Information Science Students.
      </p>

    </div>

  </footer>

</div>

</body>
</html>