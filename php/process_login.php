<?php session_start(); ?>
<?php include 'defines.php'; ?>
<?php
/*********** VALIDATE ALL VARIABLES ************/
foreach($_POST as $p) 
  if(empty($p) || !isset($p))
    respond("error","empty");

$pass = $_POST['password'];
$email = strtolower(trim($_POST['email']));

if(verify(EMAIL,$email) === false) respond("error","email");

/*********** SEARCH **********/
$con = connectTo();
$stmt = $con->prepare('SELECT uid, name, email, phone, password FROM teacher WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
if(!$result || $result->num_rows === 0) {
  $stmt->close();
  $con->close();
  respond("error","not_found");
}
$exists = $result->fetch_assoc();
$stmt->close();

if(verifyPass($pass,$exists['password'])) {
  // START SESSION
  $_SESSION['name'] = $exists['name'];
  $_SESSION['email'] = $exists['email'];
  $_SESSION['phone'] = $exists['phone'];
  $_SESSION['teacher_id'] = $exists['uid'];
  $_SESSION['classes'] = 0;

  $stmt = $con->prepare('SELECT uid FROM classes WHERE teacher_uid = ?');
  if($stmt) {
    $stmt->bind_param('i', $_SESSION['teacher_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $classes = array();
    while($row = $result->fetch_array()) {
      $classes[] = $row[0];
    }
    if(count($classes)) {
      $_SESSION['classes'] = $classes;
    }
    $stmt->close();
  }
  $con->close();
  session_write_close();
  die(json_encode(array("error"=>"none","session"=>$_SESSION)));
} else {
  $con->close();
  respond("error","incorrect");
}
?>
