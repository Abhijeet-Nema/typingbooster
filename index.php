<?php require "Components/_DbConnection.php"; 
 session_start();
 $FirstSignUp = false;
 $UserName = $_SESSION["UserName"];
 
//  sql for cheching the XP's of the user 
$sql = "SELECT * FROM `usersbase` WHERE `UserName` = '$UserName'";

$Result = mysqli_query($Connection,$sql);
$Record = mysqli_fetch_assoc($Result);
// echo var_dump($Record);
$XP = $Record["XP"];
$pass = $Record["pass"];

# Changing string to int 
$XP = (int)$XP;
// echo gettype($XP);

// Checking whether the user already got the bonus or not 
if($XP < 1){
    $FirstSignUp = true;
}

// echo var_dump($FirstSignUp);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Typingbooster is a free typing utilty to enhance typing speed with enjoying | Boost your typing experience in an enjoyable manner. Test your typing speed and improve it. Register now for a free account | Login to your existing typingbooster account. | Know your stats">
    <meta name="keywords" content="typing typingbooster typingboosterhome typingboosterindex typing booster create account typingmaster fast-typing typefast rapidtyping mobiletyping keyboardtyping howtotypefast">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Gentium+Basic&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <?php require "Components/_Bootstrap.php"; ?>
    <link rel="icon" href="Img/favicon.ico" />

    <title>TypingBooster - Home</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        a {
            text-decoration: none;
        }

        #AcceptBonusBtn a {
            color: white;
        }

        @media (max-width:700px) {
            .Banner {
                width: 90vmin !important;
                height: auto !important;
            }

            .Main {
                display: grid;
                grid-template-columns: repeat(1, 1fr) !important;
                padding-bottom: 1.5rem;
            }

            .Info {
                display: none;
            }

            .logo img {
                height: 24vh !important;
            }

        }

        .Banner {
            height: 60vmin;
        }

        #SignUpBonusCont {
            position: fixed;
            z-index: 3;
            height: 100%;
            width: 100%;
            background: rgba(0, 0, 0, 0.858);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .Main {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            height: 100%;
        }

        .Menu {
            height: 100%;
            min-width: 30vw;
            background: rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            align-items: center;
            /* justify-content: space-evenly; */
        }

        .Info {
            height: 90vh;
            min-width: 30vw;
            background: rgba(0, 0, 0, 0.7);
            /* display: none; */
            color: white;
            padding: 15px;
            transform: translateY(-15px);
        }

        .navbar {
            z-index: 2;
        }
        #Footer {
            z-index: 2;
        }

        .logo {
            width: max-content;
            margin: 5px auto;
        }

        .logo img {
            height: 30.5vh;
            /* border-radius: 50%; */
        }

        .SubMenu {
            padding: 10px;
            margin: auto;
            display: flex;
            flex-direction: column;
            background: rgba(33, 37, 37, 0.589);
            width: 98%;
            align-items: center;
            border-radius: 10px;
            /* display: none; */
            justify-self: flex-end
        }

        .Training {
            display: none;
        }

        .Challenges {
            display: none;
        }

        .OptionsBtn {
            padding: 5px 10px;
            background: transparent;
            /* background: rgba(0, 0, 0, 0.76); */
            color: white;
            height: 60px;
            width: 18rem;
            border-radius: 30px;
            border: none;
            font-size: 25px;
            font-family: 'Gentium Basic', serif;
            transition: all 0.2s linear;
            /* text-transform: uppercase; */
        }

        .OptionsBtn a {
            color: white;
        }

        .OptionsBtn:hover {
            background: rgba(0, 0, 0, 0.76);
            /* border: 2px solid black; */
            transform: translateY(-5px);
        }

        .fa-lock {
            display: none;
        }

        .OptionsBtn:hover>.fa-lock {
            display: inline-block;
        }

        .OptionsBtn:active {
            transform: scale(0.9);
        }

        .headInfo {
            font-size: 22px;
            font-family: 'Gentium Basic';
        }

        .Tip {
            font-size: 17px;
            font-family: -webkit-body;
        }
    </style>
