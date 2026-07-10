
<!doctype html>
<html lang="en">
  <head>
   

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Go Trip a Travel Category Category Responsive Web Template| Contact :: W3layouts</title>

    <!-- Template CSS -->
    <link rel="stylesheet" type="text/css" href="plan.css">
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <link href="//fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="//fonts.googleapis.com/css2?family=Roboto:wght@300;400&display=swap" rel="stylesheet">
  </head>
  <body id="home">
<section class=" w3l-header-4 header-sticky">
  <!--header-->
  <header id="site-header" class="fixed-top">
    <div class="container">
      <nav class="navbar navbar-expand-lg navbar-dark stroke">
       <a class="navbar-brand" href="index.php">
          <span class="fa fa-map-signs"></span> Go Trip
        </a>
        <!-- if logo is image enable this   
      <a class="navbar-brand" href="#index.php">
        <img src="image-path" alt="Your logo" title="Your logo" style="height:35px;" />
      </a> -->
        <button class="navbar-toggler  collapsed bg-gradient" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon fa icon-expand fa-bars"></span>
          <span class="navbar-toggler-icon fa icon-close fa-times"></span>
          
        </button>
    
        <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
          <ul class="navbar-nav ml-lg-5">
            <li class="nav-item active">
              <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item @@about__active">
              <a class="nav-link" href="about.php">About</a>
            </li>
            <li class="nav-item @@contact__active">
              <a class="nav-link" href="contact.php">Contact</a>
            </li>
            <li class="nav-item @@contact__active">
              <a class="nav-link" href="profile.php">your profil</a>
            </li>
            <li class="nav-item @@services__active">
              <a class="nav-link" href="yourchild.php">about your child</a>
            </li>
            <li class="nav-item @@services__active">
              <a class="nav-link" href="planning.php">programme of the week</a>
            </li>
           
            <li class="nav-item @@services__active">
              <a class="nav-link" href="logout.php">log out</a>
            </li>
          </ul>
        
              <!-- //toggle switch for light and dark theme -->
      </nav>
    </div>
    </header>
  <!--/header-->
</section>
<script src="assets/js/jquery-3.3.1.min.js"></script> <!-- Common jquery plugin -->
<!--bootstrap working-->

<!--/MENU-JS-->

<!-- disable body scroll which navbar is in active -->
<!--theme switcher dark and light mode script-->
 <?php 
                                require "doa.php";
                                $dao=new DAO();
                                $produit=$dao->listerREG();
                                foreach ($produit as $produit) {
                               
                            ?> 


<!-- breadcrumbs -->
<section class="w3l-inner-banner-main">
    <div class="about-inner contact">
        <div class="breadcrumbs-sub">
            <ul class="breadcrumbs-custom-path">
                <li class="right-side propClone"><a href="index.php" class="editContent">Home <span class="fa fa-angle-right" aria-hidden="true"></span></a> <p></li>
                <li class="active editContent">
                    Contact</li>
            </ul>
            </div>
</div>
</div>
</section>
<!-- breadcrumbs //-->
<section class="w3l-contact-info-main" id="contact">
    <div class="contact-sec editContent">
        <div class="container">

       

 <div class="timeline">

    <ul>
      <li>
        <span>3rd January 2020</span>
        <div class="content">
          <h3>What Is Lorem Ipsum?</h3>
          <p>
            <?php echo $produit[0]; ?>
          </p>
        </div>
      </li>
      <li>
        <span>21st Jun 2019</span>
        <div class="content">
          <h3>What Is Lorem Ipsum?</h3>
          <p>
            <?php echo $produit[1]; ?>
            <?php echo $produit[4]; ?>
          </p>
        </div>
      </li>
      <li>
        <span>15th April 2018</span>
        <div class="content">
          <h3>What Is Lorem Ipsum?</h3>
          <p>
             <?php echo $produit[2]; ?>
          </p>
        </div>
      </li>
      <li>
        <span>22nd Mars 2017</span>
        <div class="content">
          <h3>What Is Lorem Ipsum?</h3>
          <p>
             <?php echo $produit[3]; ?>
          </p>
        </div>
      </li>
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
  <?php } ?>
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













