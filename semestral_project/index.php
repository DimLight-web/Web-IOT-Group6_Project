<?php 

session_start();
include 'includes/get_info.php';

$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

/* Picture for each service card. It uses the latest photo the admin
uploaded for that type (Resort Facilities), or the default photo.*/
$cardImages = array(
    'room' => 'uploads/acroom.jpg',
    'cottage' => 'uploads/cottage.jpg',
    'table' => 'uploads/table.jpg'
);

foreach ($cardImages as $type => $defaultImage) {
	$result = $conn->query("SELECT image FROM accommodations WHERE type = '$type' 
                            AND image IS NOT NULL AND image != '' 
	                        ORDER BY id DESC LIMIT 1");

	if ($result && $result->num_rows > 0) {
		$row = $result->fetch_assoc();
		$cardImages[$type] = 'uploads/' . $row['image'];
	}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> MERVZ Place Beach Resort </title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700;800&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<style>
	* {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
  	body {
  		color: #666b60;
  		background: #ffffff;
  		font-family: 'Nunito', sans-serif;
  	}
	h1, h2, h3, h4, h5 {
      font-family: 'Fraunces', sans-serif;
    }

    /* Navigation Bar */
  	.navbar {
  		background: rgba(255,255,255,0.97);
  		box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
  	}
  	.navbar-brand {
  		color: #303b2a;
  		font-family: 'Fraunces', sans-serif; font-size: 23px;
  		padding-right: 15px;
  	}
  	.navbar-brand span {
  		color: #829354;
  	}
  	.navbar-nav .nav-link {
  		color: #555b50;
  		font-size: 15px; font-weight: 500;
  		margin: 0 10px;
  		transition: 0.3s;
  	}
  	.navbar-nav .nav-link:hover,
  	.navbar-nav .nav-link.active {
  		color: #829354;
  	}
  	.navbar-toggler {
  		border: none;
  		transition: 0.3s;
  	}
  	.navbar-toggler:hover {
  		background: rgba(169, 184, 121, 0.15);
  		border-radius: 4px;
  	}
  	.navbar-toggler:focus,
  	.navbar-toggler:active {
  		outline: none; box-shadow: none;
  	}

  	/* Home */
  	.hero-section {
  		min-height: 620px;
  		display: flex; align-items: center; position: relative;
  		background: linear-gradient(
  							90deg, 
  							rgba(20, 35, 27, 0.65),
  							rgba(20, 35, 27, 0.12)
  						), 
  							url('uploads/sunny.avif');
  		background-size: cover; background-position: center;
  	}

    /* Live resort weather card */
    .hero-section .container { position: relative; }
    .weather-card {
        position: absolute; top: 28px; right: 12px; width: 340px;
        padding: 24px 26px; color: #33445a;
        background: rgba(245, 249, 255, 0.82);
        border: 1px solid rgba(255,255,255,0.55); border-radius: 18px;
        box-shadow: 0 12px 35px rgba(15, 35, 55, 0.16);
        backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); z-index: 3;
    }
    .weather-card-top, .weather-reading, .weather-detail {
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
    }
    .weather-card-top { color: #52647a; font-size: 11px; font-weight: 800; letter-spacing: 1.5px; margin-bottom: 16px; }
    .weather-live { color: #27845d; letter-spacing: 1px; }
    .weather-live::before { content: ''; display: inline-block; width: 7px; height: 7px; margin-right: 6px; border-radius: 50%; background: #35ad70; }
    .weather-reading { padding-bottom: 18px; border-bottom: 1px solid rgba(76, 99, 125, .2); }
    .weather-temperature { color: #344a65; font-family: 'Fraunces', serif; font-size: 42px; line-height: 1.1; }
    .weather-caption { color: #68788b; font-size: 12px; margin-top: 4px; }
    .weather-icon { font-size: 43px; line-height: 1; }
    .weather-details { padding-top: 15px; }
    .weather-detail { font-size: 13px; margin: 9px 0; }
    .weather-detail span:first-child { color: #718096; }
    .weather-detail strong { color: #40536b; font-weight: 800; text-align: right; }
    .weather-updated { color: #7b8797; font-size: 10px; margin: 13px 0 0; }
    .weather-note { color: #718096; font-size: 11px; line-height: 1.5; margin: 12px 0 0; }
    .hero-section.weather-wet {
        background-image: linear-gradient(90deg, rgba(13, 28, 43, .68), rgba(13, 28, 43, .18)),
          url('uploads/rainy.jpg');
    }
    .hero-section.weather-dry {
        background-image: linear-gradient(90deg, rgba(20, 35, 27, 0.65), rgba(20, 35, 27, 0.12)),
          url('uploads/sunny.avif');
    }

  	.hero-content {
  		max-width: 650px;
  		padding: 120px 15px 130px;
  	}
  	.hero-subtitle {
  		color: #e4edc9;
  		font-size: 13px; font-weight:  800;
  		letter-spacing: 4px;
  		margin-bottom: 20px;
  	}
	.hero-title {
		color: #fff;
		font-size:  clamp(45px, 6vw, 76px);
	}
	.hero-description {
		color: rgba(255, 255, 255, 0.9);
		font-size:  17px;
		line-height: 1.8;
		max-width: 520px;
		margin-bottom: 35px;
	}
	.hero-btn {
		color: white; text-decoration: none;
		font-weight: 800;
		background: #a9b879;
		padding: 15px 32px;
		border-radius: 3px;
		display: inline-block;
		transition: 0.3s;
	}
	.hero-btn:hover {
		background: #829354;
	}

	/* Activity Highlights Carousel */
    .activity-section { background: #ffffff; padding: 90px 0; }
    .activity-heading { text-align: center; max-width: 700px; margin: 0 auto 38px; }
    .activity-carousel {
        max-width: 1050px; margin: 0 auto; border-radius: 10px;
        overflow: hidden; box-shadow: 0 14px 35px rgba(0,0,0,.12);
        background: #f8f7f2;
    }
    .activity-carousel .carousel-item img {
        width: 100%; height: 520px; object-fit: cover;
    }
    .activity-carousel .carousel-control-prev,
    .activity-carousel .carousel-control-next { width: 9%; }
    .activity-carousel .carousel-control-prev-icon,
    .activity-carousel .carousel-control-next-icon {
        width: 44px; height: 44px; border-radius: 50%;
        background-color: rgba(48,59,42,.78); background-size: 55%;
    }
    .activity-carousel .carousel-indicators [data-bs-target] {
        width: 9px; height: 9px; border: 0; border-radius: 50%; margin: 0 5px;
    }
    .activity-caption {
        position: absolute; left: 0; right: 0; bottom: 0;
        padding: 42px 20px 30px; color: #fff; text-align: center;
        font-size: 17px; font-weight: 800;
        background: linear-gradient(transparent, rgba(0,0,0,.58));
    }

    /* About Us */
	.about-section {
		background: #f8f7f2;
		padding: 120px 90px;
	}
	    .activity-section { padding: 60px 0; }
        .activity-carousel .carousel-item img { height: 300px; }
        .activity-caption { font-size: 14px; padding: 35px 15px 24px; }
        .about-img {
		width: 100%; height: 440px;
		object-fit: cover;
		border-radius: 4px;
	}
	.about-content {
		padding-left: 30px;
	}
	.about-content p {
	    font-size: 15px;
	    line-height: 2;
	    margin-bottom: 18px;
  	}
  	.about-btn {
  		color: white;
  		background: #a9b879;
		font-weight: 800; text-decoration: none;
		padding: 15px 32px; margin-top: 10px;
		border-radius: 3px;
		display: inline-block;
		transition: 0.3s;
  	}
  	.about-btn:hover {
  		background: #829354;
  	}
  	.section-subtitle {
  		font-size: 12px; font-weight: 800;
  		color: #829354;
  		letter-spacing: 3px; text-transform: uppercase;
  	}
  	.section-title {
  		font-size: 43px;
  		line-height: 1.2;
  		margin-top: 12px; margin-bottom: 20px;
  	}

  	/* Services */
  	.services-section {
  		padding: 90px 0;
  	}
  	.service-heading {
  		text-align: center;
  		max-width: 650px;
  		margin: 0 auto 55px;
  	}
  	.service-heading p {
  		line-height: 1.8;
  	}
  	.service-card {
  		background: white;
  		height: 100%;
  		border: 1px solid #eeeeee; border-radius: 5px;
  		overflow: hidden;
  		transition: 0.3s;
  	}
  	.service-card:hover {
  		transform: translateY(-7px);
      	box-shadow: 0 12px 30px rgba(0,0,0,0.09);
  	}
  	.service-img {
  		width: 100%; height: 230px;
      	object-fit: cover;
  	}
  	.service-content {
  		padding: 25px;
  	}
  	.service-content h3 {
  		font-size: 24px;
  		margin-bottom: 13px;
  	}
  	.service-content p {
  		font-size: 14px;
  		line-height: 1.8; min-height: 75px;
  		margin-bottom: 50px;
  	}
  	.service-link {
  		color: #829354; text-decoration: none;
  		font-size: 14px; font-weight: 800;
  		border: 1px solid; border-radius: 4px;
  		padding: 8px 18px; margin-top: 10px;
  		display: inline-block;
  		transition: 0.3s;
  	}
  	.service-link:hover {
  		color: #303b2a;
  	}

  	/* Contact */
  	.contact-section {
  		background: #f8f7f2;
  		padding: 90px 0;
  	}
  	.contact-info {
  		padding: 20px 15px 20px 0;
  	}
  	.contact-item {
  		display: flex;
  		gap: 17px; margin-bottom: 28px;
  	}
  	.contact-icon {
  		color: #829354;
  		background: #e9eddc;
  		width: 45px; height: 45px; min-width: 45px;
  		display: flex; align-items: center; justify-content: center;
  		border-radius: 50%;
  	}
  	.contact-item h5 {
  		font-family: 'Nunito', sans-serif; font-size: 15px; font-weight: 800;
  		margin-bottom: 5px;
  	}
  	.contact-item p {
  		font-size: 14px;
  		margin-bottom: 0;
  		line-height: 1.8;
  	}

  	/* Footer */
  	footer {
  		color: rgba(255, 255, 255, 0.75);
  		background: #303b2a;
  		padding: 65px 0 20px;
  	}
  	footer h5 {
  		color: white;
  		font-family: 'Nunito', sans-serif; font-size: 16px; font-weight: 800;
  		margin-bottom: 22px;
  	}
  	footer p {
  		font-size: 13px;
  		line-height: 1.9;
  	}
  	footer a {
  		color: rgba(255,255,255,0.75); text-decoration: none;
  	}
  	footer a:hover {
  		color: #c8d69c;
  	}
  	.footer-social a {
  		font-size: 21px;
  		display: inline-block;
  		margin-right: 15px;
  	}
  	.footer-bottom {
  		font-size: 12px;
  		border-top: 1px solid rgba(255, 255, 255, 0.15);
  		padding-top: 20px; margin-top: 40px;
  		text-align: center;
  	}

  	.title {
  		color: #829354;
  		font-weight: 800;
  	}
  	.account {
  		color: #303b2a; background: none;
  		border: none; outline: none;
  	}
  	.account:hover {
  		text-decoration: underline;
  	}
  	.login-register-btn {
  		color: white;	
		background: #a9b879;
		font-weight: 700;
		border: none; border-radius: 4px;
		padding: 10px 20px;
		transition: 0.3s;
	}
	.login-register-btn:hover {
		background: #829354;
	}

  	@media (max-width: 991px) {
  		.container { padding: 0 24px; }
  		.navbar-nav { margin-top: 15px;}
  		.navbar-collapse {
  			padding: 15px 0; margin-top: 10px;
  			border-radius: 8px;
  		}
  		.nav-link { padding: 15px 0; }
  		.about-content{ padding-left: 0;}
  	}
    @media (max-width: 991px) {
        .weather-card { position: relative; top: auto; right: auto; width: min(100%, 420px); margin: 0 auto 35px; }
        .hero-section .container { display: flex; flex-direction: column; }
        .hero-content { padding-bottom: 35px; }
    }

  	
  	@media (max-width: 576px) {
  		.hero-section { min-height:  570px; } 
        .hero-content { padding: 80px 20px 100px; }
  		.hero-title { font-size: 46px; }
  		.hero-description { font-size: 15px; }
  		.section-title { font-size: 34px; }
  		.about-section,
  		.services-section { padding: 60px 0; }
  		.about-img {
  			height: 300px;
  			margin-bottom: 15px;
  		}
  	}
</style>

<body>

    <?php 
        $currentPage = 'index'; 
        include 'includes/navbar.php';
    ?>

	<main>
		<!-- Home Section -->
		<section class="hero-section mt-5" id="home">
			<div class="container">
				<div class="hero-content">
					<p class="hero-subtitle mt-5"> WELCOME TO MERVZ PLACE BEACH RESORT </p>
					<h1 class="hero-title"> Make room for <span style="font-style: italic; color: rgba(212, 223, 169);"> sunshine. </span></h1>

					<p class="hero-description"> Slow down, breathe in the sea air, 
						and enjoy a relaxing escape with your
						family and friends at MERVZ Place Beach Resort.
					</p>

					<a href="#services" class="hero-btn"> 
						Discover More 
						<i class="bi bi-arrow-right ms-2"></i>
					</a>
				</div>

                <!-- Live weather information from the ESP32 sensor API -->
                <aside class="weather-card" aria-label="Live resort weather">
                    <div class="weather-card-top">
                        <span>RESORT WEATHER</span>
                        <span class="weather-live">LIVE</span>
                    </div>
                    <div class="weather-reading">
                        <div>
                            <div class="weather-temperature" id="temperature">--.-°C</div>
                            <div class="weather-caption">Temperature</div>
                        </div>
                        <div class="weather-icon" id="weatherIcon" aria-hidden="true">☀️</div>
                    </div>
                    <div class="weather-details">
                        <div class="weather-detail"><span>Humidity</span><strong id="humidity">--%</strong></div>
                        <div class="weather-detail"><span>Rain Sensor</span><strong id="rain">Waiting for data</strong></div>
                    </div>
                    <p class="weather-updated" id="updated">Last reading: waiting for sensor...</p>
                    <p class="weather-note">Check the weather conditions before visiting our resort.</p>
                </aside>
			</div>
		</section>

<!-- About Section -->
		<section class="about-section" id="about">
			<div class="container">
				<div class="row align-items-center g-5">
					
					<div class="col-lg-6">
						<img src="https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=1000&q=85"
                             class="about-img"
                             alt="Beautiful beach scenery">
					</div>

					<div class="col-lg-6">
						<div class="about-content">
							<span class="section-subtitle"> GET TO KNOW US </span>

							<h2 class="section-title"> 
								Your little escape 
								<span style="color: #829354;"> by the sea. </span>
							</h2>
							<p> Welcome to MERVZ Place Beach Resort, your relaxing
								seaside destination in Lian, Batangas.
							</p>

							<p> We offer a welcoming place where families and 
								friends can spend quality time together, enjoy the 
								beauty of the beach, and create unforgettable memories. 
							</p>

							<p> Whether you are planning a family getaway, a weekend 
								escape, or a simple beach day, MERVZ Place is ready to 
								welcome you.
							</p>

							<a href="#services" class="about-btn"> 
								Explore Our Resort 
								<i class="bi bi-arrow-right ms-2"></i>
							</a>
						</div>
					</div>

				</div>
			</div>
		</section>

				<!-- Activity Highlights Carousel -->
        <section class="activity-section" id="activities">
            <div class="container">
                <div class="activity-heading">
                    <span class="section-subtitle">MAKE MEMORIES WITH US</span>
                    <h2 class="section-title">Resort Activities & Moments</h2>
                    <p>Enjoy fun-filled beach activities, relaxing moments, and unforgettable experiences with family and friends.</p>
                </div>
                <div id="activityCarousel" class="carousel slide activity-carousel" data-bs-ride="carousel" data-bs-interval="4000">
                    <div class="carousel-indicators">
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="5" aria-label="Slide 6"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="6" aria-label="Slide 7"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="7" aria-label="Slide 8"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="8" aria-label="Slide 9"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="9" aria-label="Slide 10"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="10" aria-label="Slide 11"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="11" aria-label="Slide 12"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="12" aria-label="Slide 13"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="13" aria-label="Slide 14"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="14" aria-label="Slide 15"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="15" aria-label="Slide 16"></button>
                    <button type="button" data-bs-target="#activityCarousel" data-bs-slide-to="16" aria-label="Slide 17"></button>
                    </div>
                    <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="uploads/activity.jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (2).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (3).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (4).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (5).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (6).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (7).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (8).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (9).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (10).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (11).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (12).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (13).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (14).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (15).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (16).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    <div class="carousel-item">
                        <img src="uploads/activity (17).jpg" class="d-block w-100" alt="Beach activity at MERVZ Place Beach Resort" loading="lazy">
                        <div class="activity-caption">Moments at MERVZ Place Beach Resort</div>
                    </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#activityCarousel" data-bs-slide="prev" aria-label="Previous activity photo">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#activityCarousel" data-bs-slide="next" aria-label="Next activity photo">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </section>

        <!-- Services Section -->
		<section class="services-section" id="services">
			<div class="container text-center">
				<div class="service-heading">
					<span class="section-subtitle"> EXPERIENCE MERVZ PLACE </span>
					<h2 class="section-title"> What We Offer </h2>
					<p class="section-description"> Make the most out of your beach getaway. Discover our accommodations 
						and reservation options designed for your comfort and convenience. 
					</p>
				</div>

				<div class="row g-4">

					<!-- Rooms -->
					<div class="col-md-6 col-lg-4">
						<div class="service-card">
							<img src="<?= $cardImages['room']; ?>" class="service-img" alt="Comfortable resort room">
							<div class="service-content">
								<h3> Room Reservation </h3>
								<p> Enjoy a comfortable and relaxing stay with your family and 
									friends. Reserve your room online with ease. 
								</p>

								<a class="service-link" href="offers.php?type=room"> View Details <i></i></a>
							</div>
						</div>
					</div>

					<!-- Cottages -->
					<div class="col-md-6 col-lg-4">
						<div class="service-card">
							<img src="<?= $cardImages['cottage']; ?>" class="service-img" alt="Beach cottage">
							<div class="service-content">
								<h3> Cottages </h3>
								<p> Spend quality time with your loved ones in our cottage, perfect for group and family gathering. 
								</p>

								<a class="service-link" href="offers.php?type=cottage"> View Details <i></i></a>
							</div>
						</div>
					</div>

					<!-- Tables -->
					<div class="col-md-6 col-lg-4">
						<div class="service-card">
							<img src="<?= $cardImages['table']; ?>" class="service-img" alt="Dining table">
							<div class="service-content">
								<h3> Table Reservation </h3>
								<p> Reserve a table in advance and enjoy a convenient space for meals and special moments. 
								</p>

								<a class="service-link" href="offers.php?type=table"> View Details <i></i></a>
							</div>
						</div>
					</div>
				
				</div>
			</div>
		</section>

		<!-- Contacts Section -->
		<section class="contact-section" id="contact">
			<div class="container">
				<div class="text-center mb-5">
					<span class="section-subtitle"> WE'D LOVE TO HEAR FROM YOU </span>

					<h2 class="section-title"> Get In Touch </h2>
					<p class="section-description"> Have a question or need assistance? Feel free to contact us. </p>
				</div>

				<div class="row g-5 contact-info">
					
					<div class="col-lg-3">
						<div class="contact-item">
							<div class="contact-icon">
								<i class="bi bi-geo-alt"></i>
							</div>

							<div>
								<h5> Our Location </h5>
								<p> <?= htmlspecialchars($info['address']); ?> </p>
							</div>
						</div>
					</div>

					<div class="col-lg-3">
						<div class="contact-item">
							<div class="contact-icon">
								<i class="bi bi-telephone"></i>
							</div>

							<div>
								<h5> Phone Number </h5>
								<p> <?= htmlspecialchars($info['phone']); ?> </p>
							</div>
						</div>
					</div>

					<div class="col-lg-3">
						<div class="contact-item">
							<div class="contact-icon">
								<i class="bi bi-envelope"></i>
							</div>

							<div>
								<h5> Email Address </h5>
								<p> <?= htmlspecialchars($info['email']); ?> </p>
							</div>
						</div>
					</div>

					<div class="col-lg-3">
						<div class="contact-item">
							<div class="contact-icon">
								<i class="bi bi-clock"></i>
							</div>

							<div>
								<h5> Business Hours </h5>
								<p> <?= htmlspecialchars($info['hours']); ?> </p>
							</div>
						</div>
					</div>

				</div>
                
                <!-- Only admin can edit contact information -->
				<?php if ($isAdmin): ?>
					<div class="text-center mt-2">
						<a href="admin/settings.php#resortInformation" class="service-link">
							<i class="bi bi-pencil-square me-1"></i>
							Edit contact information
						</a>
					</div>
				<?php endif; ?>

			</div>
		</section>
	</main>

	<footer>
		<div class="container">
			<div class="row g-4">
				
				<div class="col-md-6 col-lg-3">
					<h5> MERVZ Place Beach Resort </h5>
					<p> Sun, sand, and sea. Experience a relaxing beach getaway and create unforgettable memories with your family and friends.</p>
				</div>

				<div class="col-md-6 col-lg-3">
					<h5> Contact Information </h5>
					<p>
						<i class="bi bi-geo-alt me-2"></i>
						<?= htmlspecialchars($info['address']); ?> 
					</p>

					<p>
						<i class="bi bi-telephone me-2"></i>
						<?= htmlspecialchars($info['phone']); ?>
					</p>

					<p>
						<i class="bi bi-envelope me-2"></i>
						<?= htmlspecialchars($info['email']); ?> 
					</p>
				</div>

				<div class="col-md-6 col-lg-3">
					<h5> Business Hours </h5>
					<p> <?= htmlspecialchars($info['hours']); ?> </p>

					<h5 class="mt-4"> Follow Us </h5>
					<div class="footer-social">
						<a href="#" aria-label="Facebook">
							<i class="bi bi-facebook"></i>
						</a>

						<a href="#" aria-label="Instagram">
							<i class="bi bi-instagram"></i>
						</a>
					</div>
				</div>

				<div class="col-md-6 col-lg-3">
					<h5> Find Us Here </h5>

					<iframe class="w-100 rounded"  height="180" loading="lazy" style="border:0;"
                  src="https://maps.google.com/maps?q=MERVZ%20PLACE%20BEACH%20RESORT%20Lian%20Batangas&output=embed"
                  allowfullscreen>
          </iframe>
				</div>

			</div>

			<div class="footer-bottom">
				<p class="mb-0"> &copy; 2026 MERVZ Place Beach Resort. All Rights Reserved.
				</p>
			</div>

		</div>
	</footer>

	<?php include 'includes/login.php' ?>
	<?php include 'includes/register.php' ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/auth.js"></script>

    <script>
    async function updateResortWeather() {
        try {
            const response = await fetch('api/get_sensor.php', { cache: 'no-store' });
            if (!response.ok) throw new Error('Weather API returned ' + response.status);
            const result = await response.json();
            // Current API format: { success: true, data: { temperature, humidity, rain_status, created_at } }
            // Also accepts the earlier format that returned the sensor row directly.
            const data = result && result.data ? result.data : result;
            if (!data || data.temperature === undefined) return;

            document.getElementById('temperature').textContent = Number(data.temperature).toFixed(1) + '°C';
            document.getElementById('humidity').textContent = Number(data.humidity).toFixed(1) + '%';
            const isWet = String(data.rain_status).toUpperCase() === 'WET';
            document.getElementById('rain').textContent = isWet ? 'Rain Detected' : 'No Rain';
            document.getElementById('weatherIcon').textContent = isWet ? '🌧️' : '☀️';
            document.getElementById('updated').textContent = 'Last reading: ' + (data.created_at || 'Recently');
            const hero = document.querySelector('.hero-section');
            hero.classList.toggle('weather-wet', isWet);
            hero.classList.toggle('weather-dry', !isWet);
        } catch (error) {
            console.error('Unable to load resort weather:', error);
            document.getElementById('updated').textContent = 'Weather data is temporarily unavailable.';
        }
    }
    updateResortWeather();
    setInterval(updateResortWeather, 5000);
    </script>

</body>
</html>