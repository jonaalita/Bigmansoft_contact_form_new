<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bigman Software Solutions</title>
    <link href="css/style.css" rel="stylesheet" type="text/css" />
    <link href="css/mobile-style.css" rel="stylesheet" type="text/css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&family=Geist:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!--<script src="http://code.jquery.com/jquery-latest.min.js"></script>
    <script src="js/jquery.drawsvg.js"></script>-->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/contact-validation.js"></script> 





    <link href="css/menu.css" rel="stylesheet" type="text/css" />
</head>
<body>
    <div id="header">
        <div><a href="index.html"><img src="images/bigmansoft-logo2.png" width="220px" height="auto" /></a></div>
        <div>
            <input id="page-nav-toggle" class="main-navigation-toggle" type="checkbox" />
            <label for="page-nav-toggle">
            <svg class="icon--menu-toggle" viewBox="0 0 60 30">
                <g class="icon-group">
                <g class="icon--menu">
                    <path d="M 6 0 L 54 0" />
                    <path d="M 6 15 L 54 15" />
                    <path d="M 6 30 L 54 30" />
                </g>
                <g class="icon--close">
                    <path d="M 15 0 L 45 30" />
                    <path d="M 15 30 L 45 0" />
                </g>
                </g>
            </svg>
            </label>

            <nav class="main-navigation">
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="products.html">Products</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="contact.html">Contact</a></li>
            </ul>
            </nav>
        </div>
    </div>


    <form id="contactForm" method="POST">


    <div id="contact-form"> 
        
        <div class="h-left">
            <h1>Say Hello!</h1>
            <p>Got a project in mind or just <br />want to connect with us?</p>            
        </div>  
        <div class="cform">

        <div id="responseMessage" class="message"></div>
            <div class="colmn-1">
                <div class="form-group">
                    <span>
                        <input type="text"
                                id="name"
                                name="name"
                                placeholder="Name" />
                       
                    </span>
                    <span id="nameError" class="field-error"></span>
                    
                </div>

                <div class="form-group">
                    <span>
                        <input type="email"
                            id="email"
                            name="email"
                            placeholder="Email" />
        
                    </span>
                    <span id="emailError" class="field-error"></span>
                </div>

            </div>
            <div>
                <textarea id="comments"
                        name="comments"
                        rows="4"
                        cols="50"
                        placeholder="Comments"></textarea>
            </div>   
            <span id="commentsError" class="field-error"></span>         
<!-- <div >
<img id="captchaImage" src="captcha.php" width="150" height="50">

<button type="button" onclick="refreshCaptcha()">Refresh</button>


</div> -->

<div class="captcha-row">

    <img
        id="captchaImage"
        src="captcha.php"
        alt="CAPTCHA"
        width="150"
        height="50"
    >

    <button
        type="button"
        class="captcha-refresh"
        onclick="refreshCaptcha()"
    >
        Refresh
    </button>

    <input
        type="text"
        id="captcha"
        name="captcha"
        placeholder="Enter CAPTCHA"
        autocomplete="off"
    >

</div>

<span id="captchaError" class="field-error"></span>
                <div>
                <button type="submit"  id="submitBtn" class="contact-form-btn" >
                    Send
                </button>
            </div>
        </div>                  
    </div>   
</form>
   
    <div id="footer" class="border-tp">        
        <div>
            <h2><a href="#">Back to top <i class="fa fa-arrow-up" aria-hidden="true" style="color:#07082B"></i></a></h2>
            <ul>
                <li><a href="products.html">Products</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="contact.html" class="f-active">Contact</a></li>
            </ul>
        </div>
        <div class="footer-logo"><a href="index.html"><img src="images/bigmansoft-logo1.png" width="220px" height="auto" /></a></div>
        <div>
            <h2>Contact</h2>
            <ul>
                <li><a href="#">+91 8903013668</a></li>
                <li><a href="#">hello@bigmansoft.com</a></li>                
            </ul>
        </div>        
    </div>

    <div id="copyright">
        <span>&copy; 2026 Bigman Software Solutions.</span>
        <span><i class="fa fa-linkedin" aria-hidden="true"></i>&nbsp;&nbsp;<i class="fa fa-facebook-official" aria-hidden="true"></i></span>
    </div>
</body>
</html> 

<script>
// function refreshCaptcha(){

//     document.getElementById("captchaImage").src =
//         "captcha.php?" + new Date().getTime();

// }
</script>