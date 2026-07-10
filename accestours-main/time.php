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
if (!isset($queries['day'])) {
    header("Location: planning.php");
    exit;
}
$planings = $dao->getPlanning($queries['day']);
?>
<!doctype html>
<html lang="<?= $_SESSION['lang'] ?>">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Acces Tours - <?= __('breadcrumb_activities') ?></title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <link rel="stylesheet" type="text/css" href="plan.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                    <li class="active editContent">
                        <?= __('breadcrumb_activities') ?> - <?= __('day_' . strtolower(trim($queries['day']))) ?>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumbs //-->
<section class="w3l-contact-info-main" id="contact" style="background: #f5f7fa; padding: 40px 0;">
    <div class="contact-sec editContent" style="padding: 10px 0;">
        <div class="container">

       

  <div class="timeline">
     <ul>
 <?php foreach ($planings as $planing) { 
     $st = isset($planing['status']) ? $planing['status'] : 'prevue';
     $status_html = '';
     if ($st == 'terminee') {
         $status_html = '<span style="float: right; color: #22c55e; font-weight: 600; font-size: 13px;"><i class="fa-solid fa-circle-check"></i> Terminée</span>';
     } elseif ($st == 'en_cours') {
         $status_html = '<span style="float: right; color: #40bad5; font-weight: 600; font-size: 13px;"><i class="fa-solid fa-spinner fa-spin"></i> En cours</span>';
     } else {
         $status_html = '<span style="float: right; color: #038ccf; font-weight: 600; font-size: 13px;"><i class="fa-solid fa-hourglass-start"></i> Programmée</span>';
     }
     $t_start = isset($planing['time_start']) ? $planing['time_start'] : '09:00:00';
     $t_end = isset($planing['time_end']) ? $planing['time_end'] : '17:00:00';
     $time_str = date('H:i', strtotime($t_start)) . ' - ' . date('H:i', strtotime($t_end));
 ?>
         <li>
         <span><i class="fa-solid fa-clock"></i> <?= $time_str; ?></span>
         <?= $status_html ?>
         <div class="content" style="margin-top: 10px;">
           <h3><?= htmlspecialchars($planing['name']);?></h3>
           <p>
             <i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($planing['place']);?>
           </p>
         </div>
       </li>
 <?php } ?>
     </ul>
   </div>
    </div>
            </div>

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
  })
});
</script>
</body>

</html>