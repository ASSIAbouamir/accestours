
<!--
   Author: W3layouts
   Author URL: http://w3layouts.com
-->
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Acces Tours SARL</title>

    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <link href="//fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="//fonts.googleapis.com/css2?family=Roboto:wght@300;400&display=swap" rel="stylesheet">
  </head>
  <body id="home">
  <?php include'./menu.php' ?>
<!-- Load jQuery first to prevent script errors -->
<script src="assets/js/jquery-3.3.1.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<!--bootstrap working//-->
<!--/MENU-JS-->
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
<!-- disable body scroll which navbar is in active -->
<!--theme switcher dark and light mode script-->
<script>
	const bodyElement = document.querySelector('body');
	const themeToggle = document.querySelector('#themeToggle');
	const darkModeMql = window.matchMedia('(prefers-color-scheme: dark)');
  
	const currentTheme = localStorage.getItem('theme') ? localStorage.getItem('theme') : userPreference(darkModeMql);
  
	if (currentTheme) {
	  bodyElement.classList.add(currentTheme);
  
	  if (currentTheme === 'dark') {
		themeToggle.checked = true;
	  }
	}
  
	function userPreference(e) {
	  if (e.matches) {
		bodyElement.classList.add("dark");
		return "dark"
	  } else {
		bodyElement.classList.remove("dark");
		return ""
	  }
	}
  
	darkModeMql.addListener(userPreference);
  
	function themeSwitcher(e) {
	  if (e.target.checked) {
		bodyElement.classList.add('dark');
		localStorage.setItem('theme', 'dark');
	  } else {
		bodyElement.classList.remove('dark');
		localStorage.setItem('theme', '');
	  }
	}
  
	themeToggle.addEventListener('change', themeSwitcher);
  </script>
  <!--theme switcher dark and light mode script//-->



<!-- breadcrumbs -->
	<section class="w3l-inner-banner-main">
		<div class="about-inner contact">
			<div class="container" style="padding-top: 80px; padding-bottom: 40px; z-index: 1; position: relative;">
				<h1 style="font-size: 45px; font-weight: 700; color: #ffffff !important; margin-bottom: 15px; font-family: 'Outfit', sans-serif;" class="animate__animated animate__fadeInDown"><?= __('about_hero_title') ?></h1>
				<p style="font-size: 16px; color: rgba(255, 255, 255, 0.9) !important; max-width: 700px; margin: 0 auto 20px; line-height: 1.6; font-family: 'Outfit', sans-serif;" class="animate__animated animate__fadeInUp"><?= __('about_hero_subtitle') ?></p>
				<div class="breadcrumbs-sub">
					<ul class="breadcrumbs-custom-path">
						<li class="right-side propClone"><a href="index.php" class="editContent"><?= __('nav_home') ?> <span
									class="fa fa-angle-right" aria-hidden="true"></span></a>
							<p>
						</li>
						<li class="active editContent"><?= __('about_hero_title') ?></li>
					</ul>
				</div>
			</div>
		</div>
	</section>
<!-- breadcrumbs //-->


<!-- ========== ABOUT PAGE CUSTOM CSS ========== -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');

