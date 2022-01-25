<?php require "Components/_DbConnection.php";
    $Err = false;
    $AccCreated = false;
    session_start();
    if(isset($_SESSION["loggedIn"])){
        header("location: index.php");
    }

?>
<!doctype html>
<html lang="en">

<head>
    <title>TypingBooster - Sign up</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="Img/favicon.ico" />
    <meta name="description" content="Typingbooster is a free typing utilty to enhance typing speed with enjoying | Boost your typing experience in an enjoyable manner. Test your typing speed and improve it. Register now for a free account | Login to your existing typingbooster account. | Know your stats">
    <meta name="keywords" content="typing typingbooster typingboosterhome typingboosterindex typing booster typingboostersignup signup create account typingmaster fast-typing typefast rapidtyping mobiletyping keyboardtyping howtotypefast">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.0/css/all.css">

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
            width: 80px !important;
        }

        .SignUp_Login span a {
            font-size: 15px !important;
        }

        .Alert {
            font-size: 14px !important;
        }
        .Eyes {
            right: 5% !important;
        }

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
        margin: 15px 5px auto auto;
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
        top: 36%;
        border: none;
    }

    .Eyes {
        position: absolute;
        top: 61.5%;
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
        color: black;
        transform: scale(0.8);
    }

    .Avatar {
        border-radius: 50%;
        height: 73px;
        width: 73px;
        user-select: none;
    }

    .Avatars>div {
        /* background: blue; */
        background: rgba(57, 145, 228, 0.521);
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
        height: 38vh;
    }

    .SignUp_Login {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .SignUp_Login>span>a {
        font-size: 18px;
    }

    .AvatarsCon>span {
        background: black;
        padding: 5px;
        font-size: 18px;
        color: white;
        border-radius: 5px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

    a {
        text-decoration: none;
    }
    </style>
</head>

<body>
    <?php  
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $UserName = trim($_POST["UserName"], " ");
        $Password = trim($_POST["Password"], " ");
        $ConfirmPassword = trim($_POST["ConfirmPassword"], " ");

        #Replacing <> with &lt and &gt
        $UserName = str_replace("<","&lt",$UserName);
        $UserName = str_replace(">","&gt",$UserName);

        $Password = str_replace("<","&lt",$Password);
        $Password = str_replace(">","&gt",$Password);

        $ConfirmPassword = str_replace("<","&lt",$ConfirmPassword);
        $ConfirmPassword = str_replace(">","&gt",$ConfirmPassword);
        $AvatarSrc = trim($_POST["AvatarSrc"], " ");

        // echo "$UserName $Password $ConfirmPassword $AvatarSrc";
        if($UserName == ""){
            $Err = "Invalid User Name";
            // echo "<script> alert('".$Err."');  </script>";
        }
        if($Password == ""){
            $Err = "Invalid Password";
            // echo "<script> alert('".$Err."');</script>";
        }
        if($AvatarSrc == ""){
            $Err = "Select your Avatar";
            // echo "<script> alert('".$Err."');</script>";
        }

        if(!$Err){
        // Sql for cheching whether user already exists or not 
        $sql = "SELECT * FROM `usersbase` WHERE `UserName` = '$UserName'";
        $Result = mysqli_query($Connection,$sql);
        // echo var_dump($Result);
        $Rows = mysqli_num_rows($Result);
        // echo $Rows;

            if($Rows>0){
             $Err = "User Name already taken !";
            }
            else{
            // Checking the passwors are same or not 
                if($Password == $ConfirmPassword){
                // Hashing the password 
                $PasswordHash = password_hash($Password,PASSWORD_DEFAULT);
                // echo $PasswordHash;
                // sql for insertion of user data 
                 $sql = "INSERT INTO `usersbase` (`UserName`, `Password`, `AvatarSrc`, `TimeOfCreation`) VALUES ('$UserName', '$PasswordHash', '$AvatarSrc', current_timestamp())";
                 $Result = mysqli_query($Connection,$sql);
                //  echo var_dump($Result);
                 if($Result){
                    
                     echo ' <div class="fixed-top"></div>
                     <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                      <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                    </symbol>
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
                    <div>
                         Your Account has been Created. You can login now with your User Name and Password.
                         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    </div>
                     ';
                 }
                }
                else {
                    $Err = "Entered Passwords do not match !";
                }
            }
        }   
    }
    
    ?>
    <div id="logo">Typing Booster</div>
    <div class="container mt-4">
        <h2 class="text-center">Sign up to start with TypingBooster</h2>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
            <div class="inputCon"><input placeholder=" " class="Inputs" type="text" name="UserName" id="UserName">
                <label for="UserName">User Name</label>
            </div>
            <?php if($Err == "User Name already taken !" || $Err == "Invalid User Name"){ echo '<div class="Alert Small"><i class="fas fa-exclamation-circle" style="font-size:13px;color:red"></i> '.$Err.'</div>'; }  ?>
            <div class="inputCon"><input placeholder=" " class="Inputs" type="password" name="Password" id="Password">
                <label for="Password">Password</label><span id="PassEye" onclick="TogglePassword(this.id)"
                    class="Eyes"><i class="fa fa-eye"></i></span>
            </div>
            <div class="inputCon"><input placeholder=" " class="Inputs" type="password" name="ConfirmPassword"
                    id="ConfirmPassword"><label for="ConfirmPassword">Confirm Password</label><span id="ConfirmPassEye"
                    onclick="TogglePassword(this.id)" class="Eyes"><i class="fa fa-eye"></i></span></div>
            <?php if($Err == "Entered Passwords do not match !" || $Err == "Invalid Password"){ echo '<div class="Alert Small"><i class="fas fa-exclamation-circle" style="font-size:13px;color:red"></i> '.$Err.'</div>'; }  ?>
            <div class="AvatarsCon mt-3">
                <span> Choose Your Avatar -</span>
                <div class="Avatars">
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Boy_1.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Girl_1.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Boy_2.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Girl_2.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Boy_3.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Gril_4.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Boy_4.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Girl_3.jpg" alt="Avatars"></div>
                    <div class="AvatarDiv"><img class="Avatar" src="Img/Boy_5.jpg" alt="Avatars"></div>
                    <input type="hidden" id="AvatarSrc" name="AvatarSrc">
                </div>
            </div>
            <?php if($Err == "Select your Avatar"){ echo '<div class="Alert Small"><i class="fas fa-exclamation-circle" style="font-size:13px;color:red"></i> '.$Err.'</div>'; }  ?>
            <?php if($Err){ echo '<span class="mt-2 Alert">*All Feilds are required to be properly filled</span>';}?>
            <div class="mt-2 SignUp_Login">
                <button class="btn btn-dark" type="submit">Sign up</button>
                <span><a href="login.php">Login to your existing account</a></span>
            </div>
        </form>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-U1DAWAznBHeqEIlVSCgzq+c9gqGAJn5c/t99JyeKa9xxaYpSvHU5awsuZVVFIhvj" crossorigin="anonymous">
    </script>

</body>
<script>
//   Grabbing the DOM elements 
let AvatarDivs = document.getElementsByClassName("AvatarDiv");
let AvatarImgs = document.getElementsByClassName("Avatar");
let AvatarSrc = document.getElementById("AvatarSrc");
// let ConfirmPassEye = document.getElementById("ConfirmPassEye");
// let PassEye = document.getElementById("PassEye");
// let Password = document.getElementById("Password");
// let ConfirmPassword = document.getElementById("ConfirmPassword");

//   Highlighting the selected Avatar and taking its src 

Array.from(AvatarDivs).forEach(AvatarParentDiv => {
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
        HighlightingDiv();
    })
})

function HighlightingDiv() {
    Array.from(AvatarDivs).forEach(AvatarParentDiv => {
        if (AvatarSrc.value == AvatarParentDiv.getElementsByTagName("img")[0].src) {
            AvatarParentDiv.style.background = "blue";
        } else {
            AvatarParentDiv.style.background = "rgba(57, 145, 228, 0.521)";
        }
    })
}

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
