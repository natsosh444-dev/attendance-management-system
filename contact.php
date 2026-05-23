<?php
session_start();

$message_sent  = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $name    = isset($_POST['name'])    ? trim($_POST['name'])    : '';
  $email   = isset($_POST['email'])   ? trim($_POST['email'])   : '';
  $phone   = isset($_POST['phone'])   ? trim($_POST['phone'])   : '';
  $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
  $message = isset($_POST['message']) ? trim($_POST['message']) : '';

  if (empty($name) || empty($email) || empty($subject) || empty($message)) {

    $error_message = 'Please fill in all required fields.';

  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $error_message = 'Please enter a valid email address.';

  } elseif (strlen($message) < 10) {

    $error_message = 'Message must be at least 10 characters.';

  } else {

    $message_sent = true;

  }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Contact — AttendanceIQ</title>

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
      width:520px;
      height:520px;
      border-radius:50%;
      background:rgba(59,130,246,.10);
      filter:blur(120px);
      top:-180px;
      right:-100px;
      pointer-events:none;
    }

    .page-shell::after{
      content:'';
      position:absolute;
      width:420px;
      height:420px;
      border-radius:50%;
      background:rgba(20,184,166,.08);
      filter:blur(120px);
      bottom:-140px;
      left:-120px;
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
      margin-bottom:54px;
    }

    .hero-badge{
      display:inline-flex;
      align-items:center;
      gap:8px;
      background:var(--accent-light);
      border:1px solid rgba(59,130,246,.25);
      color:#8dbbff;
      padding:7px 16px;
      border-radius:100px;
      font-size:11px;
      font-weight:700;
      letter-spacing:1.5px;
      text-transform:uppercase;
      margin-bottom:22px;
    }

    .hero-title{
      font-family:'DM Serif Display',serif;
      font-size:clamp(38px,5vw,64px);
      line-height:1.05;
      margin-bottom:18px;
      color:#fff;
    }

    .hero-title span{
      color:#7fb2ff;
      font-style:italic;
    }

    .hero-sub{
      max-width:680px;
      margin:0 auto;
      color:var(--text-soft);
      font-size:16px;
      line-height:1.9;
    }

    /* =========================================
       CONTACT GRID
    ========================================= */

    .contact-grid{
      display:grid;
      grid-template-columns:340px 1fr;
      gap:26px;
      position:relative;
      z-index:2;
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
       INFO SIDEBAR
    ========================================= */

    .info-sidebar{
      padding:30px;
      height:fit-content;
    }

    .section-label{
      font-size:11px;
      font-weight:700;
      letter-spacing:1.4px;
      text-transform:uppercase;
      color:var(--text-soft);
      margin-bottom:24px;
      padding-bottom:14px;
      border-bottom:1px solid var(--line);
    }

    .info-stack{
      display:flex;
      flex-direction:column;
      gap:16px;
    }

    .info-card{
      background:rgba(255,255,255,.02);
      border:1px solid rgba(255,255,255,.04);
      border-radius:22px;
      padding:22px;
      transition:.25s;
      position:relative;
      overflow:hidden;
    }

    .info-card:hover{
      transform:translateY(-4px);
      border-color:rgba(59,130,246,.22);
      box-shadow:0 18px 40px rgba(0,0,0,.24);
    }

    .info-icon{
      width:52px;
      height:52px;
      border-radius:16px;

      background:linear-gradient(
        135deg,
        rgba(59,130,246,.18),
        rgba(20,184,166,.16)
      );

      border:1px solid rgba(59,130,246,.18);

      display:flex;
      align-items:center;
      justify-content:center;

      font-size:22px;

      margin-bottom:18px;
    }

    .info-card h4{
      color:#fff;
      font-size:16px;
      font-weight:700;
      margin-bottom:10px;
    }

    .info-card p{
      color:var(--text-soft);
      font-size:13px;
      line-height:1.8;
      margin:0;
    }

    /* =========================================
       FORM PANEL
    ========================================= */

    .form-panel{
      padding:34px;
    }

    /* =========================================
       ALERTS
    ========================================= */

    .flash{
      border-radius:18px;
      padding:18px 20px;
      font-size:14px;
      font-weight:500;
      display:flex;
      align-items:flex-start;
      gap:12px;
      margin-bottom:26px;
      border:1px solid transparent;
    }

    .flash-ok{
      background:rgba(34,197,94,.10);
      border-color:rgba(34,197,94,.22);
      color:#8af0b1;
    }

    .flash-err{
      background:rgba(239,68,68,.10);
      border-color:rgba(239,68,68,.22);
      color:#ffb0b0;
    }

    .flash-icon{
      font-size:16px;
      flex-shrink:0;
      margin-top:1px;
    }

    /* =========================================
       FORM
    ========================================= */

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

    .field-label .req{
      color:#8dbbff;
    }

    .field-label .optional{
      text-transform:none;
      font-weight:400;
      letter-spacing:0;
      color:#5f7289;
      font-size:10px;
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
      z-index:5;
    }

    .textarea-icon{
      top:18px;
      transform:none;
    }

    .contact-input,
    .contact-textarea{
      width:100%;
      border-radius:18px;
      border:1.5px solid var(--line-lt);
      background:rgba(255,255,255,.02);
      color:#fff;
      font-size:14px;
      outline:none;
      transition:.25s;
      font-family:'DM Sans',sans-serif;
    }

    .contact-input{
      height:58px;
      padding:0 18px 0 54px;
    }

    .contact-textarea{
      min-height:170px;
      resize:vertical;
      line-height:1.8;
      padding:16px 18px 16px 54px;
    }

    .contact-input:focus,
    .contact-textarea:focus{
      border-color:var(--accent);
      background:rgba(255,255,255,.03);
      box-shadow:0 0 0 4px rgba(59,130,246,.12);
    }

    .contact-input::placeholder,
    .contact-textarea::placeholder{
      color:#5f7289;
    }

    /* =========================================
       SUBMIT
    ========================================= */

    .submit-row{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:20px;
      flex-wrap:wrap;
      margin-top:34px;
    }

    .submit-note{
      color:var(--text-soft);
      font-size:13px;
      line-height:1.7;
    }

    .submit-btn{
      border:none!important;

      background:linear-gradient(
        135deg,
        #3b82f6,
        #2563eb
      )!important;

      color:#fff!important;

      height:56px;

      padding:0 30px;

      border-radius:16px;

      font-size:14px;
      font-weight:700;
      letter-spacing:.3px;

      box-shadow:
      0 14px 40px rgba(59,130,246,.35);

      transition:.25s;
    }

    .submit-btn:hover{
      transform:translateY(-2px);

      box-shadow:
      0 18px 50px rgba(59,130,246,.42);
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

      .contact-grid{
        grid-template-columns:1fr;
      }

    }

    @media(max-width:767px){

      .hero-title{
        font-size:42px;
      }

      .form-grid{
        grid-template-columns:1fr;
      }

      .info-sidebar,
      .form-panel{
        padding:24px;
      }

      .submit-row{
        align-items:flex-start;
        flex-direction:column;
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

        <li>
          <a href="index.php">Home</a>
        </li>

        <li>
          <a href="about.php">About</a>
        </li>

        <li class="active">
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

      <div class="hero-wrap">

        <div class="hero-badge">
          Get In Touch
        </div>

        <h1 class="hero-title">
          We'd love to <span>hear</span><br>
          from you
        </h1>

        <p class="hero-sub">
          Questions, suggestions, bug reports, or feedback —
          send us a message and our team will respond as soon as possible.
        </p>

      </div>

      <!-- CONTACT GRID -->

      <div class="contact-grid">

        <!-- INFO -->

        <div class="glass-card info-sidebar">

          <div class="section-label">
            Support Channels
          </div>

          <div class="info-stack">

            <div class="info-card">

              <div class="info-icon">
                💬
              </div>

              <h4>
                General Enquiries
              </h4>

              <p>
                Ask questions related to the platform, project details, or system functionality.
              </p>

            </div>

            <div class="info-card">

              <div class="info-icon">
                🎓
              </div>

              <h4>
                Student Support
              </h4>

              <p>
                Need help checking attendance records or accessing your dashboard?
              </p>

            </div>

            <div class="info-card">

              <div class="info-icon">
                👨‍🏫
              </div>

              <h4>
                Faculty Assistance
              </h4>

              <p>
                Report issues, suggest features, or get help managing classes.
              </p>

            </div>

            <div class="info-card">

              <div class="info-icon">
                ⚡
              </div>

              <h4>
                Fast Response
              </h4>

              <p>
                Our team usually replies within 24–48 hours during working days.
              </p>

            </div>

          </div>

        </div>

        <!-- FORM -->

        <div class="glass-card form-panel">

          <div class="section-label">
            Send A Message
          </div>

          <!-- SUCCESS -->

          <?php if ($message_sent): ?>

            <div class="flash flash-ok">

              <span class="flash-icon">
                ✓
              </span>

              <span>
                Your message was received successfully. We'll get back to you shortly.
              </span>

            </div>

          <?php endif; ?>

          <!-- ERROR -->

          <?php if (!empty($error_message)): ?>

            <div class="flash flash-err">

              <span class="flash-icon">
                ⚠
              </span>

              <span>
                <?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?>
              </span>

            </div>

          <?php endif; ?>

          <!-- FORM -->

          <form method="POST"
                action="contact.php"
                autocomplete="off">

            <div class="form-grid">

              <!-- NAME -->

              <div class="field-group">

                <div class="field-label">
                  Full Name <span class="req">*</span>
                </div>

                <div class="input-shell">

                  <span class="input-icon">
                    👤
                  </span>

                  <input
                    type="text"
                    name="name"
                    class="contact-input"
                    placeholder="Your full name"
                    required

                    value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                  >

                </div>

              </div>

              <!-- PHONE -->

              <div class="field-group">

                <div class="field-label">
                  Phone
                  <span class="optional">(optional)</span>
                </div>

                <div class="input-shell">

                  <span class="input-icon">
                    ☎
                  </span>

                  <input
                    type="tel"
                    name="phone"
                    class="contact-input"
                    placeholder="Your phone number"

                    value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                  >

                </div>

              </div>

              <!-- EMAIL -->

              <div class="field-group full">

                <div class="field-label">
                  Email Address <span class="req">*</span>
                </div>

                <div class="input-shell">

                  <span class="input-icon">
                    ✉
                  </span>

                  <input
                    type="email"
                    name="email"
                    class="contact-input"
                    placeholder="you@example.com"
                    required

                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                  >

                </div>

              </div>

              <!-- SUBJECT -->

              <div class="field-group full">

                <div class="field-label">
                  Subject <span class="req">*</span>
                </div>

                <div class="input-shell">

                  <span class="input-icon">
                    📝
                  </span>

                  <input
                    type="text"
                    name="subject"
                    class="contact-input"
                    placeholder="What is this about?"
                    required

                    value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                  >

                </div>

              </div>

              <!-- MESSAGE -->

              <div class="field-group full">

                <div class="field-label">
                  Message <span class="req">*</span>
                </div>

                <div class="input-shell">

                  <span class="input-icon textarea-icon">
                    💬
                  </span>

                  <textarea
                    name="message"
                    class="contact-textarea"
                    placeholder="Tell us more about your inquiry&#10;(minimum 10 characters)"
                    required
                  ><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>

                </div>

              </div>

            </div>

            <!-- SUBMIT -->

            <div class="submit-row">

              <div class="submit-note">
                Your message is securely submitted and reviewed by our support team.
              </div>

              <button type="submit" class="submit-btn">
                Send Message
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
            Modern attendance management system designed for educational institutions and academic efficiency.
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