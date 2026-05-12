<?php
// 1. Connect to Database (This works perfectly because they are in the same folder now!)
require 'db_connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $first_name = $_POST['firstName'];
    $last_name = $_POST['lastName'];
    $roll_no = $_POST['rollno'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $parent_name = $_POST['parentName'];
    $branch = $_POST['branch'];
    $address = $_POST['address'];

    // Handle Photo Upload to the 'uploads' folder
    $target_dir = "uploads/";
    $file_name = time() . "_" . basename($_FILES["pic"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if (move_uploaded_file($_FILES["pic"]["tmp_name"], $target_file)) {
        
        $sql = "INSERT INTO students (first_name, last_name, roll_no, email, contact, parent_name, branch, address, photo_path) 
                VALUES ('$first_name', '$last_name', '$roll_no', '$email', '$contact', '$parent_name', '$branch', '$address', '$target_file')";

        if (mysqli_query($conn, $sql)) {
            echo "<h2 style='color: green; text-align: center; margin-top: 50px;'>Registration Successful!</h2>";
            echo "<p style='text-align: center;'><a href='html/Register.html'>Go back</a></p>";
        } else {
            echo "Database Error: " . mysqli_error($conn);
        }

    } else {
        echo "<h2 style='color: red; text-align: center;'>Error uploading photo. Check your uploads folder!</h2>";
    }
}
?>