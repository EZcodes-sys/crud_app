<?php
// delete.php — DELETE: Remove a student record
include 'dbconnection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php"); exit();
}
$id = (int)$_GET['id'];

$sql = "DELETE FROM students WHERE id = $id";
if (mysqli_query($conn, $sql)) {
    header("Location: index.php?msg=Record+deleted+successfully");
} else {
    header("Location: index.php?msg=Delete+failed:+" . mysqli_error($conn));
}
exit();
?>
