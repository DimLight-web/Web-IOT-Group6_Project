<?php
session_start();
include 'includes/get_info.php';

// Only customers who are logged in can see this page
if (!isset($_SESSION['user_id'])) {
	header('Location: offers.php?login=1');
	exit;
}

if ($_SESSION['role'] === 'admin') {
	header('Location: admin/reservations.php');
	exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> My Reservations | MERVZ Place Beach Resort </title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700;800&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }	
        body {
            font-family: 'Nunito', sans-serif;
            background: #ffffff;
            color: #666b60;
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

        /* Breadcrumb */
        .breadcrumb-bar {
            padding: 12px 0; margin-top: 68px;
            background: #f8f7f2;
            border-bottom: 1px solid #eeeeee;
        }
        .breadcrumb-bar .breadcrumb {
            --bs-breadcrumb-divider: '>'; --bs-breadcrumb-divider-color: #829354;
            font-size: 14px; font-weight: 600;
        }
        .breadcrumb-bar .breadcrumb-item a {
            color: #829354;
            text-decoration: none;
            transition: 0.3s;
        }
        .breadcrumb-bar .breadcrumb-item a:hover {
            color: #303b2a;
            cursor: pointer;
        }
        .breadcrumb-bar .breadcrumb-item a:active {
            color: #555b50;
        }

        /* Offers / Services */
        .offers-section{
            padding-top: 50px; padding-bottom: 60px;
        }
        .section-subtitle {
            color: #829354;
            font-size: 25px;
            letter-spacing: 2px; text-transform: uppercase;
        }
        .section-title {
            color: #303b2a;
            font-size: 43px;
            line-height: 1.2;
            margin-top: 12px; margin-bottom: 20px;
        }
        .offers-heading p {
            line-height: 1.8;
        }

        /* Filters */
        .filter-label {
            color: #555b50;
            font-size: 14px; font-weight: 700;
            margin-bottom: 15px;
        }
        .filter-btns {
            display: flex; flex-wrap: wrap; gap: 25px;
            padding-top: 10px; margin-bottom: 50px;
        }
        .filter-btn {
            color: #829354;
            background: white;
            font-size: 14px; font-weight: 800;
            border: 1px solid #D0D0D0; border-radius: 3px;
            padding: 5px 24px;
            transition: 0.3s;
            }
        .filter-btn:hover,
        .filter-btn.active {
            color: white;
            background: #829354;
            border-color: #829354;
        }
        .offer-card {
            background: white;
            border: 1px solid #eeeeee; border-radius: 5px;
        }
        .offers-section .card {
            height: 100%;
            border: 1px solid #eeeeee; border-radius: 5px;
            overflow: hidden;
            transition: 0.3s;
        }
        .offers-section .card:hover {
            transform: translateY(-7px); box-shadow: 0 12px 30px rgba(0,0,0,0.09);
        }
        .card-img-top {
            height: 230px;
            object-fit: cover;
        }
        .card-body {
            padding: 25px;
        }
        .card-body h3 {
            color: #303b2a;
            font-size: 24px;
            margin-bottom: 13px;
        }
        .offer-info {
            font-size: 14px;
            margin-bottom: 6px;
        }
        .offer-price {
            color: #829354;
            font-size: 22px; font-weight: 800;
            margin-bottom: 10px;
        }
        .no-offers {
            padding: 40px 0;
        }

    /* Reserve Button */
        .reserve-btn {
            color: white;
            background: #a9b879;
            display: inline-block;
            border: none;
            padding: 5px 20px;
            text-decoration: none;
            transition: 0.3s;
        }
        .reserve-btn:hover {
            background: #829354;
        }
        .reserve-btn:disabled {
            background: #bdbdbd;
            cursor: not-allowed;
        }

        /* Status Available / Unavailable */
        .status-available {
            color: #829354;
            background: #e9eddc;
            display: inline-block;
            font-size: 12px; font-weight: 800;
            padding: 5px 14px;
            border-radius: 20px;
        }
        .status-unavailable {
            color: #999;
            background: #f1f1f1;
            font-size: 12px; font-weight: 800;
            display: inline-block;
            padding: 5px 14px;
            border-radius: 20px;
        }


        /* Reservation cards */
        .res-card {
            background: white;
            height: 100%;
            border: 1px solid #eeeeee; border-radius: 5px;
            overflow: hidden;
        }
        .res-card img {
            width: 100%; height: 170px;
            object-fit: cover;
        }
        .res-card-body {
            padding: 22px;
        }
        .res-card-body h3 {
            color: #303b2a;
            font-size: 22px;
            margin: 6px 0 12px;
        }
        .res-card-body p {
            font-size: 14px;
            margin-bottom: 6px;
        }
        .res-id {
            color: #829354;
            font-size: 12px; font-weight: 800;
            letter-spacing: 2px;
        }
        .res-note {
            font-size: 13px;
            border-top: 1px solid #eeeeee;
            padding-top: 12px; margin-top: 12px;
        }
        .new-update {
            color: white;
            background: #b5534a;
            font-size: 11px; font-weight: 800;
            border-radius: 20px;
            padding: 3px 10px; margin-left: 6px;
        }
        .status {
            display: inline-block;
            font-size: 12px; font-weight: 800;
            padding: 5px 14px;
            border-radius: 20px;
        }
        .status-pending {
            color: #d69751;
            background: #fff0df;
        }
        .status-confirmed {
            color: #829354;
            background: #e9eddc;
        }
        .status-cancelled {
            color: #b5534a;
            background: #f5d5d0;
        }
        .cancel-btn {
            color: #b5534a;
            background: white;
            font-size: 13px; font-weight: 700;
            border: 1px solid #e6b9b3; border-radius: 4px;
            padding: 5px 15px; margin-top: 8px;
            transition: 0.3s;
        }
        .cancel-btn:hover {
            color: white;
            background: #b5534a;
        }

        footer {
            color: rgba(255, 255, 255, 0.75);
            background: #303b2a;
            font-size: 13px;
            text-align: center;
            padding: 25px 0;
            margin-top: 60px;
        }


        @media (max-width: 991px) {
            .container { padding: 0 24px; }
            .navbar-nav { margin-top: 15px; }
            .navbar-collapse {
                padding: 15px 0;
                margin-top: 10px;
                border-radius: 8px;
            }
            .nav-link { padding: 15px 0; }
            #present-user {  display: none; }
        }

        @media (max-width: 576px) {
            .section-title { font-size: 34px; }
            .offers-section{ padding: 60px 0; }
        }

    </style>

</head>
<body>

    <?php 
        $currentPage = 'my_reservations'; 
        include 'includes/navbar.php'; 
    ?>

	<nav class="breadcrumb-bar" aria-label="breadcrumb">
		<div class="container">
			<ol class="breadcrumb mb-0">
				<li class="breadcrumb-item">
					<i class="bi bi-house-door me-1"></i>
					<a href="index.php"> Home </a>
				</li>

				<li class="breadcrumb-item active" aria-current="page"> My Reservations </li>
			</ol>
		</div>
	</nav>

	<main>
		<section class="offers-section">
			<div class="container">

				<div class="offers-heading">
					<span class="section-subtitle"> My Reservations </span>
					<p> Check here if the resort already confirmed your reservation. </p>
				</div>
				<hr>

				<!-- Messages about reservations that were confirmed or cancelled -->
				<div id="updateBox"> </div>

				<div class="row g-4 mt-1" id="myReservations"> 
					<p> Loading... </p>
				</div>

				<p class="small mt-5">
					<i class="bi bi-telephone me-1"></i>
					Need to change or cancel a confirmed reservation? Please contact us at
					<strong> <?= htmlspecialchars($info['phone']); ?> </strong>.
				</p>

			</div>
		</section>
	</main>

	<footer>
		<div class="container">
			<p class="mb-0"> &copy; 2026 MERVZ Place Beach Resort. All Rights Reserved. </p>
		</div>
	</footer>

	<?php include 'includes/login.php' ?>
	<?php include 'includes/register.php' ?>

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script src="assets/js/auth.js"></script>

  <script src="assets/js/my_reservations.js"></script>
    
</body>
</html>