</head>

<body>
    <?php
    if($FirstSignUp){
        // sql for updating the XP 
        // $sql = "UPDATE `usersbase` SET `XP` = '500' WHERE `usersbase`.`UserName` = '$UserName'";
        $today = date("d m Y");
        if($today == "05 11 2021" || $today == "06 11 2021"){
            $sql = "UPDATE `usersbase` SET `XP` = '500' WHERE `usersbase`.`UserName` = '$UserName'";
        }
        else {
            $sql = "UPDATE `usersbase` SET `XP` = '250' WHERE `usersbase`.`UserName` = '$UserName'";
        }
        $Result = mysqli_query($Connection,$sql);
        // $today = date("d m Y");
        // echo $today;
        if($today == "05 11 2021" || $today == "06 11 2021"){
             echo '
         <div id="SignUpBonusCont">
            <img class="Banner" src="Img/diwaliBonus.jpg" alt="Banner">
            <button id="AcceptBonusBtn" class="btn btn-dark"><a href="'.$_SERVER["PHP_SELF"].'">Accept & Close</a></button>
         </div>
        ';
        }
        else {
            echo '
         <div id="SignUpBonusCont">
            <img class="Banner" src="Img/Bonus.jpg" alt="Banner">
            <button id="AcceptBonusBtn" class="btn btn-dark"><a href="'.$_SERVER["PHP_SELF"].'">Accept & Close</a></button>
         </div>
        ';
        }
        
    }
    ?>

    <!-- Navbar Here -->
    <?php require "Components/_Navbar.php"; ?>
    

    <div id="alertBar" style="display: none;" class="fixed-top">
        <svg xmlns="http://www.w3.org/2000/svg" style="display: none;"> 
            <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
            </symbol>
        </svg>
            <div class="alert alert-primary alert-dismissible fade show d-flex align-items-center" role="alert">
                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Info:">
                    <use xlink:href="#info-fill" /> </svg>
                <div>
                    You have used all your special passes. Unlock this challenge at <span id="desiredXP"></span> XP . You currently have <?php echo $XP; ?> XP.
                    <button type="button" class="btn-close" onclick="alertBar.style.display = 'none'" aria-label="Close"></button>
                </div>
            </div>
    </div>

    <div class="Main my-0">
        <div class="Menu">
            <div class="logo mt-2 p-1">
                <img style="border-radius: 2px;" src="Img/logo.jpg" alt="">
            </div>
            <div id="MenuOptions" class="SubMenu MenuOptions my-1">
                <button id="TrainingOpt" onclick="ShowOptMenu('TrainingMenu',this.id)"
                    class="OptionsBtn my-1">Training</button>
                <button id="challengesOpt" onclick="ShowOptMenu('ChallengesMenu',this.id)"
                    class="OptionsBtn my-1">Challenges</button>
                <a href="profile.php"> <button class="OptionsBtn my-1">My Profile</button> </a>
                <a href="contactus.php"> <button class="OptionsBtn my-1">Report/Contact Us</button> </a>
                <a href="logout.php"><button class="OptionsBtn my-1">Exit</button></a>
            </div>
            <div id="TrainingMenu" class="SubMenu Training my-4">
                <button class="DiffOpts OptionsBtn my-1">Beginner</button>
                <button class="DiffOpts OptionsBtn my-1">Intermediate</button>
                <button class="DiffOpts OptionsBtn my-1">Expert</button>
                <button id="CLoseTrainingMenu" onclick="ShowOptMenu('MenuOptions',this.id)"
                    class="OptionsBtn my-1">&#8592 Back</button>
                <form id="difficultyForm" action="start.php" method="POST">
                    <input type="hidden" id="DifficultySelected" name="DifficultySelected">
                </form>
            </div>
            <div id="ChallengesMenu" class="SubMenu Challenges my-4">
                <a href="cpmchallenge.php"> <button class="ChallengesOpts OptionsBtn my-1">CPM speedtest</button> </a>

                <?php if ($XP>=1000 || $pass > 0) { echo '<a href="minigame.php">'; } ?>
                <button id="minigamebtn" class="ChallengesOpts OptionsBtn my-1">Mini Game
                    <?php if ($XP<1000 && $pass == 0) { echo '<i class="fa mx-2 fa-lock" aria-hidden="true"></i>'; } ?>
                </button>
                <?php if ($XP>=1000 || $pass > 0) { echo '</a>'; } ?>

                <?php if ($XP>=1500 || $pass > 0) { echo '<a href="nostalgicquiz.php">'; } ?>
                <button id="nostalgicquizbtn" class="ChallengesOpts OptionsBtn my-1">Nostalgic Quiz
                    <?php if ($XP<1500 && $pass == 0) { echo ' <i class="fa mx-2 fa-lock" aria-hidden="true"></i>'; } ?>
                </button>
                <?php if ($XP>=1500 || $pass > 0) { echo '</a>'; } ?>

                <button id="CLoseChallenegsMenu" onclick="ShowOptMenu('MenuOptions',this.id)"
                    class="OptionsBtn my-1">&#8592
                    Back</button>
            </div>
        </div>

        <div id="Info" class="Info">
            <div class="Help text-center my-1">
                <p class="headInfo">Practice avoiding the undesirable Typos while trying to type rapidly </p>
                <img src="https://4.bp.blogspot.com/-0BUUYKgT8Hs/WgX-hvsTGGI/AAAAAAAAAas/vgw6TwHg1X451I7RuSUeGup6AUAFrpd2wCLcBGAs/s1600/positions%2Bos%2Bfingers.gif"
                    width="80%" alt="">
                <p class="list-group-item list-group-item-warning Tip my-3"><b>General Tip:</b> Place your both Hands on
                    your keyboard as shown while Typing.</p>
                <p class="list-group-item list-group-item-warning Tip my-3"><b>Game Tip:</b> Start Typing initially with
                    eyes
                    on keyboard. When You start to understand your Keyboard, Now practice without seeing it.</p>
            </div>
        </div>

    </div>

    <!-- Footer Here  -->
    <?php require "Components/_Footer.php"; ?>
