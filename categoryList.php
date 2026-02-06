<?php
include("header.php");
?>
<?php include("database.php");?>
<?php
if (!$conn) {
    die('sorry connection failed!');
}

$query = "select * from products_data order by id desc";
$query1 = "select * from category order by id desc";

$records = mysqli_query($conn, $query);

$categories2 = mysqli_query($conn, $query1);


?>
<div class="container mt-4">
    <h3 class="text-center mb-3">📂 Category List</h3>

    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Category Name</th>
            </tr>
        </thead>
        <tbody>
           <?php while ($data = mysqli_fetch_assoc($categories2)) { 
                   ?> 
            <tr>
                
                <td><?php echo $data['id']; ?></td>
                <td><?php echo $data['category']; ?></td>
               
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php
include("footer.php");
?>
