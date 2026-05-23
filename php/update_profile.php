<?php session_start(); ?>
<?php include 'defines.php'; ?>
<?php
  $name = trim($_POST['name']);
  $phone = trim($_POST['phone']);
  $email = strtolower(trim($_POST['email']));
  $teacher_id = $_SESSION['teacher_id'];
  
  if($name == $_SESSION['name'] && $phone == $_SESSION['phone'] && $email == $_SESSION['email'])
    respond("error","none");
      
  if(verify(EMAIL,$email) === false) respond("error","email");
  if(verify(PHONE,$phone) === false) respond("error","phone");
  if(verify(NAME,$name) === false) respond("error","name");
  
  $con = connectTo();
  $stmt = $con->prepare('SELECT uid FROM teacher WHERE email = ? AND uid != ?');
  $stmt->bind_param('si', $email, $teacher_id);
  $stmt->execute();
  $stmt->store_result();
  if($stmt->num_rows > 0) {
    $stmt->close();
    $con->close();
    respond("error","exists");
  }
  $stmt->close();

  $stmt = $con->prepare('UPDATE teacher SET name = ?, email = ?, phone = ? WHERE uid = ?');
  $stmt->bind_param('sssi', $name, $email, $phone, $teacher_id);
  if($stmt->execute()) {
    if($stmt->affected_rows >= 0) {
      $_SESSION['name'] = $name;
      $_SESSION['email'] = $email;
      $_SESSION['phone'] = $phone;
      $stmt->close();
      $con->close();
      respond("error","none");
    }
  }
  $stmt->close();
  $con->close();
  respond("error","failure");
?>