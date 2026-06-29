<?php
// edit.php — UPDATE: Load record into form and save changes
include 'dbconnection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php"); exit();
}
$id  = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$row = mysqli_fetch_assoc($res);
if (!$row) { header("Location: index.php"); exit(); }

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = mysqli_real_escape_string($conn, trim($_POST['name']));
    $reg_no = mysqli_real_escape_string($conn, trim($_POST['reg_no']));
    $course = mysqli_real_escape_string($conn, trim($_POST['course']));
    $email  = mysqli_real_escape_string($conn, trim($_POST['email']));

    if ($name && $reg_no && $course && $email) {
        $sql = "UPDATE students SET name='$name', reg_no='$reg_no',
                course='$course', email='$email' WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php?msg=Record+updated+successfully");
            exit();
        } else {
            $error = "Update failed: " . mysqli_error($conn);
        }
    } else {
        $error = "All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Edit Student</title>
    <style>
        body  { font-family: Arial, sans-serif; margin: 30px; background: #f4f4f4; }
        h2    { color: #1a2a4a; }
        form  { background: #fff; padding: 25px; border-radius: 6px;
                max-width: 480px; box-shadow: 0 1px 4px rgba(0,0,0,.1); }
        label { display: block; margin-bottom: 4px; font-weight: bold; font-size: 13px; }
        input { width: 100%; padding: 8px; margin-bottom: 14px; border: 1px solid #ccc;
                border-radius: 4px; box-sizing: border-box; }
        .btn  { padding: 9px 18px; background: #2563eb; color: #fff; border: none;
                border-radius: 4px; cursor: pointer; }
        .back { color: #2563eb; text-decoration: none; margin-left: 10px; font-size: 13px; }
        .err  { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
<h2>Edit Student Record</h2>
<?php if ($error) echo "<p class='err'>$error</p>"; ?>
<form method="POST" action="edit.php?id=<?= $id ?>">
    <label>Full Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
    <label>Registration Number</label>
    <input type="text" name="reg_no" value="<?= htmlspecialchars($row['reg_no']) ?>" required>
    <label>Course</label>
    <input type="text" name="course" value="<?= htmlspecialchars($row['course']) ?>" required>
    <label>Email Address</label>
    <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>
    <button type="submit" class="btn">Update Record</button>
    <a href="index.php" class="back">Cancel</a>
</form>
</body>
</html>
