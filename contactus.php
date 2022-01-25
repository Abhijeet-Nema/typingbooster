<!-- 
sql for insertion
INSERT INTO `feedback` (`sno`, `submitted_by`, `related_with`, `Time`) VALUES ('1', 'Abhi_Nema', 'Nothing', current_timestamp());
-->

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Berkshire+Swash&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="icon" href="Img/favicon.ico" />

    <title>TypingBooster - Contact Us</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    @media (max-width:1000px) {
        .inputs {
            width: 85vw !important;
        }

        .fa {
            color: whitesmoke;
            padding: 10px;
            font-size: 25px !important;
        }
        .mainContainer {
            height: max-content;
            width: 100% !important;
            padding-bottom: 22px !important;
      }
    }

    /* Media Queries Ends here*/

    .mainContainer {
        background: rgba(0, 0, 0, .75);
        color: azure;
        padding: 12px 35px;
        height: max-content;
        width: max-content;
        display: flex;
        flex-direction: column;
        align-items: center;
        border-radius: 15px;
    }

    .heading {
        font-size: 23px;
        text-align: center;
        font-family: Arial, Helvetica, sans-serif;
        font-variant: small-caps;
        /* text-decoration: overline; */
        border-top: 1.75px solid;
        width: max-content;
        margin: 0px auto;
    }

    .inputs {
        width: 38vw;
    }

    label {
        font-size: 18px;
        font-style: italic;
        font-family: Georgia, 'Times New Roman', Times, serif;
    }

    #logo {
        position: fixed;
        top: -16px;
        left: -69px;
        background: rgba(255, 255, 255, 0.9);
        padding: 49px;
        height: 60px;
        transform: rotate(-45deg);
        font-family: 'Berkshire Swash', cursive;
        /* font-family: 'Rampart One', cursive; */
        box-shadow: 1px 2px 15px black;
        z-index: 2;
        /* display: none; */
    }

    .Alert {
        color: red;
    }

    .Small {
        font-size: 13px;
    }

    #info {
        display: none;
    }

    .alert {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 10;
    }

    .fa:active {
        transform: scale(0.9);
    }

    .fa {
        color: whitesmoke;
        padding: 10px;
        transition: transform 0.1s;
        font-size: 30px;
    }

    .Social {
        color: white;
        /* border: 0.01px solid white; */
        /* box-shadow: 1px 1px 5px 0.5px black; */
        padding: 8px 5px;
        user-select: none;
        cursor: pointer;
        transition: all 0.2s ease;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.082);
        background: black;
        color: white;
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        justify-items: Center;
        align-items: center;
        margin-bottom: 15px;
    }
    </style>
</head>

<body>
    <?php
    require "Components/_DbConnection.php";
    $Err = false;
    // $NameOfTheUser = "";
    session_start();

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $UserName = $_POST["UserName"];
        $shortDesc = $_POST["shortDesc"];
        $Description = $_POST["Description"];

        // echo "$UserName";

        #Replacing <> with &lt and &gt
        $UserName = str_replace("<","&lt",$UserName);
        $UserName = str_replace(">","&gt",$UserName);

        $Description = str_replace("<","&lt",$Description);
        $Description = str_replace(">","&gt",$Description);

        // sql for checking the user 
        $sql = "SELECT * FROM `usersbase` WHERE `UserName` = '$UserName'";
        $Result = mysqli_query($Connection,$sql);
        $numRows = mysqli_num_rows($Result);

        if($numRows == 1){
            // sql for inserting the feebacks into database 
            $sql = "INSERT INTO `feedback` (`submitted_by`, `related_with`, `Description`, `Time`) VALUES ('$UserName', '$shortDesc', '$Description', current_timestamp())";
            $Result = mysqli_query($Connection,$sql);
            if($Result){
                echo ' 
                       <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Thanks for your response. Your feedback has been taken.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    ';
            }
            else {
                echo '  
                       <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            Seems like there is some technical issue. Try again later.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    ';
            }
        }
        else {
            $Err = "User not found.";
        }

    }

    ?>


    <div id="logo">Typing Booster</div>

    <div class="mainContainer container my-3">
        <p class="mt-3 heading"> Tell Us Your Query. </p>
        <hr>
        <form id="ResForm" action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="POST">

            <label class="mt-2" for="UserName">User Name</label>
            <input class="inputs my-2 form-control" id="UserName" <?php if(isset($_SESSION["loggedIn"])){
                echo 'value = "' . $_SESSION["UserName"] . '"' ; } ?> name="UserName" placeholder="User Name"
                type="text">
            <?php
                // echo var_dump($Err);
                if($Err == "User not found."){
                echo '<div class="small">
                         Check your user name and try again !
                     </div>';
                 }
            ?>
            <label class="mt-2" for="shortDesc">Query related with</label>
            <select id="shortDesc" name="shortDesc" class="form-select my-2 inputs" aria-label="Default select example">
                <option value="none" selected>Open this select menu</option>
                <option value="Account Recovery / Forgot Password">Account Recovery / Forgot Password</option>
                <option value="Report Bugs">Report Bugs</option>
                <option value="Suggest for improvement">Suggest for improvement</option>
                <option value="Share your experience">Share your experience</option>
                <option value="Other">Other</option>
            </select>

            <label class="mt-2" for="Description">Describe in brief</label>
            <textarea class="form-control my-2 inputs" placeholder="Write the description here" id="Description"
                name="Description" style="height: 120px"></textarea>
            <div id="info" class="small">
                *All the fields are equired to be filled!
            </div>
            <button value="Submit your response" id="submitBtn" style="width: 100%;"
                class="my-3 d-block btn btn-danger">Submit your response</button>
            <hr>
            <p class='text-center my-0'> Or directly reach to the developer at - </p>
            <div class="Social mt-2">
                <a href="https://github.com/Abhijeet-Nema" target="_blank"><i class="fa fa-github"></i></a>
                <a href="https://www.linkedin.com/in/abhijeet-nema-a15ba1202?originalSubdomain=in" target="_blank"><i
                        class="fa fa-linkedin"></i></a>
                <a href="https://www.instagram.com/nema_abhi22/" target="_blank"><i class="fa fa-instagram"></i></a>
                <a href="https://m.facebook.com/profile.php?id=100006558217642" target="_blank"><i
                        class="fa fa-facebook"></i></a>
                <a href="mailto:abhijeetnema22@gmail.com" target="_blank"><i class="fa fa-envelope"></i></a>
            </div>
        </form>
    </div>

    <?php include "Components/_Footer.php";  ?>
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous">
    </script>

    <script>
    let submitBtn = document.getElementById("submitBtn");
    let UserName = document.getElementById("UserName");
    let shortDesc = document.getElementById("shortDesc");
    let Description = document.getElementById("Description");
    let ResForm = document.getElementById("ResForm");
    let info = document.getElementById("info");

    submitBtn.addEventListener("click", (e) => {
        e.preventDefault();
        // console.log(UserName.value.length);
        UserName.value = UserName.value.trim();
        Description.value = Description.value.trim();
        // console.log(UserName.value.length);
        if (UserName.value.length > 0 && Description.value.length > 0 && shortDesc.value != "none") {
            // alert();
            ResForm.submit();
        }
        info.style.display = "block";
    })
    </script>

</html>
