<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTRO</title>

    <style>
        *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    }

    body{
        background:#1a0a00;
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
        font-family:Arial,sans-serif;
        overflow:hidden;
    }

    .loading-screen{
    text-align:center;
    color:white;
    }

    .loading-screen h1{
    color:#D4A373;
    font-size:60px;
    margin-bottom:20px;
    }

    .loader{
    width:400px;
    height:18px;
    background:#555;
    border-radius:50px;
    overflow:hidden;
    }

    .progress{
    width:0%;
    height:100%;
    background:#D4A373;
    animation:loading 6s linear forwards;
    }

    @keyframes loading{

    from{
        width:0%;
    }

    to{
        width:100%;
    }

    }

    video{
    display:none;
    width:100vw;
    height:100vh;
    object-fit:contain;
    background: black;
    }


    </style>
</head>
    <body>
        <div class="loading-screen">
            <h1>☕COFFEE SHOP</h1>

            <h2 id="status">
                preparing your order...
            </h2>

            <div class="loader">
                <div class="progress">

                </div>
            </div>
        </div>

        <video id="introVideo" controls >
            <source src="videos/introduction.mp4" type="video/mp4">
        </video>

        <script>

            const messages = [
            " Grinding Coffee Beans...",
            " Brewing Your Coffee...",
            " Please Wait...",
            " Your Order is Served. Enjoy..."
        ];

        let index = 0;

            const status = document.getElementById("status");

            const loadingScreen = document.querySelector(".loading-screen");

            const video = document.getElementById("introVideo");

            const changeMessage = setInterval(function(){

            if(index < messages.length){

                status.innerHTML = messages[index];

                index++;

            }

        },1500);

        setTimeout(function(){

            clearInterval(changeMessage);

            loadingScreen.style.display = "none";

            video.style.display = "block";

            video.currentTime = 0;

            video.play();

        },6000);

        </script>

    </body>
</html>