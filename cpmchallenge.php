<?php require "Components/_DbConnection.php"; 
 session_start();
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
    <link href="https://fonts.googleapis.com/css2?family=Nanum+Myeongjo&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <?php require "Components/_Bootstrap.php"; ?>
    <link rel="icon" href="Img/favicon.jpg" />

    <link href="https://fonts.googleapis.com/css2?family=Bungee+Inline&family=WindSong:wght@500&display=swap"
        rel="stylesheet">
    <title>Start Your Game - CPM speedtest</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    @media (max-width: 700px) {
        .VirtualKeyboard {
            display: none !important;
        }

        .TargerDiv {
            height: 38vh !important;
            overflow-y: auto;
        }

        .input_Text {
            height: 38vh !important;
            overflow-y: auto;
            /* font-size: 13px !important; */
        }

        #resultModal {
            height: max-content !important;
            width: 95vw !important;
            padding-bottom: 20px !important;
        }

        #targetAndInput {
            grid-template-columns: 1fr !important;
            grid-template-rows: 1fr 1fr !important;
            height: 80vh;
            row-gap: 10px;
        }

        #InputText {
            height: 37vh !important;
            padding: 3px !important;
            font-size: 18px !important;
        }

        #Target {
            padding: 10px 10px !important;
            font-size: 18px !important;
            border-radius: 10px;
        }

        .meterDiv {
        display: none !important;
        }

    }

    /* Media Query for display having width less than 700px ends here */

    .VirtualKeyboard {
        width: 30vw;
        height: 28vh;
        border: 1px solid;
        margin: 16px auto;
        padding: 4px;
        border-radius: 8px;
        background: rgb(39, 39, 39);
        display: grid;
        grid-template-rows: repeat(5, 1fr);
        box-shadow: 6px 6px 10px black;
        position: fixed;
        bottom: 26px;
        right: 0;
    }

    .KeyboardBindings {
        height: 4.5vmin;
        width: 8%;
        background: #3d3d3d;
        color: white;
        user-select: none;
        border-radius: 5px;
        box-shadow: 3px 3px black;
        transition: all 0.1s;
        font-size: 10px;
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

    .input_Text {
        height: 53vh;
        background: rgba(0, 0, 0, 0.668);
        overflow-y: auto;
        font-size: 20px;
        color: rgb(255, 255, 255);
        border-radius: 8px;
        padding: 10px;
        position: relative;
    }

    #InputText {
        /* font-family: Georgia, 'Times New Roman', Times, serif; */
        font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        width: 97%;
    }

    #targetAndInput {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        column-gap: 5px;
    }

       .TargerDiv {
        /* width: 85vw; */
        /* min-height: 15vh;
           max-height: 30vh; */
        /* border: 1px solid; */
        /* margin: auto; */
        /* border-radius: 25px; */
        /* padding: 5rem; */
        /* background: rgba(0, 0, 0, 0.726); */
        /* text-align: center; */
        /* margin-top: 1rem; */
        /* resize: both; */
        height: 53vh;
        overflow-y: auto;
        background: rgba(0, 0, 0, 0.668);
        border-radius: 8px;
        color: white;
        font-size: 20px;
        padding: 10px;
        font-family: Segoe UI;
        position: relative;
    }


     #Target {
        text-align: center;
        height: max-content;
        width: 98%;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 25px 15px;
        font-size: 21px;
        font-family: 'Nanum Myeongjo', serif;
        border: 1px solid;
        border-radius: 10px;
        /* font-style: italic; */
        background: #ffffff;
        color: black;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        /* outline: 4px solid red; */
        user-select: none;

    }

    #nextBtn{
        position: absolute;
        bottom: 1%;
        right: 0.5%;
        padding: 7px 10px;
    }

    #timer {
        height: max-content;
        width: max-content;
        /* width: 100%; */
        font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        font-size: 18px;
        color: white;
        position: fixed;
        bottom: 38px;
        left: 0%;
        padding: 5px 18px;
        background: rgba(0, 0, 0, 0.733);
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
        display: none;
    }

    #RoundsBg {
        width: 100%;
        height: 100%;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1;
        background: rgba(0, 0, 0, 0.621);
        transition: all 0.3s ease;
        display: none;
    }

    #resultModal {
        height: 92vh;
        width: 70vw;
        background: rgb(223, 223, 223);
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 3;
        border: 2px solid;
        border-radius: 5px;
        padding: 5px 20px;
        display: none;
        font-style: italic;
    }

    .ResPara {
        font-size: 22px;
        text-decoration: 3px rgb(0, 0, 0) overline;
        color: rgb(0, 0, 0);
        font-style: italic;
    }

    #startBtn {
        position: fixed;
        bottom: 73.5px;
        left: 0px;
        font-size: 18px;
    }
    pre {
        display: inline-block;
    }
    .paraComparisonsListItems{
        /* max-height: 10vh; */
        /* overflow-y: auto; */
        display: grid;
        grid-template-columns: 1fr 1fr;
        height: max-content;
        column-gap: 5px;
    }
    #paraComparisonsList{
        max-height: 30vh;
        overflow-y: auto;
    }
    .paraCompHead {
        display: flex;
        justify-content: space-around;
    }
    .meterDiv {
        position: fixed;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
    }
    #meter {
         width: 225px;
         position: relative;
    }
    #hand {
        height: 67px;
        background: red;
        width: 5px;
        position: absolute;
        z-index: 2;
        bottom: 19%;
        left: 50%;
        transform: translateX(-50%) rotate(0deg);
        transform-origin: top;
        border-radius: 2px;
        transition: all 1s linear;
    }
    </style>
