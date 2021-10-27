<?php require "Components/_DbConnection.php"; 
 session_start();
 if(isset($_POST["DifficultySelected"])){
     $DifficultySelected = $_POST["DifficultySelected"];
    //  echo $DifficultySelected;
 }
 else {
     header("location: index.php");
 }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <?php require "Components/_Bootstrap.php"; ?>
    <link rel="icon" href="Img/favicon.jpg" />
    <link href="https://fonts.googleapis.com/css2?family=Bungee+Inline&family=WindSong:wght@500&display=swap"
        rel="stylesheet">
    <title>Start Your Game -
        <?php echo $DifficultySelected; ?>
    </title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    @media (max-width: 700px) {
        .VirtualKeyboard {
            width: 100vw !important;
            height: 30vh !important;
            padding: 2px !important;
            border-radius: 0px !important;
            position: absolute;
            bottom: 1.5rem;
        }

        .AlphabeticalKeys {
            font-size: 15px !important;
            height: 8vmin !important;
            width: 8% !important;
        }

        .KeyboardBindings {
            font-size: 10px !important;
            height: 8vmin !important;
            width: 8% !important;
        }


        .Backspace {
            font-size: 7px !important;
            width: 11.5% !important;
        }

        .CapsLock {
            font-size: 8px !important;
            width: 13% !important;
        }

        .symbol {
            font-size: 17px !important;
        }

        .Shift {
            width: 15% !important;
        }

        .Tab {
            width: 10% !important;
        }

        .Space {
            width: 50% !important;
        }

        .TargerDiv {
            width: 100vw !important;
            margin-top: 7rem !important;
        }

        .Input_Timer {
            width: 100% !important;
            font-size: 13px !important;
        }

        #resultModal {
            height: max-content !important;
            width: 95vw !important;
            padding-bottom: 20px !important;
        }

        #Target{
            font-size: 22px !important;
        }
    }

    /* Media Query for display having width less than 700px ends here */
    @media (max-width: 1200px) and (min-width: 701px) {
        .VirtualKeyboard {
            width: 100vw !important;
            height: 45vh !important;
            padding: 8px !important;
        }
    }

    /* Media Query for display having width less than 1200px ends here */


    .TargerDiv {
        width: 85vw;
        height: 15vh;
        /* border: 1px solid; */
        margin: auto;
        /* border-radius: 25px; */
        /* padding: 5rem; */
        background: rgba(0, 0, 0, 0.726);
        color: white;
        font-size: 30px;
        padding: 10px;
        font-family: Segoe UI;
        text-align: center;
        /* margin-top: 1rem; */
    }

    .VirtualKeyboard {
        width: 70vw;
        height: 60vh;
        border: 1px solid;
        margin: 16px auto;
        padding: 10px;
        border-radius: 15px;
        background: rgb(39, 39, 39);
        display: grid;
        grid-template-rows: repeat(5, 1fr);
        box-shadow: 6px 6px 10px black;
    }

    .KeyboardBindings {
        height: 10vmin;
        width: 8.5%;
        background: #3d3d3d;
        color: white;
        user-select: none;
        border-radius: 5px;
        box-shadow: 3px 3px black;
        transition: all 0.1s;
        font-size: 17px;

    }

    .KeyboardBindings:active {
        box-shadow: 0px 0px black;
        background: #000;
    }

    .KeyboardBindings:hover {
        opacity: 0.6;
    }

    .Layers {
        display: flex;
        justify-content: space-evenly;
        align-items: center;
    }

    .CapsLock {
        width: 13%;
    }

    .Backspace {
        width: 11.5%;
    }

    .Shift {
        width: 15%;
    }

    .Tab {
        width: 10%;
    }

    .Space {
        width: 50%;
    }

    #Status {
        display: flex;
        background: tomato;
        padding: 10px;
        align-items: center;
        justify-content: space-around;
        margin-bottom: 1rem;
    }

    #Status>div {
        font-family: Georgia, 'Times New Roman', Times, serif;
        font-size: 19px;
    }

    body {
        padding-bottom: 2rem;
    }

    .Input_Timer {
        height: 7vh;
        background: linear-gradient(45deg, rgb(255, 255, 255), rgba(0, 0, 0, 0.616));
        width: 85vw;
        margin: auto;
        position: relative;
    }

    #YourInputText {
        height: max-content;
        width: 100%;
        overflow-y: visible;
        font-family: 'Roboto', sans-serif;
        font-size: 17px;
        color: rgb(0, 0, 0);
        font-weight: bold;
        position: absolute;
        top: 50%;
        left: 1%;
        transform: translateY(-50%);
        padding: 0px 10px 0px 2px;
    }

    #timer {
        height: max-content;
        width: max-content;
        /* width: 100%; */
        font-family: 'Roboto', sans-serif;
        font-size: 18px;
        color: white;
        font-weight: bold;
        position: absolute;
        top: -22%;
        right: 4px;
        transform: translateY(-50%);
    }

    .DP {
        border-radius: 50%;
    }

    #startBtn {
        /* position: fixed;
            bottom: 5.4%;
            right: 0; */
    }

    #Rounds {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(0, 0, 0, 0.568);
        color: white;
        padding: 15px 0px;
        width: 100%;
        font-size: 42px;
        text-align: center;
        font-family: 'WindSong', cursive;
        font-family: 'Bungee Inline', cursive;
        word-spacing: 12px;
        z-index: 2;
        transition: all 0.3s ease;
    }

    #RoundsBg {
        width: 100%;
        height: 100%;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1;
        background: rgba(0, 0, 0, 0.521);
        transition: all 0.3s ease;
    }

    #resultModal {
        height: 50vh;
        width: 35vw;
        background: #d2eaff;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 3;
        border: 2px solid;
        border-radius: 20px;
        padding: 5px 20px;
        display: none;
        font-style: italic;
    }

    .ResPara {
        font-size: 22px;
        text-decoration: 3px darkblue overline;
        color: darkblue;
        font-style: italic;
    }
    </style>
