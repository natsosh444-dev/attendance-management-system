<html>
<head>
  <title>Student Attendance — AttendanceIQ</title>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- CSS -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/bootstrap-theme.min.css">
  <link rel="stylesheet" href="css/c3.css">

  <!-- JS -->
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/highcharts.js"></script>
  <script src="js/highcharts-exporting.js"></script>
  <script src="js/jquery.knob.js"></script>
  <script src="js/student.js"></script>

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
      --line-lt:#294467;

      --text:#e2eaf4;
      --text-soft:#7a8fa6;

      --accent:#3b82f6;
      --accent-dark:#2563eb;

      --accent-light:rgba(59,130,246,.12);
      --accent-glow:rgba(59,130,246,.28);

      --success:#22c55e;

      --nav-h:64px;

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
      background:rgba(10,22,40,.95)!important;
      backdrop-filter:blur(12px);
      box-shadow:0 1px 24px rgba(0,0,0,.4);
      margin-bottom:0;
    }

    .navbar-brand{
      color:#fff!important;
      font-family:'DM Serif Display',serif;
      font-size:21px!important;
      height:var(--nav-h);
      display:flex;
      align-items:center;
      gap:12px;
      padding:0 18px;
      letter-spacing:.3px;
    }

    .brand-dot{
      width:9px;
      height:9px;
      border-radius:50%;
      background:var(--accent);
      box-shadow:0 0 14px var(--accent-glow);
      animation:pulse 2.4s infinite;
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
      font-weight:600;
      transition:.22s;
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
      left:14px;
      right:14px;
      bottom:0;
      height:2px;
      border-radius:20px;
      background:var(--accent);
      box-shadow:0 0 10px var(--accent-glow);
    }

    .navbar-toggle{
      border-color:rgba(255,255,255,.18)!important;
      margin-top:14px;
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
      display:flex;
      flex-direction:column;
      position:relative;
    }

    .page-shell::before{
      content:'';
      position:absolute;
      width:520px;
      height:520px;
      border-radius:50%;
      background:rgba(59,130,246,.08);
      filter:blur(120px);
      top:-180px;
      right:-120px;
      pointer-events:none;
    }

    .page-shell::after{
      content:'';
      position:absolute;
      width:420px;
      height:420px;
      border-radius:50%;
      background:rgba(20,184,166,.06);
      filter:blur(120px);
      bottom:-150px;
      left:-120px;
      pointer-events:none;
    }

    .page-main{
      flex:1;
      padding:60px 0 90px;
      position:relative;
      z-index:2;
    }

    /* =========================================
       HERO
    ========================================= */

    .hero{
      text-align:center;
      margin-bottom:52px;
    }

    .hero-badge{
      display:inline-flex;
      align-items:center;
      gap:8px;
      background:var(--accent-light);
      border:1px solid rgba(59,130,246,.22);
      color:#8dbbff;
      padding:7px 15px;
      border-radius:999px;
      font-size:11px;
      font-weight:700;
      letter-spacing:1.5px;
      text-transform:uppercase;
      margin-bottom:22px;
    }

    .hero-title{
      font-family:'DM Serif Display',serif;
      font-size:clamp(34px,5vw,58px);
      line-height:1.08;
      color:#fff;
      margin-bottom:18px;
    }

    .hero-title span{
      color:#7db2ff;
      font-style:italic;
    }

    .hero-sub{
      max-width:700px;
      margin:0 auto;
      color:var(--text-soft);
      font-size:16px;
      line-height:1.8;
    }

    /* =========================================
       LAYOUT
    ========================================= */

    .dashboard-grid{
      display:grid;
      grid-template-columns:340px 1fr;
      gap:26px;
      align-items:start;
    }

    /* =========================================
       SIDEBAR
    ========================================= */

    .side-panel{
      background:linear-gradient(
        180deg,
        rgba(23,45,71,.95),
        rgba(18,35,56,.95)
      );

      border:1px solid var(--line);
      border-radius:28px;
      overflow:hidden;

      box-shadow:
      0 20px 60px rgba(0,0,0,.42),
      inset 0 1px 0 rgba(255,255,255,.03);

      position:sticky;
      top:90px;
    }

    .side-top{
      padding:34px 28px 26px;
      border-bottom:1px solid rgba(255,255,255,.04);
      background:
      radial-gradient(circle at top left, rgba(59,130,246,.25), transparent 45%);
    }

    .side-mini{
      color:#8dbbff;
      font-size:11px;
      text-transform:uppercase;
      letter-spacing:1.4px;
      font-weight:700;
      margin-bottom:12px;
    }

    .side-title{
      font-size:30px;
      line-height:1.15;
      font-weight:700;
      color:#fff;
      margin-bottom:14px;
    }

    .side-desc{
      color:var(--text-soft);
      font-size:14px;
      line-height:1.7;
    }

    .side-stats{
      padding:24px 28px 30px;
      display:grid;
      gap:16px;
    }

    .mini-stat{
      background:rgba(255,255,255,.025);
      border:1px solid rgba(255,255,255,.05);
      border-radius:18px;
      padding:18px;
    }

    .mini-stat .label{
      color:var(--text-soft);
      font-size:11px;
      text-transform:uppercase;
      letter-spacing:1.2px;
      margin-bottom:8px;
      display:block;
    }

    .mini-stat .value{
      color:#fff;
      font-size:25px;
      font-weight:700;
    }

    /* =========================================
       FORM PANEL
    ========================================= */

    .main-panel{
      background:rgba(18,35,56,.96);
      border:1px solid var(--line);
      border-radius:28px;
      padding:36px;
      position:relative;
      overflow:hidden;

      box-shadow:
      0 20px 60px rgba(0,0,0,.45),
      inset 0 1px 0 rgba(255,255,255,.03);
    }

    .main-panel::before{
      content:'';
      position:absolute;
      top:0;
      left:0;
      right:0;
      height:4px;
      background:linear-gradient(
        90deg,
        #3b82f6 0%,
        #14b8a6 50%,
        #3b82f6 100%
      );
    }

    .section-label{
      font-size:11px;
      font-weight:700;
      letter-spacing:1.5px;
      text-transform:uppercase;
      color:var(--text-soft);
      margin-bottom:28px;
      padding-bottom:14px;
      border-bottom:1px solid var(--line);
    }

    .form-grid{
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:22px;
    }

    .field-group{
      position:relative;
    }

    .field-group.full{
      grid-column:1 / -1;
    }

    .field-label{
      display:block;
      font-size:11px;
      font-weight:700;
      letter-spacing:1.2px;
      text-transform:uppercase;
      color:var(--text-soft);
      margin-bottom:10px;
    }

    .input-shell{
      position:relative;
    }

    .input-icon{
      position:absolute;
      left:18px;
      top:50%;
      transform:translateY(-50%);
      color:#6f88a5;
      font-size:15px;
      z-index:2;
    }

    .student-input,
    .student-select{
      width:100%;
      height:58px;
      border-radius:16px;
      border:1.5px solid var(--line-lt);
      background:rgba(255,255,255,.02);
      color:#fff;
      padding:0 18px 0 52px;
      font-size:15px;
      outline:none;
      transition:.25s;
      appearance:none;
    }

    .student-input:focus,
    .student-select:focus{
      border-color:var(--accent);
      box-shadow:0 0 0 4px rgba(59,130,246,.12);
      background:rgba(255,255,255,.03);
    }