/* === SECTION ALTERNATING BACKGROUNDS === */
.about-section-light { background: #ffffff; padding: 80px 0; }
.about-section-dark { background: linear-gradient(135deg, #0b1a20 0%, #132d38 100%); padding: 80px 0; }
.about-section-accent { background: linear-gradient(135deg, #3ec2f2 0%, #0067b0 100%); padding: 80px 0; }

.about-section-title {
  font-family: 'Outfit', sans-serif;
  font-size: 38px;
  font-weight: 700;
  margin-bottom: 15px;
}
.about-section-subtitle {
  font-family: 'Outfit', sans-serif;
  font-size: 16px;
  line-height: 1.7;
  margin-bottom: 50px;
  max-width: 650px;
  margin-left: auto; margin-right: auto;
}
.about-section-light .about-section-title { color: #0b1a20; }
.about-section-light .about-section-subtitle { color: #5a6d75; }
.about-section-dark .about-section-title { color: #ffffff; }
.about-section-dark .about-section-subtitle { color: rgba(255,255,255,0.7); }

/* === 1. NOTRE HISTOIRE === */
.story-check-list { list-style: none; padding: 0; margin: 25px 0 30px; }
.story-check-list li {
  font-family: 'Outfit', sans-serif;
  font-size: 17px;
  color: #2b3a42;
  padding: 10px 0;
  border-bottom: 1px solid #eef2f5;
  display: flex; align-items: center; gap: 14px;
}
.story-check-list li .icon-circle {
  width: 38px; height: 38px;
  border-radius: 50%;
  background: linear-gradient(135deg, #40bad5, #038ccf);
  display: flex; align-items: center; justify-content: center;
  font-size: 18px; flex-shrink: 0;
}
.story-text {
  font-family: 'Outfit', sans-serif;
  font-size: 18px; line-height: 1.8;
  color: #3d4f58;
}
.btn-discover {
  display: inline-block;
  background: linear-gradient(135deg, #40bad5, #038ccf);
  color: #fff !important;
  font-family: 'Outfit', sans-serif;
  font-weight: 600; font-size: 16px;
  padding: 14px 36px;
  border-radius: 50px;
  text-decoration: none !important;
  transition: all 0.3s ease;
  box-shadow: 0 6px 20px rgba(64,186,213,0.35);
}
.btn-discover:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(64,186,213,0.5); }
.story-image-wrapper {
  position: relative; border-radius: 20px; overflow: hidden;
  box-shadow: 0 20px 50px rgba(0,0,0,0.12);
}
.story-image-wrapper img { width: 100%; height: 100%; object-fit: cover; display: block; }
.story-image-wrapper .floating-badge {
  position: absolute; bottom: 20px; left: 20px;
  background: rgba(64,186,213,0.95); color: #fff;
  padding: 12px 22px; border-radius: 14px;
  font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 15px;
  backdrop-filter: blur(10px);
}

/* === 2. CHIFFRES CLÉS === */
.stat-card {
  text-align: center; padding: 40px 20px;
  border-radius: 18px;
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(255,255,255,0.1);
  backdrop-filter: blur(10px);
  transition: all 0.4s ease;
}
.stat-card:hover { transform: translateY(-8px); background: rgba(255,255,255,0.1); border-color: #40bad5; }
.stat-number {
  font-family: 'Outfit', sans-serif; font-size: 48px; font-weight: 800;
  color: #40bad5; display: block; margin-bottom: 8px;
}
.stat-label {
  font-family: 'Outfit', sans-serif; font-size: 15px; font-weight: 400;
  color: rgba(255,255,255,0.8); text-transform: uppercase; letter-spacing: 1px;
}

/* === 3. NOS VALEURS === */
.value-card {
  text-align: center; padding: 40px 25px;
  border-radius: 18px; background: #f7f9fb;
  border: 1px solid #eef2f5;
  transition: all 0.4s ease;
}
.value-card:hover { transform: translateY(-8px); box-shadow: 0 15px 40px rgba(0,0,0,0.08); border-color: #40bad5; }
.value-icon {
  width: 70px; height: 70px;
  border-radius: 50%;
  background: linear-gradient(135deg, #40bad5, #038ccf);
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 20px; font-size: 30px;
}
.value-card h4 { font-family: 'Outfit', sans-serif; font-size: 20px; font-weight: 700; color: #0b1a20; margin-bottom: 10px; }
.value-card p { font-family: 'Outfit', sans-serif; font-size: 14px; color: #5a6d75; line-height: 1.6; margin: 0; }

/* === 4. POURQUOI NOUS === */
.why-item {
  display: flex; align-items: center; gap: 16px;
  padding: 18px 24px; margin-bottom: 12px;
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 14px;
  transition: all 0.3s ease;
}
.why-item:hover { background: rgba(64,186,213,0.15); border-color: #40bad5; transform: translateX(8px); }
.why-item .why-check {
  width: 36px; height: 36px; border-radius: 50%;
  background: linear-gradient(135deg, #40bad5, #038ccf);
  display: flex; align-items: center; justify-content: center;
  font-size: 16px; color: #fff; flex-shrink: 0;
}
.why-item span { font-family: 'Outfit', sans-serif; font-size: 16px; color: #ffffff; font-weight: 500; }

/* === 5. TEAM === */
.team-card {
  background: #fff; border-radius: 20px; overflow: hidden;
  box-shadow: 0 8px 30px rgba(0,0,0,0.08);
  transition: all 0.4s ease; text-align: center;
}
.team-card:hover { transform: translateY(-10px); box-shadow: 0 20px 50px rgba(0,0,0,0.15); }
.team-card .team-img { width: 100%; height: 280px; object-fit: cover; }
.team-card .team-info { padding: 25px 20px; }
.team-card h4 { font-family: 'Outfit', sans-serif; font-size: 20px; font-weight: 700; color: #0b1a20; margin-bottom: 4px; }
.team-card .team-role { font-family: 'Outfit', sans-serif; font-size: 14px; color: #038ccf; font-weight: 600; margin-bottom: 12px; }
.team-card .team-details { font-family: 'Outfit', sans-serif; font-size: 13px; color: #5a6d75; line-height: 1.6; }
.team-card .team-details span { display: inline-block; background: #f0f4f7; padding: 4px 10px; border-radius: 20px; margin: 3px; font-size: 12px; }
.team-card .team-social { padding: 0 20px 20px; display: flex; justify-content: center; gap: 10px; }
.team-card .team-social a {
  width: 36px; height: 36px; border-radius: 50%;
  background: #f0f4f7; display: flex; align-items: center; justify-content: center;
  color: #2b3a42; font-size: 14px; transition: all 0.3s ease; text-decoration: none;
}
.team-card .team-social a:hover { background: #40bad5; color: #fff; }

/* === 6. TIMELINE (HORIZONTAL) === */
.timeline-container {
  position: relative; display: flex; justify-content: space-between;
  align-items: flex-start; max-width: 100%; margin: 0 auto;
  padding: 40px 0 0;
}
.timeline-container::before {
  content: ''; position: absolute; left: 0; right: 0; top: 58px;
  height: 3px; background: linear-gradient(to right, #3ec2f2, #038ccf);
  border-radius: 3px;
}
.timeline-item {
  position: relative; text-align: center; flex: 1;
  padding-top: 40px;
}
.timeline-item::before {
  content: ''; position: absolute; left: 50%; top: 18px;
  transform: translateX(-50%);
  width: 16px; height: 16px; border-radius: 50%;
  background: #40bad5; border: 3px solid #f7f9fb;
  box-shadow: 0 0 0 3px #40bad5; z-index: 1;
}
.timeline-year {
  font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 800;
  color: #038ccf; margin-bottom: 8px;
}
.timeline-text {
  font-family: 'Outfit', sans-serif; font-size: 14px; color: #3d4f58;
  line-height: 1.5; padding: 0 10px;
}
@media (max-width: 768px) {
  .timeline-container { flex-direction: column; align-items: center; gap: 30px; padding-top: 0; }
  .timeline-container::before { display: none; }
  .timeline-item { padding-top: 0; }
  .timeline-item::before { display: none; }
}

/* === 7. CERTIFICATIONS === */
.certif-badge {
  text-align: center; padding: 30px 20px;
  border-radius: 16px;
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(255,255,255,0.12);
  transition: all 0.3s ease;
}
.certif-badge:hover { background: rgba(64,186,213,0.15); border-color: #40bad5; transform: translateY(-5px); }
.certif-icon {
  width: 60px; height: 60px; border-radius: 50%;
  background: linear-gradient(135deg, #40bad5, #038ccf);
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 15px; font-size: 24px; color: #fff;
}
.certif-badge h5 { font-family: 'Outfit', sans-serif; font-size: 15px; font-weight: 600; color: #fff; margin: 0; }

/* === 8. TESTIMONIALS === */
#temoignages .row { display: flex; flex-wrap: wrap; }
#temoignages .row > [class*="col-"] { display: flex; }
.testimonial-card {
  background: #f7f9fb; border-radius: 20px; padding: 35px 30px;
  border: 1px solid #eef2f5; transition: all 0.4s ease;
  position: relative;
  display: flex; flex-direction: column; height: 100%; width: 100%;
}
.testimonial-card:hover { transform: translateY(-6px); box-shadow: 0 12px 35px rgba(0,0,0,0.06); }
.testimonial-stars { color: #fcbf1e; font-size: 18px; margin-bottom: 18px; letter-spacing: 2px; }
.testimonial-text { font-family: 'Outfit', sans-serif; font-size: 15px; color: #3d4f58; line-height: 1.8; font-style: italic; margin-bottom: 20px; flex: 1; }
.testimonial-author { display: flex; align-items: center; gap: 14px; }
.testimonial-avatar {
  width: 48px; height: 48px; border-radius: 50%;
  background: linear-gradient(135deg, #40bad5, #038ccf);
  display: flex; align-items: center; justify-content: center;
  font-family: 'Outfit', sans-serif; font-size: 18px; font-weight: 700; color: #fff;
}
.testimonial-name { font-family: 'Outfit', sans-serif; font-size: 16px; font-weight: 700; color: #0b1a20; }
.testimonial-role { font-family: 'Outfit', sans-serif; font-size: 13px; color: #7a8c95; }

/* === 9. CTA === */
.cta-section {
  background: linear-gradient(135deg, #3ec2f2 0%, #038ccf 50%, #0067b0 100%);
  padding: 80px 0; text-align: center;
}
.cta-section h2 { font-family: 'Outfit', sans-serif; font-size: 38px; font-weight: 800; color: #fff; margin-bottom: 15px; }
.cta-section p { font-family: 'Outfit', sans-serif; font-size: 18px; color: rgba(255,255,255,0.9); margin-bottom: 35px; }
.btn-cta-white {
  display: inline-block;
  background: #fff; color: #0b1a20 !important;
  font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 16px;
  padding: 15px 36px; border-radius: 50px;
  text-decoration: none !important;
  transition: all 0.3s ease;
  margin: 0 8px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}
.btn-cta-white:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(0,0,0,0.25); }
.btn-cta-outline {
  display: inline-block;
  background: transparent; color: #fff !important;
  font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 16px;
  padding: 14px 36px; border-radius: 50px;
  border: 2px solid #fff;
  text-decoration: none !important;
  transition: all 0.3s ease;
  margin: 0 8px;
}
.btn-cta-outline:hover { background: #fff; color: #0b1a20 !important; transform: translateY(-3px); }

/* === RESPONSIVE === */
@media (max-width: 768px) {
  .about-section-title { font-size: 28px; }
  .stat-number { font-size: 36px; }
  .cta-section h2 { font-size: 28px; }
  .btn-cta-white, .btn-cta-outline { display: block; margin: 10px auto; max-width: 280px; }
}
</style>

<!-- ========== SECTION 1: NOTRE HISTOIRE (WHITE) ========== -->
<section class="about-section-light" id="notre-histoire">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-4 mb-lg-0">
        <h2 class="about-section-title" style="text-align:left;"><?= __('about_story_title') ?></h2>
        <p class="story-text"><?= __('about_story_text') ?></p>
        <ul class="story-check-list">
          <li><span class="icon-circle">🌍</span> <?= __('about_story_1') ?></li>
          <li><span class="icon-circle">👶</span> <?= __('about_story_2') ?></li>
          <li><span class="icon-circle">🚌</span> <?= __('about_story_3') ?></li>
          <li><span class="icon-circle">🎈</span> <?= __('about_story_4') ?></li>
          <li><span class="icon-circle">🏜️</span> <?= __('about_story_5') ?></li>
        </ul>
        <a href="contact.php" class="btn-discover"><?= __('about_story_btn') ?></a>
      </div>
      <div class="col-lg-6">
        <div class="story-image-wrapper">
          <img src="assets/images/c.jpg" alt="Access Tours Marrakech">
          <div class="floating-badge">✨ +20 ans d'excellence</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== SECTION 2: CHIFFRES CLÉS (DARK) ========== -->
<section class="about-section-dark" id="chiffres-cles">
  <div class="container text-center">
    <h2 class="about-section-title"><?= __('about_stats_title') ?></h2>
    <p class="about-section-subtitle"><?= __('about_story_text') ?></p>
    <div class="row">
      <div class="col-lg col-md-4 col-6 mb-4">
        <div class="stat-card">
          <span class="stat-number" data-target="20">0</span>
          <span class="stat-label"><?= __('about_stat_years') ?></span>
        </div>
      </div>
      <div class="col-lg col-md-4 col-6 mb-4">
        <div class="stat-card">
          <span class="stat-number" data-target="5000">0</span>
          <span class="stat-label"><?= __('about_stat_families') ?></span>
        </div>
      </div>
      <div class="col-lg col-md-4 col-6 mb-4">
        <div class="stat-card">
          <span class="stat-number" data-target="30">0</span>
          <span class="stat-label"><?= __('about_stat_destinations') ?></span>
        </div>
      </div>
      <div class="col-lg col-md-4 col-6 mb-4">
        <div class="stat-card">
          <span class="stat-number" data-target="40">0</span>
          <span class="stat-label"><?= __('about_stat_guides') ?></span>
        </div>
      </div>
      <div class="col-lg col-md-4 col-6 mb-4">
        <div class="stat-card">
          <span class="stat-number" data-target="98">0</span>
          <span class="stat-label">% <?= __('about_stat_satisfaction') ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== SECTION 3: NOS VALEURS (WHITE) ========== -->
<section class="about-section-light" id="valeurs">
  <div class="container text-center">
    <h2 class="about-section-title"><?= __('about_values_title') ?></h2>
    <p class="about-section-subtitle"><?= __('about_story_text') ?></p>
    <div class="row">
      <div class="col-lg col-md-4 col-sm-6 mb-4">
        <div class="value-card">
          <div class="value-icon">❤️</div>
          <h4><?= __('about_value_1') ?></h4>
          <p><?= __('about_value_1_desc') ?></p>
        </div>
      </div>
      <div class="col-lg col-md-4 col-sm-6 mb-4">
        <div class="value-card">
          <div class="value-icon">🛡️</div>
          <h4><?= __('about_value_2') ?></h4>
          <p><?= __('about_value_2_desc') ?></p>
        </div>
      </div>
      <div class="col-lg col-md-4 col-sm-6 mb-4">
        <div class="value-card">
          <div class="value-icon">🌍</div>
          <h4><?= __('about_value_3') ?></h4>
          <p><?= __('about_value_3_desc') ?></p>
        </div>
      </div>
      <div class="col-lg col-md-4 col-sm-6 mb-4">
        <div class="value-card">
          <div class="value-icon">😊</div>
          <h4><?= __('about_value_4') ?></h4>
          <p><?= __('about_value_4_desc') ?></p>
        </div>
      </div>
      <div class="col-lg col-md-4 col-sm-6 mb-4">
        <div class="value-card">
          <div class="value-icon">🎓</div>
          <h4><?= __('about_value_5') ?></h4>
          <p><?= __('about_value_5_desc') ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== SECTION 4: POURQUOI NOUS (DARK) ========== -->
<section class="about-section-dark" id="pourquoi-nous">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-5 text-center text-lg-left mb-4 mb-lg-0">
        <h2 class="about-section-title" style="text-align:left;"><?= __('about_why_title') ?></h2>
        <p class="about-section-subtitle" style="text-align:left; margin-left:0;"><?= __('about_story_text') ?></p>
      </div>
      <div class="col-lg-7">
        <div class="why-item"><div class="why-check">✓</div><span><?= __('about_why_1') ?></span></div>
        <div class="why-item"><div class="why-check">✓</div><span><?= __('about_why_2') ?></span></div>
        <div class="why-item"><div class="why-check">✓</div><span><?= __('about_why_3') ?></span></div>
        <div class="why-item"><div class="why-check">✓</div><span><?= __('about_why_4') ?></span></div>
        <div class="why-item"><div class="why-check">✓</div><span><?= __('about_why_5') ?></span></div>
        <div class="why-item"><div class="why-check">✓</div><span><?= __('about_why_6') ?></span></div>
      </div>
    </div>
  </div>
</section>

<!-- ========== SECTION 5: NOTRE ÉQUIPE (WHITE) ========== -->
<section class="about-section-light" id="equipe">
  <div class="container text-center">
    <h2 class="about-section-title"><?= __('about_team_title') ?></h2>
    <p class="about-section-subtitle"><?= __('about_team_subtitle') ?></p>
    <div class="row">
      <!-- Youssef -->
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="team-card">
          <img class="team-img" src="assets/images/t1.jpg" alt="Youssef El Alami">
          <div class="team-info">
            <h4>Youssef El Alami</h4>
            <div class="team-role">Directeur Général / CEO</div>
            <div class="team-details">
              <span>🇫🇷 Français</span><span>🇬🇧 Anglais</span><span>🇲🇦 Arabe</span>
              <br><span>📅 20 ans d'expérience</span>
            </div>
          </div>
          <div class="team-social">
            <a href="#"><span class="fa fa-facebook"></span></a>
            <a href="#"><span class="fa fa-twitter"></span></a>
            <a href="#"><span class="fa fa-instagram"></span></a>
          </div>
        </div>
      </div>
      <!-- Sophia -->
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="team-card">
          <img class="team-img" src="assets/images/t2.jpg" alt="Sophia Dubois">
          <div class="team-info">
            <h4>Sophia Dubois</h4>
            <div class="team-role">Dir. Club Enfants</div>
            <div class="team-details">
              <span>🇫🇷 Français</span><span>🇬🇧 Anglais</span>
              <br><span>📅 8 ans d'expérience</span>
            </div>
          </div>
          <div class="team-social">
            <a href="#"><span class="fa fa-facebook"></span></a>
            <a href="#"><span class="fa fa-twitter"></span></a>
            <a href="#"><span class="fa fa-instagram"></span></a>
          </div>
        </div>
      </div>
      <!-- Karim -->
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="team-card">
          <img class="team-img" src="assets/images/t3.jpg" alt="Karim Bennani">
          <div class="team-info">
            <h4>Karim Bennani</h4>
            <div class="team-role">Guide touristique</div>
            <div class="team-details">
              <span>🇫🇷 Français</span><span>🇬🇧 Anglais</span><span>🇲🇦 Arabe</span>
              <br><span>📅 12 ans d'expérience</span>
            </div>
          </div>
          <div class="team-social">
            <a href="#"><span class="fa fa-facebook"></span></a>
            <a href="#"><span class="fa fa-twitter"></span></a>
            <a href="#"><span class="fa fa-instagram"></span></a>
          </div>
        </div>
      </div>
      <!-- Amine -->
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="team-card">
          <img class="team-img" src="assets/images/t4.jpg" alt="Amine Touimi">
          <div class="team-info">
            <h4>Amine Touimi</h4>
            <div class="team-role">Guide & Coordinateur Sécurité</div>
            <div class="team-details">
              <span>🇫🇷 Français</span><span>🇲🇦 Arabe</span><span>🇪🇸 Espagnol</span>
              <br><span>📅 10 ans d'expérience</span>
            </div>
          </div>
          <div class="team-social">
            <a href="#"><span class="fa fa-facebook"></span></a>
            <a href="#"><span class="fa fa-twitter"></span></a>
            <a href="#"><span class="fa fa-instagram"></span></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== SECTION 6: TIMELINE (HORIZONTAL) ========== -->
<section class="about-section-light" id="timeline" style="background: #f7f9fb;">
  <div class="container text-center">
    <h2 class="about-section-title"><?= __('about_timeline_title') ?></h2>
    <p class="about-section-subtitle"><?= __('about_story_text') ?></p>
    <div class="timeline-container">
      <div class="timeline-item">
        <div class="timeline-year">2003</div>
        <div class="timeline-text"><?= __('about_timeline_2003') ?></div>
      </div>
      <div class="timeline-item">
        <div class="timeline-year">2010</div>
        <div class="timeline-text"><?= __('about_timeline_2010') ?></div>
      </div>
      <div class="timeline-item">
        <div class="timeline-year">2018</div>
        <div class="timeline-text"><?= __('about_timeline_2018') ?></div>
      </div>
      <div class="timeline-item">
        <div class="timeline-year">2022</div>
        <div class="timeline-text"><?= __('about_timeline_2022') ?></div>
      </div>
      <div class="timeline-item">
        <div class="timeline-year">2025</div>
        <div class="timeline-text"><?= __('about_timeline_2025') ?></div>
      </div>
    </div>
  </div>
</section>

<!-- ========== SECTION 7: CERTIFICATIONS (DARK) ========== -->
<section class="about-section-dark" id="certifications">
  <div class="container text-center">
    <h2 class="about-section-title"><?= __('about_certif_title') ?></h2>
    <p class="about-section-subtitle"><?= __('about_story_text') ?></p>
    <div class="row justify-content-center">
      <div class="col-lg-3 col-md-6 col-6 mb-4">
        <div class="certif-badge">
          <div class="certif-icon"><span class="fa fa-building"></span></div>
          <h5><?= __('about_certif_1') ?></h5>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-6 mb-4">
        <div class="certif-badge">
          <div class="certif-icon"><span class="fa fa-shield"></span></div>
          <h5><?= __('about_certif_2') ?></h5>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-6 mb-4">
        <div class="certif-badge">
          <div class="certif-icon"><span class="fa fa-certificate"></span></div>
          <h5><?= __('about_certif_3') ?></h5>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-6 mb-4">
        <div class="certif-badge">
          <div class="certif-icon"><span class="fa fa-plus-square"></span></div>
          <h5><?= __('about_certif_4') ?></h5>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== SECTION 8: TÉMOIGNAGES (WHITE) ========== -->
<section class="about-section-light" id="temoignages">
  <div class="container text-center">
    <h2 class="about-section-title"><?= __('about_testimonials_title') ?></h2>
    <p class="about-section-subtitle"><?= __('about_story_text') ?></p>
    <div class="row">
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="testimonial-card">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">"<?= __('about_testimonial_1') ?>"</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">M</div>
            <div>
              <div class="testimonial-name"><?= __('about_testimonial_1_name') ?></div>
              <div class="testimonial-role"><?= __('about_testimonial_1_role') ?></div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="testimonial-card">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">"<?= __('about_testimonial_2') ?>"</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">A</div>
            <div>
              <div class="testimonial-name"><?= __('about_testimonial_2_name') ?></div>
              <div class="testimonial-role"><?= __('about_testimonial_2_role') ?></div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="testimonial-card">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">"<?= __('about_testimonial_3') ?>"</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">S</div>
            <div>
              <div class="testimonial-name"><?= __('about_testimonial_3_name') ?></div>
              <div class="testimonial-role"><?= __('about_testimonial_3_role') ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== SECTION 9: CTA ========== -->
<section class="cta-section" id="cta-about">
  <div class="container">
    <h2><?= __('about_cta_title') ?></h2>
    <p><?= __('about_cta_subtitle') ?></p>
    <div>
      <a href="contact.php" class="btn-cta-white"><?= __('about_cta_btn1') ?></a>
      <a href="yourchild.php" class="btn-cta-outline"><?= __('about_cta_btn2') ?></a>
    </div>
  </div>
</section>

<!-- ========== COUNTER ANIMATION SCRIPT ========== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const counters = document.querySelectorAll('.stat-number[data-target]');
  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        const counter = entry.target;
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        const timer = setInterval(function() {
          current += step;
          if (current >= target) {
            current = target;
            clearInterval(timer);
          }
          if (target >= 1000) {
            counter.textContent = Math.floor(current).toLocaleString('fr-FR');
          } else {
            counter.textContent = Math.floor(current);
          }
        }, 16);
        observer.unobserve(counter);
      }
    });
  }, { threshold: 0.3 });
  counters.forEach(function(c) { observer.observe(c); });
});
</script>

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
