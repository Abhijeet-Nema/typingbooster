<?php

$ServerName = "localhost";
$UserName = "root";
$Password = "";
$Database = "typingbooster";

$Connection = mysqli_connect($ServerName,$UserName,$Password,$Database);

if(!$Connection){
    die(mysqli_connect_error());
}
// else {
//     echo "true";
// }


?>