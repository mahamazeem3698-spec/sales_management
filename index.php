<?php
include("db.php");

$product = mysqli_query($conn,"SELECT COUNT(*) AS total FROM products");
$product_data = mysqli_fetch_assoc($product);
$total_products = $product_data['total'];

$sales = mysqli_query($conn,"SELECT COUNT(*) AS total FROM sales");
$sales_data = mysqli_fetch_assoc($sales);
$total_sales = $sales_data['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">

    <h1>Sales Management System</h1>
  <div style="display:flex;justify-content: center; gap:20px; margin:20px">
       <div style="background: #007bff; color:white; padding:20px;border-radius:10px;width:200px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
        <h2><?php echo $total_products; ?></h2>
        <p>Total Products</p>
       </div>
      <div style="background:#28a745; color:white; padding: 20px; border-radius: 10px; width: 200px;  box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
        <h2><?php echo $total_sales; ?></h2>
        <p>Total Sales</p>
      </div>
    
    </div>

    <div class="menu">
   <a href="add_products.php">Add Product</a>
   <br><br>
   <a href="view_products.php">View Product</a>
    <br><br>
   <a href="add_sales.php">Add Sales</a>
    <br><br>
   <a href="view_sales.php">View Sales</a>

   </div>

   </div>

</body>
</html>