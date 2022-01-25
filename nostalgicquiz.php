<?php require "Components/_DbConnection.php"; 
 session_start();
 $UserName = $_SESSION["UserName"];

    $sql = "SELECT * FROM `usersbase` WHERE `UserName` = '$UserName'";
    $Result = mysqli_query($Connection,$sql);
    // echo var_dump($Result);
    $UserRow = mysqli_fetch_assoc($Result);
    $XP = $UserRow["XP"];
    $pass = $UserRow["pass"];
    if($XP < 1500){
        $playsLeft = $pass;
        if($pass > 0){
            $pass -= 1;
        }
        $playsLeft--;
        $sql = "UPDATE `usersbase` SET `pass` = '$pass' WHERE `usersbase`.`UserName` = '$UserName'";
        $Result = mysqli_query($Connection,$sql);
        if($playsLeft == -1){
            header("Location: index.php");
        }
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Gentium+Basic&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.0/css/all.css">
    <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    <link rel="stylesheet" href="style.css">
    <?php require "Components/_Bootstrap.php"; ?>
    <link rel="icon" href="Img/favicon.ico" />
    <title>TypingBooster - Nostalgic Quiz</title>
    <style>
        @media (max-width: 800px){
            .structure {
                   height: 75.5vh !important;
                    width: 68% !important;
                    margin-top: 5px !important;
                    padding: 18px 11px !important;

            }
        }
        .structure{
            height: 84vh;
            width: 20vw;
            border: 2px solid;
            margin-top: 5px;
            background: rgb(0 0 0 / 91%);
            padding: 20px;
            border-radius: 15px;
            position: relative;
        }
        .brand {
            position: absolute;
            top: 2.5%;
            left: 50%;
            transform: translateX(-50%);
            /* background: rgba(255, 255, 255, 0.486); */
            background: rgba(255, 255, 255, 0.507);
            width: 70px;
            height: 3px;
            border-radius: 2px;
        }
        #screen{
            width: 100%;
            height: 48%;
            /* border: 1px solid white; */
            border-radius: 5px;
            overflow-y: auto;
            position: relative;
            background: url("https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png");
            background-position: center;
            background-size: cover;
            margin-top: 12px;
        }

          /* #screen:after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png");
            background-position: center;
            background-size: cover;
            z-index: -1;
        } */

        #keypad {
            width: 100%;
            height: 51%;
            /* border: 1px solid white; */
            margin-top: 4px;
            border-radius: 5px;
            background: rgb(33 37 41);
            padding: 3px;
            border-radius: 10px;
        }
        .recieverBar {
            background: #008070;
            padding: 3px 5px;
            display: flex;
            height: 35px;
            align-items: center;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 5;
        }
        .messagebar {
            padding: 3px 5px;
            display: flex;
            height: max-content;
            align-items: center;
            justify-content: space-around;
            position: absolute;
            bottom: 2px;
            left: 0;
            width: 97%;
            /* border: 2px solid black; */
            cursor: default;
            user-select: none;
        }
        #message {
            width: 82%;
            background: white;
            height: max-content;
            border-radius: 25px;
            box-shadow: 0.4px 0.4px 3px 1px black;
            /* border: 1px solid; */
            display: flex;
            align-items: center;
            padding: 5px;
            overflow-y: auto;
        }
        .more {
            height: 85%;
            width: 20px;
            /* border: 2px solid white; */
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1px;
            justify-content: center;
        }
        .moreDots {
            height: 3px;
            width: 3.4px;
            background: white;
            border-radius: 50%;
            margin: 1.5px;
        }
        #content {
            height: 100%;
            width: 100%;
            overflow-y: auto;
            padding: 10px;
            padding-bottom: 50px;

        }
        #input {
            max-height: 100px;
            min-height: 16px;
            overflow-wrap: anywhere;
            overflow-y: auto;

        }
        .messageByMe {
            height: max-content;
            width: 100%;
            display: flex;
            justify-content: flex-end;
            margin-top: 5px;
        }

        .messageByYou {
            height: max-content;
            width: 100%;
            display: flex;
            justify-content: flex-start;
            margin-top: 5px;
        }

        .myMessage {
            padding: 7px 10px;
            background: #e1ffc7;
            max-width: 60%;
            min-width: 108px;
            height: max-content;
            font-size: 13px;
            border-radius: 12px 0px 12px 12px;
            color: black;
            font-weight: 460;
            position: relative;
            overflow-wrap: anywhere;

        }

        .yourMessage {
            padding: 7px 10px;
            background: #ffffff;
            max-width: 60%;
            min-width: 108px;
            height: max-content;
            font-size: 13px;
            border-radius: 0px 12px 12px 12px;
            color: black;
            font-weight: 460;
            position: relative;
            overflow-wrap: anywhere;

        }
        .timeAndStatus{
            font-size: 8px;
            position: absolute;
            color: grey;
            bottom: -2px;
            right: 3px;
            padding: 2px;
        }
        #subMenu {
            width: 100%;
            height: 20%;
            border: 3px solid black;
            padding: 2px;
            display: grid;
            grid-template-columns: 0.9fr 1fr 0.9fr;
            border-radius: 10px;
            column-gap: 5px;

        }
        #subMenu button {
            transition: all 0.1s;
            border: 2px solid;
        }
        #arrowSelect{
            border: 1px solid rgba(255, 255, 255, 0.651);
            border-radius: 13px;
            background: rgb(255 255 255 / 9%);
        }
        #subMenu button:active {
            transform: scale(0.93);
        }
        .buttonsGrid button:active {
            transform: scale(0.95);
        }
        .buttonsGrid button:hover {
            opacity: 0.7;
        }
        .buttonsGrid{
            margin-top: 1%;
            height: 79%;
            width: 100%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-template-rows: repeat(4, 1fr);
            column-gap: 2.5px;
            row-gap: 2.5px;
            padding: 2px;
            user-select: none;
        }
        .buttonsGrid button {
            border-radius: 6px;
            font-size: 18.5px;
            background: #000;
            color: white;
            position: relative;
            transition: all 0.1s;
            z-index: 2;

        }
        .face {
            position: absolute;
            top: 0;
            left: 10%;
            z-index: -71;
        }
        .values {
            position: absolute;
            bottom: 0;
            right: 10%;
            font-size: 15px;
            z-index: -71;
        }
        #Footer {
            z-index: 2;
        }
    </style>
