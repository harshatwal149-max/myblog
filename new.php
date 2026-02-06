<?php
include("database.php");
///SQL Query (data mangwane ke liye)
$query = "SELECT * FROM data ORDER BY id asc";
$result = mysqli_query($conn, $query);

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6f9;">

<div class="container py-5">
    <h2 class="text-center mb-4">📦 Products</h2>
    <a href="https://www.w3schools.com">Go to w3schools.com</a>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Discount Price</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
            ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['name']; ?></td>
                    <td><?= $row['category']; ?></td>
                    <td><?= $row['quantity']; ?></td>
                    <td>₹<?= $row['price']; ?></td>
                    <td>₹<?= $row['discount price']; ?></td>
                </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='6'>No Data Found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
