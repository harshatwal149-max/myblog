<?php include('header.php'); ?>
<?php
include("database.php");
if (!$conn) {
    die('sorry connection failed!');
}

$query = "select * from products_data order by id desc";
$query1 = "select * from category order by id desc";

$records = mysqli_query($conn, $query);

$categories = mysqli_query($conn, $query1);
$categories2 = mysqli_query($conn, $query1);


?>
<link rel="stylesheet" href="assets/css/products.css">

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: calc(100vh - 120px);">
        <div class="col-md-4 col-sm-10">

            <div class="card shadow login-card">
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <div class="brand">📦 FRUITKHA</div>
                        <p class="text-muted mb-0">Add New Product</p>
                    </div>

                    <form method="post" action="save_products.php">
                        <div class="mb-3">
                            <label class="form-label">Select Category</label>
                            <select name="category" class="form-control category">
                                <option>select</option>
                                <?php while ($row = mysqli_fetch_assoc($categories)) { ?>
                                    <option value="<?php echo $row['id']; ?>"><?php echo $row['category']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter product name">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" name="price" step="0.01" class="form-control" placeholder="Enter price">
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="save" class="btn btn-primary">
                                Save Product
                            </button>
                            <a  href="add-category.php">Add New category</a>
                            <a href="categoryList.php"class="btn btn-primary">check category</a>
                         </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</div>
</div>

</div>
</div>
</div>




<!-- 🔽 SHOW PRODUCTS TABLE -->
<div class="container mt-5">
    <h3 class="text-center mb-3">📋 Products List</h3>

    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Product Name</th>
                <th>Price (₹)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($records)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['category_id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['price']; ?></td>

                    <td>
                        <a class="btn btn-primary" href="#">Edit</a>
                        <a onclick="return confirm('Are you sure you want to delete this product?')" class="btn btn-danger" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
                    </td>
                </tr>

            <?php } ?>
        </tbody>
    </table>
</div>



<?php include('footer.php'); ?>