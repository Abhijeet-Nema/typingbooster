<?php
    require "Components/_DbConnection.php";
    session_start();
    // echo var_dump($_SESSION["loggedIn"]);
    if (!isset($_SESSION["loggedIn"])) {
        header("Location: login.php");
    }
    $UserName = $_SESSION["UserName"];
    // $AvatarSrc = $_SESSION["AvatarSrc"];

    // sql for fetching information form the database
    $sql = "SELECT * FROM `usersbase` WHERE `UserName` = '$UserName'";
    $Result = mysqli_query($Connection,$sql);
    $Record = mysqli_fetch_assoc($Result);
    
    $UID = $Record["UserID"];
    $XP = $Record["XP"];
    $AvatarSrc = $Record["AvatarSrc"];
    $totaltargets = $Record["totaltargets"];
    $mistakes = $Record["mistakes"];
    $totalminutes = $Record["totalminutes"];
    $totalseconds = $Record["totalseconds"];
    $beginnerhighest = $Record["beginnerhighest"];
    $intermediatehighest = $Record["intermediatehighest"];
    $experthighest = $Record["experthighest"];
    $cpmhighest = $Record["cpmhighest"];
    $minigamehighest = $Record["minigamehighest"];
    $pass = $Record["pass"];
    $TimeOfCreation = $Record["TimeOfCreation"];

    // echo $TimeOfCreation;

    // echo var_dump($Record);
    // echo $UserName;
?>

<!doctype html>
<html lang="en">

