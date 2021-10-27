<?php require "Components/_DbConnection.php";
    $Err = false;
    session_start();
    if(isset($_SESSION["loggedIn"])){
        header("location: index.php");
    }
?>
<!doctype html>
<html lang="en">

<head>
    <title>Recover Account</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.0/css/all.css">

    <link rel="icon" href="Img/favicon.jpg" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KyZXEAg3QhqLMpG8r+8fhAXLRk2vvoC2f3B09zVXn8CA5QIVfZOJ3BCsw2P0p/We" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Berkshire+Swash&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rampart+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    <style>
    * {
        padding: 0;
        margin: 0;
        box-sizing: border-box;
    }

    @media (max-width:1000px) {
        .container {
            width: 95% !important;
        }

        .Inputs {
            width: 85vw !important;
        }

        .SignUp_Login button {
            font-size: 15px !important;
            width: max-content !important;
        }

        .SignUp_Login span a {
            font-size: 15px !important;
        }

        .Alert {
            font-size: 14px !important;
        }

        .container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .Eyes {
            right: 5% !important;
        }
    }

    /* Media Queries Ends here*/

    a {
        text-decoration: none;
    }

    .container {
        background: rgba(255, 255, 255, 0.8);
        width: max-content;
        padding: 30px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        border-radius: 15px;
        box-shadow: 1px 1px 25px black;
    }

    .Inputs {
        /* margin-top: 10px; */
        width: 35vw;
        padding: 10px;
        margin: 20px 5px auto auto;
        border-radius: 5px;
        user-select: none;
    }

    .inputCon {
        position: relative;
        width: max-content;
        z-index: 1;
    }

    label {
        position: absolute;
        left: 1.8%;
        color: gray;
        transition: all 0.4s;
        /* z-index: 1; */
        /* background: white; */
        padding: 2px 4px;
        top: 43%;
        border: none;
    }

    .Eyes {
        position: absolute;
        top: 65%;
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
        top: -6.5%;
        left: -2%;
        color: black;
        transform: scale(0.8);
    }


    .SignUp_Login {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .SignUp_Login>span>a {
        font-size: 18px;
    }


    .Alert {
        color: red;
    }

    .Small {
        font-size: 13px;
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

    .alert-success {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 3;
    }
    </style>

</head>

<body>
    <?php  
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $UID = trim($_POST["UID"], " ");
        $UserName = trim($_POST["UserName"], " ");
        $NewPassword = trim($_POST["NewPassword"], " ");
        $ConfirmPassword = trim($_POST["ConfirmPassword"], " ");

         #Replacing <> with &lt and &gt
        $UserName = str_replace("<","&lt",$UserName);
        $UserName = str_replace(">","&gt",$UserName);

        $NewPassword = str_replace("<","&lt",$NewPassword);
        $NewPassword = str_replace(">","&gt",$NewPassword);

        $ConfirmPassword = str_replace("<","&lt",$ConfirmPassword);
        $ConfirmPassword = str_replace(">","&gt",$ConfirmPassword);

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
            if ($NewPassword != $ConfirmPassword) {
                $Err = "Passwords do not match";
            }
            else {
                $PassHash = password_hash($NewPassword, PASSWORD_DEFAULT);
                // Sql for Updating Password 
                $sql = "UPDATE `usersbase` SET `Password` = '$PassHash' WHERE `usersbase`.`UserID` = $UID";
                $Result = mysqli_query($Connection,$sql);
                 if($Result){ 
                     echo '<div class="fixed-top"></div>
                     <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                        <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </symbol>
                     </svg>
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
                    <div>
                         Your Account has been Modified. You can login now with your User Name and New Password.
                         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    </div>
                     ';
                     echo '<script>
                        setTimeout(()=>{
                            location.href = "login.php";
                        },2000)
                    </script>';
                 }
            }
        }
    }
    
    ?>
    <div id="logo">Typing Booster</div>
    <div class="container mt-4">
        <h2 class="text-center">Modify Password by your UID</h2>

        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
            <div style="font-size: 18px; font-family:Georgia, 'Times New Roman', Times, serif; " class="mt-4">
                Verify Credentials
            </div>
            <div class="inputCon"><input placeholder=" " class="Inputs" type="text" name="UID" id="UID">
                <label for="UID">UID</label>
            </div>
            <div class="inputCon"><input placeholder=" " class="Inputs" type="text" name="UserName" id="UserName">
                <label for="UserName">User Name</label>
            </div>
            <?php if($Err == "No Such User Found"){ echo '<div class="Alert Small"><i class="fas fa-exclamation-circle" style="font-size:13px;color:red"></i> '.$Err.'</div>'; }  ?>

            <div style="font-size: 18px; font-family:Georgia, 'Times New Roman', Times, serif; " class="mt-4">
                Modify Password
            </div>
            <div class="inputCon"><input placeholder=" " class="Inputs" type="password" name="NewPassword"
                    id="NewPassword">
                <label for="NewPassword">New Password</label><span id="PassEye" onclick="TogglePassword(this.id)"
                    class="Eyes"><i class="fa fa-eye"></i></span>
            </div>
            <div class="inputCon"><input placeholder=" " class="Inputs" type="password" name="ConfirmPassword"
                    id="ConfirmPassword">
                <label for="ConfirmPassword">Confirm Password</label><span id="ConfirmPassEye"
                    onclick="TogglePassword(this.id)" class="Eyes"><i class="fa fa-eye"></i></span>
            </div>
            <?php if($Err == "Passwords do not match"){ echo '<div class="Alert Small"><i class="fas fa-exclamation-circle" style="font-size:13px;color:red"></i> '.$Err.'</div>'; }  ?>
            <div class="mt-3 SignUp_Login">
                <button class="btn btn-dark" type="submit">Update Account</button>
            </div>
            <div class="mt-2"><a href="contactus.php">Facing trouble / Contact us</a></div>
        </form>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-U1DAWAznBHeqEIlVSCgzq+c9gqGAJn5c/t99JyeKa9xxaYpSvHU5awsuZVVFIhvj" crossorigin="anonymous">
    </script>

</body>
<script>
//   Grabbing the DOM elements 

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
</script>

</html>
