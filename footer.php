<?php
$isLoggedIn = isset($_SESSION['id']);
$childrenLink = $isLoggedIn ? 'listChilds.php' : 'login.php';
$programLink = $isLoggedIn ? 'planning.php' : 'login.php';
$profileLink = $isLoggedIn ? 'profile.php' : 'login.php';
$alertsLink = $isLoggedIn ? 'admin.php' : 'login.php';
$aboutLink = 'about.php';
$contactLink = 'contact.php';
?>
<!-- FontAwesome for Footer Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style type="text/css">
/* Footer Premium Styling */
.w3l-footer-29-main {
    background: #0b1a20 !important;
    border-top: 1px solid rgba(64, 186, 213, 0.15);
    font-family: 'Outfit', sans-serif;
    color: #8caec0;
    padding-top: 20px;
}

.footer-29 h2.footer-title-29, 
.footer-29 h6.footer-title-29 {
    color: #ffffff !important;
    font-size: 18px !important;
    font-weight: 600 !important;
    margin-bottom: 25px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    position: relative;
    padding-bottom: 8px;
}

.footer-29 h2.footer-title-29::after,
.footer-29 h6.footer-title-29::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 35px;
    height: 2px;
    background: #40bad5;
}

.footer-29 ul li {
    margin-bottom: 12px !important;
}

.footer-29 ul li a {
    color: #8caec0 !important;
    font-size: 14px !important;
    transition: all 0.3s ease !important;
    display: inline-block;
    text-decoration: none !important;
}

.footer-29 ul li a:hover {
    color: #40bad5 !important;
    transform: translateX(5px);
}

.footer-29 p {
    font-size: 14px !important;
    line-height: 1.6 !important;
    color: #8caec0 !important;
}

.footer-29 span.fa, 
.footer-29 span.fa-solid, 
.footer-29 span.fa-brands,
.footer-29 i.fa, 
.footer-29 i.fa-solid, 
.footer-29 i.fa-brands {
    color: #40bad5 !important;
    margin-right: 10px !important;
    font-size: 14px !important;
    width: 18px;
    text-align: center;
}

/* Social icons styling */
.main-social-footer-29 {
    margin-top: 25px !important;
    display: flex;
    gap: 12px;
}

.main-social-footer-29 a {
    width: 36px;
    height: 36px;
    background: rgba(255, 255, 255, 0.03) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    border-radius: 50% !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.3s ease !important;
    text-decoration: none !important;
    line-height: 1 !important;
}

.main-social-footer-29 a span,
.main-social-footer-29 a i {
    margin: 0 !important;
    margin-right: 0 !important;
    padding: 0 !important;
    color: #ffffff !important;
    font-size: 15px !important;
    display: inline-block !important;
    line-height: 1 !important;
    text-align: center !important;
    width: auto !important;
}

