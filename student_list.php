<?php
session_start();
include 'db_connect.php';
$sql = "SELECT * FROM students ORDER BY branch ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Registered Students (Sorted by Department)</h1>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Branch/Department</th>
            <th>Contact</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['branch']; ?></td>
            <td><?php echo $row['contact']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>