</head>

<body>
    <!-- Navbar Here -->
    <?php require "Components/_Navbar.php"; ?>

    <!-- <div id="Status">
        <div> Time remaining - <span id="Time">1:00</span> </div>
    </div> -->
    <div class="TargerDiv mt-2">
        <!-- <marquee scrollamount="10" id="MarqueeTarget" direction="left">
            <pre id="Target">Space</pre>
        </marquee> -->
        <?php
            if($DifficultySelected === "Beginner"){
                echo '
                <div>
                    <pre id="Target">Click the Button to Start.</pre>
                </div>
                ';
            }
            elseif ($DifficultySelected === "Intermediate"){
                echo '<marquee scrollamount="6" id="MarqueeTarget" direction="left">
                        <pre id="Target">Click the Button to Start.</pre>
                      </marquee>';
            }
            else{
                echo '<marquee scrollamount="10" id="MarqueeTarget" direction="left">
                        <pre id="Target">Click the Button to Start.</pre>
                      </marquee>';
            }

        ?>
    </div>
    <div class="Input_Timer">
        <pre id="YourInputText"><button id="startBtn" class="btn btn-danger">Click to Start</button></pre>

        <div id="timer">
            <span id="Min">00</span>
            :
            <span id="Sec">00</span>
        </div>
    </div>
    <input type="hidden" name="ShowInputText" id="ShowInputText">
    <div class="VirtualKeyboard">
        <div class="UpperLayer Layers">
            <button class="KeyboardBindings">1</button>
            <button class="KeyboardBindings">2</button>
            <button class="KeyboardBindings">3</button>
            <button class="KeyboardBindings">4</button>
            <button class="KeyboardBindings">5</button>
            <button class="KeyboardBindings">6</button>
            <button class="KeyboardBindings">7</button>
            <button class="KeyboardBindings">8</button>
            <button class="KeyboardBindings">9</button>
            <button class="KeyboardBindings">0</button>
            <button disabled class="KeyboardBindings Backspace">Backspace</button>
        </div>
        <div class="UpperLayer Layers">
            <button disabled class="KeyboardBindings Tab">Tab</button>
            <button class="KeyboardBindings AlphabeticalKeys">Q</button>
            <button class="KeyboardBindings AlphabeticalKeys">W</button>
            <button class="KeyboardBindings AlphabeticalKeys">E</button>
            <button class="KeyboardBindings AlphabeticalKeys">R</button>
            <button class="KeyboardBindings AlphabeticalKeys">T</button>
            <button class="KeyboardBindings AlphabeticalKeys">Y</button>
            <button class="KeyboardBindings AlphabeticalKeys">U</button>
            <button class="KeyboardBindings AlphabeticalKeys">I</button>
            <button class="KeyboardBindings AlphabeticalKeys">O</button>
            <button class="KeyboardBindings AlphabeticalKeys">P</button>
        </div>
        <div class="MiddleLayer Layers">
            <button id="CapsLock" class="KeyboardBindings CapsLock">CapsLock</button>
            <button class="KeyboardBindings AlphabeticalKeys">A</button>
            <button class="KeyboardBindings AlphabeticalKeys">S</button>
            <button class="KeyboardBindings AlphabeticalKeys">D</button>
            <button class="KeyboardBindings AlphabeticalKeys">F</button>
            <button class="KeyboardBindings AlphabeticalKeys">G</button>
            <button class="KeyboardBindings AlphabeticalKeys">H</button>
            <button class="KeyboardBindings AlphabeticalKeys">J</button>
            <button class="KeyboardBindings AlphabeticalKeys">K</button>
            <button class="KeyboardBindings AlphabeticalKeys">L</button>
        </div>
        <div class="LowerLayer Layers">
            <button disabled class="KeyboardBindings Shift">Shift</button>
            <button class="KeyboardBindings AlphabeticalKeys">Z</button>
            <button class="KeyboardBindings AlphabeticalKeys">X</button>
            <button class="KeyboardBindings AlphabeticalKeys">C</button>
            <button class="KeyboardBindings AlphabeticalKeys">V</button>
            <button class="KeyboardBindings AlphabeticalKeys">B</button>
            <button class="KeyboardBindings AlphabeticalKeys">N</button>
            <button class="KeyboardBindings AlphabeticalKeys">M</button>
            <button style="font-size: 30px;" class="symbol KeyboardBindings">,</button>
            <button style="font-size: 30px;" class="symbol KeyboardBindings">.</button>
        </div>
        <div class="LastLayer Layers">
            <button disabled class="KeyboardBindings">Ctrl</button>
            <button disabled class="KeyboardBindings">FN</button>
            <button disabled class="KeyboardBindings">Alt</button>
            <button class="KeyboardBindings Space"> </button>
            <button disabled class="KeyboardBindings">Ctrl</button>
            <button disabled class="KeyboardBindings">Alt</button>

        </div>
    </div>
    <div id="RoundsBg"></div>
    <div id="Rounds">
        Round - 1
    </div>
    <div id="resultModal">
        <p class="my-2 ResPara text-center">Result</p>
        <hr>
        <p>Difficulty : <?php echo $DifficultySelected; ?></p>
        <p>Targets cleared : <span id="Cleared"> </span></p>
        <p>Wrong keys pressed : <span id="Wrongs"> </span></p>
        <p>Time taken : <span id="TimeTaken"> </span></p>
        <hr>
        <p>XP earned : <span id="XPGained"> </span></p>
        <form action="updatexp.php" method="POST">
            <input type="hidden" name="Difficulty" value="<?php echo $DifficultySelected; ?>">
            <input type="hidden" id="XPGainedByUser" name="XPGainedByUser">
            <input type="hidden" id="mistakesDone" name="mistakesDone">
            <input type="hidden" id="minutesTaken" name="minutesTaken">
            <input type="hidden" id="secondsTaken" name="secondsTaken">
            <input type="hidden" id="targetsDone" name="targetsDone">
            <button type="submit" class="btn btn-primary">Accept & Continue to Home</button>
        </form>
        <!-- <button class="btn btn-primary">Play Again</button> -->
    </div>
    <?php require "Components/_Footer.php"; ?>