<head>
    <title>TypingBooster - My Profile</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="Img/favicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Acme&display=swap" rel="stylesheet">
    <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    <!-- Including _Bootstrap.php  -->
    <?php include "Components/_Bootstrap.php"; ?>
    <style>
    @media (max-width : 800px) {
        .main {
            grid-template-columns: 1fr !important;
            border-radius: 0px !important;
        }

        .jumpTo {
            display: flex !important;
        }

        .tilesSection {
            /* display: none; */
            display: grid !important;
            grid-template-columns: repeat(5, 1fr) !important;
            justify-items: center !important;
            align-items: center !important;
            position: fixed !important;
            bottom: 0% !important;
            transform: translateY(100%);
            left: 0 !important;
            width: 100% !important;
            height: max-content !important;
            background: rgba(0, 0, 0) !important;
            column-gap: 3px !important;
            z-index: 3 !important;
            box-shadow: 2px 2px 18px black !important;
            transition: all 0.2s !important;
            border-radius: 15px 15px 0px 0px !important;
            /* overflow-x: scroll; */
        }

        .tilesSection>a {
            padding: 2px !important;
            font-size: 15px !important;
            display: flex !important;
            justify-content: center !important;
        }

        .detailSection {
            border-radius: 0px !important;
        }

        .tileNotSelected {
            background: rgba(255, 255, 255, 0) !important;
            color: white !important;
        }

        .tilesSection>a:hover {
            background: rgba(255, 255, 255, 1) !important;
            color: black !important;
        }

        .tileSelected {
            background: rgba(255, 255, 255, 1) !important;
            color: black !important;
        }

        .Avatars {
            height: 50vh !important;
            width: 100% !important;
        }

        .Avatar {
            height: 80px !important;
            width: auto !important;
        }

        .Inputs {
            width: 85vw !important;
        }

        .statsField {
            width: 100% !important;
            font-size: 16px !important;
        }

        .Eyes {
            right: 5% !important;
        }
    }

    /* Media Query ends here */

    .main {
        min-height: 97vh;
        min-width: 97vw;
        background: rgba(0, 0, 0, 0.520);
        border-radius: 20px;
        padding: 10px;
        display: grid;
        grid-template-columns: 1fr 4fr;
        column-gap: 2px;
    }

    body {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100vw;
        height: 100vh;
    }

    .tilesSection {
        height: 95vh;
        background: rgba(0, 0, 0, 0.412);
        color: white;
        padding: 10px;
        border-radius: 10px;
        padding-top: 5px;
    }

    .tilesSection>a {
        color: white;
        text-decoration: none;
        display: block;
        /* background: rgba(0, 0, 0, 0.25); */
        margin: auto;
        width: 100%;
        padding: 15px;
        margin-top: 15px;
        border-radius: 10px;
        font-size: 19px;
        font-family: 'Acme', sans-serif;
        transition: all 0.1s ease-out;
    }

    .tileNotSelected {
        background: rgba(0, 0, 0, 0.25);
    }

    .tilesSection>a:hover {
        background: rgba(0, 0, 0, 1);
    }

    .tileSelected {
        background: rgba(0, 0, 0, 1);
    }

    .detailSection {
        height: 95vh;
        background: rgba(0, 0, 0, 0.377);
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        overflow-y: auto;
        scroll-behavior: smooth;
        user-select: none;
    }

    li {
        list-style: none;
    }

    .jumpTo {
        height: 50px;
        width: 50px;
        background: linear-gradient(-45deg, rgb(0, 255, 255), tomato);
        box-shadow: 2px 3px 20px black;
        border-radius: 50%;
        position: fixed;
        bottom: 0.85%;
        right: 1%;
        color: white;
        font-size: 25px;
        z-index: 5;
        padding: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        display: none;
    }

    .jumpTo>img {
        height: 100%;
        width: 100%;
    }

    .detailSectionHeadings {
        font-size: 24px;
        margin-top: 5px;
        /* font-style: italic; */
        /* font-family: 'Acme', sans-serif; */
    }

    .details {
        font-size: 19px;
        margin-top: 15px;
    }

    .AvatarPic {
        position: relative;
        height: max-content;
        width: max-content;
        margin: auto
    }

    .editAvatar {
        position: absolute;
        bottom: 0px;
        right: 18px;
        font-size: 25px;
        z-index: 2;
        cursor: pointer;
        opacity: 0.9;
        transition: all 0.1s;
    }

    .editAvatar:hover {
        opacity: 0.7;
    }

    .editAvatar:active {
        opacity: 0.7;
        transform: scale(0.9);
    }

    .editAvatar:hover~.information {
        display: block;
    }

    .information {
        position: absolute;
        bottom: -13%;
        right: -31.5%;
        font-size: 14px;
        /* font-family:Arial, Helvetica, sans-serif; */
        z-index: 2;
        padding: 3px 15px;
        font-weight: normal;
        background: black;
        border-radius: 0px 10px 10px 10px;
        display: none;
        transition: all 0.2s;
        font-style: italic;
    }

    .Avatar {
        border-radius: 50%;
        height: 85px;
        width: 85px;
        user-select: none;
        border: 2px solid black;
    }

    .Avatars>div {
        /* background: blue; */
        background: rgba(0, 0, 0, 0.452);
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .Avatars {
        /* border: 1px solid; */
        padding: 10px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        grid-template-rows: repeat(3, 1fr);
        /* row-gap: 10px;
        column-gap: 8px; */
        box-shadow: 1px -1px 5px black;
        border-radius: 15px;
        height: 45vh;
        width: 60%;
        margin: auto;
        display: none;
        position: relative;
        right: -100%;
        transition: all 0.8s ease-out;
    }

    .Inputs {
        /* margin-top: 10px; */
        width: 35vw;
        padding: 10px;
        margin: 15px 5px auto auto;
        border-radius: 5px;
        user-select: none;

    }

    .inputCon {
        position: relative;
        width: max-content;
        margin: auto;
        z-index: 1;
        margin-top: 10px;
    }

    label {
        position: absolute;
        left: 1.8%;
        color: gray;
        transition: all 0.4s;
        /* z-index: 1; */
        /* background: white; */
        padding: 2px 4px;
        top: 36%;
        border: none;
    }

    .Eyes {
        position: absolute;
        top: 61.3%;
        transform: translateY(-50%);
        right: 3%;
        font-size: 18.5px;
        cursor: pointer;
        color: grey;
        z-index: 2;
    }

    /* .Eyes:hover {
        opacity: 0.8;
        color: black;
    } */

    .Inputs:focus~label,
    .Inputs:not(:placeholder-shown):valid~label {
        top: -12%;
        left: -2%;
        color: white;
        transform: scale(0.8);
    }

    #submitBtn {
        display: none;
    }

    /* .statsField {
        width: 40%;
        margin: auto;
        display: flex;
        justify-content: center;
        font-size: 18px;
        margin-top: 10px;
    } */

    .successAlert{
        position: fixed !important;
        top: 0;
        left: 0;
        width: 100%;
    }
    </style>