.student-select{
  color:#fff;
  background:rgba(255,255,255,.02);
}

/* FIX DROPDOWN OPTION COLORS */

.student-select option{
  background:#122338;
  color:#e2eaf4;
}

.student-select optgroup{
  background:#122338;
  color:#8dbbff;
}

/* FOR SOME BROWSERS */

select:focus option:checked{
  background:#2563eb linear-gradient(0deg,#2563eb 0%,#2563eb 100%);
  color:#fff;
}
    .student-input::placeholder{
      color:#60748d;
    }

    .help-text{
      color:#60748d;
      font-size:12px;
      margin-top:10px;
      line-height:1.6;
    }

    /* =========================================
       BUTTON
    ========================================= */

    .submit-row{
      margin-top:34px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:20px;
      flex-wrap:wrap;
    }

    .submit-note{
      color:var(--text-soft);
      font-size:13px;
      line-height:1.7;
    }

    .submit-btn{
      border:none;
      height:56px;
      padding:0 30px;
      border-radius:16px;

      background:linear-gradient(
        135deg,
        #3b82f6,
        #2563eb
      );

      color:#fff;
      font-size:14px;
      font-weight:700;
      letter-spacing:.3px;

      box-shadow:
      0 14px 40px rgba(59,130,246,.34);

      transition:.25s;
    }

    .submit-btn:hover{
      transform:translateY(-2px);
      box-shadow:
      0 20px 48px rgba(59,130,246,.42);
    }

    /* =========================================
       OUTPUT
    ========================================= */

    #output{
      margin-bottom:24px;
    }

    /* =========================================
       FOOTER
    ========================================= */

    footer{
      background:var(--ink);
      border-top:1px solid var(--line);
      padding:42px 0 28px;
      color:rgba(226,234,244,.45);
    }

    footer h5{
      font-family:'DM Serif Display',serif;
      color:rgba(226,234,244,.9);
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
      margin:24px 0;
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

      .dashboard-grid{
        grid-template-columns:1fr;
      }

      .side-panel{
        position:relative;
        top:auto;
      }

    }

    @media(max-width:767px){

      .main-panel{
        padding:24px;
      }

      .form-grid{
        grid-template-columns:1fr;
      }

      .hero{
        margin-bottom:38px;
      }

      .side-title{
        font-size:24px;
      }

    }

  </style>

