<?php
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>View Products</h2>

    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Search Product">
        <input type="submit" value="search">
    </form>
</div>
<table class="product-table">
    <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>

<?php

if(isset($_GET['search']))
    {
        $search = $_GET['search'];
        $query = "SELECT*FROM products
        WHERE
        product_name LIKE '%$search%'";
    }
    else{
        $query = "SELECT*FROM products";
    }
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['product_name']; ?></td>
    <td><?php echo $row['price']; ?></td>
    <td><?php echo $row['quantity']; ?></td>

   <td>
    <a class="edit-btn" href="edit_product.php?id=<?php echo $row['id']; ?>">
        Edit
    </a>

    <a class="delete-btn"
       href="delete_product.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Are you sure you want to delete this product?')">
        Delete
    </a>
</td>
</tr>

<?php
}
?>
</table>    

</body>
</html>