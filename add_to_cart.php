<?php
include "conn.php";

$collec_id = $_GET["collec_id"];
$uid = $_GET["uid"];
$amount = $_GET["amount"];

$sql = "SELECT * FROM cart WHERE collec_id='$collec_id' AND uid='$uid'";
$query = mysqli_query($conn,$sql);
$data = mysqli_fetch_assoc($query);

if(mysqli_num_rows($query) > 0){
    $cart_amount = $data["amount"];
    $cart_amount = $cart_amount + $amount;

    $sql = "UPDATE cart SET amount='$cart_amount' WHERE collec_id='$collec_id' AND uid='$uid'";
    $query = mysqli_query($conn,$sql);
}else{
    $insert_cart_sql = "INSERT INTO cart(collec_id,uid,amount) VALUES('$collec_id','$uid','$amount')";
    $query_insert_cart = mysqli_query($conn,$insert_cart_sql);
}
?>

<script>
    window.location.href = "/guitar-shop/index.php";
</script>