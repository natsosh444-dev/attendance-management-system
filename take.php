<?php
  $isIndex = 0;
  session_start();
  if(!(array_key_exists('teacher_id',$_SESSION) && isset($_SESSION['teacher_id']))) {
    session_destroy();
    if(!$isIndex) header('Location: index.php');
  }
?>
<?php include 'php/node_class.php'; ?>
<?php
  /*
  login -> session mai save hoga kuch , which will identify the teacher
  addClass -> we will get a link , which will have cN as an identifier of the class
  we use these to find the 'object' of this particular class
  then we show the list of students , with their attendance and stuff 
  then we have javascript which will function on the buttons next to each student
  then we have a save button
  */
  $teacher_id = $_SESSION['teacher_id'];
  $classes = $_SESSION['classes'];
  $name = $_SESSION['name'];
  
  if(!isset( $_GET['cN'] ) || empty( $_GET['cN'] )) {
    die('<h1>Invalid Request</h1>');
  }
  $class_id = $_GET['cN'];
  
  if(!in_array($class_id,$classes)) die( "No such record." );
  // Assuming that we have validated and thrown errors if any , we proceed 
  // By finding the particular object we are talking about 
  
  // Connecting to the database 
  $classNode = new Node;
  $node = $classNode->retrieveObjecti($class_id,$teacher_id) or die("No such record");

  // Intimating the teacher about Number of Classes , and student list
  // A foreach loop which will go on till all students are covered 
  $records = $node->getRecords();
?>
<html>
 <head>
  <link rel="stylesheet" href="css/style.css"/>
  <title><?php echo $name. ' - '.$node->getCode(). ' ('.$node->getSection().') '.$node->getYear(); ?></title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/bootstrap-theme.min.css">
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <!-- Custom styles for this template -->
    <link href="navbar-fixed-top.css" rel="stylesheet">
  <script>
    var numberOfDays = <?php echo $node->getDays(); ?>;
    var class_id = <?php echo $class_id;?>;
    var teacher_id = <?php echo $teacher_id; ?>;
  </script>
  <script src="js/take.js"></script>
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
            <li><a href="teacher.php" style="color: #ecf0f1;">Home</a></li>
            <li><a href="profile.php" style="color: #ecf0f1;">Profile</a></li>
            <li><a href="statistics.php" style="color: #ecf0f1;">Statistics</a></li>
            <li><a href="about.php" style="color: #ecf0f1;">About</a></li>
            <li><a href="contact.php" style="color: #ecf0f1;">Contact</a></li>
            <li><a href="logout.php" style="color: #ecf0f1;">Logout</a></li>
          
          </ul>
        </div><!--/.nav-collapse -->
      </div>
    </nav></br></br></br></br>
    
  
  <div class="container"> 
    <?php 
      echo '<h1>Welcome , '.$name.'</h1>';
      echo '<h3>Class : '.$node->getCode(). ' ('.$node->getSection().') '.$node->getYear().'</h3>';
      echo '<h3>Number of Classes conducted : '.$node->getDays().'</h3>';
      echo '<button class="btn btn-primary" data-toggle="modal" data-target=".bs-example-modal-sm">Help me!</button> <button id="submit" class="btn btn-success">Send</button>';
    ?>
    <div id="studentRecords">
    <?php
      foreach($records as $roll => $data) {
        echo '<div class="student-record">
          <span class="roll"><a href="student.php?roll='.str_replace("/","-",$roll).'&code='.$node->getCode().'&year='.$node->getYear().'&section='.$node->getSection().'">'.$roll.'</a></span>: 
          <span class="present">'.$data['present'].'</span>'.
          ' <button class="marker btn">A</button> <button class="btn btn-danger delete-roll" data-toggle="modal" data-target=".delete-warning">&times;</button>
        </div>';
      }      
    ?>
    </div>
    <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <h2 class="text-center"> Instructions </h2>
          <hr>
          <ol class="text-left">
            <li>Click on any student's roll number to see his/her records, attendance percentage etc.</li>
            <li>The number next to any student shows the number of days he/she has attended your class</li>
            <li>Click the <button class="btn">A</button> button next to that roll number to mark that student as present</li>
            <li>Click the <button class="btn btn-success">P</button> button if you have accidentally marked that student as present</li>
            <li>Click the <button class="btn btn-danger">&times;</button> button to delete that roll number (can't undo this action)</li>
            <li>Click the <button class="btn btn-success">Send</button> button at top to save your attendance details</li>
          </ol>
        </div>
      </div>
    </div>
    <div class="modal fade delete-warning" tabindex="-1" role="dialog" aria-labelledby="delete-warning" aria-hidden="true">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <h2 class="text-center"> Do you really want to delete <span class="warning-roll"></span> ?</h2>
          <hr>
          <div class="text-center">
            <p>
              Are you sure you want to delete <span class="warning-roll"></span> ? <br>
              You can't undo this action.
            </p>
            <button class="btn btn-danger delete-rollnumber">Delete</button> <button class="btn btn-primary" onclick="$('.delete-warning').modal('hide');">Cancel</button>
          </div>
        </div>
      </div>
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