</body>
<script>
// Grabbing the DOM elements
let YourInputText = document.getElementById("YourInputText");
let KeyboardBindings = document.getElementsByClassName("KeyboardBindings");
let AlphabeticalKeys = document.getElementsByClassName("AlphabeticalKeys");
let ShowInputText = document.getElementById("ShowInputText");
let startBtn = document.getElementById("startBtn");
let Min = document.getElementById("Min");
let Sec = document.getElementById("Sec");
let Target = document.getElementById("Target");
let Wrong_Answer = new Audio("Sounds/Wrong_Answer.mp3");
let Correct_Answer = new Audio("Sounds/Correct_Answer.mp3");
let Words;
let WordsDone = [];
let rightCount = 0;
let wrongCount = 0;
let RoundsBg = document.getElementById("RoundsBg");
let Rounds = document.getElementById("Rounds");
let resultModal = document.getElementById("resultModal");
let Cleared = document.getElementById("Cleared");
let Wrongs = document.getElementById("Wrongs");
let TimeTaken = document.getElementById("TimeTaken");
let secondsTaken = document.getElementById("secondsTaken");
let minutesTaken = document.getElementById("minutesTaken");
let XPGained = document.getElementById("XPGained");
let mistakesDone = document.getElementById("mistakesDone");
let targetsDone = document.getElementById("targetsDone");
let XPGainedByUser = document.getElementById("XPGainedByUser");

