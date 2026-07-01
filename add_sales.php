<?php
include("db.php");

if(isset($_POST['save']))
{
    $product_id = $_POST['product_id'];
    $quantity_sold = $_POST['quantity_sold'];
    $sale_date = $_POST['sale_date'];

    $query = "INSERT INTO sales(product_id, quantity_sold, sale_date)
              VALUES('$product_id', '$quantity_sold', '$sale_date')";

    $result = mysqli_query($conn, $query);

    if($result)
    {
       if($result)
{
    $update_query = "UPDATE products
                     SET quantity = quantity - $quantity_sold
                     WHERE id = $product_id";

    mysqli_query($conn, $update_query);

    
}
else
{
    echo "Error";
}
        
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
    <title>Add Sale</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Add New Sale</h2>

<form method="POST" class="form-box">

   <label> Product ID</label>
    <input type="number" name="product_id" required>
    <br><br>

     <label>Quantity Sold</label>
    <input type="number" name="quantity_sold" required>
    <br><br>

    <label> Sale Date</label>
    <input type="date" name="sale_date" required>
    <br><br>

    <input type="submit" name="save" value="Add Sale">

</form>
<br>
   <a href="index.php" class="back-btn">Back to Dashboard</a>
</div>

</body>
</html>