</head>

<body>
    <!-- Navbar Here -->
    <?php require "Components/_Navbar.php"; ?>

    <div class="meterDiv">
            <img style="border-radius: 50%;" id="meter" src="Img/speedometer.jpg" alt="">
            <div id="hand"></div>
    </div>

    <div id="targetAndInput" class="mt-2 p-2">
        <div class="TargerDiv">
                <p class="text-center"><em>Target</em></p>
                <div id="Target">
                    Click to button below to start !
                </div>
                <button id="nextBtn" class="btn btn-light" onclick="inputParas.push(InputText.value); nextTarget()">Next >>></button>
        </div>

        <div class="input_Text">
                <textarea disabled class="form-control p-3" placeholder="Write here" id="InputText"
                style="height: 40vh; font-size: 20px; text-align: center;"></textarea>
        </div>

            <div id="timer"> Time left -
                <span id="Min">01</span>:<span id="Sec">00</span>
            </div>
    </div>
    <button id="startBtn" class="btn btn-primary px-4 py-2">Click to Start</button>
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
            <button style="font-size: 12px;" class="symbol KeyboardBindings">,</button>
            <button style="font-size: 13px;" class="symbol KeyboardBindings">.</button>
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
    <div id="resultModal">
        <p class="my-2 ResPara text-center">Time's up</p>
        <hr>
        <div class="paraCompHead">
            <div style="font-size: 18px;">Target</div>
            <div style="font-size: 18px;">Input</div>
        </div>
        <div id="paraComparisonsList">
            <!-- <div class="paraComparisonsListItems">
                <p class="list-group-item list-group-item-dark my-3">Place your both Hands on
                    your keyboard as shown while Typing.</p>
                <p class="list-group-item list-group-item-danger my-3">Place your both Hands on
                    your keyboard as shown while Typasing.</p>
            </div> -->
        </div>
       <hr>
        <p style="font-size: 17px;">Challenge : cpm speedtest</p>
        <p style="font-size: 17px;">Speed : <span id="Speed"> </span> characters per minute</p>
        <p style="font-size: 17px;">Faced targets : <span id="facedTargets"> </span></p>
        <p style="font-size: 17px;">Correct targets : <span id="correctTargets"> </span></p>
        <p style="font-size: 17px;"><span id="Tip"> </span></p>
        <hr>
        <p style="font-size: 17px;">XP earned : <span id="XPGained"> </span></p>
        <form action="updatexp.php" method="POST">
            <input type="hidden" name="Difficulty" value="cpm">
            <input type="hidden" id="XPGainedByUser" name="XPGainedByUser">
            <button type="submit" class="btn btn-primary">Accept & Continue to Home</button>
        </form>
        <!-- <button class="btn btn-primary">Play Again</button> -->
    </div>
    <?php require "Components/_Footer.php"; ?>
