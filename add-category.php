<?php include("header.php"); 
?>

<div class="container mt-5 pt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow">
                <div class="card-body">

                    <h4 class="text-center mb-4 text-success">
                        Add Category
                    </h4>

                    <form method="POST" action="save-category.php">

                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" name="category_name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <button type="submit" name="add_category" class="btn btn-success w-100">
                            Add Category
                        </button>
                        <a href="products.php">Add New Product</a>

                    </form>

                    <?php
                    if (isset($_POST['add_category'])) {
                        $name   = $_POST['category_name'];
                        $status = $_POST['status'];

                        $query = "INSERT INTO categories (category_name, status)
                                  VALUES ('$name', '$status')";

                        if (mysqli_query($conn, $query)) {
                            echo "<div class='alert alert-success mt-3'>Category Added Successfully</div>";
                        } else {
                            echo "<div class='alert alert-danger mt-3'>Error!</div>";
                        }
                    }
                    ?>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include("footer.php"); ?>