</body>
<script>
    // Grabbing the Elements 
    let DiffOpts = document.getElementsByClassName("DiffOpts");
    let OptionsBtn = document.getElementsByClassName("OptionsBtn");
    let DifficultySelected = document.getElementById("DifficultySelected");
    let difficultyForm = document.getElementById("difficultyForm");
    let Info = document.getElementById("Info");
    let minigamebtn = document.getElementById("minigamebtn");
    let nostalgicquizbtn = document.getElementById("nostalgicquizbtn");
    let alertBar = document.getElementById("alertBar");
    let desiredXP = document.getElementById("desiredXP");

    <?php
        if($XP<1000 && $pass == 0){
             echo "
            minigamebtn.addEventListener('click', () => {
                desiredXP.innerHTML = 1000;
                alertBar.style.display = 'block';
            })

            nostalgicquizbtn.addEventListener('click', () => {
                desiredXP.innerHTML = 1500;
                alertBar.style.display = 'block';
            })
            ";
        }
        elseif($XP<1500 && $pass == 0){
            echo "
            nostalgicquizbtn.addEventListener('click', () => {
                desiredXP.innerHTML = 1500;
                alertBar.style.display = 'block';
            })
            ";
        }
    ?>

    

    function ShowOptMenu(ShowEleId, HideEleId) {
        setTimeout(() => {
            let ToShowEle = document.getElementById(ShowEleId);
            let ToHideEle = document.getElementById(HideEleId).parentElement;
            ToShowEle.style.display = "flex";
            ToHideEle.style.display = "none";
        }, 50);
    }

    Array.from(DiffOpts).forEach(Opt => {
        Opt.addEventListener("click", (e) => {
            // console.log(e.target.innerHTML);
            DifficultySelected.value = e.target.innerHTML;
            setTimeout(() => {
                difficultyForm.submit();
            }, 200)
        })
    })

    Array.from(OptionsBtn).forEach(Opt => {
        Opt.addEventListener("mouseover", (e) => {
            //   console.log(e.target.innerText);
            let AppendHTML;
            if (e.target.innerText === "Training") {
                AppendHTML = `<p class="headInfo my-3 p-2"> Practice and Learn Typing with three difficulties level : Beginner, Intermediate & Expert</p>
        <p class="headInfo my-3 p-2"> There will be 3 rounds in each level and 5-5 targets in each round. </p>
        <hr>
        <p class="headInfo text-center my-3 p-2"> XP's Chart for each successfull Target : </p>
        <table class="table table-dark">
        <thead>
            <tr>
            <th class="text-center table-light" scope="col">Difficulty</th>
            <th class="text-center table-light" scope="col">Round 1</th>
            <th class="text-center table-light" scope="col">Round 2</th>
            <th class="text-center table-light" scope="col">Round 3</th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <th class="text-center table-secondary">Beginner</th>
            <td class="text-center">+ 10XP</td>
            <td class="text-center">+ 10XP</td>
            <td class="text-center">+ 10XP</td>
            </tr>
            <tr>
            <th class="text-center table-secondary">Intermediate</th>
            <td class="text-center">+ 15XP</td>
            <td class="text-center">+ 15XP</td>
            <td class="text-center">+ 20XP</td>
            </tr>
            <tr>
            <th class="text-center table-secondary">Expert</th>
            <td class="text-center">+ 20XP</td>
            <td class="text-center">+ 25XP</td>
            <td class="text-center">+ 30XP</td>
            </tr>
        </tbody>
        </table>
        <p class="list-group-item list-group-item-danger Tip my-4""> There will also be additional Bonus calculated as per your timings to complete targets and so will be negative markings for incorrect key pressings</p>
        <hr>
            `;
                Info.innerHTML = AppendHTML;
            } else if (e.target.innerText === "Report/Contact Us") {
                AppendHTML = `<p style="font-family:emoji; text-decoration: underline; font-size:25px;" class="text-center my-3 p-2"> Report/Contact Us </p>
                <div class="list-group-item list-group-item-primary my-3">
                <p style="font-family:monospace; font-size:18px;" class="my-1 p-2"> Contact us, Report Bugs and Glitches you found. </p>
                <p style="font-family:monospace; font-size:18px;" class="my-1 p-2"> If you forget your Password, You can recover your account with your UID and if don't know even your UID, contact the Developer either by Report or personally by email.  </p>
                <p style="font-family:monospace; font-size:18px;" class="my-1 p-2"> Tell us your experience, What did your like the most and what you would like to see in future. </p>
                <p style="font-family:monospace; font-size:18px;" class="my-1 p-2"> To Contact the developer personally, Email at -  <a href="mailto:abhijeetnema22@gmail.com">abhijeetnema22@gmail.com</a> </p>
                </div>
                <hr>
                `;
                Info.innerHTML = AppendHTML;

            } else if (e.target.innerText === "My Profile") {
                AppendHTML = `<p class="headInfo my-2 p-2"> Manage Profile. Update Avatar and password. Check your progress in the My Profile section.  </p>
                <hr>
                `;
                Info.innerHTML = AppendHTML;

            } else if (e.target.innerText === "Challenges") {
                AppendHTML = `<p class="headInfo my-2 p-2"> Check how fast can you write characters, what's your characters per minute speed. Improve your speed with CPM speedtest </p>
                <p class="headInfo my-2 p-2"> Feeling bored ? Play the Mini Game and try something different.  </p>
                <p class="headInfo my-2 p-2"> Typed so much on keyboard ? Let's try something Nostalgic and take the Nostalgic Quiz😉  </p>
                <hr>
                `;
                Info.innerHTML = AppendHTML;

            }

        })
    })
</script>

</html>