</head>

<body>

<!-- =========================================
     NAVBAR
========================================= -->

<nav class="navbar navbar-fixed-top">

  <div class="container">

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

        <li class="active">
          <a href="student.php">Dashboard</a>
        </li>

        <li>
          <a href="about.php">About</a>
        </li>

        <li>
          <a href="contact.php">Contact</a>
        </li>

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

      <div class="hero">

        <div class="hero-badge">
          Student Attendance Portal
        </div>

        <h1 class="hero-title">
          Track your attendance <span>instantly</span>
        </h1>

        <p class="hero-sub">
          Access your subject attendance analytics, percentage reports,
          session history, and real-time academic insights from one clean dashboard.
        </p>

      </div>

      <!-- GRID -->

      <div class="dashboard-grid">

        <!-- SIDEBAR -->

        <div class="side-panel">

          <div class="side-top">

            <div class="side-mini">
              AttendanceIQ
            </div>

            <div class="side-title">
              Student Dashboard
            </div>

            <div class="side-desc">
              Enter your academic details and instantly view attendance reports,
              statistics, charts, and session-based performance insights.
            </div>

          </div>

          <div class="side-stats">

            <div class="mini-stat">
              <span class="label">
                Fast Access
              </span>

              <div class="value">
                24/7
              </div>
            </div>

            <div class="mini-stat">
              <span class="label">
                Live Reports
              </span>

              <div class="value">
                Real-Time
              </div>
            </div>

            <div class="mini-stat">
              <span class="label">
                Analytics
              </span>

              <div class="value">
                Smart
              </div>
            </div>

          </div>

        </div>

        <!-- MAIN PANEL -->

        <div class="main-panel">

          <div class="section-label">
            Attendance Lookup
          </div>

          <!-- FUNCTIONALITY PRESERVED -->
          <div id="output"></div>

          <form id="getAttendance">

            <div class="form-grid">

              <!-- YEAR -->

              <div class="field-group">

                <label class="field-label">
                  Year of Course
                </label>

                <div class="input-shell">

                  <span class="input-icon">
                    📅
                  </span>

                  <select name="year" class="student-select">

                    <?php foreach(range(date('Y',time()),1983) as $r) echo '<option>'.$r.'</option>'; ?>

                  </select>

                </div>

              </div>

              <!-- SECTION -->

              <div class="field-group">

                <label class="field-label">
                  Section
                </label>

                <div class="input-shell">

                  <span class="input-icon">
                    🏫
                  </span>

                  <select name="section" class="student-select">

                    <option>1</option>
                    <option>2</option>
                    <option>3</option>

                  </select>

                </div>

              </div>

              <!-- SUBJECT CODE -->

              <div class="field-group full">

                <label class="field-label">
                  Subject Code
                </label>

                <div class="input-shell">

                  <span class="input-icon">
                    📘
                  </span>

                  <input
                    type="text"
                    class="student-input"
                    name="code"
                    placeholder="Eg - COE-216"
                  >

                </div>

                <div class="help-text">
                  Format: DDD-NNN where D = Department and N = Number
                </div>

              </div>

              <!-- ROLL NUMBER -->

              <div class="field-group full">

                <label class="field-label">
                  Roll Number
                </label>

                <div class="input-shell">

                  <span class="input-icon">
                    🆔
                  </span>

                  <input
                    type="text"
                    class="student-input"
                    name="roll"
                    placeholder="Eg - 262/CO/12"
                  >

                </div>

                <div class="help-text">
                  Format: NNN/DD/YY where N = Number, D = Department, Y = Year
                </div>

              </div>

            </div>

            <div class="submit-row">

              <div class="submit-note">
                Your attendance statistics and charts will appear instantly
                after fetching your academic records.
              </div>

              <!-- FUNCTIONALITY PRESERVED -->
              <button class="submit-btn">
                Get Results
              </button>

            </div>

          </form>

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
            Advanced attendance management platform for educational institutions,
            students, and faculty members.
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
              <a href="student.php">Student Portal</a>
            </li>

            <li>
              <a href="about.php">About</a>
            </li>

            <li>
              <a href="contact.php">Contact</a>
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