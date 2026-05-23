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
  <title>Profile — AttendanceIQ</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="css/bootstrap.min.css">

  <!-- Scripts -->
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/profile.js"></script>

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

      --success:#22c55e;

      --danger:#ef4444;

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
        opacity:.5;
      }
    }

    .navbar-nav > li > a{
      height:var(--nav-h);
      line-height:var(--nav-h);
      padding-top:0;
      padding-bottom:0;
      color:rgba(226,234,244,.6)!important;
      font-size:13px;
      font-weight:500;
      transition:.2s;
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
      box-shadow:0 0 10px var(--accent-glow);
    }

    .logout-link a{
      color:rgba(239,68,68,.75)!important;
    }

    .logout-link a:hover{
      color:var(--danger)!important;
    }

    .navbar-toggle{
      border-color:rgba(255,255,255,.15)!important;
      margin-top:13px;
    }

    .navbar-toggle .icon-bar{
      background:rgba(255,255,255,.7)!important;
    }

    /* =========================================
       PAGE
    ========================================= */

    .page-shell{
      padding-top:var(--nav-h);
      min-height:100vh;
      display:flex;
      flex-direction:column;
    }

    .page-main{
      flex:1;
      padding:48px 0 80px;
      position:relative;
      overflow:hidden;
    }

    .page-main::before{
      content:'';
      position:absolute;
      width:500px;
      height:500px;
      border-radius:50%;
      background:rgba(59,130,246,.08);
      filter:blur(120px);
      top:-150px;
      right:-120px;
      pointer-events:none;
    }

    .page-main::after{
      content:'';
      position:absolute;
      width:400px;
      height:400px;
      border-radius:50%;
      background:rgba(20,184,166,.06);
      filter:blur(120px);
      bottom:-120px;
      left:-120px;
      pointer-events:none;
    }

    /* =========================================
       HEADER
    ========================================= */

    .profile-header{
      display:flex;
      justify-content:space-between;
      align-items:flex-end;
      gap:20px;
      margin-bottom:42px;
      flex-wrap:wrap;
      position:relative;
      z-index:2;
    }

    .profile-badge{
      display:inline-flex;
      align-items:center;
      gap:8px;
      background:var(--accent-light);
      border:1px solid rgba(59,130,246,.25);
      color:#8dbbff;
      padding:6px 14px;
      border-radius:100px;
      font-size:11px;
      font-weight:700;
      letter-spacing:1.5px;
      text-transform:uppercase;
      margin-bottom:18px;
    }

    .profile-title{
      font-family:'DM Serif Display',serif;
      font-size:clamp(30px,4vw,46px);
      line-height:1.1;
      margin-bottom:10px;
      color:#fff;
    }

    .profile-sub{
      color:var(--text-soft);
      font-size:15px;
      line-height:1.7;
      max-width:600px;
    }

    /* =========================================
       PROFILE CARD
    ========================================= */

    .profile-layout{
      display:grid;
      grid-template-columns:340px 1fr;
      gap:26px;
      position:relative;
      z-index:2;
    }

    .profile-sidebar{
      background:linear-gradient(
        180deg,
        rgba(23,45,71,.95),
        rgba(18,35,56,.95)
      );

      border:1px solid var(--line);
      border-radius:26px;
      overflow:hidden;
      position:relative;
      box-shadow:
      0 20px 60px rgba(0,0,0,.45),
      inset 0 1px 0 rgba(255,255,255,.03);
    }

    .profile-cover{
  height:190px;
  background:
  radial-gradient(circle at top left, rgba(59,130,246,.4), transparent 45%),
  linear-gradient(135deg,#172d47,#0a1628);
  position:relative;
}

    .profile-avatar{
  width:110px;
  height:110px;
  border-radius:50%;
  background:linear-gradient(135deg,#3b82f6,#14b8a6);
  border:6px solid var(--surface);

  display:flex;
  align-items:center;
  justify-content:center;

  font-size:38px;
  font-weight:700;
  color:#fff;

  position:absolute;

  left:50%;
  transform:translateX(-50%);

  bottom:-55px;

  overflow:hidden;

  box-shadow:0 12px 35px rgba(0,0,0,.45);
}

   .avatar-change-btn{

  position:absolute;

  left:50%;
  bottom:-108px;

  transform:translateX(-50%);

  display:flex;
  align-items:center;
  justify-content:center;
  gap:8px;

  height:42px;
  padding:0 18px;

  background:rgba(255,255,255,.06);

  border:1px solid rgba(255,255,255,.08);

  border-radius:14px;

  color:#dce8f8;

  font-size:12px;
  font-weight:700;

  letter-spacing:.3px;

  cursor:pointer;

  backdrop-filter:blur(12px);

  transition:
  background .22s ease,
  border-color .22s ease,
  transform .22s ease,
  box-shadow .22s ease;

  z-index:20;
}

.avatar-change-btn:hover{

  background:rgba(59,130,246,.14);

  border-color:rgba(59,130,246,.35);

  transform:translateX(-50%) translateY(-2px);

  box-shadow:
  0 10px 30px rgba(59,130,246,.22);
}
    .profile-side-content{
      padding:78px 32px 32px;
    }

    .teacher-name{
      font-size:25px;
      font-weight:700;
      margin-bottom:8px;
      color:#fff;
    }

    .teacher-role{
      color:var(--text-soft);
      font-size:14px;
      margin-bottom:26px;
    }

    .stat-grid{
      display:grid;
      grid-template-columns:1fr;
      gap:14px;
    }

    .stat-box{
      background:rgba(255,255,255,.02);
      border:1px solid rgba(255,255,255,.04);
      border-radius:18px;
      padding:18px 18px;
    }

    .stat-label{
      color:var(--text-soft);
      font-size:11px;
      text-transform:uppercase;
      letter-spacing:1.2px;
      margin-bottom:8px;
      font-weight:700;
    }

    .stat-value{
      font-size:24px;
      font-weight:700;
      color:#fff;
    }

    /* =========================================
       FORM PANEL
    ========================================= */

    .profile-panel{
      background:rgba(18,35,56,.96);
      border:1px solid var(--line);
      border-radius:26px;
      padding:34px;
      box-shadow:
      0 20px 60px rgba(0,0,0,.45),
      inset 0 1px 0 rgba(255,255,255,.03);
      position:relative;
      overflow:hidden;
    }

    .profile-panel::before{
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
      letter-spacing:1.4px;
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
      top:50%;
      left:18px;
      transform:translateY(-50%);
      color:#6f88a5;
      font-size:16px;
      z-index:5;
    }

    .profile-input{
      width:100%;
      height:58px;
      border-radius:16px;
      border:1.5px solid var(--line-lt);
      background:rgba(255,255,255,.02);
      padding:0 18px 0 54px;
      color:#fff;
      font-size:15px;
      transition:.25s;
      outline:none;
    }

    .profile-input:focus{
      border-color:var(--accent);
      box-shadow:0 0 0 4px rgba(59,130,246,.12);
      background:rgba(255,255,255,.03);
    }

    .profile-input::placeholder{
      color:#5f7289;
    }

    .save-area{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-top:34px;
      gap:20px;
      flex-wrap:wrap;
    }

    .save-note{
      color:var(--text-soft);
      font-size:13px;
    }

    .update-profile{
      border:none!important;
      background:linear-gradient(
        135deg,
        #3b82f6,
        #2563eb
      )!important;

      color:#fff!important;
      height:54px;
      padding:0 28px;
      border-radius:14px;
      font-weight:700;
      font-size:14px;
      letter-spacing:.3px;

      box-shadow:
      0 12px 35px rgba(59,130,246,.35);

      transition:.25s;
    }

    .update-profile:hover{
      transform:translateY(-2px);
      box-shadow:
      0 18px 45px rgba(59,130,246,.42);
    }

    /* =========================================
       FOOTER
    ========================================= */

    footer{
      background:var(--ink);
      border-top:1px solid var(--line);
      padding:38px 0 24px;
      color:rgba(226,234,244,.45);
    }

    footer h5{
      font-family:'DM Serif Display',serif;
      color:rgba(226,234,244,.85);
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

      .profile-layout{
        grid-template-columns:1fr;
      }

    }

    @media(max-width:767px){

      .profile-header{
        align-items:flex-start;
        flex-direction:column;
      }

      .form-grid{
        grid-template-columns:1fr;
      }

      .profile-panel{
        padding:24px;
      }

      .profile-side-content{
        padding:78px 24px 24px;
      }

      .teacher-name{
        font-size:22px;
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

      <a class="navbar-brand" href="teacher.php">
        <span class="brand-dot"></span>
        AttendanceIQ
      </a>

    </div>

    <div id="navbar" class="navbar-collapse collapse">

      <ul class="nav navbar-nav navbar-right">

        <li><a href="teacher.php">Dashboard</a></li>

        <li class="active"><a href="profile.php">Profile</a></li>

        <li><a href="statistics.php">Statistics</a></li>

        <li><a href="about.php">About</a></li>

        <li><a href="contact.php">Contact</a></li>

        <li class="logout-link">
          <a href="logout.php">Logout</a>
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

<?php

  $name = htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8');

  $phone = htmlspecialchars($_SESSION['phone'], ENT_QUOTES, 'UTF-8');

  $email = htmlspecialchars($_SESSION['email'], ENT_QUOTES, 'UTF-8');

  $classes = $_SESSION['classes'];

  $teacher_id = $_SESSION['teacher_id'];

  $firstName = explode(' ', $name)[0];

  $initials = strtoupper(substr($firstName,0,1));

?>

      <!-- HEADER -->

      <div class="profile-header">

        <div>

          <div class="profile-badge">
            Faculty Profile
          </div>

          <h1 class="profile-title">
            Welcome back, <?php echo $firstName; ?>
          </h1>

          <p class="profile-sub">
            Manage your account information and keep your profile updated.
            Everything here is synced with your attendance dashboard.
          </p>

        </div>

      </div>

      <!-- PROFILE LAYOUT -->

      <div class="profile-layout">

        <!-- SIDEBAR -->

        <div class="profile-sidebar">

          <div class="profile-cover">

            <div class="profile-avatar" id="profile-avatar">
              <?php
                $avatarPath = null;
                $glob = glob(__DIR__ . '/../img/avatars/' . $teacher_id . '.*');
                if($glob && count($glob)) {
                  // use web-relative path
                  $path = 'img/avatars/' . basename($glob[0]);
                  echo '<img id="avatar-img" src="' . $path . '?v=' . filemtime(__DIR__ . '/../' . $path) . '" alt="Avatar" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">';
                } else {
                  echo '<span id="avatar-initials">' . $initials . '</span>';
                }
              ?>
            </div>
            <label for="avatar-input" id="avatar-change" class="avatar-change-btn">
  Change Photo
</label>
            <input type="file" id="avatar-input" accept="image/*" style="display:none">

          </div>

          <div class="profile-side-content">

            <h2 class="teacher-name">
              <?php echo $name; ?>
            </h2>

            <p class="teacher-role">
              Faculty Member · AttendanceIQ
            </p>

            <div class="stat-grid">

              <div class="stat-box">
                <div class="stat-label">Classes Managed</div>

                <div class="stat-value">
                  <?php echo $classes == 0 ? 0 : count($classes); ?>
                </div>
              </div>

              <div class="stat-box">
                <div class="stat-label">Teacher ID</div>

                <div class="stat-value">
                  #<?php echo $teacher_id; ?>
                </div>
              </div>

            </div>

          </div>

        </div>

        <!-- PANEL -->

        <div class="profile-panel">

          <div class="section-label">
            Personal Information
          </div>

          <div class="form-grid">

            <!-- NAME -->

            <div class="field-group full">

              <div class="field-label">
                Full Name
              </div>

              <div class="input-shell">

                <span class="input-icon">
                  👤
                </span>

                <input
                  class="profile-input"
                  name="name"
                  placeholder="Enter your name"
                  value="<?php echo $name; ?>"
                >

              </div>

            </div>

            <!-- PHONE -->

            <div class="field-group">

              <div class="field-label">
                Phone Number
              </div>

              <div class="input-shell">

                <span class="input-icon">
                  ☎
                </span>

                <input
                  class="profile-input"
                  name="phone"
                  placeholder="Enter your phone"
                  value="<?php echo $phone; ?>"
                >

              </div>

            </div>

            <!-- EMAIL -->

            <div class="field-group">

              <div class="field-label">
                Email Address
              </div>

              <div class="input-shell">

                <span class="input-icon">
                  ✉
                </span>

                <input
                  class="profile-input"
                  name="email"
                  placeholder="Enter your email"
                  value="<?php echo $email; ?>"
                >

              </div>

            </div>

          </div>

          <div class="save-area">

            <div class="save-note">
              Your changes will be saved instantly to your profile.
            </div>

            <!-- FUNCTIONALITY PRESERVED -->
            <button type="button" id="save-profile" class="btn update-profile">
              Save Changes
            </button>

          </div>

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
            Attendance management system for educational institutions.
          </p>

        </div>

        <div class="col-md-3 col-md-offset-1">

          <h5>
            Quick Links
          </h5>

          <ul>

            <li>
              <a href="teacher.php">Dashboard</a>
            </li>

            <li>
              <a href="profile.php">Profile</a>
            </li>

            <li>
              <a href="statistics.php">Statistics</a>
            </li>

            <li>
              <a href="logout.php">Logout</a>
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