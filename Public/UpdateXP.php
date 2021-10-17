<?php
session_start();

$LoggedIn = false;
if (!isset($_SESSION["loggedIn"])) {
   echo "<script> location.href = 'Login.php'; </script>";
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    require "../Components/_DbConnection.php"; 

    if(isset($_POST["Difficulty"])){
        $Difficulty = $_POST["Difficulty"];
    }
    else {
        $Difficulty = 0;
    }

    if(isset($_POST["XPGainedByUser"])){
        $XPGainedByUser = $_POST["XPGainedByUser"];
    }
    else {
        $XPGainedByUser = 0;
    }

    if(isset($_POST["targetsDone"])){
        $targetsDone = $_POST["targetsDone"];
    }
    else {
        $targetsDone = 0;
    }

    if(isset($_POST["mistakesDone"])){
        $mistakesDone = $_POST["mistakesDone"];
    }
    else {
        $mistakesDone = 0;
    }

    if(isset($_POST["minutesTaken"])){
        $minutesTaken = $_POST["minutesTaken"];
    }
    else {
        $minutesTaken = 0;
    }

    if(isset($_POST["secondsTaken"])){
        $secondsTaken = $_POST["secondsTaken"];
    }
    else {
        $secondsTaken = 0;
    }

    // echo var_dump($targetsDone);
    // echo var_dump($Difficulty);
    // echo var_dump($XPGainedByUser);
    // echo var_dump($minutesTaken);

    $UserName = $_SESSION["UserName"];

   //Sql for previous XP of user
   //Sql for previous XP of user
   $sql = "SELECT * FROM `usersbase` WHERE `UserName` = '$UserName'";
   $Result = mysqli_query($Connection,$sql);
    // echo var_dump($Result);
   $UserRow = mysqli_fetch_assoc($Result);

   // Updating XP
   $PreXP = $UserRow["XP"];
   $PreXP = (int) $PreXP;
   $XPGainedByUser = (int) $XPGainedByUser;
   
   $TotalXP = $PreXP + $XPGainedByUser;

   // Updation totaltargets
   $Pretotaltargets = $UserRow["totaltargets"];
   $Pretotaltargets = (int) $Pretotaltargets;
   $targetsDone = (int) $targetsDone;

   $newtotaltargets = $Pretotaltargets + $targetsDone;

   // Updation Mistakes
   $Premistakes = $UserRow["mistakes"];
   $Premistakes = (int) $Premistakes;
   $mistakesDone = (int) $mistakesDone;
   
   $newtotalmistakes = $Premistakes + $mistakesDone;

   // Updation Minutes And Seconds
   $Pretotalminutes = $UserRow["totalminutes"];
   $Pretotalseconds = $UserRow["totalseconds"];

   $Pretotalminutes = (int) $Pretotalminutes;
   $Pretotalseconds = (int) $Pretotalseconds;

   $newTotalMinutes = $Pretotalminutes + (int) $minutesTaken;
   $newTotalSeconds = $Pretotalseconds + (int) $secondsTaken;
   
    if($newTotalSeconds > 60){
        $newTotalSeconds %= 60;
        $newTotalMinutes++;
    }

    // echo "$newTotalSeconds $newTotalMinutes $newtotalmistakes $newtotaltargets $UserName <br>";
    
    //Sql for updating account details of the user
    // $sql = "UPDATE `usersbase` SET `XP` = '$TotalXP' WHERE `usersbase`.`UserName` = '$UserName'";

    $sql = "UPDATE `usersbase` SET `XP` = '$TotalXP', `totaltargets` = '$newtotaltargets', `mistakes` = '$newtotalmistakes', `totalminutes` = '$newTotalMinutes', `totalseconds` = '$newTotalSeconds' WHERE `usersbase`.`UserName` = '$UserName'";

    $Result = mysqli_query($Connection,$sql);

    // making the difficulty highest word like cpmhighest
    $difficultyhighest = strtolower($Difficulty) . "highest";
    // echo $difficultyhighest;

    // Updating if break the highest
    $preDifficultyHighest = $UserRow[$difficultyhighest];
    $preDifficultyHighest = (int) $preDifficultyHighest;
    if($XPGainedByUser > $preDifficultyHighest){
        $sql = "UPDATE `usersbase` SET `$difficultyhighest` = '$XPGainedByUser' WHERE `usersbase`.`UserName` = '$UserName'";
        $Result = mysqli_query($Connection,$sql);
    }

    // echo var_dump($Result);
    // echo mysqli_error($Connection);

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