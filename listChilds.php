<?php
if(session_status() != PHP_SESSION_ACTIVE){
    session_start();
}
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
require_once "lang.php";
require_once "doa.php";
$dao=new DAO();
$listChilds = $dao->getChildList();
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Acces Tours - <?= $_SESSION['lang'] == 'fr' ? 'Liste de mes enfants' : 'My Children List' ?></title>
    
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <link rel="stylesheet" href="assets/css/styleTable.css?v=<?= time() ?>">
</head>
<body id="home">
    <?php include './menu.php'; ?>
    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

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
                        <li class="active editContent"><?= $_SESSION['lang'] == 'fr' ? 'Mes Enfants' : 'My Children' ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumbs //-->

    <section class="children-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-4">
                    <h2 style="font-family: 'Outfit', sans-serif; font-weight: 700; color: #0b1a20; margin-bottom: 5px;">
                        <?= $_SESSION['lang'] == 'fr' ? 'Mes Enfants Inscrits' : 'My Registered Children' ?>
                    </h2>
                    <p style="font-family: 'Outfit', sans-serif; color: #8caec0; font-size: 15px; max-width: 600px; margin: 0 auto;">
                        <?= $_SESSION['lang'] == 'fr' ? 'Sélectionnez un enfant pour suivre son programme et son bilan quotidien.' : 'Select a child to monitor their program and daily evaluation.' ?>
                    </p>
                    <div style="width: 60px; height: 3px; background: #40bad5; margin: 15px auto 0; border-radius: 2px;"></div>
                </div>
            </div>

            <?php if (empty($listChilds)) { ?>
                <div class="row">
                    <div class="col-12 text-center py-5">
                        <div style="font-size: 50px; color: #dde5ea; margin-bottom: 15px;">
                            <i class="fa-solid fa-child-reaching"></i>
                        </div>
                        <p style="font-family: 'Outfit', sans-serif; color: #8caec0; font-size: 16px;">
                            <?= $_SESSION['lang'] == 'fr' ? 'Aucun enfant n\'est encore inscrit sous votre compte.' : 'No children are registered under your account yet.' ?>
                        </p>
                    </div>
                </div>
            <?php } else { ?>
                <div class="children-grid">
                    <?php foreach ($listChilds as $child) { ?>
                        <div class="child-card" onclick="selected(<?= $child['id'] ?>)">
                            <div class="child-card-icon">
                                <i class="fa-solid fa-child-reaching"></i>
                            </div>
                            <div class="child-card-info">
                                <span class="child-label"><?= $_SESSION['lang'] == 'fr' ? 'Suivi Actif' : 'Active Track' ?></span>
                                <h3 class="child-name"><?= htmlspecialchars($child['nom']) ?></h3>
                            </div>
                            <div class="child-card-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </section>

    <?php include './footer.php'; ?>

    <script>
        function selected(id) {
            window.location.href = `yourchild.php?id=${id}`;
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