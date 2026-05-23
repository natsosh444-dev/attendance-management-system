<?php session_start(); ?>
<?php include 'node_class.php'; ?>
<?php
  $content = isset($_POST['content']) ? $_POST['content'] : array();
  $class_id = isset($_POST['class_id']) ? $_POST['class_id'] : null;
  $teacher_id = $_SESSION['teacher_id'];

  if(!$class_id || !in_array($class_id,$_SESSION['classes'])) respond("error","not_found");

  // Create node
  $classNode = new Node;
  // Retrieve object
  $node = $classNode->retrieveObjecti($class_id,$teacher_id) or respond("error","not_found");
  // Set presence
  $timestamp = time();
  foreach($content as $c) {
    if(!isset($c['roll']) || !isset($c['newpresent'])) {
      continue;
    }
    $node->setPresence($c['roll'],$c['newpresent'],$timestamp);
  }
  $node->setDays($node->getDays()+1);
  // Save object
  if($node->saveNode()) {
    respond("error","none");
  }
  respond("error","failure");
?>