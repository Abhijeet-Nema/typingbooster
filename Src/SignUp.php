<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KyZXEAg3QhqLMpG8r+8fhAXLRk2vvoC2f3B09zVXn8CA5QIVfZOJ3BCsw2P0p/We" crossorigin="anonymous">
        <link href="https://fonts.googleapis.com/css2?family=Berkshire+Swash&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Rampart+One&display=swap" rel="stylesheet">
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
                font-size: 12px !important;
                width: 80px !important;
            }

            .SignUp_Login span a {
                font-size: 15px !important;
            }

        }

        .container {
            background: rgb(255, 255, 255);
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
            margin: 10px auto;
            border-radius: 5px;
        }

        .inputCon {
            position: relative;
            width: max-content;
        }

        label {
            position: absolute;
            left: 1.8%;
            color: gray;
            transition: all 0.4s;
            /* z-index: 1; */
            background: white;
            padding: 2px 4px;
            top: 31%;
            border: none;
        }

        .Inputs:focus~label,
        .Inputs:not(:placeholder-shown):valid~label {
            top: -6%;
            left: 0.1%;
            color: black;
            transform: scale(0.9);
        }

        .Avtaar {
            border-radius: 50%;
            height: 73px;
            width: 73px;
            user-select: none;
        }

        .Avtaars>div {
            /* background: blue; */
            background: rgba(57, 145, 228, 0.521);
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .Avtaars {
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

        .AvtaarsCon>span {
            background: black;
            padding: 5px;
            font-size: 18px;
            color: white;
            border-radius: 5px;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .small {
            color: red;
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
        }
    </style>
    <title>Sign up</title>
</head>

<body>
    <div id="logo">Typing Bootser</div>
    <div class="container my-3">
        <h2 class="text-center">Sign up for a New Account</h2>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
            <div class="inputCon"><input placeholder=" " class="Inputs" type="text" name="UserID" id="UserID"> <label
                    for="UserID">User Name</label></div>
            <div class="inputCon"><input placeholder=" " class="Inputs" type="text" name="Password" id="Password">
                <label for="Password">Password</label>
            </div>
            <div class="inputCon"><input placeholder=" " class="Inputs" type="text" name="ConfirmPassword"
                    id="ConfirmPassword"> <label for="ConfirmPassword">Confirm Password</label></div>
            <div class="AvtaarsCon my-1">
                <span> Choose Your Avtaar -</span>
                <div class="Avtaars">
                    <div class="AvtaarDiv"><img class="Avtaar" src="../Img/Boy_1.jpg" alt="Avtaars"></div>
                    <div class="AvtaarDiv"><img class="Avtaar" src="../Img/Girl_1.jpg" alt="Avtaars"></div>
                    <div class="AvtaarDiv"><img class="Avtaar" src="../Img/Boy_2.jpg" alt="Avtaars"></div>
                    <div class="AvtaarDiv"><img class="Avtaar" src="../Img/Girl_2.jpg" alt="Avtaars"></div>
                    <div class="AvtaarDiv"><img class="Avtaar" src="../Img/Boy_3.jpg" alt="Avtaars"></div>
                    <div class="AvtaarDiv"><img class="Avtaar" src="../Img/Gril_4.jpg" alt="Avtaars"></div>
                    <div class="AvtaarDiv"><img class="Avtaar" src="../Img/Boy_4.jpg" alt="Avtaars"></div>
                    <div class="AvtaarDiv"><img class="Avtaar" src="../Img/Girl_3.jpg" alt="Avtaars"></div>
                    <div class="AvtaarDiv"><img class="Avtaar" src="../Img/Boy_5.jpg" alt="Avtaars"></div>
                    <input type="hidden" id="AvtaarSrc" name="AvtaarSrc">
                </div>
            </div>
            <span class="mt-2 small">*All Feilds are required to be filled</span>
            <div class="mt-2 SignUp_Login">
                <button class="btn btn-dark" type="submit">Sign up</button>
                <span><a href="Login.php">Login to your existing account</a></span>
            </div>
        </form>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-U1DAWAznBHeqEIlVSCgzq+c9gqGAJn5c/t99JyeKa9xxaYpSvHU5awsuZVVFIhvj"
        crossorigin="anonymous"></script>

</body>
<script>
    //   Grabbing the DOM elements 
    let AvtaarDivs = document.getElementsByClassName("AvtaarDiv");
    let AvtaarImgs = document.getElementsByClassName("Avtaar");
    let AvtaarSrc = document.getElementById("AvtaarSrc");

    //   Highlighting the selected Avtaar and taking its src 
    Array.from(AvtaarDivs).forEach(AvtaarParentDiv => {
        AvtaarParentDiv.addEventListener("click", (e) => {
            // console.log(e.target.getElementsByTagName("img")[0]);
            if (e.target.getElementsByTagName("img")[0] != undefined) {
                AvtaarSrc.value = e.target.getElementsByTagName("img")[0].src;
            }
            else {
                return;
            }
            HighlightingDiv();
        })
    })
    Array.from(AvtaarImgs).forEach(AvtaarImg => {
        AvtaarImg.addEventListener("click", (e) => {
            AvtaarSrc.value = e.target.src;
            HighlightingDiv();
        })
    })

    function HighlightingDiv() {
        Array.from(AvtaarDivs).forEach(AvtaarParentDiv => {
            if (AvtaarSrc.value == AvtaarParentDiv.getElementsByTagName("img")[0].src) {
                AvtaarParentDiv.style.background = "blue";
            }
            else {
                AvtaarParentDiv.style.background = "rgba(57, 145, 228, 0.521)";
            }
        })
    }
</script>

</html>