<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'lang.php';
require_once 'doa.php';
$dao = new DAO();
$loggedIn = isset($_SESSION['id']);
if ($loggedIn) {
    $children = $dao->getChildList();
    $notifications = $dao->getUnreadNotifications($_SESSION['id']);
    // Fetch last 3 messages from supervisors (id = 0 represent supervisors)
    $messages = $dao->getMessagesBetween($_SESSION['id'], 0);
    $messages = array_slice(array_reverse($messages), 0, 3);
}
?>
<!doctype html>
<html lang="<?= $_SESSION['lang'] ?>">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Acces Tours - Espace Parents</title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/style-starter.css">
   
    <?php if ($loggedIn) { ?>
    <style type="text/css">
        /* Dashboard Container */
        .dashboard-container {
            max-width: 1200px;
            margin: 40px auto 40px;
            padding: 20px;
            font-family: 'Outfit', sans-serif;
            color: #ffffff;
        }

        .welcome-widget {
            background: rgba(15, 39, 50, 0.6);
            border: 1px solid rgba(64, 186, 213, 0.2);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .welcome-text h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .welcome-text p {
            color: #8caec0;
            font-size: 15px;
        }

        .child-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        @media (min-width: 768px) {
            .child-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .child-card {
            background: rgba(15, 39, 50, 0.5);
            border: 1px solid rgba(64, 186, 213, 0.15);
            border-radius: 20px;
            padding: 24px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .child-card:hover {
            transform: translateY(-5px);
            border-color: rgba(64, 186, 213, 0.3);
            box-shadow: 0 15px 35px rgba(64, 186, 213, 0.15);
        }

        .child-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .child-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .child-avatar {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: rgba(64, 186, 213, 0.1);
            border: 2px solid #40bad5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #40bad5;
        }

        .child-name h3 {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
            text-transform: capitalize;
        }

        .child-name span {
            font-size: 13px;
            color: #8caec0;
        }

        .state-badge {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 50px;
            letter-spacing: 0.5px;
        }

        .state-badge.repos { background: rgba(168, 85, 247, 0.15); border: 1px solid rgba(168, 85, 247, 0.3); color: #c084fc; }
        .state-badge.activite { background: rgba(34, 197, 94, 0.15); border: 1px solid rgba(34, 197, 94, 0.3); color: #4ade80; }
        .state-badge.repas { background: rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.3); color: #60a5fa; }
        .state-badge.deplacement { background: rgba(251, 146, 60, 0.15); border: 1px solid rgba(251, 146, 60, 0.3); color: #fdba74; }

        .card-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.08);
            margin: 15px 0;
        }

        .health-section, .presence-section {
            font-size: 14px;
        }

        .section-title {
            color: #fcbf1e;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .health-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .health-item, .presence-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #c7dbe6;
        }

        .health-item i, .presence-item i {
            color: #40bad5;
            width: 16px;
            text-align: center;
        }

        .btn-view-report {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #40bad5 0%, #2fa9c4 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(64, 186, 213, 0.2);
        }

        .btn-view-report:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(64, 186, 213, 0.35);
        }

        .sidebar-widget {
            background: rgba(15, 39, 50, 0.6);
            border: 1px solid rgba(64, 186, 213, 0.2);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 25px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .widget-title {
            font-size: 18px;
            font-weight: 600;
            color: #40bad5;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(64, 186, 213, 0.15);
            padding-bottom: 8px;
        }

        .notif-item {
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .notif-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .notif-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: 14px;
        }

        .notif-time {
            font-size: 11px;
            color: #8caec0;
            font-weight: 400;
        }

        .notif-body {
            font-size: 13px;
            color: #c7dbe6;
            line-height: 1.4;
        }

        .msg-item {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .msg-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .msg-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(252, 191, 30, 0.15);
            border: 1px solid #fcbf1e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #fcbf1e;
            flex-shrink: 0;
        }

        .msg-content {
            display: flex;
            flex-direction: column;
            gap: 4px;
            width: 100%;
        }

        .msg-sender {
            font-weight: 600;
            font-size: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .msg-text {
            font-size: 13px;
            color: #c7dbe6;
            line-height: 1.4;
        }
    </style>
    <?php } ?>
    <?php if (!$loggedIn) { ?>
    <style type="text/css">
        html {
            scroll-behavior: smooth;
        }

        /* Slider backgrounds overrides with kids travel generated images */
        .w3l-main-slider .banner-view {
            background: url(assets/images/1.png) no-repeat center !important;
            background-size: cover !important;
        }
        .w3l-main-slider .banner-top1 {
            background: url(assets/images/2.png) no-repeat center !important;
            background-size: cover !important;
        }
        .w3l-main-slider .banner-top2 {
            background: url(assets/images/3.png) no-repeat center !important;
            background-size: cover !important;
        }
        .w3l-main-slider .banner-top3 {
            background: url(assets/images/4.png) no-repeat center !important;
            background-size: cover !important;
        }

        /* Slider & Banner Buttons Premium Overrides */
        .w3l-main-slider a.btn-theme2,
        .w3l-main-slider a.btn-outline-theme,
        .w3l-inner-banner-main a.btn-theme2,
        .w3l-inner-banner-main a.btn-outline-theme {
            height: 54px !important;
            line-height: 50px !important;
            padding: 0 25px !important;
            min-width: 245px !important;
            text-align: center !important;
            border-radius: 30px !important;
            font-size: 16px !important;
            font-weight: 600 !important;
            text-transform: capitalize !important;
            display: inline-block !important;
            box-sizing: border-box !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15) !important;
        }

        .w3l-main-slider a.btn-theme2,
        .w3l-inner-banner-main a.btn-theme2 {
            background-color: #40bad5 !important;
            border: 2px solid #40bad5 !important;
            color: #ffffff !important;
        }

        .w3l-main-slider a.btn-theme2:hover,
        .w3l-inner-banner-main a.btn-theme2:hover {
            background-color: #fcbf1e !important;
            border-color: #fcbf1e !important;
            color: #0b1a20 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 20px rgba(252, 191, 30, 0.4) !important;
        }

        .w3l-main-slider a.btn-outline-theme,
        .w3l-inner-banner-main a.btn-outline-theme {
            background-color: transparent !important;
            border: 2px solid #ffffff !important;
            color: #ffffff !important;
            margin-left: 15px !important;
        }

        .w3l-main-slider a.btn-outline-theme:hover,
        .w3l-inner-banner-main a.btn-outline-theme:hover {
            background-color: #ffffff !important;
            border-color: #ffffff !important;
            color: #0b1a20 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 20px rgba(255, 255, 255, 0.3) !important;
        }
        
        @media (max-width: 575px) {
            .w3l-main-slider a.btn-theme2,
            .w3l-main-slider a.btn-outline-theme,
            .w3l-inner-banner-main a.btn-theme2,
            .w3l-inner-banner-main a.btn-outline-theme {
                display: block !important;
                margin: 15px auto 0 !important;
                max-width: 260px !important;
                padding: 0 20px !important;
                text-align: center !important;
            }
            .w3l-main-slider a.btn-outline-theme,
            .w3l-inner-banner-main a.btn-outline-theme {
                margin-left: auto !important;
            }
        }

        /* Slider pagination dots position override to push them lower */
        .w3l-main-slider .owl-dots {
            bottom: 30px !important;
        }
        
        .guest-section {
            padding: 80px 0;
            font-family: 'Outfit', sans-serif;
        }
        
        .guest-section-bg1 {
            background: #ffffff;
            color: #2b3a42;
        }

        .guest-section-bg1 .section-header h2 {
            color: #0b1a20;
        }
        
        .guest-section-bg1 .section-header p {
            color: #5e6f7a;
        }
        
        .guest-section-bg1 .step-card {
            background: #ffffff;
            border: 1px solid rgba(64, 186, 213, 0.15);
            box-shadow: 0 10px 30px rgba(11, 26, 32, 0.05);
        }
        
        .guest-section-bg1 .step-card:hover {
            background: rgba(64, 186, 213, 0.03);
            border-color: rgba(64, 186, 213, 0.4);
            box-shadow: 0 15px 35px rgba(64, 186, 213, 0.15);
        }
        
        .guest-section-bg1 .step-card h3 {
            color: #0b1a20;
        }
        
        .guest-section-bg1 .step-card p {
            color: #5e6f7a;
        }

        .guest-section-bg1 .activity-card {
            background: #ffffff;
            border: 1px solid rgba(64, 186, 213, 0.15);
            box-shadow: 0 8px 25px rgba(11, 26, 32, 0.04);
        }
        
        .guest-section-bg1 .activity-card:hover {
            background: rgba(64, 186, 213, 0.03);
            border-color: rgba(64, 186, 213, 0.4);
            box-shadow: 0 12px 30px rgba(64, 186, 213, 0.12);
        }
        
        .guest-section-bg1 .activity-card h3 {
            color: #0b1a20;
        }
        
        .guest-section-bg1 .activity-card p {
            color: #5e6f7a;
        }

        .guest-section-bg2 {
            background: #0b1a20;
            color: #ffffff;
        }

        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-header h2 {
            font-size: 36px;
            font-weight: 700;
            color: #ffffff;
            position: relative;
            display: inline-block;
            padding-bottom: 15px;
        }

        .section-header h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: #40bad5;
            border-radius: 2px;
        }

        .section-header p {
            color: #8caec0;
            font-size: 16px;
            margin-top: 15px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Hero buttons styling */
        .btn-outline-theme {
            border: 2px solid #40bad5;
            color: #40bad5;
            background: transparent;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .btn-outline-theme:hover {
            background: #40bad5;
            color: #0b1a20;
            box-shadow: 0 5px 15px rgba(64, 186, 213, 0.4);
            transform: translateY(-2px);
            text-decoration: none;
        }

        /* How it works section */
        .steps-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
        }

        @media (min-width: 768px) {
            .steps-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 992px) {
            .steps-container {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .step-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(64, 186, 213, 0.1);
            border-radius: 20px;
            padding: 30px 20px;
            text-align: center;
            position: relative;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .step-card:hover {
            transform: translateY(-8px);
            border-color: rgba(64, 186, 213, 0.3);
            background: rgba(64, 186, 213, 0.05);
            box-shadow: 0 15px 35px rgba(64, 186, 213, 0.1);
        }

        .step-badge-num {
            position: absolute;
            top: -15px;
            background: #fcbf1e;
            color: #0b1a20;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 5px 15px rgba(252, 191, 30, 0.4);
        }

        .step-icon {
            width: 70px;
            height: 70px;
            background: rgba(64, 186, 213, 0.1);
            color: #40bad5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .step-card:hover .step-icon {
            background: #40bad5;
            color: #0b1a20;
            transform: scale(1.1);
        }

        .step-card h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #ffffff;
        }

        .step-card p {
            font-size: 14px;
            color: #8caec0;
            line-height: 1.5;
            margin: 0;
        }

        /* Why Choose Section */
        .features-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
        }

        @media (min-width: 768px) {
            .features-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 992px) {
            .features-container {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .feature-card {
            display: flex;
            gap: 20px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 25px;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            background: rgba(255, 255, 255, 0.04);
            border-color: rgba(64, 186, 213, 0.2);
            transform: translateY(-5px);
        }

        .feature-icon-wrapper {
            flex-shrink: 0;
        }

        .feature-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: rgba(64, 186, 213, 0.1);
            color: #40bad5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            background: #fcbf1e;
            color: #0b1a20;
        }

        .feature-content h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #ffffff;
        }

        .feature-content p {
            font-size: 14px;
            color: #8caec0;
            line-height: 1.5;
            margin: 0;
        }

        /* Activities Section */
        .activities-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        .activity-card {
            background: rgba(15, 39, 50, 0.4);
            border: 1px solid rgba(64, 186, 213, 0.1);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .activity-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #40bad5, #fcbf1e);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .activity-card:hover::before {
            opacity: 1;
        }

        .activity-card:hover {
            transform: translateY(-8px);
            border-color: rgba(64, 186, 213, 0.25);
            background: rgba(15, 39, 50, 0.7);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .activity-icon {
            width: 60px;
            height: 60px;
            background: rgba(252, 191, 30, 0.15);
            color: #fcbf1e;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 18px;
            transition: all 0.3s ease;
        }

        .activity-card:hover .activity-icon {
            background: #fcbf1e;
            color: #0b1a20;
            transform: rotate(10deg);
        }

        .activity-card h3 {
            font-size: 17px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .activity-card p {
            font-size: 13px;
            color: #8caec0;
            line-height: 1.4;
            margin: 0;
        }
    </style>
    <?php } ?>
  </head>
  <body id="home">
<?php include './menu.php' ?>
<script src="assets/js/jquery-3.3.1.min.js"></script> <!-- Common jquery plugin -->

<?php if ($loggedIn) { ?>
    <!-- 1. PARENT PORTAL HERO BANNER -->
    <section class="w3l-inner-banner-main">
        <div class="about-inner contact">
            <div class="container" style="padding-top: 100px; padding-bottom: 40px; z-index: 1; position: relative; text-align: center;">
                <div class="d-flex align-items-center justify-content-center animate__animated animate__fadeInDown" style="gap: 15px; margin-bottom: 15px;">
                    <img src="<?= htmlspecialchars($_SESSION['photo']) ?>" alt="Avatar" style="width: 50px; height: 50px; border-radius: 50%; border: 2px solid #40bad5; object-fit: cover;">
                    <h1 style="font-size: 38px; font-weight: 700; color: #ffffff !important; margin: 0; font-family: 'Outfit', sans-serif;">Bonjour, <?= htmlspecialchars($_SESSION['prenom']) ?> !</h1>
                </div>
                <p style="font-size: 16px; color: rgba(255, 255, 255, 0.9) !important; max-width: 700px; margin: 0 auto 20px; line-height: 1.6; font-family: 'Outfit', sans-serif;" class="animate__animated animate__fadeInUp">Bienvenue sur votre espace de suivi en temps réel Acces Tours.</p>
                <div class="breadcrumbs-sub">
                    <ul class="breadcrumbs-custom-path">
                        <li class="right-side propClone"><a href="index.php" class="editContent">Home <span
                                    class="fa fa-angle-right" aria-hidden="true"></span></a>
                            <p>
                        </li>
                        <li class="active editContent">Dashboard</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- PARENTS DASHBOARD -->
    <div class="dashboard-container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-xs-12">
                <h3 class="mb-4" style="font-weight: 600; font-size: 20px; color: #40bad5;"><i class="fa-solid fa-child-reaching"></i> Statut de vos enfants</h3>
                <?php if (empty($children)) { ?>
                    <div class="alert alert-info">Aucun enfant n'est actuellement rattaché à votre compte. Contactez l'administration pour plus de détails.</div>
                <?php } else { ?>
                    <div class="child-grid">
                        <?php foreach ($children as $c) {
                            $state_labels = [
                                'repos' => 'Au repos',
                                'activite' => 'En activité',
                                'repas' => 'En repas',
                                'deplacement' => 'En déplacement'
                            ];
                            $state_icons = [
                                'repos' => 'fa-moon',
                                'activite' => 'fa-palette',
                                'repas' => 'fa-utensils',
                                'deplacement' => 'fa-bus'
                            ];
                            $st = $c['current_state'];
                            $state_label = isset($state_labels[$st]) ? $state_labels[$st] : 'Inconnu';
                            $state_icon = isset($state_icons[$st]) ? $state_icons[$st] : 'fa-clock';
                        ?>
                            <div class="child-card">
                                <div>
                                    <div class="child-header">
                                        <div class="child-info">
                                            <div class="child-avatar">
                                                <i class="fa-solid fa-child"></i>
                                            </div>
                                            <div class="child-name">
                                                <h3><?= htmlspecialchars($c['nom']) ?></h3>
                                                <span>Dernier état : <?= date('H:i', strtotime($c['last_state_update'])) ?></span>
                                            </div>
                                        </div>
                                        <span class="state-badge <?= $st ?>">
                                            <i class="fa-solid <?= $state_icon ?>"></i> <?= $state_label ?>
                                        </span>
                                    </div>

                                    <div class="card-divider"></div>

                                    <div class="health-section mb-3">
                                        <div class="section-title">Santé & Repas</div>
                                        <div class="health-grid">
                                            <div class="health-item"><i class="fa-solid fa-thermometer"></i> <?= htmlspecialchars($c['health_temp']) ?>°C</div>
                                            <div class="health-item"><i class="fa-solid fa-prescription-bottle-medical"></i> Médicaments : <?= htmlspecialchars($c['health_meds']) ?></div>
                                            <div class="health-item"><i class="fa-solid fa-apple-whole"></i> Appétit : <?= htmlspecialchars($c['health_appetit']) ?></div>
                                            <div class="health-item"><i class="fa-solid fa-bed"></i> Sommeil : <?= htmlspecialchars($c['health_sommeil']) ?></div>
                                        </div>
                                    </div>

                                    <div class="card-divider"></div>

                                    <div class="presence-section">
                                        <div class="section-title">Suivi de présence (QR)</div>
                                        <div class="d-flex justify-content-between">
                                            <div class="presence-item">
                                                <i class="fa-solid fa-plane-departure"></i> Départ : 
                                                <strong style="color: #4ade80;">Validé</strong>
                                            </div>
                                            <div class="presence-item">
                                                <i class="fa-solid fa-plane-arrival"></i> Arrivée : 
                                                <strong style="color: #4ade80;">Validé</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <a href="yourchild.php?id=<?= $c['id'] ?>" class="btn-view-report">
                                    <span>Voir Rapport Détaillé</span> <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>

            <div class="col-lg-4 col-md-4 col-xs-12">
                <div class="sidebar-widget">
                    <h3 class="widget-title"><i class="fa-solid fa-bell"></i> Notifications récentes</h3>
                    <?php if (empty($notifications)) { ?>
                        <p style="color: #8caec0; font-size: 13px; font-weight: 300;">Aucune nouvelle notification.</p>
                    <?php } else {
                        foreach ($notifications as $n) { ?>
                            <div class="notif-item">
                                <div class="notif-header">
                                    <span><?= htmlspecialchars($n['title']) ?></span>
                                    <span class="notif-time"><?= date('H:i', strtotime($n['created_at'])) ?></span>
                                </div>
                                <div class="notif-body"><?= htmlspecialchars($n['message']) ?></div>
                            </div>
                        <?php }
                    } ?>
                </div>

                <div class="sidebar-widget">
                    <h3 class="widget-title"><i class="fa-solid fa-comment-dots"></i> Notes des encadrants</h3>
                    <?php if (empty($messages)) { ?>
                        <p style="color: #8caec0; font-size: 13px; font-weight: 300;">Aucun message récent.</p>
                    <?php } else {
                        foreach ($messages as $m) { ?>
                            <div class="msg-item">
                                <div class="msg-avatar"><i class="fa-solid fa-user-tie"></i></div>
                                <div class="msg-content">
                                    <div class="msg-sender">
                                        <span>Guide Accompagnateur</span>
                                        <span class="notif-time"><?= date('H:i', strtotime($m['sent_at'])) ?></span>
                                    </div>
                                    <div class="msg-text"><?= htmlspecialchars($m['message_text']) ?></div>
                                </div>
                            </div>
                        <?php }
                    } ?>
                </div>
            </div>
        </div>
    </div>
<?php } else { ?>
    <!-- MARKETING LANDING BANNER (GUEST) -->
	<section class="w3l-inner-banner-main" id="home">
		<div class="about-inner contact">
			<div class="container" style="padding-top: 140px; padding-bottom: 80px; z-index: 1; position: relative; text-align: center;">
				<h1 style="font-size: 45px; font-weight: 700; color: #ffffff !important; margin-bottom: 20px; font-family: 'Outfit', sans-serif;" class="animate__animated animate__fadeInDown"><?= __('welcome_title') ?></h1>
				<p style="font-size: 16px; color: rgba(255, 255, 255, 0.9) !important; max-width: 700px; margin: 0 auto 35px; line-height: 1.6; font-family: 'Outfit', sans-serif;" class="animate__animated animate__fadeInUp"><?= __('welcome_subtitle') ?></p>
				<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 15px;">
					<a class="btn btn-theme2" href="contact.php"><?= __('btn_enroll') ?></a>
					<a class="btn btn-outline-theme" href="#how-it-works"><?= __('btn_discover_excursions') ?></a>
				</div>
			</div>
		</div>
	</section>

    <!-- COMMENT CA FONCTIONNE -->
    <section class="guest-section guest-section-bg1" id="how-it-works">
      <div class="container">
        <div class="section-header">
          <h2><?= __('how_it_works_title') ?></h2>
        </div>
        <div class="steps-container">
          <!-- Step 1 -->
          <div class="step-card">
            <span class="step-badge-num">1</span>
            <div class="step-icon">
              <i class="fa-solid fa-route"></i>
            </div>
            <h3><?= __('how_step_1_title') ?></h3>
            <p><?= __('how_step_1_desc') ?></p>
          </div>
          <!-- Step 2 -->
          <div class="step-card">
            <span class="step-badge-num">2</span>
            <div class="step-icon">
              <i class="fa-solid fa-file-signature"></i>
            </div>
            <h3><?= __('how_step_2_title') ?></h3>
            <p><?= __('how_step_2_desc') ?></p>
          </div>
          <!-- Step 3 -->
          <div class="step-card">
            <span class="step-badge-num">3</span>
            <div class="step-icon">
              <i class="fa-solid fa-palette"></i>
            </div>
            <h3><?= __('how_step_3_title') ?></h3>
            <p><?= __('how_step_3_desc') ?></p>
          </div>
          <!-- Step 4 -->
          <div class="step-card">
            <span class="step-badge-num">4</span>
            <div class="step-icon">
              <i class="fa-solid fa-mobile-screen-button"></i>
            </div>
            <h3><?= __('how_step_4_title') ?></h3>
            <p><?= __('how_step_4_desc') ?></p>
          </div>
        </div>
      </div>
    </section>

    <!-- POURQUOI CHOISIR -->
    <section class="guest-section guest-section-bg2" id="why-choose">
      <div class="container">
        <div class="section-header">
          <h2><?= __('why_choose_title') ?></h2>
        </div>
        <div class="features-container">
          <!-- Feature 1 -->
          <div class="feature-card">
            <div class="feature-icon-wrapper">
              <div class="feature-icon">
                <i class="fa-solid fa-graduation-cap"></i>
              </div>
            </div>
            <div class="feature-content">
              <h3><?= __('why_feature_1_title') ?></h3>
              <p><?= __('why_feature_1_desc') ?></p>
            </div>
          </div>
          <!-- Feature 2 -->
          <div class="feature-card">
            <div class="feature-icon-wrapper">
              <div class="feature-icon">
                <i class="fa-solid fa-shield-halved"></i>
              </div>
            </div>
            <div class="feature-content">
              <h3><?= __('why_feature_2_title') ?></h3>
              <p><?= __('why_feature_2_desc') ?></p>
            </div>
          </div>
          <!-- Feature 3 -->
          <div class="feature-card">
            <div class="feature-icon-wrapper">
              <div class="feature-icon">
                <i class="fa-solid fa-camera-retro"></i>
              </div>
            </div>
            <div class="feature-content">
              <h3><?= __('why_feature_3_title') ?></h3>
              <p><?= __('why_feature_3_desc') ?></p>
            </div>
          </div>
          <!-- Feature 4 -->
          <div class="feature-card">
            <div class="feature-icon-wrapper">
              <div class="feature-icon">
                <i class="fa-solid fa-location-crosshairs"></i>
              </div>
            </div>
            <div class="feature-content">
              <h3><?= __('why_feature_4_title') ?></h3>
              <p><?= __('why_feature_4_desc') ?></p>
            </div>
          </div>
          <!-- Feature 5 -->
          <div class="feature-card">
            <div class="feature-icon-wrapper">
              <div class="feature-icon">
                <i class="fa-solid fa-lightbulb"></i>
              </div>
            </div>
            <div class="feature-content">
              <h3><?= __('why_feature_5_title') ?></h3>
              <p><?= __('why_feature_5_desc') ?></p>
            </div>
          </div>
          <!-- Feature 6 -->
          <div class="feature-card">
            <div class="feature-icon-wrapper">
              <div class="feature-icon">
                <i class="fa-solid fa-heart"></i>
              </div>
            </div>
            <div class="feature-content">
              <h3><?= __('why_feature_6_title') ?></h3>
              <p><?= __('why_feature_6_desc') ?></p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- NOS ACTIVITES -->
    <section class="guest-section guest-section-bg1" id="activities">
      <div class="container">
        <div class="section-header">
          <h2><?= __('our_activities_title') ?></h2>
        </div>
        <div class="activities-container">
          <!-- Drawing -->
          <div class="activity-card">
            <div class="activity-icon">
              <i class="fa-solid fa-palette"></i>
            </div>
            <h3><?= __('activity_drawing') ?></h3>
            <p><?= __('activity_drawing_desc') ?></p>
          </div>
          <!-- Educational games -->
          <div class="activity-card">
            <div class="activity-icon">
              <i class="fa-solid fa-brain"></i>
            </div>
            <h3><?= __('activity_edu_games') ?></h3>
            <p><?= __('activity_edu_games_desc') ?></p>
          </div>
          <!-- Pool -->
          <div class="activity-card">
            <div class="activity-icon">
              <i class="fa-solid fa-person-swimming"></i>
            </div>
            <h3><?= __('activity_pool') ?></h3>
            <p><?= __('activity_pool_desc') ?></p>
          </div>
          <!-- Creative workshops -->
          <div class="activity-card">
            <div class="activity-icon">
              <i class="fa-solid fa-scissors"></i>
            </div>
            <h3><?= __('activity_creative_workshops') ?></h3>
            <p><?= __('activity_creative_workshops_desc') ?></p>
          </div>
          <!-- Treasure hunt -->
          <div class="activity-card">
            <div class="activity-icon">
              <i class="fa-solid fa-map-location-dot"></i>
            </div>
            <h3><?= __('activity_treasure_hunt') ?></h3>
            <p><?= __('activity_treasure_hunt_desc') ?></p>
          </div>
          <!-- Dance -->
          <div class="activity-card">
            <div class="activity-icon">
              <i class="fa-solid fa-compact-disc"></i>
            </div>
            <h3><?= __('activity_dance') ?></h3>
            <p><?= __('activity_dance_desc') ?></p>
          </div>
          <!-- Music -->
          <div class="activity-card">
            <div class="activity-icon">
              <i class="fa-solid fa-guitar"></i>
            </div>
            <h3><?= __('activity_music') ?></h3>
            <p><?= __('activity_music_desc') ?></p>
          </div>
          <!-- Mini hike -->
          <div class="activity-card">
            <div class="activity-icon">
              <i class="fa-solid fa-compass"></i>
            </div>
            <h3><?= __('activity_mini_hike') ?></h3>
            <p><?= __('activity_mini_hike_desc') ?></p>
          </div>
          <!-- Sports games -->
          <div class="activity-card">
            <div class="activity-icon">
              <i class="fa-solid fa-volleyball"></i>
            </div>
            <h3><?= __('activity_sports_games') ?></h3>
            <p><?= __('activity_sports_games_desc') ?></p>
          </div>
          <!-- Reading -->
          <div class="activity-card">
            <div class="activity-icon">
              <i class="fa-solid fa-book-open"></i>
            </div>
            <h3><?= __('activity_reading') ?></h3>
            <p><?= __('activity_reading_desc') ?></p>
          </div>
        </div>
      </div>
    </section>
<?php } ?>

<?php include './footer.php' ?>

<button onclick="topFunction()" id="movetop" title="Go to top">
	<span class="fa fa-chevron-up"></span>
</button>
<script>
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
<script>
$(function () {
  $('.navbar-toggler').click(function () {
    $('body').toggleClass('noscroll');
  })
});
</script>
</body>
</html>
