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
    <title>Add Post</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6f9;">

<div class="container py-5">
    <h2 class="text-center mb-4">➕ Add New Blog Post</h2>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">

                <form method="post" action="save_post.php">

                    <!-- Title -->
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4" required></textarea>
                    </div>

                    <!-- Created Date -->
                    <div class="mb-3">
                        <label class="form-label">Created Date</label>
                        <input type="date" name="created_date" class="form-control" required>
                    </div>

                    <button type="submit" name="save" class="btn btn-success w-100">
                        🚀 Post
                    </button>
                     <a href="blog.php">check blogs</a>

                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>
