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
  <title>Edit Class</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/bootstrap-theme.min.css">
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/class.js"></script>
  <style>.form-control{display:inline-block !important; width: 185px !important; margin:5px !important;}.details{padding:5px 10px;margin-bottom:30px;border: 1px solid lightgrey;border-top: none;}}</style>
 </head>
 <body>
  <div id="header" class="clearfix" style="background: linear-gradient(to right, #2c3e50, #34495e); color: white; padding: 20px 10px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h1 style="margin: 0; font-size: 28px;">📋 Edit Class Details</h1>
    <h4 style="margin: 5px 0 0 0; font-weight: 300; opacity: 0.9;">Manage your course information</h4>	
  </div>
  <nav class="navbar navbar-default" id="sub-menu" style="margin-top: -50px;">  
    <div class="navbar-header">    
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">      
        <span class="sr-only">Toggle navigation</span>      
        <span class="icon-bar"></span>      
        <span class="icon-bar"></span>      
        <span class="icon-bar"></span>    
      </button>  
    </div>  
    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">    
      <ul class="nav navbar-nav navbar-left">      
        <li><a href="teacher.php">Home</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li class="active"><a href="class.php">Classes</a></li>
        <li><a href="statistics.php">Statistics</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>  
    </div>  
  </nav> 
  <div class="container">
    <h2> You can edit details of your classes here. </h2>
    <?php
      $classes = $_SESSION['classes'];
      $teacher_id = $_SESSION['teacher_id'];
      if(!$classes) echo '<h4> You haven\'t taken any classes yet. </h4>';
      else {
        foreach($classes as $class_id) {
          $n = new Node;
          $node = $n->retrieveObjecti($class_id,$teacher_id) or die("No such record");
          $code = htmlspecialchars($node->getCode(), ENT_QUOTES, 'UTF-8');
          $section = htmlspecialchars($node->getSection(), ENT_QUOTES, 'UTF-8');
          $year = htmlspecialchars($node->getYear(), ENT_QUOTES, 'UTF-8');
          $semester = htmlspecialchars($node->getSemester(), ENT_QUOTES, 'UTF-8');
          
          echo '<ul class="nav nav-tabs">
                  <li class="active"><a href="#"><strong>'.$code . ' ( '.$section.' ) , '.$year.'</strong></a></li>
                </ul>';
          echo '<div class="details" id="_'.$class_id.'_">';
          echo 'Code : <input class="form-control" name="code" value="'.$code.'" placeholder="Enter code , eg INSY-3072">';;
          echo 'Year : <input class="form-control" name="year" value="'.$year.'" placeholder="Enter Year">';
          echo 'Section : <input class="form-control" name="section" value="'.$section.'" placeholder="Enter Section">';
          echo 'Semester : <input class="form-control" name="semester" value="'.$semester.'" placeholder="Enter Semester">';
          echo '<button class="btn btn-success update">Update</button>';
          echo '</div>';
        }
      }
    ?>
  </div>
  <!-- FOOTER -->
  <footer style="background: linear-gradient(to right, #2c3e50, #34495e); color: #ecf0f1; margin-top: 50px; padding: 40px 0; text-align: center; box-shadow: 0 -2px 10px rgba(0,0,0,0.1);">
    <div class="container">
      <div class="row">
        <div class="col-md-6" style="text-align: left; border-right: 1px solid rgba(236, 240, 241, 0.2);">
          <h5 style="font-weight: bold; margin-bottom: 15px;">📋 Attendance System</h5>
          <p style="font-size: 14px; margin-bottom: 10px;">An online attendance management system for educational institutions.</p>
        </div>
        <div class="col-md-6" style="text-align: left;">
          <h5 style="font-weight: bold; margin-bottom: 15px;">Quick Links</h5>
          <ul style="list-style: none; padding: 0; font-size: 14px;">
            <li><a href="teacher.php" style="color: #ecf0f1; text-decoration: none;">Dashboard</a></li>
            <li><a href="profile.php" style="color: #ecf0f1; text-decoration: none;">Profile</a></li>
            <li><a href="class.php" style="color: #ecf0f1; text-decoration: none;">Classes</a></li>
          </ul>
        </div>
      </div>
      <hr style="border-color: rgba(236, 240, 241, 0.2); margin: 20px 0;">
      <p style="font-size: 13px; margin: 0;">&copy; 2026 Attendance System. Developed by Information Science Students.</p>
    </div>
  </footer>
 </body>
</html>
