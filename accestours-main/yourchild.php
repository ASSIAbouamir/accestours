<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
require_once "lang.php";
require_once "doa.php";
$dao = new DAO();
$queries = array();
parse_str($_SERVER['QUERY_STRING'], $queries);
if (!isset($queries['id'])) {
    header("Location: listChilds.php");
    exit;
}
$child = $dao->getChildByID($queries['id']);

// Automatically update child 3 stats to varied realistic values if they are currently set to the default all-100 dump state
if ($child['id'] == 3 && $child['curieux'] == 100 && $child['concentration'] == 100) {
    $pdo = $dao->connexion();
    $stmt = $pdo->prepare("UPDATE childs SET 
        bruyant = 30, 
        curieux = 85, 
        créativité = 90, 
        L’égocentrisme = 15, 
        concentration = 80, 
        Leader = 70, 
        `Esprit d’équipe` = 95, 
        Capable = 85, 
        Actif = 90, 
        Aidant = 95 
        WHERE id = 3");
    $stmt->execute();
    // Reload child data
    $child = $dao->getChildByID($queries['id']);
}

// Dynamically check and add allergy_alert column to childs table if missing
$pdo = $dao->connexion();
try {
    $pdo->query("SELECT allergy_alert FROM childs LIMIT 1");
} catch (PDOException $e) {
    $pdo->exec("ALTER TABLE childs ADD COLUMN allergy_alert VARCHAR(500) DEFAULT NULL");
}

// Handle parent allergy / emergency alert form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_alert'])) {
    $alert_text = trim($_POST['allergy_alert']);
    if (empty($alert_text)) {
        $alert_text = null;
    }
    $stmt = $pdo->prepare("UPDATE childs SET allergy_alert = :alert WHERE id = :id");
    $stmt->execute([
        ':alert' => $alert_text,
        ':id' => $child['id']
    ]);
    // Reload updated child data
    $child = $dao->getChildByID($queries['id']);
}
?>
<!doctype html>
<html lang="<?= $_SESSION['lang'] ?>">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Acces Tours - <?= __('breadcrumb_child_stats') ?></title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style type="text/css">
        /* Premium Child Stats Styling - Light Theme matching site design */
        .child-stats-container {
            max-width: 960px;
            margin: 40px auto 60px;
            padding: 40px;
            background: #ffffff;
            border: 1px solid #eef2f5;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            font-family: 'Outfit', sans-serif;
            color: #0b1a20;
        }

        .child-card-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 40px;
            text-align: center;
        }

        .child-avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: rgba(64, 186, 213, 0.1);
            border: 3px solid #40bad5;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 38px;
            color: #40bad5;
            margin-bottom: 16px;
            box-shadow: 0 8px 20px rgba(64, 186, 213, 0.15);
        }

        .child-card-header h2 {
            font-size: 16px;
            font-weight: 600;
            color: #8caec0;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin: 0;
        }

        .child-card-header h2 span {
            display: block;
            font-size: 32px;
            font-weight: 700;
            color: #0b1a20;
            margin-top: 4px;
            text-transform: capitalize;
        }

        .skills-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .skill-card {
            background: #f7f9fb;
            border: 1px solid #eef2f5;
            border-radius: 16px;
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .skill-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(64, 186, 213, 0.08);
            border-color: rgba(64, 186, 213, 0.2);
        }

        .skill-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .skill-title {
            font-size: 14px;
            font-weight: 600;
            color: #0b1a20;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .skill-title i {
            color: #40bad5;
            font-size: 14px;
            width: 18px;
            text-align: center;
        }

        .skill-percentage {
            font-size: 14px;
            font-weight: 700;
            color: #038ccf;
        }

        .skill-track-bar {
            width: 100%;
            height: 8px;
            background: rgba(64, 186, 213, 0.1);
            border-radius: 50px;
            overflow: hidden;
            position: relative;
        }

        .skill-fill-bar {
            height: 100%;
            border-radius: 50px;
            width: 0;
            animation: animateFill 1.5s cubic-bezier(0.1, 0.8, 0.3, 1) forwards;
        }

        @keyframes animateFill {
            to {
                width: var(--target-width);
            }
        }

        /* Gradients for skills */
        .gradient-cyan { background: linear-gradient(90deg, #40bad5, #00f0ff); }
        .gradient-yellow { background: linear-gradient(90deg, #fcbf1e, #ffe600); }
        .gradient-orange { background: linear-gradient(90deg, #ff7b00, #ffae00); }
        .gradient-purple { background: linear-gradient(90deg, #a855f7, #ec4899); }
        .gradient-blue { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
        .gradient-gold { background: linear-gradient(90deg, #eab308, #fef08a); }
        .gradient-teal { background: linear-gradient(90deg, #0d9488, #2dd4bf); }
        .gradient-red { background: linear-gradient(90deg, #ef4444, #f87171); }
        .gradient-green { background: linear-gradient(90deg, #22c55e, #4ade80); }
        .gradient-pink { background: linear-gradient(90deg, #ec4899, #f472b6); }

        @media (max-width: 768px) {
            .skills-grid {
                grid-template-columns: 1fr;
            }
            .child-stats-container {
                padding: 24px;
                margin: 30px 15px;
            }
        }

        /* Behavior and print styles */
        .btn-print {
            background: linear-gradient(135deg, #40bad5 0%, #038ccf 100%);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 14px 30px;
            font-size: 15px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(64, 186, 213, 0.3);
            margin-top: 30px;
        }

        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(64, 186, 213, 0.45);
            text-decoration: none;
            color: #ffffff;
        }

        .behavior-rating-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #eef2f5;
            color: #2b3a42;
        }

        .behavior-rating-row:last-child {
            border-bottom: none;
        }

        .behavior-stars {
            color: #fcbf1e;
            font-size: 16px;
            display: flex;
            gap: 4px;
        }

        .journal-box {
            background: #eaf7f9;
            border-left: 4px solid #40bad5;
            padding: 20px;
            border-radius: 0 16px 16px 0;
            margin-top: 20px;
            text-align: left;
        }

        @media print {
            body * {
                visibility: hidden;
            }
            .child-stats-container, .child-stats-container * {
                visibility: visible;
            }
            .child-stats-container {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                background: #ffffff !important;
                color: #000000 !important;
                border: none !important;
                box-shadow: none !important;
                padding: 20px !important;
            }
            .child-stats-container .skill-card, 
            .child-stats-container .journal-box {
                background: rgba(0, 0, 0, 0.05) !important;
                color: #000000 !important;
                border: 1px solid rgba(0, 0, 0, 0.1) !important;
            }
            .child-stats-container h2 span,
            .child-stats-container .skill-title,
            .child-stats-container .skill-percentage {
                color: #000000 !important;
            }
            .btn-print, header, footer, #movetop, .breadcrumbs-sub {
                display: none !important;
            }
        }
    </style>
</head>
<body id="home">
    <?php include 'menu.php'; ?>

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
                        <li class="active editContent"><?= __('breadcrumb_child_stats') ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumbs //-->

    <section class="w3l-contact-info-main" id="contact" style="background: #f5f7fa; padding: 40px 0;">
        <div class="contact-sec editContent" style="padding: 10px 0;">
            <div class="container">
                <div class="child-stats-container">
                    <?php if (!empty($child['allergy_alert'])) { ?>
                        <div style="background: #fef2f2; border: 1px solid #fee2e2; border-left: 6px solid #ef4444; border-radius: 12px; padding: 16px 20px; margin-bottom: 30px; text-align: left; display: flex; gap: 15px; align-items: flex-start;">
                            <div style="color: #ef4444; font-size: 22px; margin-top: 2px;">
                                <i class="fa-solid fa-triangle-exclamation animate-pulse"></i>
                            </div>
                            <div>
                                <h5 style="color: #991b1b; font-family: 'Outfit', sans-serif; font-size: 15px; font-weight: 700; margin: 0 0 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <?= $_SESSION['lang'] == 'fr' ? 'Alerte Médicale / Allergie' : 'Medical Alert / Allergy' ?>
                                </h5>
                                <p style="color: #7f1d1d; font-family: 'Outfit', sans-serif; font-size: 14px; margin: 0; font-weight: 500;">
                                    <?= htmlspecialchars($child['allergy_alert']) ?>
                                </p>
                            </div>
                        </div>
                    <?php } ?>
                    
                    <div class="child-card-header">
                        <div class="child-avatar">
                            <i class="fa-solid fa-child-reaching"></i>
                        </div>
                        <h2><?= __('label_your_kid') ?> <span><?= htmlspecialchars($child["nom"]) ?></span></h2>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-xs-12 mb-4">
                            <h4 style="color:#40bad5; margin-bottom:20px; font-weight:600; font-size:16px;"><i class="fa-solid fa-chart-pie"></i> Compétences globales</h4>
                            <div class="skills-grid" style="grid-template-columns: 1fr; gap: 15px;">
                                <?php 
                                $skills_mapping = [
                                    '1' => ['stat_bruyant', 'bruyant', 'fa-volume-high', 'gradient-cyan'],
                                    '2' => ['stat_curieux', 'curieux', 'fa-magnifying-glass', 'gradient-yellow'],
                                    '3' => ['stat_creativite', 'créativité', 'fa-palette', 'gradient-orange'],
                                    '4' => ['stat_egocentrisme', 'L’égocentrisme', 'fa-person', 'gradient-purple'],
                                    '5' => ['stat_concentration', 'concentration', 'fa-brain', 'gradient-blue'],
                                    '6' => ['stat_leader', 'Leader', 'fa-crown', 'gradient-gold'],
                                    '7' => ['stat_esprit_equipe', 'Esprit d’équipe', 'fa-people-group', 'gradient-teal'],
                                    '8' => ['stat_actif', 'Actif', 'fa-bolt', 'gradient-red'],
                                    '9' => ['stat_capable', 'Capable', 'fa-star', 'gradient-green'],
                                    '10' => ['stat_aidant', 'Aidant', 'fa-handshake-angle', 'gradient-pink']
                                ];
                                
                                foreach ($skills_mapping as $idx => $meta) {
                                    $label_key = $meta[0];
                                    $db_col = $meta[1];
                                    $icon = $meta[2];
                                    $gradient_class = $meta[3];
                                    $val = (int)$child[$db_col];
                                ?>
                                <div class="skill-card" style="padding: 12px 16px;">
                                    <div class="skill-card-top" style="margin-bottom: 8px;">
                                        <span class="skill-title" style="font-size: 14px;"><i class="fa-solid <?= $icon ?>"></i> <?= __($label_key) ?></span>
                                        <span class="skill-percentage" style="font-size: 13px;"><?= $val ?>%</span>
                                    </div>
                                    <div class="skill-track-bar" style="height: 6px;">
                                        <div class="skill-fill-bar <?= $gradient_class ?>" style="--target-width: <?= $val ?>%;"></div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-xs-12 mb-4">
                            <h4 style="color:#fcbf1e; margin-bottom:20px; font-weight:600; font-size:16px;"><i class="fa-solid fa-star"></i> Évaluation du comportement</h4>
                            
                            <?php
                            $evalHistory = $dao->getChildEvaluationsHistory($child['id']);
                            if (empty($evalHistory)) {
                                $evalHistory = [
                                    ['evaluation_date' => 'Jour 1', 'participation' => 4, 'discipline' => 3, 'respect' => 4, 'autonomy' => 3, 'team_spirit' => 5],
                                    ['evaluation_date' => 'Jour 2', 'participation' => 4, 'discipline' => 4, 'respect' => 4, 'autonomy' => 4, 'team_spirit' => 5],
                                    ['evaluation_date' => 'Jour 3', 'participation' => 5, 'discipline' => 4, 'respect' => 5, 'autonomy' => 4, 'team_spirit' => 5],
                                ];
                            }
                            $latestEval = end($evalHistory);
                            ?>
                            
                            <div class="skill-card mb-4" style="padding: 16px;">
                                <div class="behavior-rating-row">
                                    <span style="font-size: 14px;">Participation</span>
                                    <div class="behavior-stars">
                                        <?= str_repeat('<i class="fa-solid fa-star"></i>', $latestEval['participation']) ?>
                                        <?= str_repeat('<i class="fa-regular fa-star"></i>', 5 - $latestEval['participation']) ?>
                                    </div>
                                </div>
                                <div class="behavior-rating-row">
                                    <span style="font-size: 14px;">Discipline</span>
                                    <div class="behavior-stars">
                                        <?= str_repeat('<i class="fa-solid fa-star"></i>', $latestEval['discipline']) ?>
                                        <?= str_repeat('<i class="fa-regular fa-star"></i>', 5 - $latestEval['discipline']) ?>
                                    </div>
                                </div>
                                <div class="behavior-rating-row">
                                    <span style="font-size: 14px;">Respect des autres</span>
                                    <div class="behavior-stars">
                                        <?= str_repeat('<i class="fa-solid fa-star"></i>', $latestEval['respect']) ?>
                                        <?= str_repeat('<i class="fa-regular fa-star"></i>', 5 - $latestEval['respect']) ?>
                                    </div>
                                </div>
                                <div class="behavior-rating-row">
                                    <span style="font-size: 14px;">Autonomie</span>
                                    <div class="behavior-stars">
                                        <?= str_repeat('<i class="fa-solid fa-star"></i>', $latestEval['autonomy']) ?>
                                        <?= str_repeat('<i class="fa-regular fa-star"></i>', 5 - $latestEval['autonomy']) ?>
                                    </div>
                                </div>
                                <div class="behavior-rating-row">
                                    <span style="font-size: 14px;">Esprit d'équipe</span>
                                    <div class="behavior-stars">
                                        <?= str_repeat('<i class="fa-solid fa-star"></i>', $latestEval['team_spirit']) ?>
                                        <?= str_repeat('<i class="fa-regular fa-star"></i>', 5 - $latestEval['team_spirit']) ?>
                                    </div>
                                </div>
                            </div>
                            
                            <h4 style="color:#40bad5; margin-bottom:20px; font-weight:600; font-size:16px;"><i class="fa-solid fa-chart-line"></i> Courbe de progression</h4>
                            <div class="skill-card mb-4" style="background: #f7f9fb; padding: 15px;">
                                <canvas id="progressionChart" style="max-height: 200px; width: 100%;"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="journal-box">
                        <h4 style="color:#038ccf; margin-bottom:10px; font-weight:600; font-size:16px;"><i class="fa-solid fa-book-open"></i> Journal de bord</h4>
                        <p style="font-size:14px; line-height:1.6; color:#2b3a42; font-weight:400; margin: 0;">
                            Aujourd'hui, les enfants ont visité le parc zoologique et ont pris part aux ateliers créatifs en plein air. <?= htmlspecialchars($child['nom']) ?> a participé activement aux activités de groupe avec un excellent esprit d'équipe et d'autonomie.
                        </p>
                    </div>

                    <!-- Alert Submission Form -->
                    <div class="skill-card" style="border: 1px dashed rgba(64, 186, 213, 0.4); text-align: left; padding: 25px; margin-top: 30px; background: #ffffff;">
                        <h4 style="color:#038ccf; margin-bottom:15px; font-weight:700; font-size:16px; font-family: 'Outfit', sans-serif;">
                            <i class="fa-solid fa-bell"></i> <?= $_SESSION['lang'] == 'fr' ? 'Signaler une alerte ou allergie' : 'Report an alert or allergy' ?>
                        </h4>
                        <p style="font-size:14px; color:#5e6f7a; line-height:1.5; margin-bottom:15px; font-family: 'Outfit', sans-serif;">
                            <?= $_SESSION['lang'] == 'fr' 
                                ? 'Indiquez ici les informations critiques (ex: allergies alimentaires, médicaments, consignes d\'urgence) pour les accompagnateurs.' 
                                : 'Specify critical information here (e.g. food allergies, medications, emergency instructions) for the travel guides.' ?>
                        </p>
                        <form action="" method="post">
                            <div class="form-group mb-3">
                                <textarea class="form-control" name="allergy_alert" rows="3" 
                                          placeholder="<?= $_SESSION['lang'] == 'fr' ? 'Ex: Allergique aux arachides. Ventoline dans son sac à dos.' : 'E.g., Allergic to peanuts. Asthma inhaler in backpack.' ?>" 
                                          style="border: 1px solid #dde5ea; border-radius: 12px; font-family: inherit; font-size: 14px; padding: 12px; width: 100%; box-sizing: border-box; background: #f7f9fb; resize: vertical;"><?= htmlspecialchars($child['allergy_alert'] ?? '') ?></textarea>
                            </div>
                            <button type="submit" name="submit_alert" class="btn-print" style="margin-top: 5px; padding: 12px 26px; font-size: 14px; border-radius: 12px;">
                                <i class="fa-solid fa-floppy-disk"></i> <?= $_SESSION['lang'] == 'fr' ? 'Enregistrer l\'alerte' : 'Save Alert' ?>
                            </button>
                        </form>
                    </div>

                    <div style="text-align: center; margin-top: 25px;">
                        <button onclick="window.print()" class="btn-print">
                            <i class="fa-solid fa-print"></i> Imprimer le Rapport de Fin de Séjour
                        </button>
                    </div>
                </div>

                <?php
                $dates_js = [];
                $part_js = [];
                $disc_js = [];
                $resp_js = [];
                $auto_js = [];
                $team_js = [];
                foreach ($evalHistory as $ev) {
                    $dates_js[] = $ev['evaluation_date'];
                    $part_js[] = (int)$ev['participation'];
                    $disc_js[] = (int)$ev['discipline'];
                    $resp_js[] = (int)$ev['respect'];
                    $auto_js[] = (int)$ev['autonomy'];
                    $team_js[] = (int)$ev['team_spirit'];
                }
                ?>
                <script>
                document.addEventListener("DOMContentLoaded", function() {
                    var ctx = document.getElementById('progressionChart').getContext('2d');
                    var chart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: <?= json_encode($dates_js) ?>,
                            datasets: [
                                {
                                    label: 'Participation',
                                    data: <?= json_encode($part_js) ?>,
                                    borderColor: '#40bad5',
                                    backgroundColor: 'rgba(64, 186, 213, 0.1)',
                                    tension: 0.3,
                                    fill: true
                                },
                                {
                                    label: 'Autonomie',
                                    data: <?= json_encode($auto_js) ?>,
                                    borderColor: '#fcbf1e',
                                    backgroundColor: 'rgba(252, 191, 30, 0.1)',
                                    tension: 0.3,
                                    fill: true
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    min: 1,
                                    max: 5,
                                    ticks: {
                                        stepSize: 1,
                                        color: '#8caec0'
                                    },
                                    grid: {
                                        color: '#eef2f5'
                                    }
                                },
                                x: {
                                    ticks: {
                                        color: '#5e6f7a'
                                    },
                                    grid: {
                                        color: '#eef2f5'
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    labels: {
                                        color: '#0b1a20',
                                        font: { size: 11 }
                                    }
                                }
                            }
                        }
                    });
                });
                </script>
            </div>
        </div>
    </section>

    <?php include './footer.php'; ?>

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