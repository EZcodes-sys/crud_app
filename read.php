<?php
// read.php — READ: View a single student record
include 'dbconnection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php"); exit();
}
$id  = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$row = mysqli_fetch_assoc($res);
if (!$row) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>View Student</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f4f4; }
        h2   { color: #1a2a4a; }
        .card { background: #fff; padding: 25px; border-radius: 6px;
                max-width: 480px; box-shadow: 0 1px 4px rgba(0,0,0,.1); }
        .row  { display: flex; border-bottom: 1px solid #e2e8f0; padding: 8px 0; }
        .lbl  { width: 140px; font-weight: bold; color: #555; font-size: 13px; }
        .val  { color: #1a2a4a; }
        .btn  { display: inline-block; margin-top: 16px; padding: 8px 16px;
                background: #1a2a4a; color: #fff; border-radius: 4px;
                text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>
<h2>Student Details</h2>
<div class="card">
    <div class="row"><span class="lbl">ID</span><span class="val"><?= $row['id'] ?></span></div>
    <div class="row"><span class="lbl">Name</span><span class="val"><?= htmlspecialchars($row['name']) ?></span></div>
    <div class="row"><span class="lbl">Reg Number</span><span class="val"><?= htmlspecialchars($row['reg_no']) ?></span></div>
    <div class="row"><span class="lbl">Course</span><span class="val"><?= htmlspecialchars($row['course']) ?></span></div>
    <div class="row"><span class="lbl">Email</span><span class="val"><?= htmlspecialchars($row['email']) ?></span></div>
    <div class="row"><span class="lbl">Created At</span><span class="val"><?= $row['created_at'] ?></span></div>
    <a href="index.php" class="btn">Back to List</a>
    <a href="edit.php?id=<?= $row['id'] ?>" class="btn" style="background:#2563eb;margin-left:8px;">Edit</a>
</div>
</body>
</html>
