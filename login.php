<?php 
session_start();
require_once 'lang.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acces Tours - Connexion</title>
    
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Template and Custom Style Sheets -->
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <link rel="stylesheet" type="text/css" href="try.css">

    <style>
    /* === CHARACTER AVATAR === */
    .avatar-container {
        width: 140px; height: 140px;
        margin: 0 auto 10px;
        position: relative;
    }
    .avatar-face {
        width: 140px; height: 140px;
        background: linear-gradient(135deg, #40bad5, #038ccf);
        border-radius: 50%;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(64,186,213,0.3);
    }
    /* Ears */
    .avatar-ear {
        width: 30px; height: 30px;
        background: #038ccf;
        border-radius: 50%;
        position: absolute;
        top: 35px;
    }
    .avatar-ear.left { left: -8px; }
    .avatar-ear.right { right: -8px; }
    /* Eyes container */
    .avatar-eyes {
        display: flex;
        justify-content: center;
        gap: 24px;
        position: absolute;
        top: 45px;
        left: 0; right: 0;
    }
    .eye-socket {
        width: 36px; height: 36px;
        background: #ffffff;
        border-radius: 50%;
        position: relative;
        overflow: hidden;
    }
    .eye-pupil {
        width: 16px; height: 16px;
        background: #0b1a20;
        border-radius: 50%;
        position: absolute;
        top: 10px; left: 10px;
        transition: all 0.15s ease-out;
    }
    .eye-pupil::after {
        content: '';
        width: 5px; height: 5px;
        background: #fff;
        border-radius: 50%;
        position: absolute;
        top: 2px; right: 2px;
    }
    /* Mouth */
    .avatar-mouth {
        width: 30px; height: 15px;
        border-bottom: 4px solid #0b1a20;
        border-radius: 0 0 50% 50%;
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        transition: all 0.3s ease;
    }
    /* Hands for covering eyes */
    .avatar-hand {
        width: 54px; height: 40px;
        background: linear-gradient(135deg, #3aaecc, #0280a8);
        border-radius: 22px 22px 18px 18px;
        position: absolute;
        top: 44px;
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        z-index: 10;
        opacity: 0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    /* Finger bumps */
    .avatar-hand::before {
        content: '';
        position: absolute;
        top: -4px; left: 8px;
        width: 10px; height: 10px;
        background: inherit;
        border-radius: 50%;
        box-shadow: 13px 0 0 0 #2da5bf, 26px 0 0 0 #2da5bf;
    }
    .avatar-hand.left-hand {
        left: 12px;
        transform: translateY(60px) rotate(-10deg) scale(0.7);
    }
    .avatar-hand.right-hand {
        right: 12px;
        transform: translateY(60px) rotate(10deg) scale(0.7);
    }
    /* Hands covering state */
    .avatar-container.covering .avatar-hand {
        opacity: 1;
    }
    .avatar-container.covering .avatar-hand.left-hand {
        transform: translateY(0) rotate(-3deg) scale(1);
        left: 14px;
    }
    .avatar-container.covering .avatar-hand.right-hand {
        transform: translateY(0) rotate(3deg) scale(1);
        right: 14px;
    }
    .avatar-container.covering .avatar-mouth {
        border-bottom: 3px solid #0b1a20;
        width: 16px;
        height: 8px;
        border-radius: 0 0 50% 50%;
    }
    /* Eyebrows */
    .eyebrow {
        width: 22px; height: 3px;
        background: #065a74;
        border-radius: 3px;
        position: absolute;
        top: 38px;
        transition: all 0.3s ease;
    }
    .eyebrow.left-brow { left: 34px; transform: rotate(-5deg); }
    .eyebrow.right-brow { right: 34px; transform: rotate(5deg); }
    .avatar-container.covering .eyebrow.left-brow { transform: rotate(-15deg) translateY(-3px); }
    .avatar-container.covering .eyebrow.right-brow { transform: rotate(15deg) translateY(-3px); }

    /* Happy state when typing email */
    .avatar-container.happy .avatar-mouth {
        height: 18px;
        border-bottom: 4px solid #0b1a20;
        border-radius: 0 0 50% 50%;
    }
    </style>
</head>

<body>
    <?php include './menu.php' ?>
    <!-- Load jQuery -->
    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <!-- Animated Character -->
                <div class="avatar-container" id="avatarContainer">
                    <div class="avatar-face">
                        <div class="avatar-ear left"></div>
                        <div class="avatar-ear right"></div>
                        <div class="eyebrow left-brow"></div>
                        <div class="eyebrow right-brow"></div>
                        <div class="avatar-eyes">
                            <div class="eye-socket">
                                <div class="eye-pupil" id="pupilLeft"></div>
                            </div>
                            <div class="eye-socket">
                                <div class="eye-pupil" id="pupilRight"></div>
                            </div>
                        </div>
                        <div class="avatar-mouth"></div>
                        <div class="avatar-hand left-hand"></div>
                        <div class="avatar-hand right-hand"></div>
                    </div>
                </div>
                <h1>Bienvenue !</h1>
                <p class="subtitle">Accédez à votre espace voyageur Acces Tours</p>
            </div>
            
            <form action="connexion.php" method="post" class="login-form">
                <div class="input-group">
                    <label for="email">
                        <i class="fa-solid fa-envelope"></i> Adresse Email
                    </label>
                    <div class="input-field-wrapper">
                        <input type="email" id="email" name="email" placeholder="exemple@gmail.com" required autocomplete="email">
                    </div>
                </div>
                
                <div class="input-group">
                    <label for="password">
                        <i class="fa-solid fa-lock"></i> Mot de passe
                    </label>
                    <div class="input-field-wrapper">
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="login" class="btn-submit">
                        <span>Connexion</span> <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </button>
                    <button type="reset" class="btn-reset">
                        <i class="fa-solid fa-arrow-rotate-left"></i> Réinitialiser
                    </button>
                </div>
                
                <div class="form-footer">
                    <a href="#" class="footer-link"><i class="fa-solid fa-user-plus"></i> S'inscrire</a>
                    <span class="link-separator">•</span>
                    <a href="#" class="footer-link"><i class="fa-solid fa-key"></i> Mot de passe oublié ?</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Character Animation Script -->
    <script>
    (function() {
        var avatarContainer = document.getElementById('avatarContainer');
        var pupilLeft = document.getElementById('pupilLeft');
        var pupilRight = document.getElementById('pupilRight');
        var emailInput = document.getElementById('email');
        var passwordInput = document.getElementById('password');

        // Eye tracking for email input
        function trackEyes() {
            var inputRect = emailInput.getBoundingClientRect();
            var value = emailInput.value;
            var len = value.length;

            // Calculate how far along the input the cursor is (0 to 1)
            var maxChars = 30;
            var progress = Math.min(len / maxChars, 1);

            // Map progress to pupil movement (-8px to +8px horizontal)
            var moveX = -8 + (progress * 16);
            // Slight downward look toward input
            var moveY = 4;

            pupilLeft.style.left = (10 + moveX) + 'px';
            pupilLeft.style.top = (10 + moveY) + 'px';
            pupilRight.style.left = (10 + moveX) + 'px';
            pupilRight.style.top = (10 + moveY) + 'px';
        }

        function resetEyes() {
            pupilLeft.style.left = '10px';
            pupilLeft.style.top = '10px';
            pupilRight.style.left = '10px';
            pupilRight.style.top = '10px';
        }

        // Email field: eyes follow text
        emailInput.addEventListener('focus', function() {
            avatarContainer.classList.remove('covering');
            avatarContainer.classList.add('happy');
            trackEyes();
        });

        emailInput.addEventListener('input', function() {
            trackEyes();
        });

        emailInput.addEventListener('blur', function() {
            avatarContainer.classList.remove('happy');
            resetEyes();
        });

        // Password field: cover eyes
        passwordInput.addEventListener('focus', function() {
            avatarContainer.classList.remove('happy');
            avatarContainer.classList.add('covering');
        });

        passwordInput.addEventListener('blur', function() {
            avatarContainer.classList.remove('covering');
            resetEyes();
        });

        // Reset button: reset avatar
        var resetBtn = document.querySelector('.btn-reset');
        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                avatarContainer.classList.remove('covering', 'happy');
                resetEyes();
            });
        }
    })();
    </script>

    <!-- Scroll nav-fixed script -->
    <script>
    $(window).on("scroll", function () {
      var scroll = $(window).scrollTop();
      if (scroll >= 80) {
        $("#site-header").addClass("nav-fixed");
      } else {
        $("#site-header").removeClass("nav-fixed");
      }
    });
    $(".navbar-toggler").on("click", function () {
      $("header").toggleClass("active");
    });
    </script>
</body>

</html>