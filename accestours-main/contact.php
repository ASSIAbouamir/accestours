<?php
// Start the session
session_start();
require_once 'lang.php';
?>

<!doctype html>
<html lang="<?= $_SESSION['lang'] ?>">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Acces Tours - Contact</title>

	<!-- Google Fonts: Outfit -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

	<!-- FontAwesome for Icons -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

	<!-- Template CSS -->
	<link rel="stylesheet" href="assets/css/style-starter.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

	<!-- Load jQuery first to prevent script errors in footer -->
	<script src="assets/js/jquery-3.3.1.min.js"></script>

	<style type="text/css">
		html {
			scroll-behavior: smooth;
		}

		body {
			font-family: 'Outfit', sans-serif;
			background-color: #0b1a20;
			color: #ffffff;
		}



		.contact-section-padding {
			padding: 80px 0;
		}

		.contact-section-bg1 {
			background-color: #0b1a20;
			color: #ffffff;
		}

		.contact-section-bg1 h2,
		.contact-section-bg1 h3 {
			color: #ffffff !important;
		}

		.contact-section-bg2 {
			background-color: #ffffff;
			color: #2b3a42;
		}

		.contact-section-bg2 h2,
		.contact-section-bg2 h3 {
			color: #0b1a20 !important;
		}

		.section-title {
			text-align: center;
			margin-bottom: 50px;
		}

		.section-title h2 {
			font-size: 32px;
			font-weight: 700;
			position: relative;
			display: inline-block;
			padding-bottom: 12px;
		}

		.section-title h2::after {
			content: '';
			position: absolute;
			bottom: 0;
			left: 50%;
			transform: translateX(-50%);
			width: 60px;
			height: 3px;
			background: #40bad5;
			border-radius: 2px;
		}

		/* Coordonnées Cards Grid */
		.cards-grid {
			display: grid;
			grid-template-columns: 1fr;
			gap: 25px;
			margin-bottom: 60px;
		}

		@media (min-width: 576px) {
			.cards-grid {
				grid-template-columns: repeat(2, 1fr);
			}
		}

		@media (min-width: 992px) {
			.cards-grid {
				grid-template-columns: repeat(5, 1fr);
			}
		}

		.coord-card {
			background: #ffffff;
			border: 1px solid rgba(64, 186, 213, 0.25);
			border-radius: 16px;
			padding: 25px 15px;
			text-align: center;
			transition: all 0.3s ease;
			box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
			text-decoration: none !important;
			display: block;
		}

		.coord-card:hover {
			transform: translateY(-5px);
			border-color: #40bad5;
			background: rgba(64, 186, 213, 0.02);
			box-shadow: 0 12px 30px rgba(64, 186, 213, 0.1);
		}

		.coord-icon {
			width: 50px;
			height: 50px;
			background: rgba(64, 186, 213, 0.1);
			color: #40bad5;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 20px;
			margin: 0 auto 15px;
			transition: all 0.3s ease;
		}

		.coord-card:hover .coord-icon {
			background: #40bad5;
			color: #ffffff;
		}

		.coord-card h3 {
			font-size: 16px;
			font-weight: 600;
			color: #0b1a20;
			margin-bottom: 8px;
		}

		.coord-card p {
			font-size: 13px;
			color: #5e6f7a;
			line-height: 1.5;
			margin: 0;
		}

		/* Form Layout */
		.form-container {
			max-width: 850px;
			margin: 0 auto;
			background: #ffffff;
			border: 1px solid rgba(64, 186, 213, 0.25);
			padding: 40px;
			border-radius: 20px;
			box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
		}

		.form-container label {
			color: #0b1a20 !important;
		}

		.form-grid {
			display: grid;
			grid-template-columns: 1fr;
			gap: 20px;
			margin-bottom: 20px;
		}

		@media (min-width: 768px) {
			.form-grid {
				grid-template-columns: repeat(2, 1fr);
			}
			.form-grid-full {
				grid-column: span 2;
			}
		}

		.form-control-custom {
			width: 100%;
			height: 50px;
			background: #f9fbfd !important;
			border: 1px solid rgba(64, 186, 213, 0.25) !important;
			border-radius: 10px !important;
			color: #2b3a42 !important;
			padding: 0 15px !important;
			font-size: 15px !important;
			font-family: 'Outfit', sans-serif !important;
			transition: all 0.3s ease !important;
		}

		.form-control-custom:focus {
			border-color: #40bad5 !important;
			box-shadow: 0 0 10px rgba(64, 186, 213, 0.1) !important;
			background: #ffffff !important;
		}

		textarea.form-control-custom {
			height: 150px !important;
			padding-top: 15px !important;
			resize: none !important;
		}

		.btn-submit-contact {
			background: #40bad5 !important;
			border: 2px solid #40bad5 !important;
			color: #ffffff !important;
			font-weight: 600 !important;
			padding: 12px 40px !important;
			border-radius: 30px !important;
			font-size: 16px !important;
			transition: all 0.3s ease !important;
			cursor: pointer !important;
			box-shadow: 0 4px 15px rgba(64, 186, 213, 0.3) !important;
		}

		.btn-submit-contact:hover {
			background: #fcbf1e !important;
			border-color: #fcbf1e !important;
			color: #0b1a20 !important;
			transform: translateY(-2px) !important;
			box-shadow: 0 6px 20px rgba(252, 191, 30, 0.4) !important;
		}

		/* Map styling */
		.map-iframe-container {
			border-radius: 20px;
			overflow: hidden;
			border: 2px solid rgba(64, 186, 213, 0.15);
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
			margin-top: 50px;
		}

		/* FAQ Styling */
		.faq-item {
			background: rgba(11, 26, 32, 0.03);
			border: 1px solid rgba(11, 26, 32, 0.08);
			border-radius: 12px;
			margin-bottom: 15px;
			overflow: hidden;
			transition: all 0.3s ease;
		}

		.faq-question {
			padding: 20px;
			font-weight: 600;
			font-size: 16px;
			cursor: pointer;
			display: flex;
			justify-content: space-between;
			align-items: center;
			user-select: none;
			color: #0b1a20;
		}

		.faq-question i {
			transition: transform 0.3s ease;
			color: #40bad5;
		}

		.faq-answer {
			max-height: 0;
			overflow: hidden;
			transition: max-height 0.3s ease-out, padding 0.3s ease;
			padding: 0 20px;
			font-size: 14px;
			color: #5e6f7a;
			line-height: 1.6;
		}

		.faq-item.active {
			border-color: rgba(64, 186, 213, 0.3);
			box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
			background: #ffffff;
		}

		.faq-item.active .faq-question {
			color: #40bad5;
		}

		.faq-item.active .faq-question i {
			transform: rotate(180deg);
		}

		.faq-item.active .faq-answer {
			padding-bottom: 20px;
		}

		/* Two columns details */
		.details-grid {
			display: grid;
			grid-template-columns: 1fr;
			gap: 40px;
		}

		@media (min-width: 992px) {
			.details-grid {
				grid-template-columns: 1fr 1fr;
			}
		}

		/* Why contact us list */
		.why-contact-list {
			list-style: none;
			padding: 0;
			margin: 0;
		}

		.why-contact-list li {
			font-size: 16px;
			margin-bottom: 15px;
			display: flex;
			align-items: center;
			gap: 12px;
			color: #c7dbe6;
		}

		.why-contact-list li i {
			color: #4ade80;
			font-size: 18px;
		}

		/* Social buttons */
		.social-buttons-box {
			display: flex;
			flex-wrap: wrap;
			gap: 15px;
			margin-top: 20px;
		}

		.social-btn {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			padding: 12px 24px;
			border-radius: 12px;
			font-size: 15px;
			font-weight: 600;
			color: #ffffff !important;
			text-decoration: none !important;
			transition: all 0.3s ease;
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
		}

		.social-btn:hover {
			transform: translateY(-3px);
			box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
		}

		.social-btn-facebook { background: #1877f2; }
		.social-btn-instagram { background: #e1306c; }
		.social-btn-tiktok { background: #000000; border: 1px solid rgba(255, 255, 255, 0.15); }
		.social-btn-linkedin { background: #0077b5; }

		/* Useful info */
		.info-badges {
			display: flex;
			flex-direction: column;
			gap: 15px;
		}

		.info-badge {
			display: flex;
			align-items: center;
			justify-content: space-between;
			background: rgba(255, 255, 255, 0.02);
			border: 1px solid rgba(255, 255, 255, 0.05);
			border-radius: 12px;
			padding: 15px 20px;
		}

		.info-badge-label {
			display: flex;
			align-items: center;
			gap: 10px;
			font-weight: 600;
			font-size: 15px;
			color: #ffffff;
		}

		.info-badge-label i {
			color: #40bad5;
			font-size: 18px;
			width: 20px;
			text-align: center;
		}

		.info-badge-time {
			font-size: 14px;
			color: #fcbf1e;
			font-weight: 500;
			background: rgba(252, 191, 30, 0.1);
			padding: 5px 12px;
			border-radius: 50px;
		}
	</style>
</head>

<body id="home">
	<?php include './menu.php';?>

	<!-- 1. BANNIERE HERO -->
	<section class="w3l-inner-banner-main">
		<div class="about-inner contact">
			<div class="container" style="padding-top: 80px; padding-bottom: 40px; z-index: 1; position: relative;">
				<h1 style="font-size: 45px; font-weight: 700; color: #ffffff !important; margin-bottom: 15px; font-family: 'Outfit', sans-serif;" class="animate__animated animate__fadeInDown"><?= __('contact_hero_title') ?></h1>
				<p style="font-size: 16px; color: rgba(255, 255, 255, 0.9) !important; max-width: 700px; margin: 0 auto 20px; line-height: 1.6; font-family: 'Outfit', sans-serif;" class="animate__animated animate__fadeInUp"><?= __('contact_hero_subtitle') ?></p>
				<div class="breadcrumbs-sub">
					<ul class="breadcrumbs-custom-path">
						<li class="right-side propClone"><a href="index.php" class="editContent"><?= __('nav_home') ?> <span
									class="fa fa-angle-right" aria-hidden="true"></span></a>
							<p>
						</li>
						<li class="active editContent"><?= __('contact_hero_title') ?></li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<section class="contact-section-padding contact-section-bg2" id="contact">
		<div class="container">

			<!-- Notification banner (email status) -->
			<div style="text-align: center;">
				<h2 id="notification" style="margin-bottom: 25px; font-weight: 600; font-size: 18px;"></h2>
			</div>

			<!-- 2. COORDONNEES CARDS -->
			<div class="cards-grid">
				<!-- Address -->
				<div class="coord-card">
					<div class="coord-icon">
						<i class="fa-solid fa-location-dot"></i>
					</div>
					<h3><?= __('contact_card_address_title') ?></h3>
					<p><?= __('contact_card_address_val') ?></p>
				</div>
				<!-- Phone -->
				<a href="tel:+212524449228" class="coord-card">
					<div class="coord-icon">
						<i class="fa-solid fa-phone"></i>
					</div>
					<h3><?= __('contact_card_phone_title') ?></h3>
					<p><?= __('contact_card_phone_val') ?></p>
				</a>
				<!-- Email -->
				<a href="mailto:accesstours.marrakech@gmail.com" class="coord-card">
					<div class="coord-icon">
						<i class="fa-solid fa-envelope"></i>
					</div>
					<h3><?= __('contact_card_email_title') ?></h3>
					<p>accesstours.marrakech@gmail.com</p>
				</a>
				<!-- Hours -->
				<div class="coord-card">
					<div class="coord-icon">
						<i class="fa-solid fa-clock"></i>
					</div>
					<h3><?= __('contact_card_hours_title') ?></h3>
					<p><?= __('contact_card_hours_val') ?></p>
				</div>
				<!-- WhatsApp -->
				<a href="https://wa.me/212524449228" target="_blank" class="coord-card" style="border-color: rgba(37, 211, 102, 0.3);">
					<div class="coord-icon" style="color: #25d366; background: rgba(37, 211, 102, 0.1);">
						<i class="fa-brands fa-whatsapp"></i>
					</div>
					<h3 style="color: #25d366;"><?= __('contact_card_whatsapp_title') ?></h3>
					<p><?= __('contact_card_whatsapp_val') ?></p>
				</a>
			</div>

			<!-- 3. FORMULAIRE DE CONTACT -->
			<div class="form-container">
				<form action="send.php" method="POST">
					<div class="form-grid">
						<div>
							<label style="font-size: 14px; color: #8caec0; margin-bottom: 5px; display: block; font-weight: 500;"><?= __('contact_form_name') ?></label>
							<input type="text" class="form-control-custom" name="Name" id="Name" required placeholder="<?= __('contact_form_name') ?>">
						</div>
						<div>
							<label style="font-size: 14px; color: #8caec0; margin-bottom: 5px; display: block; font-weight: 500;"><?= __('contact_card_email_title') ?></label>
							<input type="email" class="form-control-custom" name="Email" id="Email" required placeholder="<?= __('contact_card_email_title') ?>">
						</div>
						<div>
							<label style="font-size: 14px; color: #8caec0; margin-bottom: 5px; display: block; font-weight: 500;"><?= __('contact_form_phone') ?></label>
							<input type="text" class="form-control-custom" name="Phone" id="Phone" required placeholder="<?= __('contact_form_phone') ?>">
						</div>
						<div>
							<label style="font-size: 14px; color: #8caec0; margin-bottom: 5px; display: block; font-weight: 500;"><?= __('contact_form_subject') ?></label>
							<input type="text" class="form-control-custom" name="Subject" id="Subject" required placeholder="<?= __('contact_form_subject') ?>">
						</div>
						<div class="form-grid-full">
							<label style="font-size: 14px; color: #8caec0; margin-bottom: 5px; display: block; font-weight: 500;"><?= __('contact_form_message') ?></label>
							<textarea name="Message" id="Message" required class="form-control-custom" placeholder="<?= __('contact_form_message') ?>"></textarea>
						</div>
					</div>
					<div class="text-right">
						<button type="submit" class="btn-submit-contact" name="btn-contact"><?= __('contact_form_btn') ?></button>
					</div>
				</form>
			</div>

			<!-- 4. CARTE GOOGLE MAPS -->
			<div class="map-iframe-container">
				<iframe 
					src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3396.903264627464!2d-8.016335123565985!3d31.636531341777264!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xdafebc574ab03cb%3A0xe54ef9c5fcc3f33f!2sRue%20Ibn%20Aicha%2C%20Marrakech%2040000!5e0!3m2!1sfr!2sma!4v1783606400000!5m2!1sfr!2sma" 
					width="100%" 
					height="400" 
					style="border:0;" 
					allowfullscreen="" 
					loading="lazy" 
					referrerpolicy="no-referrer-when-downgrade">
				</iframe>
			</div>

		</div>
	</section>

	<!-- 5. POURQUOI NOUS CONTACTER & INFORMATIONS UTILES -->
	<section class="contact-section-padding contact-section-bg1">
		<div class="container">
			<div class="details-grid">

				<!-- 5a. POURQUOI NOUS CONTACTER -->
				<div>
					<h3 style="font-size: 22px; font-weight: 600; color: #40bad5; margin-bottom: 25px; border-bottom: 1px solid rgba(64, 186, 213, 0.15); padding-bottom: 10px;">
						<?= __('contact_why_title') ?>
					</h3>
					<ul class="why-contact-list">
						<li><i class="fa-solid fa-circle-check"></i> <?= __('contact_why_1') ?></li>
						<li><i class="fa-solid fa-circle-check"></i> <?= __('contact_why_2') ?></li>
						<li><i class="fa-solid fa-circle-check"></i> <?= __('contact_why_3') ?></li>
						<li><i class="fa-solid fa-circle-check"></i> <?= __('contact_why_4') ?></li>
						<li><i class="fa-solid fa-circle-check"></i> <?= __('contact_why_5') ?></li>
					</ul>

					<!-- 5b. NOS RESEAUX SOCIAUX -->
					<div style="margin-top: 40px;">
						<h3 style="font-size: 18px; font-weight: 600; color: #ffffff; margin-bottom: 10px;"><?= __('contact_social_title') ?></h3>
						<p style="color: #8caec0; font-size: 14px; margin-bottom: 15px;"><?= __('contact_social_subtitle') ?></p>
						<div class="social-buttons-box">
							<a href="#facebook" class="social-btn social-btn-facebook"><i class="fa-brands fa-facebook"></i> Facebook</a>
							<a href="#instagram" class="social-btn social-btn-instagram"><i class="fa-brands fa-instagram"></i> Instagram</a>
							<a href="#tiktok" class="social-btn social-btn-tiktok"><i class="fa-brands fa-tiktok"></i> TikTok</a>
							<a href="#linkedin" class="social-btn social-btn-linkedin"><i class="fa-brands fa-linkedin"></i> LinkedIn</a>
						</div>
					</div>
				</div>

				<!-- 5c. INFORMATIONS UTILES -->
				<div>
					<h3 style="font-size: 22px; font-weight: 600; color: #40bad5; margin-bottom: 25px; border-bottom: 1px solid rgba(64, 186, 213, 0.15); padding-bottom: 10px;">
						<?= __('contact_info_title') ?>
					</h3>
					<p style="color: #8caec0; font-size: 15px; line-height: 1.6; margin-bottom: 20px;">
						<?= __('contact_info_subtitle') ?>
					</p>
					<div class="info-badges">
						<div class="info-badge">
							<span class="info-badge-label"><i class="fa-solid fa-envelope"></i> Email</span>
							<span class="info-badge-time"><?= __('contact_info_email') ?></span>
						</div>
						<div class="info-badge">
							<span class="info-badge-label"><i class="fa-solid fa-phone"></i> <?= __('contact_card_phone_title') ?></span>
							<span class="info-badge-time"><?= __('contact_info_phone') ?></span>
						</div>
						<div class="info-badge">
							<span class="info-badge-label"><i class="fa-brands fa-whatsapp"></i> <?= __('contact_card_whatsapp_title') ?></span>
							<span class="info-badge-time"><?= __('contact_info_whatsapp') ?></span>
						</div>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- 6. QUESTIONS FREQUENTES (FAQ) -->
	<section class="contact-section-padding contact-section-bg2" id="faq">
		<div class="container" style="max-width: 900px;">
			<div class="section-title">
				<h2><?= __('contact_faq_title') ?></h2>
			</div>

			<div class="faq-accordion">
				<!-- Q1 -->
				<div class="faq-item">
					<div class="faq-question">
						<span><?= __('contact_faq_q1') ?></span>
						<i class="fa-solid fa-chevron-down"></i>
					</div>
					<div class="faq-answer">
						<p><?= __('contact_faq_a1') ?></p>
					</div>
				</div>
				<!-- Q2 -->
				<div class="faq-item">
					<div class="faq-question">
						<span><?= __('contact_faq_q2') ?></span>
						<i class="fa-solid fa-chevron-down"></i>
					</div>
					<div class="faq-answer">
						<p><?= __('contact_faq_a2') ?></p>
					</div>
				</div>
				<!-- Q3 -->
				<div class="faq-item">
					<div class="faq-question">
						<span><?= __('contact_faq_q3') ?></span>
						<i class="fa-solid fa-chevron-down"></i>
					</div>
					<div class="faq-answer">
						<p><?= __('contact_faq_a3') ?></p>
					</div>
				</div>
				<!-- Q4 -->
				<div class="faq-item">
					<div class="faq-question">
						<span><?= __('contact_faq_q4') ?></span>
						<i class="fa-solid fa-chevron-down"></i>
					</div>
					<div class="faq-answer">
						<p><?= __('contact_faq_a4') ?></p>
					</div>
				</div>
				<!-- Q5 -->
				<div class="faq-item">
					<div class="faq-question">
						<span><?= __('contact_faq_q5') ?></span>
						<i class="fa-solid fa-chevron-down"></i>
					</div>
					<div class="faq-answer">
						<p><?= __('contact_faq_a5') ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php include './footer.php';?>

	<!-- JS for FAQ Accordion -->
	<script>
		document.querySelectorAll('.faq-question').forEach(button => {
			button.addEventListener('click', () => {
				const faqItem = button.parentElement;
				const answer = faqItem.querySelector('.faq-answer');
				const isActive = faqItem.classList.contains('active');

				// Close all active items
				document.querySelectorAll('.faq-item').forEach(item => {
					item.classList.remove('active');
					item.querySelector('.faq-answer').style.maxHeight = null;
				});

				if (!isActive) {
					faqItem.classList.add('active');
					answer.style.maxHeight = answer.scrollHeight + "px";
				}
			});
		});
	</script>
</body>

</html>