<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
require_once 'lang.php';
require_once 'doa.php';
$dao = new DAO();
$user = $dao->getUserByID($_SESSION['id']);

// Automatically update Assia's biography to a realistic family-traveler biography in database if it hasn't been updated yet
if ($user['id'] == 1 && strpos($user['paragraphe'], 'épanouissement de mes enfants') === false) {
    $pdo = $dao->connexion();
    $stmt = $pdo->prepare("UPDATE users SET paragraphe = :p WHERE id = 1");
    $stmt->execute([':p' => "Parent passionné par les voyages et les aventures en famille, soucieux du bien-être et de l'épanouissement de mes enfants lors de chaque excursion."]);
    // Reload user data
    $user = $dao->getUserByID($_SESSION['id']);
}

// Prepare profile data
$photo = $user['photo'];
$nom = $user['nom'];
$prenom = $user['prenom'];
$job = $_SESSION['lang'] == 'fr' ? 'Parent & Développeuse' : 'Parent & Developer';

$paragraphe = $user['paragraphe'];
$email = $user['email'];

// Query child list of parent
$children = $dao->getChildList();
$children_count = count($children);
$children_names = [];
foreach ($children as $c) {
    $children_names[] = htmlspecialchars($c['nom']);
}
$children_str = empty($children_names) ? 'Aucun enfant inscrit' : implode(', ', $children_names);
?>
<!doctype html>
<html lang="<?= $_SESSION['lang'] ?>">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Acces Tours - <?= __('profile_title') ?></title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <!-- Version query string to prevent CSS caching -->
    <link rel="stylesheet" type="text/css" href="lin.css?v=<?= time() ?>">
