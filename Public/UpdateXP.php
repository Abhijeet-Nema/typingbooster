<?php
session_start();

$LoggedIn = false;
if (!isset($_SESSION["loggedIn"])) {
   echo "<script> location.href = 'Login.php'; </script>";
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    require "../Components/_DbConnection.php"; 
    
    $Difficulty = $_POST["Difficulty"];
    $XPGainedByUser = $_POST["XPGainedByUser"];
    $UserName = $_SESSION["UserName"];

   //Sql for previous XP of user
   $sql = "SELECT * FROM `usersbase` WHERE `UserName` = '$UserName'";
   $Result = mysqli_query($Connection,$sql);
    // echo var_dump($Result);
   $UserRow = mysqli_fetch_assoc($Result);
   $PreXP = $UserRow["XP"];
   $PreXP = (int) $PreXP;
   $XPGainedByUser = (int) $XPGainedByUser;
   
   $TotalXP = $PreXP + $XPGainedByUser;
    
    //Sql for updating XP of the user
    $sql = "UPDATE `usersbase` SET `XP` = '$TotalXP' WHERE `usersbase`.`UserName` = '$UserName'";
    $Result = mysqli_query($Connection,$sql);

    //sql for checking the level details
    $sql = "SELECT * FROM `levels` WHERE `LEVEL_NAME` = '$Difficulty'";
    $Result = mysqli_query($Connection,$sql);
    // echo var_dump($Result);
    $LevelRow = mysqli_fetch_assoc($Result);
    $PreHighScore = $LevelRow["Highest_Score"];
    $PreHighScore = (int) $PreHighScore;

    if($XPGainedByUser > $PreHighScore){
        //Setting high score
        $sql = "UPDATE `levels` SET `Highest_Score` = '$XPGainedByUser' WHERE `LEVEL_NAME` = '$Difficulty'";
        $Result = mysqli_query($Connection,$sql);

        //Setting high scorer
        $sql = "UPDATE `levels` SET `Highest_Scorer` = '$UserName' WHERE `LEVEL_NAME` = '$Difficulty'";
        $Result = mysqli_query($Connection,$sql);
    }
    // session_destroy();
    header("Location: Start.php");
}

?>