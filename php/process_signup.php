<?php include 'defines.php'; ?>
<?php
// Debug: log POST payload and execution trace
file_put_contents(__DIR__ . '/test_write.txt', date('c') . " - process_signup called\nPOST: " . json_encode($_POST) . "\n", FILE_APPEND);

/*********** VALIDATION ************/
foreach($_POST as $p) {
  if(empty($p) || !isset($p)) {
    file_put_contents(__DIR__ . '/test_write.txt', date('c') . " - validation failed: empty field\n", FILE_APPEND);
    respond("error","empty");
  }
}
    
if($_POST['password'] != $_POST['password2']) {
  file_put_contents(__DIR__ . '/test_write.txt', date('c') . " - validation failed: mismatch password\n", FILE_APPEND);
  respond("error","mismatch");
}
if(strlen($_POST['password']) < 6) {
  file_put_contents(__DIR__ . '/test_write.txt', date('c') . " - validation failed: small password\n", FILE_APPEND);
  respond("error","small");
}
  
$email = strtolower(trim($_POST['email']));
$name = trim($_POST['name']);
$phone = trim($_POST['phone']);

/************* REGEX ************/
if(verify(EMAIL,$email) === false) {
  file_put_contents(__DIR__ . '/test_write.txt', date('c') . " - validation failed: invalid email ($email)\n", FILE_APPEND);
  respond("error","email");
}
if(verify(PHONE,$phone) === false) {
  file_put_contents(__DIR__ . '/test_write.txt', date('c') . " - validation failed: invalid phone ($phone)\n", FILE_APPEND);
  respond("error","phone");
}
if(verify(NAME,$name) === false) {
  file_put_contents(__DIR__ . '/test_write.txt', date('c') . " - validation failed: invalid name ($name)\n", FILE_APPEND);
  respond("error","name");
}

/************ SEARCH ***********/
$con = connectTo();
$stmt = $con->prepare('SELECT uid FROM teacher WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
$stmt_num_rows = $stmt->num_rows;
if($stmt_num_rows > 0) {
  $stmt->close();
  $con->close();
  file_put_contents(__DIR__ . '/test_write.txt', date('c') . " - signup failed: email exists ($email)\n", FILE_APPEND);
  respond("error","exists");
}
$stmt->close();

/*********** INSERT ************/
$pass = hashPass($_POST['password']);
$stmt = $con->prepare('INSERT INTO teacher (name, email, phone, password) VALUES (?, ?, ?, ?)');
$stmt->bind_param('ssss', $name, $email, $phone, $pass);
if(!$stmt->execute()) {
  file_put_contents(__DIR__ . '/test_write.txt', date('c') . " - db error on insert: " . $stmt->error . "\n", FILE_APPEND);
  $stmt->close();
  $con->close();
  respond("error","db_error");
}
$stmt->close();
$con->close();
file_put_contents(__DIR__ . '/test_write.txt', date('c') . " - signup success for: " . $email . "\n", FILE_APPEND);
respond("error","none");
?>