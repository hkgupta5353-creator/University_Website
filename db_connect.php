<?php
// Database connection details
$host = "localhost";
$user = "root";
$pass = "";
$db   = "university_db";

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize data (Matches your JS validation fields)
    $fname = mysqli_real_escape_string($conn, $_POST['firstName']);
    $lname = mysqli_real_escape_string($conn, $_POST['lastName']);
    $roll  = mysqli_real_escape_string($conn, $_POST['rollno']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['contact']);
    $branch= mysqli_real_escape_string($conn, $_POST['branch']);
    $addr  = mysqli_real_escape_string($conn, $_POST['address']);

    // Handle File Upload
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir); // Create folder if not exists
    $file_name = time() . "_" . basename($_FILES["pic"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["pic"]["tmp_name"], $target_file)) {
        // Insert into Database
        $sql = "INSERT INTO students (first_name, last_name, roll_no, email, contact, branch, address, photo_path)
                VALUES ('$fname', '$lname', '$roll', '$email', '$phone', '$branch', '$addr', '$target_file')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Student registered and stored in MySQL!'); window.location.href='Students.html';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
$conn->close();
?>