<?php
include "conn.php";

$uid = $_GET["uid"]; 

$sql = "SELECT * FROM cart WHERE uid='$uid'";
$query = mysqli_query($conn,$sql);

while($data = mysqli_fetch_assoc($query)){
    $collec_id = $data["collec_id"];
    $amount = $data["amount"];
    $price = $data["price"];
    $uid = $data["uid"];
    $coupon = $data["coupon"];
    $shipping_cost = $data["shipping_cost"];

    $insert_data_sql = "INSERT INTO check_out(collec_id,amount,price,uid,coupon,shipping_cost) VALUES ('$collec_id','$amount','$price','$uid','$coupon','$shipping_cost')";
    $query_data = mysqli_query($conn,$insert_data_sql);
}

$delete_sql = "DELETE FROM cart WHERE uid='$uid'";
$query_delete = mysqli_query($conn,$delete_sql);
?>

<script>
    window.location.href = "/guitar-shop/cart.php";
</script>