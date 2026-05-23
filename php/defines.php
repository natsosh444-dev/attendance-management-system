<?php
DEFINE('DB_USER','root');
DEFINE('DB_PASS','');
DEFINE('DB_HOST','localhost');
DEFINE('DB_DB','attendance');
DEFINE('EMAIL',1);
DEFINE('PHONE',2);
DEFINE('ROLL',3);
DEFINE('CODE',4);
DEFINE('NAME',5);
DEFINE('NUMBER',6);

function connectTo() {
  /*
   Does -> Connects to data base
   Returns -> Connection object
  */
  $con = new mysqli(DB_HOST,DB_USER,DB_PASS,DB_DB);
  if($con->connect_errno) {
    if(ob_get_level()) { while(ob_get_level()) ob_end_clean(); }
    ini_set('display_errors', 0);
    error_reporting(0);
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(array('error'=>'db_connect','msg'=>$con->connect_error));
    exit;
  }
  $con->set_charset('utf8mb4');
  return $con;   
}

function sqlReady($input) {
  /*
   Takes -> Any string
   Returns -> Escapes the string
  */
  $con = connectTo();
  $string = $con->real_escape_string($input);
  $con->close();
  return $string; 
}

function hashPass($pass,$rounds = 9) {
  /*
   Takes -> Password
   Returns -> Hashes the password
  */
  return password_hash($pass, PASSWORD_BCRYPT);
}

function verifyPass($input,$hash) {
  /*
   Takes -> 2 Password strings
   Returns -> true if matches false if doesn't
  */
  return password_verify($input,$hash);
}

function respond($as,$what,$code = 200) {
  /*
   Takes -> key and value
   Does -> Dies by printing json_encoded array having the key and value
  */
  if(ob_get_level()) { while(ob_get_level()) ob_end_clean(); }
  ini_set('display_errors', 0);
  error_reporting(0);
  header('Content-Type: application/json');
  http_response_code($code);
  echo json_encode(array($as=>$what));
  exit;
}

function updateSession($email) {
  /*
   Takes -> email
   Does -> Updates the SESSION variable as per the email
  */
  $con = connectTo();
  $stmt = $con->prepare('SELECT uid,name,email,phone FROM teacher WHERE email = ?');
  $stmt->bind_param('s', $email);
  $stmt->execute();
  $result = $stmt->get_result();
  $exists = $result->fetch_assoc();
  $stmt->close();

  if(!$exists) {
    $con->close();
    return false;
  }

  $_SESSION['name'] = $exists['name'];
  $_SESSION['email'] = $exists['email'];
  $_SESSION['phone'] = $exists['phone'];
  $_SESSION['teacher_id'] = $exists['uid'];
  $_SESSION['classes'] = 0;

  $stmt = $con->prepare('SELECT uid FROM classes WHERE teacher_uid = ?');
  $stmt->bind_param('i', $_SESSION['teacher_id']);
  $stmt->execute();
  $result = $stmt->get_result();
  $cls = array();
  while($row = $result->fetch_array()) {
    $cls[] = $row[0];
  }
  $stmt->close();

  if(count($cls)) {
    $_SESSION['classes'] = $cls;
  }

  $con->close();
  session_write_close();
  return true;
}

function verify($type,$input) {
  /*
   Takes -> Type of regex checker and the input
   Does -> Computes the regex 
   Returns -> Returns true and false
  */
  $reEmail = '/^([\S]+)@([\S]+)\.([\S]+)$/';
  $rePhone = '/^[0-9]{10}$/';
  $reCode  = '/^([A-Za-z]{3})-([0-9]{3})$/';
  $reRoll  = '/^([0-9]{3})\/([A-Za-z]{2})\/([0-9]{2})$/';
  $reName  = "/^[A-Za-z ']+$/";
  $reNum  = '/^[0-9]+$/';
  $m = array();
  switch($type) {
    case EMAIL : 
      preg_match($reEmail,$input,$m);
    break;
    case PHONE : 
      preg_match($rePhone,$input,$m);
    break;
    case CODE : 
      preg_match($reCode,$input,$m);
    break;
    case ROLL : 
      preg_match($reRoll,$input,$m);
    break;
    case NAME : 
      preg_match($reName,$input,$m);
    break;
    case NUMBER : 
      preg_match($reNum,$input,$m);
    break;
  }
  return count($m) == 0? false : true;
}
?>