</body>

<script>
// Grabbing the DOM elements
let KeyboardBindings = document.getElementsByClassName("KeyboardBindings");
let AlphabeticalKeys = document.getElementsByClassName("AlphabeticalKeys");
let startBtn = document.getElementById("startBtn");
let Min = document.getElementById("Min");
let Sec = document.getElementById("Sec");
let paras;
let RoundsBg = document.getElementById("RoundsBg");
let resultModal = document.getElementById("resultModal");
let Cleared = document.getElementById("Speed");
let correctTargets = document.getElementById("correctTargets");
let facedTargets = document.getElementById("facedTargets");
let secondsTaken = document.getElementById("secondsTaken");
let minutesTaken = document.getElementById("minutesTaken");
let XPGained = document.getElementById("XPGained");
let mistakesDone = document.getElementById("mistakesDone");
let targetsDone = document.getElementById("targetsDone");
let XPGainedByUser = document.getElementById("XPGainedByUser");
let Target = document.getElementById("Target");
let InputText = document.getElementById("InputText");
let nextBtn = document.getElementById("nextBtn");
let hand = document.getElementById("hand");
let paraComparisonsList = document.getElementById("paraComparisonsList");
let parasDone = [];
let inputParas = [];

nextBtn.style.display = "none";

<?php
    // sql for fetching paras 
    $sql = "SELECT * FROM `levels` WHERE `Level_Name` = 'cpm'";

    $Result = mysqli_query($Connection, $sql);
    $Row = mysqli_fetch_assoc($Result);
    echo "paras = ";
    echo "`";
    echo $Row['Level_Content'];
    echo "`";
    echo ";";
?>

let parasArr = paras.split(";");
// console.log(parasArr);

RoundsBg.style.display = "none";

let a = 0;
let b = parasArr.length - 1;
let Random_Ind = Math.round(a + (b - a) * Math.random());

// Highlighting the key pressed
startBtn.addEventListener("click", () => {
    startBtn.style.display = "none";
    nextBtn.style.display = "block";
    nextTarget();
    startTimer();
    InputText.disabled = false;
    InputText.focus();
    window.addEventListener("keydown", (e) => {
        // e.preventDefault();
        // console.log(e.key);

        if ((e.keyCode > 47 && e.keyCode < 58) || (e.keyCode > 64 && e.keyCode < 91) || (e.keyCode >
                96 && e.keyCode < 123) || e.key == " " || e.key == "." || e.key == "," || e.key ==
            "0" || e.key == "Backspace" || e.key == "Shift" || e.key == "CapsLock") {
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
        }
        if(e.key == "Backspace"){
            if(tempCharCount > 1){
                tempCharCount -= 2;
            }
        }
        if (e.key == "Enter") {
            tempCharCount -= 1;
            inputParas.push(InputText.value);
            nextTarget();
        }
    })
})

    // Target.innerHTML = Target.innerHTML.replace(" ","<pre> </pre>");

let startingInputIndex = 0;

function nextTarget(){
    if(parasDone.length < parasArr.length){
        while (parasDone.includes(parasArr[Random_Ind])) {
            Random_Ind = Math.round(a + (b - a) * Math.random());
        }
        Target.innerHTML = parasArr[Random_Ind];
        parasDone.push(parasArr[Random_Ind]);
        InputText.value = "";
        InputText.focus();
    }
    else {
        // alert("Won\n");
        gameOver();
    }
}

