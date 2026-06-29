<?php
include('dbconnection.php');

if (isset($_POST['submit'])) {
    $name    = mysqli_real_escape_string($con, $_POST['name']);
    $email   = mysqli_real_escape_string($con, $_POST['email']);
    $phone   = mysqli_real_escape_string($con, $_POST['phone']);
    $address = mysqli_real_escape_string($con, $_POST['address']);

    $query = mysqli_query($con, "INSERT INTO tblusers (Name, Email, Phone, Address)
                                  VALUES ('$name', '$email', '$phone', '$address')");
    if ($query) {
        echo "<script>alert('Record inserted successfully!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Error inserting record. Please try again.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Record</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width:600px;">
    <h3 class="mb-4">Add New User</h3>
    <form method="POST" action="create.php">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Save Record</button>
        <a href="index.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
</body>
</html>
