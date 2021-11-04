<?php
session_start();

$LoggedIn = false;
if (!isset($_SESSION["loggedIn"])) {
   echo "<script> location.href = 'login.php'; </script>";
}


if($_SERVER["REQUEST_METHOD"] == "POST"){
    require "Components/_DbConnection.php"; 
    $UserName = $_SESSION["UserName"];
    $requestAction = $_POST["action"];

    $sql = "SELECT * FROM `usersbase` WHERE `UserName` = '$UserName'";
    $Result = mysqli_query($Connection,$sql);
    // echo var_dump($Result);

    $UserRow = mysqli_fetch_assoc($Result);
    
    $UserID = $UserRow["UserID"];
    $Password = $UserRow["Password"];
    $XP = $UserRow["XP"];
    $AvatarSrc = $UserRow["AvatarSrc"];
    $totaltargets = $UserRow["totaltargets"];
    $mistakes = $UserRow["mistakes"];
    $totalminutes = $UserRow["totalminutes"];
    $totalseconds = $UserRow["totalseconds"];
    $beginnerhighest = $UserRow["beginnerhighest"];
    $intermediatehighest = $UserRow["intermediatehighest"];
    $experthighest = $UserRow["experthighest"];
    $cpmhighest = $UserRow["cpmhighest"];
    $minigamehighest = $UserRow["minigamehighest"];
    $TimeOfCreation = $UserRow["TimeOfCreation"];
    

    // echo $requestAction;
    if($requestAction == "reset"){
    //Sql for checking user already reset account or not
    $sql = "SELECT * FROM `resetusers` WHERE `UserName` = '$UserName'";
    $Result = mysqli_query($Connection,$sql);

    $rows = mysqli_num_rows($Result);
    // echo var_dump($rows);

    if($rows == 0){
        // sql for inserting data in resetusers 
        $sql = "INSERT INTO `resetusers` (`UserID`, `UserName`, `Password`, `XP`, `AvatarSrc`, `totaltargets`, `mistakes`, `totalminutes`, `totalseconds`, `beginnerhighest`, `intermediatehighest`, `experthighest` , `cpmhighest` , `minigamehighest`, `TimeOfCreation`) VALUES ('$UserID', '$UserName', '$Password', '$XP', '$AvatarSrc', '$totaltargets', '$mistakes', '$totalminutes', '$totalseconds', '$beginnerhighest', '$intermediatehighest', '$experthighest', '$cpmhighest', '$minigamehighest', '$TimeOfCreation')";
        
        $Result = mysqli_query($Connection,$sql);
    }
    else {
        // sql for udating
        $sql ="UPDATE `resetusers` SET `UserID` = '$UserID', `UserName` = '$UserName', `Password` = '$Password', `XP` = '$XP', `AvatarSrc` = '$AvatarSrc', `totaltargets` = '$totaltargets', `mistakes` = '$mistakes', `totalminutes` = '$totalminutes', `totalseconds` = '$totalseconds', `beginnerhighest` = '$beginnerhighest', `intermediatehighest` = '$intermediatehighest', `experthighest` = '$experthighest', `cpmhighest` = '$cpmhighest', `minigamehighest` = '$minigamehighest', `TimeOfCreation` = '$TimeOfCreation', `resetingtime` = CURRENT_TIME() WHERE `resetusers`.`UserName` = '$UserName'";
        // $sql = "UPDATE `resetusers` SET `UserID` = '$UserID', `UserName` = '$UserName', `Password` = '$Password', `XP` = '$XP', `AvatarSrc` = '$AvatarSrc', `totaltargets` = '$totaltargets', `mistakes` = '$mistakes', `totalminutes` = '$totalminutes', `totalseconds` = '$totalseconds', `beginnerhighest` = '$beginnerhighest', `intermediatehighest` = '$intermediatehighest', `experthighest` = '$experthighest', `cpmhighest` = '$cpmhighest', `minigamehighest` = '$minigamehighest', `TimeOfCreation` = '$TimeOfCreation' WHERE `resetusers`.`UserName` = '$UserName'";
        $Result = mysqli_query($Connection,$sql);

    }

    // echo var_dump($Result);
    

    // Resetting the account from usersbase

    $sql ="UPDATE `usersbase` SET `UserID` = '$UserID', `UserName` = '$UserName', `Password` = '$Password', `XP` = '250', `AvatarSrc` = '$AvatarSrc', `totaltargets` = '0', `mistakes` = '0', `totalminutes` = '0', `totalseconds` = '0', `beginnerhighest` = '0', `intermediatehighest` = '0', `experthighest` = '0',`cpmhighest` = '0', `minigamehighest` = '0',`pass` = '3' WHERE `usersbase`.`UserName` = '$UserName'";

    $Result = mysqli_query($Connection,$sql);
        header("Location: profile.php");
    }

    elseif($requestAction == "delete"){
    //Sql for checking user already reset account or not

    // sql for inserting data in deletedusers 
    $sql = "INSERT INTO `deletedusers` (`UserID`, `UserName`, `Password`, `XP`, `AvatarSrc`, `totaltargets`, `mistakes`, `totalminutes`, `totalseconds`, `beginnerhighest`, `intermediatehighest`, `experthighest` , `cpmhighest` , `minigamehighest`, `TimeOfCreation`) VALUES ('$UserID', '$UserName', '$Password', '$XP', '$AvatarSrc', '$totaltargets', '$mistakes', '$totalminutes', '$totalseconds', '$beginnerhighest', '$intermediatehighest', '$experthighest', '$cpmhighest', '$minigamehighest', '$TimeOfCreation')";
  
    $Result = mysqli_query($Connection,$sql);
    
    // Deleting the account from usersbase
    $sql ="DELETE FROM `usersbase` WHERE `usersbase`.`UserName` = '$UserName'";

    $Result = mysqli_query($Connection,$sql);
    header("Location: logout.php");
    }

}

?>
