<?php
  session_start();
  $isIndex = 0;
  if(!(array_key_exists('teacher_id',$_SESSION) && isset($_SESSION['teacher_id']))) {
    session_destroy();
    if(!$isIndex) header('Location: index.php');
  }
?>
<?php include 'php/node_class.php'; ?>
<html>
 <head>
  <link rel="stylesheet" href="css/style.css"/>
  <title>Statistics</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/bootstrap-theme.min.css">
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/highcharts.js"></script>
  <script src="js/highcharts-exporting.js"></script>
  <script src="js/statistics.js"></script>
  <!-- Custom styles for this template -->
    <link href="navbar-fixed-top.css" rel="stylesheet">
 </head>
 <body>
   <!-- Fixed navbar -->
    <nav class="navbar navbar-fixed-top" style="background: linear-gradient(to right, #2c3e50, #34495e); box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar" style="border-color: #ecf0f1;">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar" style="background-color: #ecf0f1;"></span>
            <span class="icon-bar" style="background-color: #ecf0f1;"></span>
            <span class="icon-bar" style="background-color: #ecf0f1;"></span>
          </button>
          <a class="navbar-brand" href="index.php" style="color: #ecf0f1; font-size: 22px; font-weight: bold; letter-spacing: 0.5px;">📚 Attendance System</a>
        </div>
        <div id="navbar" class="navbar-collapse collapse">
          <ul class="nav navbar-nav navbar-right" style="margin-top: 5px;">
            <li><a href="teacher.php" style="color: #ecf0f1;">Dashboard</a></li>
            <li><a href="profile.php" style="color: #ecf0f1;">Profile</a></li>
            <li class="active"><a href="statistics.php" style="color: #ecf0f1;">Statistics</a></li>
            <li><a href="about.php" style="color: #ecf0f1;">About</a></li>
            <li><a href="contact.php" style="color: #ecf0f1;">Contact</a></li>
            <li><a href="logout.php" style="color: #ecf0f1;">Logout</a></li>
          </ul>
        </div><!--/.nav-collapse -->
      </div>
    </nav><br><br><br><br>
  <div class="container">
    <div class="wrapper">
      <?php
        $classes = $_SESSION['classes'];
        $teacher_id = $_SESSION['teacher_id'];
        $n = new Node;
        if($classes != 0) {
          $data = array();
          foreach($classes as $c) {
            $node = $n->retrieveObjecti($c,$teacher_id) or die("No such record");

            $key = $node->getCode().' ( '.$node->getSection().' ) ,'.$node->getYear();
          
            $total_days = $node->getDays();
           
            $data[$key] = array("total"=>$total_days,"average"=>0,"detained"=>0);
            if($total_days)  {
              $detained = array();
              $sum = 0;
              $count = 0;
              foreach($node->getRecords() as $roll => $rec) {
                $sum += $rec['present'];
                $count++;
                if($rec['present']/$total_days < 0.5)  $detained[$roll] = (100*($rec['present']/$total_days));
              }
              $data[$key]['average'] = ($sum/($count));
              $data[$key]['detained'] = $detained;
            }
          }
          echo '<script> var data = '.json_encode($data).'; </script>';
          echo '<ul class="nav nav-tabs">
            <li class="active"><a href="#graph">Average Attendance</a></li>
            <li><a href="#detained">Short Attendance</a></li>
          </ul>
          <div class="content">
            <div id="graph">
            </div>
            <div id="detained">';
          foreach($data as $class => $d) {
            echo '<div class="classes">'.$class.' <span class="badge">'.($d['detained']==0?0:count($d['detained'])).'</span> <div class="list">';
            if($d['detained'] !=0)
              foreach($d['detained'] as $roll => $percent) {
                echo '<p>'.$roll.' ( '.$percent.' % )</p>';
              }
            echo '</div></div>';
          }
          echo '
            </div>
          </div>
          ';
        }
        else {
          echo "<h3> You have no classes added yet </h3>";
        }
      ?>
    </div>
  </div>
  <!-- FOOTER -->
  <footer style="background: linear-gradient(to right, #2c3e50, #34495e); color: #ecf0f1; margin-top: 50px; padding: 40px 0; text-align: center; box-shadow: 0 -2px 10px rgba(0,0,0,0.1);">
    <div class="container">
      <div class="row">
        <div class="col-md-6" style="text-align: left; border-right: 1px solid rgba(236, 240, 241, 0.2);">
          <h5 style="font-weight: bold; margin-bottom: 15px;">📚 Attendance System</h5>
          <p style="font-size: 14px; margin-bottom: 10px;">An online attendance management system for educational institutions.</p>
        </div>
        <div class="col-md-6" style="text-align: left;">
          <h5 style="font-weight: bold; margin-bottom: 15px;">Quick Links</h5>
          <ul style="list-style: none; padding: 0; font-size: 14px;">
            <li><a href="teacher.php" style="color: #ecf0f1; text-decoration: none;">Dashboard</a></li>
            <li><a href="profile.php" style="color: #ecf0f1; text-decoration: none;">Profile</a></li>
            <li><a href="statistics.php" style="color: #ecf0f1; text-decoration: none;">Statistics</a></li>
          </ul>
        </div>
      </div>
      <hr style="border-color: rgba(236, 240, 241, 0.2); margin: 20px 0;">
      <p style="font-size: 13px; margin: 0;">&copy; 2026 Attendance System. Developed by Information Science Students.</p>
    </div>
  </footer>
 </body>
</html>