<?php
// sql for fetching words 
$sql = "SELECT * FROM `levels` WHERE `Level_Name` = '$DifficultySelected'";

    $Result = mysqli_query($Connection, $sql);
    $Row = mysqli_fetch_assoc($Result);
    echo "Words = ";
    echo "\"";
    echo $Row['Level_Content'];
    echo "\"";
    echo ";";
?>

let WordsArr = Words.split(";");
// console.log(WordsArr);
Rounds.style.display = "none";
RoundsBg.style.display = "none";

// function to print keys
function PrintKeys(Key) {
    // console.log(Key);
    let BtnKey;
    if (Key === "CapsLock") {
        Array.from(AlphabeticalKeys).forEach(Key => {
            if (Key.style.textTransform != "lowercase") {
                Key.style.textTransform = "lowercase";

            } else {
                Key.style.textTransform = "uppercase";

            }
            //    console.log(Key.style.textTransform);
        })
    } else if (Key === "Backspace") {
        length = YourInputText.innerText.length;
        YourInputText.innerText = YourInputText.innerText.substr(0, length - 1);
        ShowInputText.value = ShowInputText.value.substr(0, (ShowInputText.value.length - 1));

        if (YourInputText.innerText == 0) {
            Array.from(AlphabeticalKeys).forEach(Key => {
                Key.style.textTransform = "uppercase";
            })
        }
    } else if (Key === "") {
        BtnKey = " ";
        YourInputText.innerText += " ";
        ShowInputText.value += " ";
    } else {
        BtnKey = Key;
        YourInputText.innerText += Key;
        ShowInputText.value += Key;
        if (YourInputText.innerText.length == 1) {
            Array.from(AlphabeticalKeys).forEach(Key => {
                Key.style.textTransform = "lowercase";
                //    console.log(Key.style.textTransform);
            })
        }
    }
    //console.log(ShowInputText.value);
    //Checking whether the input char is right or wrong
    CheckResult(BtnKey);

}

startBtn.addEventListener("click", () => {
    YourInputText.innerText = "";
    Target.innerText = "";
    startTimer();
    CheckResult();
    window.addEventListener("keydown", (e) => {
        // e.preventDefault();
        // console.log(e.key);

        if ((e.keyCode > 47 && e.keyCode < 58) || (e.keyCode > 64 && e.keyCode < 91) || (e.keyCode >
                96 && e.keyCode < 123) || e.key == " " || e.key == "." || e.key == "," || e.key == "0") {
            Array.from(KeyboardBindings).forEach(Key => {
                if (Key.innerHTML.toLowerCase() == e.key.toLowerCase()) {
                    Key.style.background = "black";
                    setTimeout(() => {
                        Key.style.background = "#3d3d3d";
                    }, 500)
                } else {
                    Key.style.background = "#3d3d3d";
                }
            })
            PrintKeys(e.key);
        }
    })
    
    Array.from(KeyboardBindings).forEach(Key => {
        Key.addEventListener("click", (e) => {
            e.preventDefault();
            // console.log(e.target.innerText);
            PrintKeys(e.target.innerText);
            navigator.vibrate(80);
        })

    })
})


