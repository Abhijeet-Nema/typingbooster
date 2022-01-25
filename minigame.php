<?php require "Components/_DbConnection.php"; 
 session_start();

    $UserName = $_SESSION["UserName"];

    $sql = "SELECT * FROM `usersbase` WHERE `UserName` = '$UserName'";
    $Result = mysqli_query($Connection,$sql);
    // echo var_dump($Result);
    $UserRow = mysqli_fetch_assoc($Result);
    $XP = $UserRow["XP"];
    $pass = $UserRow["pass"];
    if($XP < 1000){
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
    <link rel="stylesheet" href="style.css">
    <?php require "Components/_Bootstrap.php"; ?>
    <link rel="icon" href="Img/favicon.ico" />
    <title>TypingBooster - Mini Game</title>
    <style>
        @media (max-width:800px){
            .mainContainer {
                height: 55vh !important;
                width: 97% !important;
                padding: 3px !important;
                border-radius: 5px !important;
            }
            .gridOfCards {
                width: 97% !important;
                height: 97% !important;
                padding: 2px !important;       
                column-gap: 4px !important;
                row-gap: 4px !important;
            }
            .queMark {
                width: 35px !important;
            }
            .valueFace {
            font-size: 23px !important;
            }
            .navbar {
                z-index: 1;
            }
            #resultModal {
            width: 95vw !important;
            }

        } /* media query ends here  */

        .mainContainer {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            height: 80vh;
            width: 55%;
            /* border: 2px solid; */
            padding: 10px;
            border-radius: 22px;
            /* background: linear-gradient(45deg, #995e8fbe, #17ffb9c0, #5F6F84); */
            background: rgba(245, 245, 245, 0.767);
            box-shadow: 2px 2px 10px black;
            display: flex;
            justify-content: center;
            align-items: center;

        }
        .gridOfCards {
            width: 97%;
            height: 95%;
            border-radius: 5px;
            /* border: 1px solid black; */
            background: linear-gradient(45deg, #995e8fbe, #17ffb9c0, cyan);
            padding: 5px;
            display: grid;
            grid-template-columns: repeat(7, 1fr);            
            grid-template-rows: repeat(6, 1fr);            
            column-gap: 7px;
            row-gap: 7px;
        }
        .toFlip {
            /* background: rgb(255, 255, 255); */
            position: relative;
            transition: 0.5s;
            transform-style: preserve-3d;
        }
        .toFlip:active {
            /* transform: rotateY(180deg); */
        }
        .opened {
            transform: rotateY(180deg);
        }
        .cardFace {
            background: linear-gradient(45deg, rgb(48, 114, 158), rgb(42, 30, 202), navy);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }
        .valueFace {
            background: white;
            transform: rotateY(180deg);
            font-size: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cardFace , .valueFace {
            width: 100%;
            height: 100%;
            transition: all 0.1s;
            cursor: pointer;
            position: absolute;
            backface-visibility: hidden;
            border-radius: 4px;
            font-family: 'Gentium Basic', serif;
            /* font-family: monospace; */
            user-select: none;
        }
        .cardFace:hover {
            border: 1px solid;
            box-shadow: 2px 2px 10px;
        }
        .cardFace > img {
            transition: all 0.6s;
        }
        .cardFace:hover img {
            transform: rotate(360deg);
        }
        .queMark {
            width: 50px;
        }
        #status {
            position: fixed;
            bottom: 5.7%;
            left: 0;
            background: rgba(255, 255, 255, 0.506);
            padding: 6px;
            width: 150px;
            font-size: 18px;
            text-align: center;
            font-family:'Times New Roman', Times, serif;
            border-radius: 6px;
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
        height: max-content;
        width: 45vw;
        background: rgb(223, 223, 223);
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 3;
        border: 2px solid;
        border-radius: 5px;
        padding: 20px;
        display: none;
        font-style: italic;
    }
    .ResPara {
        font-size: 22px;
        text-decoration: 3px rgb(0, 0, 0) overline;
        color: rgb(0, 0, 0);
        font-style: italic;
    }
    </style>
</head>

<body>
  
    <div id="status">Tiles opened : <span id="tileCountBar">0</span></div>
    <!-- Navbar Here -->
    <?php require "Components/_Navbar.php"; ?>

    <div class="mainContainer">
        <div id="gridOfCards" class="gridOfCards">

            <!-- <div class="toFlip">
                <div class="cardFace">
                    <img src="Img/questionmark2.png" width="50px" alt="">
                </div>
                <div class="valueFace">
                    H
                </div>
            </div> -->

        </div>
    </div>

    <div id="RoundsBg"></div>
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
            <button type="submit" style="width : 100%;" class="btn btn-primary d-block">Accept & Continue to Home</button>
        </form>
        <!-- <button class="btn btn-primary">Play Again</button> -->
    </div>

    <!-- Footer Here  -->
    <?php require "Components/_Footer.php"; ?>
</body>

<script>
    // Grabbing the DOM elements
    let gridOfCards = document.getElementById("gridOfCards");
    let randASCIIValue;
    let valueFace = document.getElementsByClassName("valueFace");
    let toFlip = document.getElementsByClassName("toFlip");
    let tileCountBar = document.getElementById("tileCountBar");
    let tileCount = 0;
    let indexDone = [];
    let firstOccurence;
    let SecondOccurence;
    let openedCards = 0;
    let lastOpenTile;
    let Correct_Answer = new Audio("Sounds/Correct_Answer.mp3");
    let rightTiles = 0;
    
    resultModal.innerHTML = `
         <p class="my-2 ResPara text-center">Instructions</p>
        <hr>
        <p style="font-size: 17px;">The game is Openeing The Tiles. Rules are quite simple :</p>
        
        <li> Open a tile and find it's match by remembering its position. </li>
        <li>No time limit. Take your time and try to match the tiles in less trials. </li>
        <li> If you open two tiles and they do not match, both will close automatically </li>
        <li> If they match, they will remain opened. </li>
        <li> If your are using laptop/pc, press F11 (go to full screen) for better experience. </li>
        <hr>
        <p style="font-size: 17px;">Start when you are ready to play - </p>
        <button id="startBtn" class="btn btn-primary px-4">Start</button>
        `;
    RoundsBg.style.display = "block";
    resultModal.style.display = "block";

    let startBtn = document.getElementById("startBtn");
    startBtn.addEventListener("click",()=>{
        RoundsBg.style.display = "none";
        resultModal.style.display = "none";
        resultModal.innerHTML = `
        <p class="my-2 ResPara text-center">Congrats, You finished it !</p>
        <hr>
        <p style="font-size: 17px;">Mini Game : Opening the tiles</p>
        <p style="font-size: 17px;">Tiles opened : <span id="tilesOpenedCount"> </span></p>
        <hr>
        <p style="font-size: 17px;">XP earned : <span id="XPGained"> </span></p>
        <form action="updatexp.php" method="POST">
            <input type="hidden" name="Difficulty" value="minigame">
            <input type="hidden" id="XPGainedByUser" name="XPGainedByUser">
            <button type="submit" style="width : 100%;" class="btn btn-primary d-block">Accept & Continue to Home</button>
        </form>
        `;
        let XPGained = document.getElementById("XPGained");
        let tilesOpenedCount = document.getElementById("tilesOpenedCount");
    })


    
    for (let i = 0; i < 42; i++) {
        gridOfCards.innerHTML += `
            <div class="toFlip">
                <div class="cardFace">
                    <img class="queMark" src="Img/questionmark2.png" alt="">
                </div>
                <div class="valueFace">
                    
                </div>
            </div>
        `;
    }

    let valueFaceArr = Array.from(valueFace);
    // console.log(valueFaceArr);
    for (let i = 0; i < 21; i++) {
        firstOccurence = Math.floor(42*Math.random());

        while(indexDone.includes(firstOccurence)){
            firstOccurence = Math.floor(42 * Math.random());
        }
        indexDone.push(firstOccurence);

        SecondOccurence = Math.floor(42 * Math.random());

        while(indexDone.includes(SecondOccurence)){
            SecondOccurence = Math.floor(42 * Math.random());
        }
        indexDone.push(SecondOccurence);

        // console.log(firstOccurence, SecondOccurence);

        let letterCase = Math.floor(2 * Math.random());  // 0 for lowerCase and 1 for upperCase
        // console.log(letterCase);
        if (letterCase == 0) {
            randASCIIValue = Math.floor(65 + (91 - 65) * Math.random());
        }
        else {
            randASCIIValue = Math.floor(97 + (123 - 97) * Math.random());
        }

        // console.log(String.fromCharCode(randASCIIValue));
        valueFaceArr[firstOccurence].innerHTML = String.fromCharCode(randASCIIValue);
        valueFaceArr[SecondOccurence].innerHTML = String.fromCharCode(randASCIIValue);
    }

    Array.from(toFlip).forEach(tile=>{
        tile.addEventListener("click",()=>{
            if(tile != lastOpenTile && !tile.classList.contains("opened")){
                tileCount++;
                tileCountBar.innerHTML = tileCount;
                if (openedCards == 0) {
                    tile.style.transform = "rotateY(180deg)";
                    openedCards++;
                    lastOpenTile = tile;
                }
                else if (openedCards == 1) {
                    tile.style.transform = "rotateY(180deg)";
                    // Checking whether the cards match or not
                    if (lastOpenTile.getElementsByClassName("valueFace")[0].innerText == tile.getElementsByClassName("valueFace")[0].innerText) {
                        openedCards = 0;
                        let red = Math.floor(256*Math.random());
                        let blue = Math.floor(256*Math.random());
                        let green = Math.floor(256*Math.random());
                        lastOpenTile.getElementsByClassName("valueFace")[0].style.background = `rgba(${red},${blue},${green},0.8)`;
                        tile.getElementsByClassName("valueFace")[0].style.background = `rgba(${red},${blue},${green},0.8)`;

                        setTimeout(() => {
                            Correct_Answer.play();
                        }, 100);

                        tile.classList.add("opened");
                        lastOpenTile.classList.add("opened");
                        rightTiles += 2;
                        if(rightTiles == 42){
                            setTimeout(() => {
                                gameOver();
                            }, 500);
                        }
                    }
                    else {
                        setTimeout(() => {
                            tile.style.transform = "rotateY(0deg)";
                            lastOpenTile.style.transform = "rotateY(0deg)";
                            openedCards = 0;
                            lastOpenTile = undefined;
                        }, 500);
                    }
                }
            }
        })
    })

function gameOver(){
    // alert("You won");
    RoundsBg.style.display = "block";
    resultModal.style.display = "block";

    tilesOpenedCount.innerHTML = tileCount;
    xpEarned =  430 - tileCount;
            
        if(xpEarned <= 0){
           xpEarned = 0;
        }

        XPGained.innerHTML = xpEarned;
        XPGainedByUser.value = xpEarned;
}

</script>

</html>
