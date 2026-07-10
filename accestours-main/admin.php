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
$pdo = $dao->connexion();

// Ensure the allergy_alert column exists
try {
    $pdo->query("SELECT allergy_alert FROM childs LIMIT 1");
} catch (PDOException $e) {
    $pdo->exec("ALTER TABLE childs ADD COLUMN allergy_alert VARCHAR(500) DEFAULT NULL");
}

$msg_success = "";
$msg_error = "";

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Declare/Register a child
    if (isset($_POST['action']) && $_POST['action'] === 'declare_child') {
        $nom = trim($_POST['child_name']);
        if (!empty($nom)) {
            // Insert child with default values for tracking metrics
            $stmt = $pdo->prepare("INSERT INTO childs (nom, parentID, bruyant, curieux, créativité, L’égocentrisme, concentration, Leader, `Esprit d’équipe`, Capable, Actif, Aidant) VALUES (:nom, :parentID, 20, 80, 80, 10, 80, 70, 80, 80, 80, 80)");
            if ($stmt->execute([
                ':nom' => $nom,
                ':parentID' => $_SESSION['id']
            ])) {
                $msg_success = $_SESSION['lang'] == 'fr' ? "Votre enfant a été déclaré avec succès !" : "Your child has been declared successfully!";
            } else {
                $msg_error = $_SESSION['lang'] == 'fr' ? "Erreur lors de l'enregistrement de l'enfant." : "Error registering the child.";
            }
        } else {
            $msg_error = $_SESSION['lang'] == 'fr' ? "Veuillez saisir le nom de l'enfant." : "Please enter the child's name.";
        }
    }

    // 2. Submit allergy/emergency alert
    if (isset($_POST['action']) && $_POST['action'] === 'send_alert') {
        $child_id = (int)$_POST['child_id'];
        $alert_text = trim($_POST['allergy_alert']);
        if (empty($alert_text)) {
            $alert_text = null;
        }
        
        // Verify child belongs to parent
        $stmt = $pdo->prepare("SELECT id FROM childs WHERE id = :id AND parentID = :parentID");
        $stmt->execute([':id' => $child_id, ':parentID' => $_SESSION['id']]);
        if ($stmt->fetch()) {
            $stmt_update = $pdo->prepare("UPDATE childs SET allergy_alert = :alert WHERE id = :id");
            if ($stmt_update->execute([
                ':alert' => $alert_text,
                ':id' => $child_id
            ])) {
                $msg_success = $_SESSION['lang'] == 'fr' ? "L'alerte a été enregistrée avec succès !" : "The alert has been saved successfully!";
            } else {
                $msg_error = $_SESSION['lang'] == 'fr' ? "Erreur lors de la mise à jour de l'alerte." : "Error updating the alert.";
            }
        } else {
            $msg_error = "Enfant invalide.";
        }
    }
}

