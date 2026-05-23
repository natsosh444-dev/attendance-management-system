<?php
session_start();
include 'defines.php';

if(!(array_key_exists('teacher_id', $_SESSION) && isset($_SESSION['teacher_id']))) {
  respond('error','auth');
}

$teacher_id = intval($_SESSION['teacher_id']);

if(empty($_FILES) || !isset($_FILES['avatar'])) {
  respond('error','no_file');
}

$f = $_FILES['avatar'];
if($f['error'] !== UPLOAD_ERR_OK) {
  respond('error','upload_error');
}

// Validate size (max 2MB)
if($f['size'] > 2 * 1024 * 1024) {
  respond('error','too_large');
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $f['tmp_name']);
finfo_close($finfo);

$allowed = array('image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif');
if(!array_key_exists($mime, $allowed)) {
  respond('error','invalid_type');
}

$ext = $allowed[$mime];
$uploadDir = __DIR__ . '/../img/avatars';
if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$dest = $uploadDir . '/' . $teacher_id . '.' . $ext;

// Remove previous avatar variants for this user
foreach (glob($uploadDir . '/' . $teacher_id . '.*') as $old) {
  @unlink($old);
}

if(!move_uploaded_file($f['tmp_name'], $dest)) {
  respond('error','move_failed');
}

// Success
respond('error','none');

?>