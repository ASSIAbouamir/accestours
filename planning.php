<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
?>
<!--
   Author: W3layouts
   Author URL: http://w3layouts.com

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<title>Acces Tours - Programme de la semaine</title>

<!-- Template CSS -->
<link rel="stylesheet" href="assets/css/style-starter.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
</head>

<body id="home">
    <?php include './menu.php' ?>    

    <script src="assets/js/jquery-3.3.1.min.js"></script> <!-- Common jquery plugin -->
    <!--bootstrap working-->

    <!--/MENU-JS-->

    <!-- disable body scroll which navbar is in active -->
    <!--theme switcher dark and light mode script-->



    <!-- breadcrumbs -->
    <section class="w3l-inner-banner-main">
        <div class="about-inner contact">
            <div class="breadcrumbs-sub">
                <ul class="breadcrumbs-custom-path">
                    <li class="right-side propClone"><a href="index.php" class="editContent">Home <span
                                class="fa fa-angle-right" aria-hidden="true"></span></a>
                        <p>
                    </li>
                    <li class="active editContent">
                    Programme Of The Week</li>
                </ul>
            </div>
        </div>
        </div>
    </section>
    <!-- breadcrumbs //-->
    <section class="w3l-contact-info-main" id="contact" style="background: #f5f7fa; padding: 40px 0;">
        <div class="contact-sec editContent" style="padding: 10px 0;">
            <div class="container">
                <link rel="stylesheet" type="text/css" href="planning.css?v=<?= time() ?>">
                <main class="site-wrapper">
                    <div class="pt-table desktop-768">
                        <div class="pt-tablecell page-home relative">
                            <div class="container">
                                <?php
                                $isEn = (isset($_SESSION['lang']) && $_SESSION['lang'] == 'en');
                                $sidebar_title = $isEn ? 'Kids Club & Tips' : 'Club Infos & Astuces';
                                $tip_title = $isEn ? 'Tip of the Day' : 'Conseil du Jour';
                                $tip_content = $isEn ? 'Make sure your kids have comfortable clothing and sunscreen for outdoor field trips.' : 'Assurez-vous que vos enfants portent des vêtements confortables et de la crème solaire lors des sorties en plein air.';
                                $stats_title = $isEn ? 'Club Overview' : 'Statistiques du Club';
                                $stat_animators = $isEn ? 'Certified Animators' : 'Animateurs Certifiés';
                                $stat_ratio = $isEn ? 'Supervision Ratio' : 'Ratio d\'encadrement';
                                $stat_ratio_val = $isEn ? '1 guide / 4 kids' : '1 guide / 4 enfants';
                                $stat_status = $isEn ? 'Daycare Status' : 'Statut du Club';
                                $stat_status_val = $isEn ? 'Active & Secure' : 'Actif & Sécurisé';
                                ?>
                                <div class="row">
                                    <div class="col-lg-8 col-md-7 col-xs-12">
                                        <div class="hexagon-menu clear">
                                            <?php foreach (array('monday','tuesday','wednesday','thursday','friday','saturday','sunday') as $day) { ?>
                                            <div class="hexagon-item">
                                                <div class="hex-item">
                                                    <div></div>
                                                    <div></div>
                                                    <div></div>
                                                </div>
                                                <div class="hex-item">
                                                    <div></div>
                                                    <div></div>
                                                    <div></div>
                                                </div>
                                                <a class="hex-content" href="time.php?day=<?php echo $day ?>">
                                                    <span class="hex-content-inner">
                                                        <span class="title">
                                                            <h4> <?=__('day_' . $day) ?> </h4>
                                                        </span>
                                                    </span>
                                                </a>
                                            </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-4 col-md-5 col-xs-12">
                                        <div class="program-sidebar" style="margin-top: 40px;">
                                            <h3 class="sidebar-title"><i class="fa-solid fa-circle-info"></i> <?php echo $sidebar_title; ?></h3>
                                            <div class="sidebar-card">
                                                <h5><i class="fa-solid fa-lightbulb"></i> <?php echo $tip_title; ?></h5>
                                                <p><?php echo $tip_content; ?></p>
                                            </div>
                                            <div class="sidebar-card">
                                                <h5><i class="fa-solid fa-chart-simple"></i> <?php echo $stats_title; ?></h5>
                                                <div class="sidebar-stat-row">
                                                    <span><?php echo $stat_animators; ?></span>
                                                    <strong>4</strong>
                                                </div>
                                                <div class="sidebar-stat-row">
                                                    <span><?php echo $stat_ratio; ?></span>
                                                    <strong><?php echo $stat_ratio_val; ?></strong>
                                                </div>
                                                <div class="sidebar-stat-row">
                                                    <span><?php echo $stat_status; ?></span>
                                                    <strong style="color: #22c55e;"><i class="fa-solid fa-shield-halved"></i> <?php echo $stat_status_val; ?></strong>
                                                </div>
                                            </div>
                                            
                                            <div class="sidebar-card">
                                                <h5><i class="fa-solid fa-map-location-dot"></i> Localisation du groupe</h5>
                                                <div id="map" style="height: 180px; border-radius: 12px; margin-bottom: 12px; border: 1px solid rgba(64, 186, 213, 0.2);"></div>
                                                <div style="font-size: 13px; color: #8caec0; line-height: 1.4;">
                                                    <div><strong>Dernier lieu :</strong> Marrakech (Souks)</div>
                                                    <div><strong>Mise à jour :</strong> Il y a 10 min</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                </main>







        </div>

        </div>
        </div>
        <?php include './footer.php' ?>


        <!-- move top -->
        <button onclick="topFunction()" id="movetop" title="Go to top">
            <span class="fa fa-chevron-up"></span>
        </button>
        <script>
            function getDayPlanning(day) {
                alert(day);
            }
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
        <!-- /move top -->
        <script>
            $(window).on("scroll", function () {
                var scroll = $(window).scrollTop();

                if (scroll >= 80) {
                    $("#site-header").addClass("nav-fixed");
                } else {
                    $("#site-header").removeClass("nav-fixed");
                }
            });

            //Main navigation Active Class Add Remove
            $(".navbar-toggler").on("click", function () {
                $("header").toggleClass("active");
            });
            $(document).on("ready", function () {
                if ($(window).width() > 991) {
                    $("header").removeClass("active");
                }
                $(window).on("resize", function () {
                    if ($(window).width() > 991) {
                        $("header").removeClass("active");
                    }
                });
            });
        </script>
        <!--//MENU-JS-->
        <!-- disable body scroll which navbar is in active -->
        <script>
            $(function () {
                $('.navbar-toggler').click(function () {
                    $('body').toggleClass('noscroll');
                });
            });
        </script>
        <!-- Leaflet Map Initialization -->
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var map = L.map('map', {zoomControl: false}).setView([31.6295, -7.9811], 13);
                
                L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                    maxZoom: 20
                }).addTo(map);
                
                var customIcon = L.divIcon({
                    html: '<i class="fa-solid fa-location-pin" style="font-size: 24px; color: #40bad5; text-shadow: 0 0 8px rgba(64, 186, 213, 0.6);"></i>',
                    iconSize: [24, 24],
                    iconAnchor: [12, 24],
                    className: 'custom-div-icon'
                });
                
                L.marker([31.6295, -7.9811], {icon: customIcon}).addTo(map)
                    .bindPopup('<b style="color:#071319">Position du Groupe</b><br><span style="color:#071319;font-size:12px;">Souks de Marrakech</span>')
                    .openPopup();
            });
        </script>
</body>
</html>