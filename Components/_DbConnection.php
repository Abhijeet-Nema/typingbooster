<?php
$ServerName = "localhost";
$User = "typingbooster";
$Password = "neetu@phpmyadmin";
$Database = "typingbooster";

$Connection = mysqli_connect($ServerName,$User,$Password,$Database);

if(!$Connection){
    die(mysqli_connect_error());
}
?>