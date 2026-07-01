<?php

include("db.php");

$id = $_GET['id'];

$query = "DELETE FROM products WHERE id=$id";

$result = mysqli_query($conn, $query);

if($result)
{
   header("Location:view_products.php");
}
else{
    echo "Delete Failed";
}
?>