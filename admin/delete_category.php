<?php
require '../db.php';
requireEditMode();

$id = (int)$_GET['id'];

$sql = "DELETE FROM categories WHERE id=$id";
$conn->query($sql);

header("Location: ../index.php");
exit;
?>