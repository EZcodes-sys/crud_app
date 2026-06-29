<?php
// index.php — READ: Fetch and display all student records
include 'dbconnection.php';

$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Records — Distributed Systems</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f4f4; }
        h2   { color: #1a2a4a; }
        .btn { padding: 7px 14px; border: none; border-radius: 4px; cursor: pointer;
               text-decoration: none; font-size: 13px; }
        .btn-add    { background: #1a2a4a; color: #fff; }
        .btn-edit   { background: #2563eb; color: #fff; }
        .btn-delete { background: #dc2626; color: #fff; }
        table { width: 100%; border-collapse: collapse; background: #fff;
                margin-top: 15px; border-radius: 6px; overflow: hidden; }
        th { background: #1a2a4a; color: #fff; padding: 10px; text-align: left; }
        td { padding: 9px 10px; border-bottom: 1px solid #e2e8f0; }
        tr:hover td { background: #eff6ff; }
        .success { color: green; margin-bottom: 10px; }
    </style>
</head>
<body>
<h2>Student Records — Distributed Systems DB</h2>
<a href="insert.php" class="btn btn-add">+ Add New Student</a>

<?php if (isset($_GET['msg'])) echo "<p class='success'>" . htmlspecialchars($_GET['msg']) . "</p>"; ?>

<table>
    <tr>
        <th>#</th><th>Name</th><th>Reg No</th><th>Course</th><th>Email</th><th>Created</th><th>Actions</th>
    </tr>
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>" . htmlspecialchars($row['name'])   . "</td>
                <td>" . htmlspecialchars($row['reg_no']) . "</td>
                <td>" . htmlspecialchars($row['course']) . "</td>
                <td>" . htmlspecialchars($row['email'])  . "</td>
                <td>{$row['created_at']}</td>
                <td>
                    <a href='read.php?id={$row['id']}' class='btn btn-edit'>View</a>
                    <a href='edit.php?id={$row['id']}' class='btn btn-edit'>Edit</a>
                    <a href='delete.php?id={$row['id']}' class='btn btn-delete'
                       onclick='return confirm(\"Delete this record?\")'>Delete</a>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No records found. <a href='insert.php'>Add one</a>.</td></tr>";
    }
    ?>
</table>
</body>
</html>
