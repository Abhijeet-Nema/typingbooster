<?php
$ServerName = "localhost";
$User = "root";
$Password = "";
$Database = "typingbooster";

$Connection = mysqli_connect($ServerName,$User,$Password,$Database);

if(!$Connection){
    die(mysqli_connect_error());
}
?>