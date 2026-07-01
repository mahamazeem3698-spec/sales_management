<?php
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Sales</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>All Sales</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Product ID</th>
        <th>Quantity Sold</th>
        <th>Sale Date</th>
    </tr>

<?php

$query = "SELECT * FROM sales";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['product_id']; ?></td>
    <td><?php echo $row['quantity_sold']; ?></td>
    <td><?php echo $row['sale_date']; ?></td>
</tr>

<?php
}
?>

</table>

</body>
</html>