let SetTimeInterval;

function startTimer() {
    let minutesNow = Number(Min.innerHTML);
    let secondsNow = Number(Sec.innerHTML);
    SetTimeInterval = setInterval(() => {
        if(secondsNow == 0 && minutesNow == 0){
            gameOver();
            return;
        }

        if(secondsNow == 0){
            secondsNow = 59;
            minutesNow = 0;
        }
        else {
            secondsNow -= 1;
        }
        // console.log(minutesNow, secondsNow);
        if(secondsNow.toString().length < 2){
            secondsNow = "0" + secondsNow;
        }
        if(minutesNow.toString().length < 2){
            minutesNow = "0" + minutesNow;
        }
        Min.innerHTML = minutesNow;
        Sec.innerHTML = secondsNow;

        let timeTaken = 60 - Number(Sec.innerHTML);

        let angleToRotate = Math.ceil((60 / timeTaken) * tempCharCount) * 1.125;
        // console.log(angleToRotate);
        if (angleToRotate > 320) {
            angleToRotate = 320;
        }
        if (angleToRotate < 0) {
            angleToRotate = 0;
        }
        hand.style.transform = `translateX(-50%) rotate(${angleToRotate}deg)`;
  
    }, 1000);
        
}

let charWritten = 0;
let correctTargetsCount = 0;
function gameOver(){
    clearInterval(SetTimeInterval);
    InputText.focus = false;
    InputText.disabled = true;
    // alert("You won");
    if(!inputParas.includes(InputText.value)){
        inputParas.push(InputText.value);
    }
    RoundsBg.style.display = "block";
    resultModal.style.display = "block";
    for (let i = 0; i < parasDone.length; i++) {  
        parasDone[i] = parasDone[i].trim();  
        inputParas[i] = inputParas[i].trim();  
        charWritten += inputParas[i].length;

        if(parasDone[i] == inputParas[i]){
            paraComparisonsList.innerHTML += `
            <div class="paraComparisonsListItems">
                <p class="list-group-item list-group-item-dark my-3"> ${parasDone[i]} </p>
                <p class="list-group-item list-group-item-success my-3"> ${inputParas[i]}</p>
            </div>
        `;
        correctTargetsCount++;
        }
        else {
            paraComparisonsList.innerHTML += `
            <div class="paraComparisonsListItems">
                <p class="list-group-item list-group-item-dark my-3"> ${parasDone[i]} </p>
                <p class="list-group-item list-group-item-danger my-3"> ${inputParas[i]}</p>
            </div>
        `;
        }
        let timeTaken = 60 - Number(Sec.innerHTML);
        Speed.innerHTML = Math.ceil((60/timeTaken)*charWritten);
        facedTargets.innerHTML = parasDone.length;
        correctTargets.innerHTML = correctTargetsCount;
        let xpEarned = Number(Speed.innerHTML) - ((parasDone.length - correctTargetsCount) * 10);
        if(xpEarned > 0){
            XPGained.innerHTML = xpEarned;
        }
        else {
            XPGained.innerHTML = 0;
        }
        XPGainedByUser.value = XPGained.innerText;
        if(Number(Speed.innerHTML) < 100){
            Tip.innerHTML = "You do not have enough training. Push yourself more !"
        }
        else if(Number(Speed.innerHTML) < 200){
            Tip.innerHTML = "You are doing almost good, just keep trying !"
        }
        else if(Number(Speed.innerHTML) < 300){
            Tip.innerHTML = "Fantastic !";
        }
        else {
            Tip.innerHTML = "Unbelievable !";
        }
    }
}

let tempCharCount = 0;
InputText.addEventListener("input",()=>{
    tempCharCount++;
})

// console.log(<?php echo 5;  ?>);
</script>

</html>