</head>
<body id="home">
    <?php include './menu.php' ?>
    <script src="assets/js/jquery-3.3.1.min.js"></script>

    <!-- breadcrumbs -->
    <section class="w3l-inner-banner-main">
        <div class="about-inner contact">
            <div class="container">
                <div class="breadcrumbs-sub">
                    <ul class="breadcrumbs-custom-path">
                        <li class="right-side propClone">
                            <a href="index.php" class="editContent"><?= __('breadcrumb_home') ?> 
                                <span class="fa fa-angle-right" aria-hidden="true"></span>
                            </a>
                        </li>
                        <li class="active editContent"><?= __('breadcrumb_profile') ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumbs //-->

    <section class="w3l-contact-info-main" id="contact" style="background: #f5f7fa; padding: 40px 0;">
        <div class="contact-sec editContent" style="padding: 10px 0;">
            <div class="container">
                <!-- Title Row to fill empty space -->
                <div class="row mb-3">
                    <div class="col-12 text-center">
                        <h2 class="profile-page-title" style="font-family: 'Outfit', sans-serif; font-weight: 700; color: #0b1a20; margin-bottom: 5px;">
                            <?= $_SESSION['lang'] == 'fr' ? 'Profil Parent' : 'Parent Profile' ?>
                        </h2>
                        <div style="width: 60px; height: 3px; background: #40bad5; margin: 0 auto; border-radius: 2px;"></div>
                    </div>
                </div>

                <div class="profile-container-grid">
                    <!-- Left Sidebar Card -->
                    <div class="profile-sidebar-card">
                        <div class="profile-header-new">
                            <div class="profile-avatar-wrapper">
                                <img src="<?= htmlspecialchars($photo) ?>" alt="Profile Photo" class="profile-avatar">
                            </div>
                            <h2 class="profile-name"><?= htmlspecialchars($nom) ?> <span><?= htmlspecialchars($prenom) ?></span></h2>
                            <!-- Turquoise badge with larger text -->
                            <div class="profile-badge-new"><?= htmlspecialchars($job) ?></div>
                        </div>

                        <!-- Statistics Grid -->
                        <div class="profile-stats-section">
                            <h4 class="stats-title"><i class="fa-solid fa-chart-simple"></i> <?= $_SESSION['lang'] == 'fr' ? 'Tableau de bord' : 'Dashboard' ?></h4>
                            <div class="stat-item">
                                <span class="stat-label"><i class="fa-solid fa-users"></i> <?= __('profile_children_followed') ?></span>
                                <span class="stat-val"><?= $children_count ?></span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-label"><i class="fa-solid fa-bus"></i> <?= __('profile_trips_organized') ?></span>
                                <span class="stat-val"><?= ($user['id'] == 1) ? '12' : '2' ?></span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-label"><i class="fa-solid fa-calendar-day"></i> <?= __('profile_trip_duration') ?></span>
                                <span class="stat-val"><?= $_SESSION['lang'] == 'fr' ? '7 Jours' : '7 Days' ?></span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-label"><i class="fa-solid fa-location-crosshairs"></i> <?= __('profile_gps_position') ?></span>
                                <span class="stat-val active-status"><i class="fa-solid fa-circle"></i> <?= __('profile_gps_active') ?></span>
                            </div>
                            <div class="stat-item last-stat">
                                <span class="stat-label"><i class="fa-solid fa-clock"></i> <?= __('profile_last_update') ?></span>
                                <span class="stat-val-date"><?= __('profile_today_at') ?> 14:35</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Detail Card (Combined Biography & Details into one card of equal height) -->
                    <div class="profile-detail-card">
                        <!-- Biography -->
                        <div class="profile-bio-section">
                            <h3><i class="fa-solid fa-address-card bio-icon-large"></i> <?= __('profile_bio') ?></h3>
                            <p class="profile-bio-text"><?= htmlspecialchars($paragraphe) ?></p>
                        </div>

                        <!-- Detailed Information List -->
                        <div class="profile-info-section" style="border: none; padding: 0; box-shadow: none;">
                            <h3><i class="fa-solid fa-circle-info bio-icon-large"></i> <?= $_SESSION['lang'] == 'fr' ? 'Détails du compte' : 'Account Details' ?></h3>
                            
                            <div class="info-grid">
                                <div class="info-row-item">
                                    <div class="info-item-left">
                                        <i class="fa-solid fa-envelope info-icon-large"></i>
                                        <span>Email</span>
                                    </div>
                                    <span class="info-item-right"><?= htmlspecialchars($email) ?></span>
                                </div>

                                <div class="info-row-item">
                                    <div class="info-item-left">
                                        <i class="fa-solid fa-phone info-icon-large"></i>
                                        <span><?= __('profile_phone') ?></span>
                                    </div>
                                    <span class="info-item-right">+212 6 12 34 56 78</span>
                                </div>

                                <div class="info-row-item">
                                    <div class="info-item-left">
                                        <i class="fa-solid fa-location-dot info-icon-large"></i>
                                        <span><?= __('profile_city') ?></span>
                                    </div>
                                    <span class="info-item-right">Marrakech, Maroc</span>
                                </div>

                                <div class="info-row-item">
                                    <div class="info-item-left">
                                        <i class="fa-solid fa-shield-halved info-icon-large"></i>
                                        <span><?= __('profile_role') ?></span>
                                    </div>
                                    <span class="info-item-right"><?= $_SESSION['lang'] == 'fr' ? 'Parent Voyageur' : 'Parent Traveler' ?></span>
                                </div>

                                 <div class="info-row-item">
                                     <div class="info-item-left">
                                         <i class="fa-solid fa-children info-icon-large"></i>
                                         <span><?= $_SESSION['lang'] == 'fr' ? 'Enfant(s)' : 'Child(ren)' ?></span>
                                     </div>
                                     <?php if (empty($children)) { ?>
                                         <span class="info-item-right" style="color: #5e6f7a;"><?= $_SESSION['lang'] == 'fr' ? 'Aucun enfant inscrit' : 'No children registered' ?></span>
                                     <?php } else { ?>
                                         <div class="profile-children-pills">
                                             <?php foreach ($children as $c) { ?>
                                                 <a href="yourchild.php?id=<?= $c['id'] ?>" class="child-pill">
                                                     <i class="fa-solid fa-child-reaching"></i> <?= htmlspecialchars($c['nom']) ?>
                                                 </a>
                                             <?php } ?>
                                         </div>
                                     <?php } ?>
                                 </div>

                                <div class="info-row-item no-border">
                                    <div class="info-item-left">
                                        <i class="fa-solid fa-arrow-right-to-bracket info-icon-large"></i>
                                        <span><?= __('profile_last_login') ?></span>
                                    </div>
                                    <span class="info-item-right"><?= __('profile_today_at') ?> <?= date('H:i') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include './footer.php' ?>

    <!-- move top -->
    <button onclick="topFunction()" id="movetop" title="Go to top">
        <span class="fa fa-chevron-up"></span>
    </button>
    
    <script>
        // When the user scrolls down 20px from the top of the document, show the button
        window.onscroll = function () {
            scrollFunction()
        };

        function scrollFunction() {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                document.getElementById("movetop").style.display = "block";
            } else {
                document.getElementById("movetop").style.display = "none";
            }
        }

        // When the user clicks on the button, scroll to the top of the document
        function topFunction() {
            document.body.scrollTop = 0;
            document.documentElement.scrollTop = 0;
        }
    </script>
    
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