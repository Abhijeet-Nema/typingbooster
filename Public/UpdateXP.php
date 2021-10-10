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
    $targetsDone = $_POST["targetsDone"];
    $mistakesDone = $_POST["mistakesDone"];
    $minutesTaken = $_POST["minutesTaken"];
    $secondsTaken = $_POST["secondsTaken"];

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
    
    if($Difficulty == "Beginner"){
        $preBeginnerHighest = $UserRow["beginnerhighest"];
        $preBeginnerHighest = (int) $preBeginnerHighest;
        if($XPGainedByUser > $preBeginnerHighest){
            $sql = "UPDATE `usersbase` SET `beginnerhighest` = '$XPGainedByUser' WHERE `usersbase`.`UserName` = '$UserName'";
            $Result = mysqli_query($Connection,$sql);
        }
    }
    elseif ($Difficulty == "Intermediate"){
        $preIntermediateHighest = $UserRow["intermediatehighest"];
        $preIntermediateHighest = (int) $preIntermediateHighest;
        if($XPGainedByUser > $preIntermediateHighest){
            $sql = "UPDATE `usersbase` SET `intermediatehighest` = '$XPGainedByUser' WHERE `usersbase`.`UserName` = '$UserName'";
            $Result = mysqli_query($Connection,$sql);
        }
    }
    elseif ($Difficulty == "Expert"){
        $preExpertHigest = $UserRow["experthighest"];
        $preExpertHigest = (int) $preExpertHigest;
        if($XPGainedByUser > $preExpertHigest){
            $sql = "UPDATE `usersbase` SET `experthighest` = '$XPGainedByUser' WHERE `usersbase`.`UserName` = '$UserName'";
            $Result = mysqli_query($Connection,$sql);
        }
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