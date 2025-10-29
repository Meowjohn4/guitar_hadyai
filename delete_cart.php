<?php
include "conn.php";

$cart_id = $_GET["cart_id"]; 

$delete_cart_sql = "DELETE FROM cart WHERE cart_id='$cart_id'";
$query_del_cart = mysqli_query($conn,$delete_cart_sql);
?>

<script>
    window.location.href = "/guitar-shop/cart.php";
</script>