</head>

<body>
    
<?php  
        // Updating Passwords

    $Err = false;
    $EditImg = false;
    if($_SERVER["REQUEST_METHOD"] === "POST"){

            $oldPassword = trim($_POST["oldPassword"], " ");
            $newPassword = trim($_POST["newPassword"], " ");
            $ConfirmPassword = trim($_POST["ConfirmPassword"], " ");
            $AvatarSelected = $_POST["AvatarSrc"];
    
             #Replacing <> with &lt and &gt
    
            $newPassword = str_replace("<","&lt",$newPassword);
            $newPassword = str_replace(">","&gt",$newPassword);
    
            $ConfirmPassword = str_replace("<","&lt",$ConfirmPassword);
            $ConfirmPassword = str_replace(">","&gt",$ConfirmPassword);
    
            $oldPassword = str_replace("<","&lt",$oldPassword);
            $oldPassword = str_replace(">","&gt",$oldPassword);
    
            // echo "$UserName $Password";
            // sql whether user hass an account or not 
           $sql = "SELECT * FROM `usersbase` WHERE `UserID` = '$UID' AND `UserName` = '$UserName'";
           $Result = mysqli_query($Connection,$sql);
        //    echo var_dump($Result);
           $Rows = mysqli_num_rows($Result);
            // echo $Rows;
            if($Rows<1){
                $Err = "No Such User Found";
            }
        else {
            if($oldPassword == ""){
                      $sql = "UPDATE `usersbase` SET `AvatarSrc` = '$AvatarSelected' WHERE `usersbase`.`UserID` = $UID";
                      $Result = mysqli_query($Connection,$sql);
                      $_SESSION["AvatarSrc"] = $AvatarSelected;
                      $EditImg = true;
                      if($Result){ 
                                echo ' <div class="successAlert fixed-top">
                                <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                </symbol>
                                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
                                <div>
                                    Your Account has been Modified. The changes you made will be reflected soon.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                </div>
                                </div>
                                ';
                      }
            }
            else {
                    if ($newPassword != $ConfirmPassword) {
                    $Err = "New password and confirm password do not match";
                    }
                    else {
                        $passwordHashInDB = $Record["Password"];
                        $isPassVerified = password_verify($oldPassword,$passwordHashInDB);
                        if($isPassVerified){
                            $PassHash = password_hash($newPassword, PASSWORD_DEFAULT);
                            // Sql for Updating Password 
                            $sql = "UPDATE `usersbase` SET `Password` = '$PassHash' WHERE `usersbase`.`UserID` = $UID";
                            $Result = mysqli_query($Connection,$sql);
                            if($Result){ 
                                echo ' <div class="successAlert fixed-top">
                                <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                </symbol>
                                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
                                <div>
                                    Your Account has been Modified. The changes you made will be reflected soon.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                </div>
                                </div>
                                ';
                                $sql = "UPDATE `usersbase` SET `AvatarSrc` = '$AvatarSelected' WHERE `usersbase`.`UserID` = $UID";
                                $Result = mysqli_query($Connection,$sql);
                                $_SESSION["AvatarSrc"] = $AvatarSelected;
                                $EditImg = true;
                            }   
                        }
                        else {
                            $Err = "Your old password does not match with original. If you forgot your password, change it with UID and User Name by logging out or reach out to the developer.";
                        }
                }   
            }
        }
    }
        
        ?>
        
        
