<?php
include("db.php");

if(isset($_POST['submit']))
{
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $query = "INSERT INTO products(product_name,price,quantity)
              VALUES('$product_name','$price','$quantity')";

    $result = mysqli_query($conn,$query);

    if($result)
    {
       
    }
    else
    {
        echo "Error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <a href="index.php">Dashboard</a>
    <a href="add_products.php">Add Products</a>
    <a href="view_product.php">View Products</a>
    <a href="add_sales.php">Add Sales</a>
    <a href="view_sales.php">View Sales</a>
</div>

<div>
<h2>Add Product</h2>

<form method="POST">

    Product Name:
    <input type="text" name="product_name" required>
    <br><br>

    Price:
    <input type="number" name="price" required>
    <br><br>

    Quantity:
    <input type="number" name="quantity" required>
    <br><br>

    <input type="submit" name="submit" value="Add Product">

</form>
  <br>
  <a href="index.php" class="back-btn">Back to Dashboard</a>
</div>

</body>
</html>