// Get the parent's children
$listChilds = $dao->getChildList();
?>
<!doctype html>
<html lang="<?= $_SESSION['lang'] ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Acces Tours - <?= __('nav_alerts') ?></title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/style-starter.css">

    <style type="text/css">
        .alerts-section {
            background: #f5f7fa;
            padding: 50px 0 80px;
            min-height: 60vh;
        }

        .alerts-container-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 30px;
            margin-top: 30px;
            align-items: stretch;
        }

        .alerts-card {
            background: #ffffff;
            border: 1px solid #eef2f5;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .alerts-title-main {
            font-family: 'Outfit', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: #0b1a20;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid #eef2f5;
            padding-bottom: 12px;
        }

        .alerts-title-main i {
            color: #40bad5;
            font-size: 20px;
        }

        .form-desc {
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            color: #5e6f7a;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-family: 'Outfit', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: #5e6f7a;
            display: block;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input {
            width: 100%;
            border: 1px solid #dde5ea;
            border-radius: 12px;
            padding: 12px 15px;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            color: #0b1a20;
            background: #f7f9fb;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            border-color: #40bad5;
            background: #ffffff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(64, 186, 213, 0.15);
        }

        .btn-submit {
            background: linear-gradient(135deg, #40bad5 0%, #038ccf 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            box-shadow: 0 4px 15px rgba(64, 186, 213, 0.25);
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(64, 186, 213, 0.4);
        }

        .banner-warning-alert {
            background: #fff5f5;
            border: 1px solid #ffe3e3;
            border-left: 5px solid #ef4444;
            border-radius: 12px;
            padding: 15px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin-bottom: 25px;
            text-align: left;
        }

        @media (max-width: 991px) {
            .alerts-container-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
        }
    </style>
</head>
<body id="home">
    <?php include './menu.php'; ?>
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
                        <li class="active editContent"><?= __('nav_alerts') ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumbs //-->

    <section class="alerts-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-4">
                    <h2 style="font-family: 'Outfit', sans-serif; font-weight: 700; color: #0b1a20; margin-bottom: 5px;">
                        <?= $_SESSION['lang'] == 'fr' ? 'Déclarations & Alertes Médicales' : 'Declarations & Medical Alerts' ?>
                    </h2>
                    <div style="width: 60px; height: 3px; background: #40bad5; margin: 15px auto 0; border-radius: 2px;"></div>
                </div>
            </div>

            <!-- Success/Error alerts -->
            <?php if (!empty($msg_success)) { ?>
                <div class="alert alert-success mb-4" style="border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 15px;"><i class="fa-solid fa-circle-check"></i> <?= $msg_success ?></div>
            <?php } ?>
            <?php if (!empty($msg_error)) { ?>
                <div class="alert alert-danger mb-4" style="border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 15px;"><i class="fa-solid fa-triangle-exclamation"></i> <?= $msg_error ?></div>
            <?php } ?>

            <div class="alerts-container-grid">
                <!-- Left Card: Declare / Add Child -->
                <div class="alerts-card">
                    <form action="" method="post" style="display: flex; flex-direction: column; justify-content: space-between; height: 100%; width: 100%;">
                        <input type="hidden" name="action" value="declare_child">
                        <div>
                            <h3 class="alerts-title-main"><i class="fa-solid fa-user-plus"></i> <?= $_SESSION['lang'] == 'fr' ? 'Déclarer un enfant' : 'Declare a Child' ?></h3>
                            <p class="form-desc">
                                <?= $_SESSION['lang'] == 'fr' 
                                    ? 'Enregistrez le prénom et le nom de votre enfant pour l\'inscrire sur le registre de suivi du voyage.' 
                                    : 'Register your child\'s full name to add them to the trip monitoring system.' ?>
                            </p>

                            <div class="form-group">
                                <label class="form-label"><?= $_SESSION['lang'] == 'fr' ? 'Nom complet de l\'enfant' : 'Child\'s Full Name' ?></label>
                                <input type="text" name="child_name" class="form-input" placeholder="ex: Ahmed Bouamir" required>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit">
                            <i class="fa-solid fa-child"></i> <?= $_SESSION['lang'] == 'fr' ? 'Enregistrer l\'enfant' : 'Save Child' ?>
                        </button>
                    </form>
                </div>

                <!-- Right Card: Submit Allergy / Medical Alert -->
                <div class="alerts-card">
                    <form action="" method="post" style="display: flex; flex-direction: column; justify-content: space-between; height: 100%; width: 100%;">
                        <input type="hidden" name="action" value="send_alert">
                        <div>
                            <h3 class="alerts-title-main"><i class="fa-solid fa-triangle-exclamation"></i> <?= $_SESSION['lang'] == 'fr' ? 'Déclarer une alerte / allergie' : 'Report an Alert / Allergy' ?></h3>
                            <p class="form-desc">
                                <?= $_SESSION['lang'] == 'fr' 
                                    ? 'Sélectionnez un enfant et indiquez les allergies ou consignes médicales d\'urgence à transmettre aux accompagnateurs.' 
                                    : 'Select a child and enter any food allergies or urgent medical instructions to forward to the travel guides.' ?>
                            </p>

                            <div class="form-group">
                                <label class="form-label"><?= $_SESSION['lang'] == 'fr' ? 'Sélectionner l\'enfant' : 'Select Child' ?></label>
                                <select name="child_id" class="form-input" required>
                                    <?php if (empty($listChilds)) { ?>
                                        <option value=""><?= $_SESSION['lang'] == 'fr' ? '-- Aucun enfant enregistré --' : '-- No registered children --' ?></option>
                                    <?php } else { ?>
                                        <?php foreach ($listChilds as $c) { ?>
                                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
                                        <?php } ?>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label"><?= $_SESSION['lang'] == 'fr' ? 'Consignes médicales / Allergies' : 'Medical Details / Allergies' ?></label>
                                <textarea name="allergy_alert" class="form-input" rows="3" placeholder="<?= $_SESSION['lang'] == 'fr' ? 'Ex: Allergique aux noix et arachides. Avoir une seringue d\'adrénaline.' : 'E.g., Allergic to tree nuts. Inhaler in backpack.' ?>" required></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit" <?= empty($listChilds) ? 'disabled style="opacity:0.5; cursor:not-allowed;"' : '' ?>>
                            <i class="fa-solid fa-paper-plane"></i> <?= $_SESSION['lang'] == 'fr' ? 'Envoyer l\'alerte' : 'Send Alert' ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include './footer.php'; ?>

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
