<?php
include("db.php");

$id = $_GET['id'];

$query = "SELECT * FROM products WHERE id=$id";
$result = mysqli_query($conn,$query);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $update = "UPDATE products
               SET product_name='$product_name',
                   price='$price',
                   quantity='$quantity'
               WHERE id=$id";

    if(mysqli_query($conn,$update))
    {
        header("Location:view_products.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

<h2>Edit Product</h2>

<form method="POST">

    Product Name:
    <input type="text" name="product_name"
    value="<?php echo $row['product_name']; ?>" required>
    <br><br>

    Price:
    <input type="number" name="price"
    value="<?php echo $row['price']; ?>" required>
    <br><br>

    Quantity:
    <input type="number" name="quantity"
    value="<?php echo $row['quantity']; ?>" required>
    <br><br>

    <input type="submit" name="update" value="Update Product">

</form>

</body>
</html>