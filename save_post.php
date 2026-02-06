<?php
include("database.php");

if (isset($_POST['save'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $created_date = $_POST['created_date']; // yyyy-mm-dd

    $query = "INSERT INTO post (title, description, created_date)
              VALUES ('$title', '$description', '$created_date')";

    if (mysqli_query($conn, $query)) {
        header("Location: blog.php");
        exit;
    } else {
        echo "Insert Error: " . mysqli_error($conn);
    }
}
?>
