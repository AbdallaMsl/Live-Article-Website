<?php
include '../includes/config.php';
include '../includes/firebaseRDB.php';

$rdb = new firebaseRDB($databaseURL);
$id = $_GET['id'] ?? '';

if ($id) {
  $rdb->delete("/articles", $id);
}

header("Location: dashboard.php");
exit;
?>
