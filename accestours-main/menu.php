<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'lang.php';
?>
<style type="text/css">
/* Global inner banner styling overrides for kids travel theme */
.w3l-inner-banner-main .about-inner {
    background: url(assets/images/inner-banner.png) no-repeat center !important;
    background-size: cover !important;
}
</style>
<section class=" w3l-header-4 header-sticky">
		<!--header-->
		<header id="site-header" class="fixed-top">
			<div class="container">
				<nav class="navbar navbar-expand-lg navbar-dark stroke">
					<a class="navbar-brand" href="index.php">
						<span class="fa fa-map-signs"></span> Acces Tours
					</a>
					<button class="navbar-toggler  collapsed bg-gradient" type="button" data-toggle="collapse"
						data-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false"
						aria-label="Toggle navigation">
						<span class="navbar-toggler-icon fa icon-expand fa-bars"></span>
						<span class="navbar-toggler-icon fa icon-close fa-times"></span>

					</button>

					<div class="collapse navbar-collapse" id="navbarTogglerDemo02">
						<ul class="navbar-nav ml-lg-5">
							<?php if (isset($_SESSION['id'])) { ?>
							<li class="nav-item">
								<a class="nav-link" href="profile.php"><?= __('nav_profile') ?></a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="listChilds.php"><?= __('nav_children') ?></a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="planning.php"><?= __('nav_program') ?></a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="admin.php"><?= __('nav_alerts') ?></a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="logout.php"><?= __('nav_logout') ?></a>
							</li>
							<?php } else { ?>
							<li class="nav-item">
								<a class="nav-link" href="index.php"><?= __('nav_home') ?></a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="contact.php"><?= __('nav_contact') ?></a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="about.php"><?= __('nav_about') ?></a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="login.php"><?= __('nav_login') ?></a>
							</li>
							<?php } ?>
						</ul>

						<!-- Language Switcher -->
						<div class="lang-switcher ml-auto" style="display: flex; gap: 8px; margin-left: 20px; align-items: center;">
							<a href="<?= getLangUrl('fr') ?>" class="lang-link <?= $_SESSION['lang'] == 'fr' ? 'active' : '' ?>" style="color: <?= $_SESSION['lang'] == 'fr' ? '#40bad5' : '#8caec0' ?>; font-weight: bold; text-decoration: none; transition: color 0.3s ease;">FR</a>
							<span style="color: rgba(255,255,255,0.3)">|</span>
							<a href="<?= getLangUrl('en') ?>" class="lang-link <?= $_SESSION['lang'] == 'en' ? 'active' : '' ?>" style="color: <?= $_SESSION['lang'] == 'en' ? '#40bad5' : '#8caec0' ?>; font-weight: bold; text-decoration: none; transition: color 0.3s ease;">EN</a>
						</div>
					</div>
				</nav>
			</div>
		</header>
		<!--/header-->
	</section>