<!-- Account Settings Modal -->
<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">You chose to <span id="request"></span> your account !</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>These changes will affect your account permanently and you will not be able to restore previous changes.</p>
        <p>Confirm your request to go</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <form action="reset_delete_account.php" method="POST">
        <input id="actionRequestInput" type="hidden" name="action" value="">
        <button type="submit" class="btn btn-primary">Confrim</button>
        </form>
      </div>
    </div>
  </div>
</div>

    <div class="main container">
        <div class="tilesSection" id="tilesSection">
            <a href="#general" class="tilesItems tileSelected">General </a>
            <a href="#passwords" class="tilesItems tileNotSelected">Passwords </a>
            <a href="#stats" class="tilesItems tileNotSelected">Stats </a>
            <a href="#account" class="tilesItems tileNotSelected">Account </a>
            <a href="index.php" class="tilesItems tileNotSelected">Exit</a>
        </div>

        <div class="detailSection">
            <div id="general">
                <p class="text-center detailSectionHeadings">General</p>
                <div class="AvatarPic">
                    <img id="avatarSelected" src="<?php echo $AvatarSrc; ?>" style="border-radius: 50%;" width="175px"
                        alt="">
                    <div id="EditAvatar" class="editAvatar"><i class="fa fa-edit"></i></div>
                    <div class="information">Click to edit</div>
                </div>
                <p class="text-center my-2"><em>Selected Avatar </em></p>
                <div id="AvtarsSection" class="Avatars my-2">
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Boy_1.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Girl_1.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Boy_2.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Girl_2.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Boy_3.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Gril_4.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Boy_4.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Girl_3.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Boy_5.jpg" alt="Avatars"></div>
                </div>
                <p class="text-center details">My UID : <span style="color: skyblue"><?php echo $UID; ?></span></p>
                <p class="text-center details">User Name : <span style="color: skyblue"><?php echo $UserName; ?></span>
                </p>
                <p class="text-center details"><em>XP</em> earned : <span
                        style="color: skyblue"><?php echo $XP; ?></span></p>
                <?php if($XP < 1500){echo "<p class='text-center details'>Special passes : <span
                        style='color: skyblue'> $pass left</span></p>";} ?>
                <p class="text-center details">Created on : <span id="creationTime"
                        style="color: skyblue"><?php echo $TimeOfCreation; ?></span></p>
                <hr>
            </div>
            <div id="passwords">
                <form id="updationForm" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                    <p class="text-center detailSectionHeadings">Passwords</p>
                    <p class="text-center" style="font-size: 18px;">Modify password</p>
                    <div class="inputCon"><input placeholder=" " oninput="submitBtn.style.display = 'block'"
                            class="Inputs" type="password" name="oldPassword" id="oldPassword">
                        <label for="oldPassword">Old password</label><span id="oldPassEye"
                            onclick="TogglePassword(this.id)" class="Eyes"><i class="fa fa-eye"></i></span>
                    </div>
                    <div class="inputCon"><input placeholder=" " oninput="submitBtn.style.display = 'block'"
                            class="Inputs" type="password" name="newPassword" id="newPassword">
                        <label for="newPassword">New password</label><span id="newPassEye"
                            onclick="TogglePassword(this.id)" class="Eyes"><i class="fa fa-eye"></i></span>
                    </div>
                    <div class="inputCon"><input placeholder=" " oninput="submitBtn.style.display = 'block'"
                            class="Inputs" type="password" name="ConfirmPassword" id="ConfirmPassword"><label
                            for="ConfirmPassword">Confirm new password</label><span id="ConfirmPassEye"
                            onclick="TogglePassword(this.id)" class="Eyes"><i class="fa fa-eye"></i></span>
                    </div>
                    <input type="hidden" id="AvatarSrc" value="<?php echo $AvatarSrc; ?>" name="AvatarSrc">
                    <div class="mt-3" id="alert" style="font-style: italic;"><?php if($Err){echo $Err;} ?></div>
                    <div class="mt-4 py-2" style="display: flex; justify-content: flex-end;">
                        <button id="submitBtn" class="btn btn-primary p-2">Save changes</button>
                    </div>
                </form>
            <hr>
        </div>
        <div id="stats">
            <p class="text-center detailSectionHeadings">Stats</p>
            <table class="table table-dark table-hover text-center">
                <thead>
                    <tr>
                        <th class="table-light">Points</th>
                        <th class="table-light">Performance</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Targets cleared</td>
                        <td><?php echo $totaltargets; ?></td>
                    </tr>
                    <tr>
                        <td>Mistakes</td>
                        <td><?php echo $mistakes; ?></th>
                    </tr>
                    <tr>
                        <td>Time required</td>
                        <td><?php echo "$totalminutes min $totalseconds seconds"; ?></td>
                    </tr>
                    <tr>
                        <td>Average time (second per target) </td>
                        <td><?php if($totaltargets > 0){echo round(($totalminutes * 60 +  $totalseconds)/$totaltargets ,1) . " seconds/target";} else {echo "Nil";} ?></td>
                    </tr>
                </tbody>
                <thead>
                    <tr>
                        <th class="table-light">Level</th>
                        <th class="table-light">Your highest score</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Beginner</td>
                        <td><?php echo $beginnerhighest; ?></td>
                    </tr>
                    <tr>
                        <td>Intermediate</td>
                        <td><?php echo $intermediatehighest; ?></th>
                    </tr>
                    <tr>
                        <td>Expert</td>
                        <td><?php echo $experthighest; ?></td>
                    </tr>
                    <tr>
                        <td>CPM speedtest</td>
                        <td><?php echo $cpmhighest; ?></td>
                    </tr>
                    <tr>
                        <td>Mini Game</td>
                        <td><?php echo $minigamehighest; ?></td>
                    </tr>
                </tbody>
            </table>
            <p class="small text-center"><em>Note</em> : Average time is the combined average of time and targets in all levels. It may be more or less as you keep playing. The thing to consider in mind is to score higher and higher in the levels.</p>
            <hr>
        </div>
        <div id="account">
            <p class="text-center detailSectionHeadings">Account</p>
            <div style="display: flex; flex-wrap: wrap; justify-content: space-evenly;">
                <button class="d-block my-2 btn btn-danger" onclick="AccountFunc('reset')">Reset account</button>
                <button class="d-block my-2 btn btn-danger" onclick="AccountFunc('delete')">Delete account permanently</button>
            </div>
            <p class="details">These actions will affect your account permanently. Be wise and careful while performing these action !</p>
            <hr>
        </div>

    </div>

    <div id="jumpTo" class="jumpTo">
        <!-- &#8631; -->
        <img src="Img/jumpTo.svg" alt="">
    </div>
    </div>

</body>
<script>
// Grabbing the elements
let tilesItems = document.getElementsByClassName("tilesItems");
let tilesSection = document.getElementById("tilesSection");
let jumpTo = document.getElementById("jumpTo");
let AvtarsSection = document.getElementById("AvtarsSection");
let EditAvatar = document.getElementById("EditAvatar");
let AvatarSrc = document.getElementById("AvatarSrc");
let submitBtn = document.getElementById("submitBtn");
var avatarSelected = document.getElementById("avatarSelected");
let AvatarDivs = document.getElementsByClassName("AvatarDiv");
let AvatarImgs = document.getElementsByClassName("Avatar");
let creationTime = document.getElementById("creationTime");
let oldPassword = document.getElementById("oldPassword");
let newPassword = document.getElementById("newPassword");
let ConfirmPassword = document.getElementById("ConfirmPassword");
let updationForm = document.getElementById("updationForm");
let alert = document.getElementById("alert");
var myModal = new bootstrap.Modal(document.getElementById('myModal'));

// Changing the Avatar
<?php
    if($EditImg){
        echo "
        avatarSelected.src = '$AvatarSelected';
        ";
    }
?>

// Making creationTime in right format
let creationDate = creationTime.innerText.slice(8, 10);
let creationMonth = creationTime.innerText.slice(5, 7);
let creationYear = creationTime.innerText.slice(0, 4);
// console.log(creationDate, creationMonth, creationYear);
creationTime.innerText = creationDate + "/" + creationMonth + "/" + creationYear;

// Hovering to the tile Selected
Array.from(tilesItems).forEach(tile => {
    tile.addEventListener("click", (e) => {
        // Looping the array for unselecting the tile
        Array.from(tilesItems).forEach(tile => {
            tile.classList.remove("tileSelected");
            //   tile.classList.remove("tileNotSelected");
            tile.classList.add("tileNotSelected");
        });
        e.target.classList.remove("tileNotSelected");
        e.target.classList.add("tileSelected");
        // console.log(e.target.innerText);
    });
    // console.log(tile.innerText);
});

jumpTo.addEventListener("click", () => {
    if (jumpTo.style.bottom != "5.8%") {
        jumpTo.style.bottom = "5.8%";
        tilesSection.style.transform = "translateY(0)";
        // transform: translateY(100%);
    } else {
        jumpTo.style.bottom = "0.85%";
        tilesSection.style.transform = "translateY(100%)";
    }
})

//   Highlighting the selected Avatar and taking its src 

Array.from(AvatarDivs).forEach(AvatarParentDiv => {
    // console.log(AvatarParentDiv.getElementsByTagName("img")[0].src);
    if (AvatarParentDiv.getElementsByTagName("img")[0].src == avatarSelected.src) {
        AvatarParentDiv.style.background = "rgba(255, 255, 255, 0.9)";
        AvatarParentDiv.style.borderRadius = "20px 0px";
    }
    AvatarParentDiv.addEventListener("click", (e) => {
        // console.log(e.target.getElementsByTagName("img")[0]);
        if (e.target.getElementsByTagName("img")[0] != undefined) {
            AvatarSrc.value = e.target.getElementsByTagName("img")[0].src;
        } else {
            return;
        }
        HighlightingDiv();
    })
})

Array.from(AvatarImgs).forEach(AvatarImg => {
    AvatarImg.addEventListener("click", (e) => {
        AvatarSrc.value = e.target.src;
        submitBtn.style.display = "block";
        HighlightingDiv();
    })
})

function HighlightingDiv() {
    Array.from(AvatarDivs).forEach(AvatarParentDiv => {
        if (AvatarSrc.value == AvatarParentDiv.getElementsByTagName("img")[0].src) {
            AvatarParentDiv.style.background = "rgba(255, 255, 255, 0.9)";
            AvatarParentDiv.style.borderRadius = "20px 0px";
        } else {
            AvatarParentDiv.style.background = "rgba(0, 0, 0, 0.452)";
            AvatarParentDiv.style.borderRadius = "0px";

        }
    })
}

EditAvatar.addEventListener("click", () => {
    if (AvtarsSection.style.display != "grid") {
        AvtarsSection.style.display = "grid";
        setTimeout(() => {
            AvtarsSection.style.right = "0%";
        }, 1);
    } else {
        AvtarsSection.style.display = "none";
        AvtarsSection.style.right = "-100%";
    }
})


function TogglePassword(id) {
    let EyeOfPasswordField = document.getElementById(id);
    ParentOfThatPass = EyeOfPasswordField.parentElement;
    PasswordField = ParentOfThatPass.getElementsByTagName("input")[0];
    // console.log(PasswordField);
    if (EyeOfPasswordField.style.color != "blue") {
        EyeOfPasswordField.style.color = "blue"
        PasswordField.type = "text";
    } else {
        EyeOfPasswordField.style.color = "grey"
        PasswordField.type = "password";
    }

}

submitBtn.addEventListener("click",(e)=>{
        e.preventDefault();
    if(AvatarSrc.value.trim() != "" || (oldPassword.value.trim() != "" && newPassword.value.trim() != "" && ConfirmPassword.value.trim() != "")){
        updationForm.submit();
    }
    else {
        alert.innerText = "*for proper accout updation, fill the fields accordingly";
        setTimeout(() => {
            alert.innerText = "";
        }, 5000);
    }
})

function AccountFunc(requestType){
    request.innerText = requestType;
    actionRequestInput.value = requestType;
    myModal.toggle();
}
</script>

</html>
