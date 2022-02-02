<?php
$ServerName = "localhost";
// $User = "typingbooster";
$User = "root";
// $Password = "neetu@phpmyadmin";
$Password = "";
$Database = "typingbooster";

$Connection = mysqli_connect($ServerName,$User,$Password,$Database);

if(!$Connection){
    die(mysqli_connect_error());
}
?>