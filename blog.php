<?php 
include("database.php");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Blog</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


</head>
<body>

<div class="container py-5">
    <h2 class="text-center mb-4">📝 My Blog Posts</h2>
    <div class="alert alert-success">Successfully saved!</div>
    <!-- <div class="alert alert-danger">Successfully saved!</div>
    <div class="alert alert-warning">Successfully saved!</div>
    <div class="alert alert-primary">Successfully saved!</div> -->
    <div class="row">
        <?php
        $query = "SELECT * FROM post ORDER BY id ASC";
        $result = mysqli_query($conn, $query);

        if (!$result) {
            die("Query failed: " . mysqli_error($conn));
        }

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow blog-card h-100">
                    <div class="card-body">

                        <!-- ID -->
                        <div class="meta mb-1">
                            <strong>ID:</strong> <?= $row['id']; ?>
                        </div>

                        <!-- Title -->
                        <h5 class="card-title">
                            <?= htmlspecialchars($row['title']); ?>
                        </h5>

                        <!-- Description -->
                        <p class="card-text">
                            <?= (htmlspecialchars($row['description'])) ?>
                        </p>

                        <!-- Created By + Date -->
                        <div class="meta">
                            <span><strong>Created Date:</strong> <?= htmlspecialchars($row['created_date']); ?></span><br>
                            <span><strong>Date:</strong> <?= date("d M Y", strtotime($row['created_date'])); ?></span>
                        </div>

                    </div>
                </div>
            </div>
        <?php
            }
        } else {
            echo "<p class='text-center'>No posts found!</p>";
        }
        ?>
         <a href="post.php">add new post</a>
    </div>
</div>

</body>
</html>
