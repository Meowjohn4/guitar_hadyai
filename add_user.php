<?php
include "conn.php";

$fname = $_POST["fname"];
$lname = $_POST["lname"];
$username = $_POST["username"];
$tel = $_POST["tel"];

$password1 = $_POST["password1"];
$password2 = $_POST["password2"];

if(!($password1 == $password2)){
    die(header("location: index.php"));
}

$select_username = "SELECT username FROM user WHERE username='$username'";
$query_username = mysqli_query($conn,$select_username);

if(mysqli_num_rows($query_username) > 0){
    die(header("location: index.php"));
}else{
    session_start();
    
    $insert_user_sql = "INSERT INTO user(username,password,fname,lname,tel,role_id) VALUES('$username','$password1','$fname','$lname','$tel','1')";
    $query_insert_user = mysqli_query($conn,$insert_user_sql);

    $_SESSION["count"] = -1;

    die(header("location: index.php"));
}
?>