function CheckResult(Key) {

    if (Target.innerText.indexOf(ShowInputText.value) == 0) {
        //console.log("yes");
        Target.innerText = Target.innerText.replace(ShowInputText.value, "");
        ShowInputText.value = "";
    } else {
        Wrong_Answer.play();
        wrongCount += 1;
        YourInputText.innerHTML = YourInputText.innerHTML.substr(0, YourInputText.innerHTML.length - 1);
        ShowInputText.value = "";
    }

    if (Target.innerText.length < 1) {
        YourInputText.innerText = "";
        Correct_Answer.play();
        setTimeout(() => {
            let a = 0;
            let b = WordsArr.length - 1;
            let Random_Ind = Math.round(a + (b - a) * Math.random());

            while (WordsDone.includes(WordsArr[Random_Ind])) {
                Random_Ind = Math.round(a + (b - a) * Math.random());
            }
            if (WordsDone.length == 0) {
                Rounds.style.display = "block";
                RoundsBg.style.display = "block";
                setTimeout(() => {
                    Rounds.style.display = "none";
                    RoundsBg.style.display = "none";
                }, 700);
            }
            if (WordsDone.length == 5) {
                Rounds.innerText = "Round - 2";
                Rounds.style.display = "block";
                RoundsBg.style.display = "block";
                setTimeout(() => {
                    Rounds.style.display = "none";
                    RoundsBg.style.display = "none";
                }, 700);
            }
            if (WordsDone.length == 10) {
                Rounds.innerText = "Round - 3";
                Rounds.style.display = "block";
                RoundsBg.style.display = "block";
                setTimeout(() => {
                    Rounds.style.display = "none";
                    RoundsBg.style.display = "none";
                }, 800);
            }
            if (WordsDone.length == 15) {
                // alert("You Won");
                clearInterval(SetTimeInterval);
                Cleared.innerText = rightCount;
                Wrongs.innerText = wrongCount;
                let Seconds = Number(Sec.innerText);
                let Minutes = Number(Min.innerText);
                // if (Seconds == 59) {
                //     Seconds = 0;
                //     Minutes += 1;
                // } else {
                //     Seconds += 1;
                // }
                if (Minutes == 0) {
                    TimeTaken.innerText = `${Seconds} seconds`;
                } else if (Minutes == 1) {
                    TimeTaken.innerText = `${Minutes} minute ${Seconds} seconds`;
                } else {
                    TimeTaken.innerText = `${Minutes} minutes ${Seconds} seconds`;
                }
                //Will change according to difficulty selected
                let totalSecondsConsumed = Minutes * 60 + Seconds;
                <?php
                    if($DifficultySelected == "Beginner"){
                        $TimeNeed = 240;
                        $ErrorCut = 1;
                        $MaxScore = 150;
                    }
                    else if($DifficultySelected == "Intermediate"){
                        $TimeNeed = 420;
                        $ErrorCut = 0.85;
                        $MaxScore = 250;
                    }
                    else if($DifficultySelected == "Expert"){
                        $TimeNeed = 600;
                        $ErrorCut = 0.7;
                        $MaxScore = 375;
                    }
                    echo "
                     let TimeBonus = $TimeNeed - totalSecondsConsumed;
                     let XP = $MaxScore - (wrongCount*($ErrorCut)) + (TimeBonus*(0.1));
                    ";
                  ?>
                XP = Math.round(XP);
                XPGained.innerText = XP;
                XPGainedByUser.value = XP;
                mistakesDone.value = wrongCount;
                secondsTaken.value = Seconds;
                minutesTaken.value = Minutes;
                targetsDone.value = WordsDone.length;
                resultModal.style.display = "block";
                RoundsBg.style.display = "block";
                Target.innerText = "                                   ";
                // WordsArr.length = 0;
            } else {
                WordsDone.push(WordsArr[Random_Ind]);
                rightCount += 1;
                Target.innerText = WordsArr[Random_Ind];
                PrintKeys("Backspace");
            }
        }, 300);

    }
}
let SetTimeInterval;

function startTimer() {
    SetTimeInterval = setInterval(() => {
        let Seconds = Number(Sec.innerText);
        let Minutes = Number(Min.innerText);
        if (Seconds == 59) {
            Seconds = 0;
            Minutes += 1;
        } else {
            Seconds += 1;
        }
        if (Seconds.toString().length == 1) {
            Seconds = "0" + Seconds;
        }
        if (Minutes.toString().length == 1) {
            Minutes = "0" + Minutes;
        }
        Sec.innerText = Seconds;
        Min.innerText = Minutes;
    }, 1000);
}
// console.log(<?php echo 5;  ?>);
</script>

</html>