</head>

<body>
    <!-- Navbar Here -->
    <?php require "Components/_Navbar.php"; ?>

    <div class="structure container">
        <div class="brand"></div>
        <div id="screen">
            <div class="recieverBar">
                <i style="color: white; font-size;" class='fas fa-arrow-left'></i>
                <img style="border-radius: 50%;" class="mx-2" src="Img/dp.jpg" height="24px" alt="dp">
                <div style="color: white; height: 100%; display: flex; flex-direction: column; justify-content: center; width: 77%;">
                    <span style="font-size: 12px; font-weight: 620;">Abhijeet Nema</span>
                    <span id="topStatus" style="font-size: 8px;">online</span>
                </div>
                <div class="more">
                    <div class="moreDots"></div>
                    <div class="moreDots"></div>
                    <div class="moreDots"></div>
                </div>
            </div>
            <div id="content">

                <div style='margin: auto; margin-top: 32px; font-size: 9px; padding: 5px 10px; border-radius: 10px; height: max-content; width: 95%; background: #fef2ba; text-align: center;'
                    class="encrypt">
                    <i style="font-size: 9px;" class="fa fa-lock"></i> Messages and calls are end-to-end encrypted. No one outside of this chat, not even
                    us, can read or listen to them.
                    Tap to learn more.
                </div>
               <div style="padding: 2px 10px; margin: 5px auto; border-radius: 5px; background: rgba(255, 255, 255, 0.74); font-size: 10px; width: max-content;" class="date">Today</div>
               
               <!-- <div class="messageByMe">
                   <div class="myMessage">Hello
                    <span class="timeAndStatus">14:31 <img height="8px" src="https://www.pinclipart.com/picdir/middle/170-1701281_tick-mark-png-icon-for-kids-whatsapp-blue.png" alt=""></span>
                    </div>
               </div>

               <div class="messageByYou">
                   <div class="yourMessage">Hey
                    <span class="timeAndStatus">14:31</span>
                    </div>
               </div> -->
               

            </div>
            
            <div class="messagebar">
                <div id="message">
                    <i style="font-size: 18px; align-self: flex-end; color: rgba(0, 0, 0, 0.601);" class="mx-1 far fa-grin-alt"></i>
                    <div class="mx-1" style="font-size: 13.5px; width: 76.6%; display: flex; align-items: center; flex-wrap: wrap;" id="input">Message</div>
                    <i style="font-size: 18px; align-self: flex-end; color: rgba(0, 0, 0, 0.601);" class="fa fa-camera"></i>
                </div>
                <div style="height: 33px; width: 33px; border-radius: 50%; justify-self: flex-end; background: #008070; display: flex; justify-content: center; align-items: center;" class="mic"><i style="color: white; font-size: 14px;" class="fa fa-microphone"></i></div>
            </div>
        </div>
        <div id="keypad">
            <div id="subMenu">
                <button id="sendBtn" style="border-radius: 10px; display: flex; justify-content: center; background: rgba(0, 0, 0, 0.315); align-items: center;" id="go">
                    <div style="width: 45px; border-radius: 3px; height: 6px; box-shadow: 1px 1px 2px black; background: rgb(19 160 56);"> </div>
                </button>
                <div id="arrowSelect">
                    
                </div>
                <button id="clearBtn" style="border-radius: 10px; display: flex; justify-content: center; background: rgba(0, 0, 0, 0.315); align-items: center;"
                    id="go">
                   <div style="width: 45px; border-radius: 3px; height: 6px; box-shadow: 1px 1px 2px black; background: rgb(236 0 0);"></div>
                </button>
            </div>
            <div class="buttonsGrid">
                <button class="keypadButtons"><span class="face">1</span><span class="values">.,@1</span></button>
                <button class="keypadButtons"><span class="face">2</span><span class="values">abc2</span></button>
                <button class="keypadButtons"><span class="face">3</span><span class="values">def3</span></button>
                <button class="keypadButtons"><span class="face">4</span><span class="values">ghi4</span></button>
                <button class="keypadButtons"><span class="face">5</span><span class="values">jkl5</span></button>
                <button class="keypadButtons"><span class="face">6</span><span class="values">mno6</span></button>
                <button class="keypadButtons"><span class="face">7</span><span class="values">pqrs7</span></button>
                <button class="keypadButtons"><span class="face">8</span><span class="values">tuv8</span></button>
                <button class="keypadButtons"><span class="face">9</span><span class="values">wxyz9</span></button>
                <button class="keypadButtons"><span class="face">*</span><span class="values">/*</span></button>
                <button class="keypadButtons"><span class="face">0</span><span class="values"> 0</span><small style="position: absolute; bottom: 4px; right: 22%; font-size: 12px ">(space)</small></button>
                <button class="keypadButtons"><span class="face">#</span><span class="values">_#</span></button>
               
            </div>
        </div>
    </div>
  
    <!-- <div id="RoundsBg"></div>
    <div id="resultModal">
        <p class="my-2 ResPara text-center">Congrats, You finished it !</p>
        <hr>
        <p style="font-size: 17px;">Mini Game : Opening the tiles</p>
        <p style="font-size: 17px;">Tiles opened : <span id="tilesOpenedCount"> </span></p>
        <hr>
        <p style="font-size: 17px;">XP earned : <span id="XPGained"> </span></p>
        <form action="updatexp.php" method="POST">
            <input type="hidden" name="Difficulty" value="minigame">
            <input type="hidden" id="XPGainedByUser" name="XPGainedByUser">
            <button type="submit" style="width : 100%;" class="btn btn-primary d-block">Accept & Continue to index</button>
        </form>
    </div> -->

    <!-- Footer Here  -->
    <?php require "Components/_Footer.php"; ?>
</body>

<script>
    // Grabbing the DOM elements
    let keypadButtons = document.getElementsByClassName("keypadButtons");
    let input = document.getElementById("input");
    let clearBtn = document.getElementById("clearBtn");
    let sendBtn = document.getElementById("sendBtn");
    let content = document.getElementById("content");
    let screen = document.getElementById("screen");
    let topStatus = document.getElementById("topStatus");
    let preveiousClickButton = '';
    let presentClickButton = '';
    let t1, t2;
    let index = 0;
    let QuestionsStr;
    let UserName = <?php echo "\""; echo $UserName; echo "\""; echo ";"; ?>
    let questionDone = [];
    let rightCounts = 0;
    let questionTargeted = 5;

<?php

    // sql for fetching words 
    $sql = "SELECT * FROM `levels` WHERE `Level_Name` = 'nostalgicquiz'";

    $Result = mysqli_query($Connection, $sql);
    $Row = mysqli_fetch_assoc($Result);
    echo "QuestionsStr = ";
    echo "\"";
    echo $Row['Level_Content'];
    echo "\"";
    echo ";";
?>

let QuestionsArr = QuestionsStr.split(";");

let randInd = Math.floor((QuestionsArr.length-1)*Math.random());

while(questionDone.includes(QuestionsArr[randInd])){
    randInd = Math.floor((QuestionsArr.length-1) * Math.random());
}

let combinedQuestion = QuestionsArr[randInd].split(":");
questionDone.push(QuestionsArr[randInd]);

let question = "Q. " + combinedQuestion[0].toLowerCase();
let optionA = combinedQuestion[1].toLowerCase();;
let optionB = combinedQuestion[2].toLowerCase();
let optionC = combinedQuestion[3].toLowerCase();
let optionD = combinedQuestion[4].toLowerCase();
let optionCorrect = combinedQuestion[5].toLowerCase();

    setTimeout(() => {
        topStatus.innerHTML = "Abhijeet is typing...";
    }, 600);
    setTimeout(() => {
        let time = new Date();
        let hours = time.getHours();
        let minutes = time.getMinutes();
        if(minutes.toString().length == 1){
            minutes = "0" + minutes;
        }
        if(hours.toString().length == 1){
            hours = "0" + hours;
        }
        content.innerHTML += `
            <div class="messageByYou">
                   <div class="yourMessage">Hey ${UserName} 👋
                    <span class="timeAndStatus">${hours}:${minutes}</span>
                    </div>
            </div>
            <div class="messageByYou">
                   <div class="yourMessage">Have you ever thought, how would we have typed if we were using WhatsApp in our old keypad devices ?
                    <span class="timeAndStatus">${hours}:${minutes}</span>
                    </div>
            </div>
            <div class="messageByYou">
                   <div class="yourMessage">Now let's feel it also while playing a Quiz...
                    <span class="timeAndStatus">${hours}:${minutes}</span>
                    </div>
            </div>
            <div class="messageByYou">
                   <div class="yourMessage">I'll ask you a question with four options. Try to answer with that Nostalgic feeling. Write answers only, do not include options name.
                    <span class="timeAndStatus">${hours}:${minutes}</span>
                    </div>
            </div>
            <div class="messageByYou">
                   <div class="yourMessage">Let's see if you are still having that patience or smartphones made you impatient 😏
                    <span class="timeAndStatus">${hours}:${minutes}</span>
                    </div>
            </div>
            <div class="messageByYou">
                   <div class="yourMessage">Here comes your first question...
                    <span class="timeAndStatus">${hours}:${minutes}</span>
                    </div>
            </div>
            <div class="messageByYou">
                   <div class="yourMessage">${question}
                    <span class="timeAndStatus">${hours}:${minutes}</span>
                    </div>
            </div>
            <div class="messageByYou">
                   <div class="yourMessage">A. ${optionA}
                    <span class="timeAndStatus">${hours}:${minutes}</span>
                    </div>
            </div>
            <div class="messageByYou">
                   <div class="yourMessage">B. ${optionB}
                    <span class="timeAndStatus">${hours}:${minutes}</span>
                    </div>
            </div>
            <div class="messageByYou">
                   <div class="yourMessage">C. ${optionC}
                    <span class="timeAndStatus">${hours}:${minutes}</span>
                    </div>
            </div>
            <div class="messageByYou">
                   <div class="yourMessage">D. ${optionD}
                    <span class="timeAndStatus">${hours}:${minutes}</span>
                    </div>
            </div>
        `;
        topStatus.innerHTML = "online";

    }, 1500);

    Array.from(keypadButtons).forEach(button=>{
        button.addEventListener("click",(e)=>{
            if(!e.target.classList.contains("keypadButtons")){
                parentButton = e.target.parentNode;
            }
            else {
                parentButton = e.target;
            }

            // let valueStr = e.target.getElementsByClassName("values")[0].innerText;
            // console.log(parentButton);
            // console.log(e.target);
            let valueStr = parentButton.getElementsByClassName("values")[0].innerHTML;
            // console.log(valueStr);
            
            presentClickButton = valueStr[0];
            // console.log(presentClickButton);
            // console.log(preveiousClickButton);
            if(presentClickButton == preveiousClickButton){
                t2 = Date.now();
                // console.log((t2 - t1) / 999.9);
                if((t2-t1)/999.9 < 1){
                    index += 1;
                }
                else {
                    index = 0;
                }
                t1 = Date.now();
                // index = index%valueStr.length;
                if(index == valueStr.length){
                    index = valueStr.length-1;
                }
                // console.log(index);
            }
            else {
                index = 0;
                t1 = Date.now();
            }
            preveiousClickButton = presentClickButton;
            let charToInput = valueStr[index];
            
            // console.log(charToInput);
            if(input.innerHTML == "Message"){
                input.innerHTML = "";
            }
            if(index > 0){
                input.innerHTML = input.innerHTML.substr(0, input.innerHTML.length-1) + charToInput;
            }
            else {
                input.innerHTML += charToInput;
            }
        })
    })

    clearBtn.addEventListener("click",()=>{
        index = 0;
        preveiousClickButton = undefined;
        if(input.innerHTML != "Message"){
            input.innerHTML = input.innerHTML.substr(0, input.innerHTML.length - 1);
        }
        if(input.innerHTML.length == 0){
            input.innerHTML = "Message";
        }
    })

    sendBtn.addEventListener("click",()=>{
        index = 0;
        preveiousClickButton = undefined;
        let time = new Date();
        let hours = time.getHours();
        let minutes = time.getMinutes();
        if (minutes.toString().length == 1) {
            minutes = "0" + minutes;
        }
        if (hours.toString().length == 1) {
            hours = "0" + hours;
        }
        if(input.innerHTML == "Message"){
            return;
        }
        let givenAnswer = input.innerHTML;
        content.innerHTML += `
               <div class="messageByMe">
                   <div class="myMessage">${input.innerHTML}
                    <span class="timeAndStatus">${hours}:${minutes} <img height="8px" src="https://www.pinclipart.com/picdir/middle/170-1701281_tick-mark-png-icon-for-kids-whatsapp-blue.png" alt=""></span>
                    </div>
               </div>
        `;
        input.innerHTML = "Message";
        if(givenAnswer == optionA || givenAnswer == optionB || givenAnswer == optionC || givenAnswer == optionD ){
            if(givenAnswer == optionCorrect){
                rightCounts++;
                 setTimeout(() => {
                    topStatus.innerHTML = "Abhijeet is typing...";
                 }, 600);

                 setTimeout(() => {
                    let time = new Date();
                    let hours = time.getHours();
                    let minutes = time.getMinutes();
                    if (minutes.toString().length == 1) {
                        minutes = "0" + minutes;
                    }
                    if (hours.toString().length == 1) {
                        hours = "0" + hours;
                    }
                    content.innerHTML += `
                        <div class="messageByYou">
                            <div class="yourMessage">Bravo ! You got it right.
                                <span class="timeAndStatus">${hours}:${minutes}</span>
                                </div>
                        </div>
                    `;
                    topStatus.innerHTML = "online";

                    if(questionDone.length == questionTargeted){
                        setTimeout(() => {
                            topStatus.innerHTML = "Abhijeet is typing...";
                            }, 600);

                        setTimeout(() => {
                         time = new Date();
                         hours = time.getHours();
                         minutes = time.getMinutes();
                         if (minutes.toString().length == 1) {
                             minutes = "0" + minutes;
                         }
                         if (hours.toString().length == 1) {
                             hours = "0" + hours;
                         }
                         content.innerHTML += `
                        <div class="messageByYou">
                            <div class="yourMessage">Let's finish it here for now. You played well and got ${rightCounts} correct answers
                            <span class="timeAndStatus">${hours}:${minutes}</span>
                            </div>
                        </div>
                        <div class="messageByYou">
                            <div class="yourMessage">See you next time 😉 till then..Bye 👋
                            <span class="timeAndStatus">${hours}:${minutes}</span>
                            </div>
                        </div>
                         <div class="messageByYou">
                            <div class="yourMessage">Getting you to home in 10 seconds...
                            <span class="timeAndStatus">${hours}:${minutes}</span>
                            </div>
                        </div>
                    `;
                         topStatus.innerHTML = "online";
                          setTimeout(() => {
                                location.href = "index.php";
                            },10000);
                     }, 1500);
                    }

                    else {
                         randInd = Math.floor((QuestionsArr.length - 1) * Math.random());

                        while (questionDone.includes(QuestionsArr[randInd])) {
                            randInd = Math.floor((QuestionsArr.length - 1) * Math.random());
                        }

                        combinedQuestion = QuestionsArr[randInd].split(":");
                        questionDone.push(QuestionsArr[randInd]);

                        question = "Q. " + combinedQuestion[0].toLowerCase();
                        optionA = combinedQuestion[1].toLowerCase();;
                        optionB = combinedQuestion[2].toLowerCase();
                        optionC = combinedQuestion[3].toLowerCase();
                        optionD = combinedQuestion[4].toLowerCase();
                        optionCorrect = combinedQuestion[5].toLowerCase();

                        setTimeout(() => {
                            topStatus.innerHTML = "Abhijeet is typing...";
                        }, 600);

                        setTimeout(() => {
                            time = new Date();
                            hours = time.getHours();
                            minutes = time.getMinutes();
                            if (minutes.toString().length == 1) {
                                minutes = "0" + minutes;
                            }
                            if (hours.toString().length == 1) {
                                hours = "0" + hours;
                            }
                            content.innerHTML += `
                        <div class="messageByYou">
                            <div class="yourMessage">Here comes another...
                            <span class="timeAndStatus">${hours}:${minutes}</span>
                            </div>
                        </div>
                        <div class="messageByYou">
                                <div class="yourMessage">${question}
                                    <span class="timeAndStatus">${hours}:${minutes}</span>
                                    </div>
                        </div>
                        <div class="messageByYou">
                                <div class="yourMessage">A. ${optionA}
                                    <span class="timeAndStatus">${hours}:${minutes}</span>
                                    </div>
                        </div>
                        <div class="messageByYou">
                                <div class="yourMessage">B. ${optionB}
                                    <span class="timeAndStatus">${hours}:${minutes}</span>
                                    </div>
                        </div>
                        <div class="messageByYou">
                                <div class="yourMessage">C. ${optionC}
                                    <span class="timeAndStatus">${hours}:${minutes}</span>
                                    </div>
                        </div>
                        <div class="messageByYou">
                                <div class="yourMessage">D. ${optionD}
                                    <span class="timeAndStatus">${hours}:${minutes}</span>
                                    </div>
                        </div>
                    `;
                            topStatus.innerHTML = "online";
                        }, 1500);
                    }

                   
                }, 1500);

            }
            else {
                setTimeout(() => {
                    topStatus.innerHTML = "Abhijeet is typing...";
                }, 600);

                setTimeout(() => {
                    let time = new Date();
                    let hours = time.getHours();
                    let minutes = time.getMinutes();
                    if (minutes.toString().length == 1) {
                        minutes = "0" + minutes;
                    }
                    if (hours.toString().length == 1) {
                        hours = "0" + hours;
                    }
                    content.innerHTML += `
                        <div class="messageByYou">
                            <div class="yourMessage">Oops ! The correct answer is ${optionCorrect}.\nBetter luck next time 
                                <span class="timeAndStatus">${hours}:${minutes}</span>
                                </div>
                        </div>
                    `;
                    topStatus.innerHTML = "online";

                    if (questionDone.length == questionTargeted) {
                        setTimeout(() => {
                            topStatus.innerHTML = "Abhijeet is typing...";
                        }, 600);

                        setTimeout(() => {
                            time = new Date();
                            hours = time.getHours();
                            minutes = time.getMinutes();
                            if (minutes.toString().length == 1) {
                                minutes = "0" + minutes;
                            }
                            if (hours.toString().length == 1) {
                                hours = "0" + hours;
                            }
                            content.innerHTML += `
                        <div class="messageByYou">
                            <div class="yourMessage">Let's finish it here for now. You played well and got ${rightCounts} correct answers
                            <span class="timeAndStatus">${hours}:${minutes}</span>
                            </div>
                        </div>
                        <div class="messageByYou">
                            <div class="yourMessage">See you next time 😉 till then..Bye 👋
                            <span class="timeAndStatus">${hours}:${minutes}</span>
                            </div>
                        </div>
                        <div class="messageByYou">
                            <div class="yourMessage">Getting you to home in 10 seconds...
                            <span class="timeAndStatus">${hours}:${minutes}</span>
                            </div>
                        </div>
                    `;
                            topStatus.innerHTML = "online";
                            setTimeout(() => {
                                location.href = "index.php";
                            }, 10000);

                        }, 1500);
                    }

                    else {
                        randInd = Math.floor((QuestionsArr.length - 1) * Math.random());

                        while (questionDone.includes(QuestionsArr[randInd])) {
                            randInd = Math.floor((QuestionsArr.length - 1) * Math.random());
                        }

                        combinedQuestion = QuestionsArr[randInd].split(":");
                        questionDone.push(QuestionsArr[randInd]);

                        question = "Q. " + combinedQuestion[0].toLowerCase();
                        optionA = combinedQuestion[1].toLowerCase();;
                        optionB = combinedQuestion[2].toLowerCase();
                        optionC = combinedQuestion[3].toLowerCase();
                        optionD = combinedQuestion[4].toLowerCase();
                        optionCorrect = combinedQuestion[5].toLowerCase();

                        setTimeout(() => {
                            topStatus.innerHTML = "Abhijeet is typing...";
                        }, 600);

                        setTimeout(() => {
                            time = new Date();
                            hours = time.getHours();
                            minutes = time.getMinutes();
                            if (minutes.toString().length == 1) {
                                minutes = "0" + minutes;
                            }
                            if (hours.toString().length == 1) {
                                hours = "0" + hours;
                            }
                            content.innerHTML += `
                        <div class="messageByYou">
                            <div class="yourMessage">Here comes another...
                            <span class="timeAndStatus">${hours}:${minutes}</span>
                            </div>
                        </div>
                        <div class="messageByYou">
                                <div class="yourMessage">${question}
                                    <span class="timeAndStatus">${hours}:${minutes}</span>
                                    </div>
                        </div>
                        <div class="messageByYou">
                                <div class="yourMessage">A. ${optionA}
                                    <span class="timeAndStatus">${hours}:${minutes}</span>
                                    </div>
                        </div>
                        <div class="messageByYou">
                                <div class="yourMessage">B. ${optionB}
                                    <span class="timeAndStatus">${hours}:${minutes}</span>
                                    </div>
                        </div>
                        <div class="messageByYou">
                                <div class="yourMessage">C. ${optionC}
                                    <span class="timeAndStatus">${hours}:${minutes}</span>
                                    </div>
                        </div>
                        <div class="messageByYou">
                                <div class="yourMessage">D. ${optionD}
                                    <span class="timeAndStatus">${hours}:${minutes}</span>
                                    </div>
                        </div>
                    `;
                            topStatus.innerHTML = "online";
                        }, 1500);
                    }
                }, 1500);
            }

        }
        else {
             setTimeout(() => {
                topStatus.innerHTML = "Abhijeet is typing...";
            }, 600);

            setTimeout(() => {
                let time = new Date();
                let hours = time.getHours();
                let minutes = time.getMinutes();
                if (minutes.toString().length == 1) {
                    minutes = "0" + minutes;
                }
                if (hours.toString().length == 1) {
                    hours = "0" + hours;
                }
                content.innerHTML += `
                        <div class="messageByYou">
                            <div class="yourMessage">Hey ${UserName} ! That's not even an option. 
                                <span class="timeAndStatus">${hours}:${minutes}</span>
                                </div>
                        </div>
                        <div class="messageByYou">
                            <div class="yourMessage">Try again with atleast correct option. 
                                <span class="timeAndStatus">${hours}:${minutes}</span>
                                </div>
                        </div>
                    `;
                topStatus.innerHTML = "online";
            }, 1500);
        }
    })
    
</script>

</html>