.main-social-footer-29 a.facebook:hover { background: #1877f2 !important; border-color: #1877f2 !important; }
.main-social-footer-29 a.twitter:hover { background: #1da1f2 !important; border-color: #1da1f2 !important; }
.main-social-footer-29 a.instagram:hover { background: #e1306c !important; border-color: #e1306c !important; }
.main-social-footer-29 a.whatsapp:hover { background: #25d366 !important; border-color: #25d366 !important; }
.main-social-footer-29 a.linkedin:hover { background: #0077b5 !important; border-color: #0077b5 !important; }

/* Photo gallery */
.images-col {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 8px !important;
}

.images-col a img {
    border-radius: 8px !important;
    transition: all 0.3s ease !important;
    border: 1px solid rgba(255, 255, 255, 0.05);
}

.images-col a:hover img {
    transform: scale(1.08);
    border-color: #40bad5;
}

/* Footer bottom */
.bottom-copies {
    border-top: 1px solid rgba(255, 255, 255, 0.05) !important;
    margin-top: 40px !important;
    padding-top: 25px !important;
}

.copy-footer-29 {
    font-size: 13px !important;
    color: #5e6f7a !important;
}
</style>

<section class="w3l-footer-29-main">
	<div class="footer-29 py-5 ">
		<div class="container">
			<div class="grid-col-4 footer-top-29">
				<div class="footer-list-29 footer-1">
					<h2 class="footer-title-29"><?= __('footer_contact_title') ?></h2>
					<ul>
						<li>
							<p><i class="fa-solid fa-location-dot"></i> Maroc, Rue ibn Aicha imm, bella appt N 2, Marrakech</p>
						</li>
						<li>
							<a href="tel:+212-524-449-228"><i class="fa-solid fa-phone"></i> +(212)-05-24-44-92-28</a>
						</li>
						<li>
							<a href="mailto:accesstours.marrakech@gmail.com" class="mail"><i class="fa-solid fa-envelope"></i> accesstours.marrakech@gmail.com</a>
						</li>
					</ul>
					<p style="margin-top: 20px; font-size: 14px; color: #8caec0; font-weight: 500; font-family: 'Outfit', sans-serif;"><?= __('footer_social_follow') ?></p>
					<div class="main-social-footer-29" style="margin-top: 10px !important;">
						<a href="#facebook" class="facebook"><i class="fa-brands fa-facebook-f"></i></a>
						<a href="#twitter" class="twitter"><i class="fa-brands fa-twitter"></i></a>
						<a href="#instagram" class="instagram"><i class="fa-brands fa-instagram"></i></a>
						<a href="#whatsapp" class="whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
						<a href="#linkedin" class="linkedin"><i class="fa-brands fa-linkedin"></i></a>
					</div>
				</div>
				<div class="footer-list-29 footer-2">
					<ul>
						<h6 class="footer-title-29"><?= __('footer_prestations_title') ?></h6>
						<li><a href="<?= $childrenLink ?>"><?= __('nav_children') ?></a></li>
						<li><a href="<?= $programLink ?>"><?= __('nav_program') ?></a></li>
						<li><a href="<?= $alertsLink ?>"><?= __('nav_alerts') ?></a></li>
						<li><a href="<?= $profileLink ?>"><?= __('nav_profile') ?></a></li>
						<li><a href="<?= $aboutLink ?>"><?= __('nav_about') ?></a></li>
						<li><a href="<?= $contactLink ?>"><?= __('nav_contact') ?></a></li>
					</ul>
				</div>
				<div class="footer-list-29 footer-3">
					<div class="properties">
						<h6 class="footer-title-29"><?= __('footer_gallery_title') ?></h6>
						<div class="images-col">
							<a href="#"><img src="assets/images/blog1.jpg" class="img-responsive" alt=""></a>
							<a href="#"><img src="assets/images/blog2.jpg" class="img-responsive" alt=""></a>
							<a href="#"><img src="assets/images/blog3.jpg" class="img-responsive" alt=""></a>
							<a href="#"><img src="assets/images/blog4.jpg" class="img-responsive" alt=""></a>
							<a href="#"><img src="assets/images/blog5.jpg" class="img-responsive" alt=""></a>
							<a href="#"><img src="assets/images/blog6.png" class="img-responsive" alt=""></a>
						</div>
					</div>
				</div>
				<div class="footer-list-29 footer-4">
					<ul>
						<h6 class="footer-title-29"><?= __('footer_destinations_title') ?></h6>
						<li><a href="#"><?= __('footer_dest_marrakech') ?></a></li>
						<li><a href="#"><?= __('footer_dest_agafay') ?></a></li>
						<li><a href="#"><?= __('footer_dest_essaouira') ?></a></li>
						<li><a href="#"><?= __('footer_dest_ouzoud') ?></a></li>
						<li><a href="#"><?= __('footer_dest_sahara') ?></a></li>
					</ul>
				</div>
			</div>
			<div class="bottom-copies text-center">
				<p class="copy-footer-29">© <?= date('Y') ?> Acces Tours. All rights reserved.</p>
			</div>
		</div>
	</div>
</section>

	<!-- move top -->
	<button onclick="topFunction()" id="movetop" title="Go to top">
		<span class="fa fa-chevron-up"></span>
	</button>

	<script>
		var urlParams = new URLSearchParams(window.location.search);
		console.log('Assia ', window.location.search);
		var sent = urlParams.get('sent'); // sent = true or false
		var divNotification = document.getElementById('notification');
		if (sent == "true") { // true
			divNotification.innerText = "Email sent successfully";
			divNotification.style.color = 'green';
			divNotification.classList.remove('animate__animated', 'animate__fadeInDown');
			divNotification.classList.add('animate__animated', 'animate__fadeInDown');
			setTimeout(() => {
				// setTimeout  = time needed to execute the code.
				divNotification.classList.remove('animate__animated', 'animate__fadeOutDown');
				divNotification.classList.add('animate__animated', 'animate__fadeOutDown');
			}, 3000); // 3000ms = 3s
		} else if (sent == "false") { // false
			divNotification.innerText = "Email sending failed";
			divNotification.style.color = 'red';
			divNotification.classList.remove('animate__animated', 'animate__fadeInDown');
			divNotification.classList.add('animate__animated', 'animate__fadeInDown');
			setTimeout(() => {
				divNotification.classList.remove('animate__animated', 'animate__fadeOutDown');
				divNotification.classList.add('animate__animated', 'animate__fadeOutDown');
			}, 3000);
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