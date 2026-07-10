<?php
session_start();
?>

<!doctype html>
<html lang = "en">
<head>
<!-- Required meta tags -->
<meta charset = "utf-8">
<meta name = "viewport" content = "width=device-width, initial-scale=1, shrink-to-fit=no">

<title>Go Trip a Travel Category Category Responsive Web Template| Contact :: W3layouts</title>

<!-- Template CSS -->
<link rel = "stylesheet" href = "assets/css/style-starter.css">
<link href = "//fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel = "stylesheet">
<link href = "//fonts.googleapis.com/css2?family=Roboto:wght@300;400&display=swap" rel = "stylesheet">
</head>
<body id = "home">
    <?php include'./menu.php' ?>

    <!-- breadcrumbs -->
    <section class = "w3l-inner-banner-main">
    <div class = "about-inner contact">
    <div class = "breadcrumbs-sub">
    <ul class = "breadcrumbs-custom-path">
    <li class = "right-side propClone"><a href = "index.php" class = "editContent">Home <span class = "fa fa-angle-right" aria-hidden = "true"></span></a> <p></li>
    <li class = "active editContent">
    Profile</li>
    </ul>
    </div>
    </div>
    </div>
    </section>
    <!-- breadcrumbs //-->

    <?php include'./footer.php' ?>

    <!-- move top -->
    <button onclick = "topFunction()" id = "movetop" title = "Go to top">
    <span class = "fa fa-chevron-up"></span>
    </button>
    <script>
    // When the user scrolls down 20px from the top of the document, show the button
    window.onscroll = function () {
        scrollFunction()
    }
    ;

    function scrollFunction() {
        if ( document.body.scrollTop > 20 || document.documentElement.scrollTop > 20 ) {
            document.getElementById( "movetop" ).style.display = "block";
        } else {
            document.getElementById( "movetop" ).style.display = "none";
        }
    }

    // When the user clicks on the button, scroll to the top of the document

    function topFunction() {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    }
    </script>
    <!-- /move top -->

    </body>

    </html>
    <style type = "text/css">

    .card-head {

        background: linear-gradient( #3ec2f2, #0067b0 );

        width: 100%;
        background-color: #E6EBEE;
        border-radius: 25px 25px 0 0;
        color: #393B45;
        height: 130px;
        font-weight: 800;
        margin: 0;
        top: 0;
    }
    h1 {
        text-align: center;
        color: #038CCF;
        font-weight: 800;

    }
    .image-crop {
        display: block;
        position: relative;

    }
    #avatar {
        display: inline;
        height: 230px;
        width: auto;
        margin-left: -34px;
    }
    #bio {
        margin: 30px 15px;
        height: auto;
        display: block;
    }
    #bio p {
        color: #222;
        font-weight: lighter;
        font-size: 14px;
        text-align: left;
    }

    .col {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        width: auto;
    }
    .stat {
        font-size: 25px;
        margin: 0;
    }

    .label {
        margin: 0;
    }
    #buttons {
        display: flex;
        margin: 0 auto;
        justify-content: space-between;
        width: 280px;
    }
    .button {
        position: relative;
        padding: 10px 0;
        width: 130px;
        margin: 30px 0;
        border-radius: 25px;
        border: none;
        letter-spacing: 0.2px;
        font-weight: 500;
        background-color: #038ccf;
        color: #E6EBEE;
        text-align: center;
        display:inline-block;
        font-family:'Open Sans', sans-serif;
        text-decoration:none;
        box-shadow:inset 0 0 0 #22313F;
        font-size:16px;
        text-transform:uppercase;
        transition:all 1s ease-out;
    }
    .button:focus {
        display: none;
    }
    .button:hover {
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        box-shadow:inset 0 -50px 0 #22313F;
    }
    #msg {
        background-color: #E6EBEE;
        color: #393B45;
        border: 1px solid #393B45;
    }
    #msg:hover {
        color: #fff;
    }

    </style>