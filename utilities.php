<?php
include 'db_connect.php';
if (isset($_POST['upload_btn'])) {
    $doc_name = $_POST['doc_name'];
    $file_name = $_FILES['my_file']['name'];
    $file_tmp  = $_FILES['my_file']['tmp_name'];
    $folder    = "uploads/" . $file_name;
    if (move_uploaded_file($file_tmp, $folder)) {
        $sql = "INSERT INTO documents (title, file_path) VALUES ('$doc_name', '$folder')";
        mysqli_query($conn, $sql);
        echo "File uploaded successfully!";
    }
}
?>
<h2>Upload New Document</h2>
<form action="utilities.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="doc_name" placeholder="Document Title" required><br><br>
    <input type="file" name="my_file" required><br><br>
    <button type="submit" name="upload_btn">Upload to Server</button>
</form>
<hr>
<h2>Available Downloads</h2>
<ul>
    <?php
    $res = mysqli_query($conn, "SELECT * FROM documents");
    while ($row = mysqli_fetch_assoc($res)) {
        echo "<li>" . $row['title'] . " - <a href='" . $row['file_path'] . "' download>Download PDF</a></li>";
    }
    ?>
</ul>