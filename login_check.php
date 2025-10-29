<?php
include "conn.php";

$username = $_POST["username"]; 
$password = $_POST["password"];

$check_user_sql =  "SELECT uid,username,password,role_id FROM user WHERE username='$username' AND password='$password'";
$query_check_user = mysqli_query($conn,$check_user_sql);
$user = mysqli_fetch_assoc($query_check_user);

if(mysqli_num_rows($query_check_user) > 0){

    session_start();
    $_SESSION["uid"] = $user["uid"];
    $_SESSION["count"] = 0;

    if($user["role_id"] == 1){
        die(header("location: index.php"));
    }else{
        die(header("location: index.php"));
    }

}else{
    die(header("location: index.php"));
}
?>