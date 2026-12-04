<?php

session_start();
include 'includes/dbconn.php';

date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['user_id'])) {
	header('Location: offers.php?login=1');
	exit;
}

$isAdmin = $_SESSION['role'] === 'admin';

// The name and contact number of the customer (shown in Guest Information)
$userName = '';
$userContact = '';

$userId = (int) $_SESSION['user_id'];
$result = $conn->query("SELECT full_name, contact_number FROM users WHERE id = $userId");
if ($result && $result->num_rows > 0) {
	$user = $result->fetch_assoc();
	$userName = $user['full_name'];
	$userContact = $user['contact_number'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Reservation | MERVZ Place Beach Resort </title>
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

	.booking-section {
		padding: 60px 0 90px;
		background: #f8f7f2;
	}
	.booking-card {
		background: white;
		border: 1px solid #eeeeee; border-radius: 5px;
		padding: 28px;
	}
	.booking-card h3 {
		font-size: 26px;
        color: #303b2a;
        margin: 8px 0 15px;
	}
	.booking-card h4{
		font-size: 22px;
        color: #303b2a;
        margin-bottom: 18px;
	}
	.section-subtitle {
		font-size: 12px; font-weight: 800;
		color: #829354;
		letter-spacing: 3px; text-transform: uppercase;
	}

	.step-bar {
		display: flex; justify-content: center; gap: 10px;
		margin-bottom: 30px;
	}
	.step-item {
		flex: 1;
		text-align: center;
		font-size: 13px; font-weight: 700;
		color: #aaaaaa;
	}
	.step-item span {
		display: flex; align-items: center; justify-content: center;
		background: #eeeeee;
        color: #999999;
		width: 38px; height: 38px;
		margin: 0 auto 8px;
		border-radius: 50%;
		font-weight: 800;
	}
	.step-item.active {
		color: #303b2a;
	}
	.step-item.active span {
		background: #829354;
        color: white;
	}
	.step-item.done {
		color: #829354;
	}
	.step-item.done span {
		background: #e9eddc;
        color: #829354;
	}
	.step-panel {
		display: none;
	}
	.step-panel.active {
		display: block;
	}
	.step-btns {
		display: flex; justify-content: space-between; gap: 10px;
		margin-top: 25px;
	}
	.step-btn {
		background: #a9b879;
        color: white;
        border: none;
        padding: 12px 28px;
        font-weight: 800;
        border-radius: 4px;
        transition: 0.3s;
	}
	.step-btn:hover {
		background: #829354;
		color: white;
	}
	.step-btn:disabled {
		background: #dddddd;
        color: #999999;
        cursor: not-allowed;
	}
	.step-btn-outline {
		background: #e9eddc;
        color: #829354;
	}
	.step-btn-outline:hover {
		background: #d4dfb4;
		color: #303b2a;
	}

	.offer-card {
		height: 100%;
		border: 1px solid #eeeeee; border-radius: 5px;
		padding: 22px;
		transition: 0.3s;
	}
	.offer-card:hover {
		transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.09);
	}
	.offer-card h3 {
		font-size: 22px;
		color: #303b2a;
		margin: 8px 0 12px;
	}

	

	/* Step 1 cards */
	.offer-card img {
		width: 100%; height: 170px;
		object-fit: cover;
		border-radius: 4px;
		margin-bottom: 12px;
	}
	.offer-card p {
		font-size: 14px;
		margin-bottom: 6px;
	}
	.offer-price {
		color: #829354;
		font-size: 20px; font-weight: 800;
	}
	.reserve-btn {
		display: inline-block;
		background: #a9b879;
		color: white;
		border: none; border-radius: 3px;
		padding: 6px 20px;
		transition: 0.3s;
	}
	.reserve-btn:hover {
		background: #829354;
	}
	.reserve-btn:disabled {
		background: #bdbdbd;
		cursor: not-allowed;
	}
	.status-available {
		display: inline-block;
		background: #e9eddc;
		color: #829354;
		font-size: 12px; font-weight: 800;
		padding: 5px 14px;
		border-radius: 20px;
	}
	.status-unavailable {
		display: inline-block;
		background: #f1f1f1;
		color: #999;
		font-size: 12px; font-weight: 800;
		padding: 5px 14px;
		border-radius: 20px;
	}

	/* Step 2 */
	.detail-price {
		color: #829354;
		font-size: 26px; font-weight: 800;
	}
	.next-available {
		font-size: 13px; font-weight: 700;
		color: #555b50;
	}
	.summary-box {
		background: #f8f7f2;
		border-radius: 5px;
		font-size: 14px; line-height: 1.9;
		padding: 15px;
	}
	.form-message {
		color: #b5534a;
		font-size: 13px; font-weight: 700;
		min-height: 20px;
		margin: 12px 0 0;
	}

	/* Calendar */
	.cal-header {
		display: flex; align-items: center; justify-content: space-between;
		margin-bottom: 15px;
	}
	.cal-header h5 {
		color: #303b2a;
		font-size: 20px;
		margin: 0;
	}
	.cal-nav {
		color: #829354;
		background: #e9eddc;
		border: none; border-radius: 4px;
		width: 36px; height: 36px;
		transition: 0.3s;
	}
	.cal-nav:hover {
		color: white;
		background: #a9b879;
	}
	.cal-grid {
		display: grid;
		grid-template-columns: repeat(7, 1fr);
		gap: 5px;
	}
	.cal-dayname {
		color: #829354;
		font-size: 12px; font-weight: 800;
		text-align: center;
		padding: 6px 0;
	}
	.cal-day {
		color: #303b2a;
		background: #e9eddc;
		font-size: 14px; font-weight: 700;
		border: none; border-radius: 4px;
		padding: 10px 0;
		transition: 0.2s;
	}
	.cal-day:hover {
		background: #d4dfb4;
	}
	.cal-day.empty {
		background: transparent;
	}
	.cal-day.past {
		color: #bbbbbb;
		background: #f4f4f4;
		cursor: not-allowed;
	}
	.cal-day.booked {
		color: #b5534a;
		background: #f5d5d0;
	}
	.cal-day.in-range {
		background: #c8d69c;
	}
	.cal-day.selected {
		color: white;
		background: #829354;
	}
	.cal-legend {
		display: flex; flex-wrap: wrap;
		gap: 15px;
		font-size: 12px;
		margin-top: 18px;
	}
	.legend-box {
		display: inline-block;
		width: 14px; height: 14px;
		border-radius: 3px;
		margin-right: 5px;
		vertical-align: middle;
	}

	/* Footer */
	footer {
		color: rgba(255, 255, 255, 0.75);
		background: #303b2a;
		font-size: 13px;
		text-align: center;
		padding: 25px 0;
	}

  /* Large screens */
  @media (max-width: 991px) {
		.container { padding: 0 24px; }
		.navbar-nav { margin-top: 15px; }
		.navbar-collapse {
			padding: 15px 0;
			margin-top: 10px;
			border-radius: 8px;
		}
		.nav-link { padding: 15px 0; }
		#present-user { display: none; }
	}
  	
	/* Small screens */
	@media (max-width: 576px) {
		.section-title { font-size: 34px; }
		.offers-section{ padding: 60px 0; }
	}
</style>
</head>
<body>

    <?php 
        $currentPage = 'reservations'; 
        include 'includes/navbar.php'; 
    ?>

	<nav class="breadcrumb-bar" aria-label="breadcrumb">
		<div class="container">
			<ol class="breadcrumb mb-0">
				<li class="breadcrumb-item">
					<i class="bi bi-house-door me-1"></i>
					<a href="index.php"> Home </a>
				</li>

				<li class="breadcrumb-item"> <a href="offers.php"> Services </a> </li>
				<li class="breadcrumb-item active" aria-current="page"> Reservation </li>
			</ol>
		</div>
	</nav>

	<main>
		<section class="booking-section">
			<div class="container">

		<?php if ($isAdmin): ?>
            <div class="booking-card text-center">
                <h3> Admin accounts cannot book </h3>
                <p class="mb-4"> Please use a customer account to make a reservation. </p>
                <a href="offers.php" class="step-btn text-decoration-none d-inline-block"> Back to services </a>
            </div>

		<?php else: ?>
            <div id="stepsArea"> 

                <!-- Step bar -->
                <div class="step-bar">
                    <div class="step-item active" id="stepItem1">
                        <span> 1 </span> Select Unit
                    </div>

                    <div class="step-item" id="stepItem2">
                        <span> 2 </span> Check-in / Check-out
                    </div>

                    <div class="step-item" id="stepItem3">
                        <span> 3 </span> Guest Info
                    </div>

                    <div class="step-item" id="stepItem4">
                        <span> 4 </span> Confirmation
                    </div>
                </div>

                <!-- Step 1: Select a room / table / cottage to reserve -->
                <div class="booking-card step-panel" id="step1">
                    <h4> Select what you want to book </h4>
                    <div class="row g-4" id="offerList">
                        <p> Loading... </p>
                    </div>
                </div>

                <!-- Step 2: Check-in / Check-out  -->
                <div class="step-panel" id="step2">
                    <div class="row g-4">
                        
                        <div class="col-lg-5">
                            <div class="booking-card h-100">
                                <span class="section-subtitle" id="offerType"> </span>
                                <h3 id="offerName"> </h3>

                                <div>
                                    <span>
                                        <i class="bi bi-people"></i> 
                                        Capacity:
                                        <strong id="offerCapacity"></strong>
                                        persons 
                                    </span>
                                </div>

                                <p class="detail-price mb-3">
                                    &#8369;<span id="offerPrice"></span>
                                    <small class="fs-6 fw-normal" id="priceNote"></small>
                                </p>

                                <div class="next-available mb-3" id="nextAvailable"></div>
                                <div class="summary-box" id="summaryBox"> Select your date on the calendar. </div>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="booking-card h-100">
                                <h4> Choose your dates. </h4>

                                <div class="cal-header">
                                    <button type="button" class="cal-nav" id="prevMonth">
                                        <i class="bi bi-chevron-left"></i>
                                    </button>
                                    <h5 id="calTitle"></h5>
                                    <button type="button" class="cal-nav" id="nextMonth">
                                        <i class="bi bi-chevron-right"></i>
                                    </button>
                                </div>

                                <div class="cal-grid" id="calGrid"></div>

                                <p class="form-message" id="calMessage"></p>

                                <div class="cal-legend">
                                    <span>
                                        <span class="legend-box" style="background: #e9eddc;"></span>
                                        Available
                                    </span>

                                    <span>
                                        <span class="legend-box" style="background: #f5d5d0;"></span>
                                        Booked
                                    </span>

                                    <span>
                                        <span class="legend-box" style="background: #829354;"></span>
                                        Your Selection
                                    </span>

                                    <span>
                                        <span class="legend-box" style="background: #f4f4f4;"></span>
                                        Past Date
                                    </span>
                                </div>

                                <small class="d-block mt-3" id="calHelp"></small>
                            </div>
                        </div>

                    </div>

                    <div class="step-btns">
                        <button type="button" class="step-btn step-btn-outline" onclick="showStep(1)"> Back </button>
                        <button type="button" class="step-btn" onclick="goStep3()"> Next </button>
                    </div>
                </div>

                <!-- Step 3: Guest Info  -->
                <div class="booking-card step-panel" id="step3">
                    <h4> Guest Information </h4>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"> Full Name </label>
                            <input type="text" class="form-control" id="inputName" value="<?= htmlspecialchars($userName); ?>" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"> Contact Number </label>
                            <input type="text" class="form-control" id="inputContact" value="<?= htmlspecialchars($userContact); ?>" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"> Number of Guests </label>
                            <input type="number" class="form-control" id="inputGuests" min="1" placeholder="Enter number of guests">
                            <small id="guestHelp"></small>
                        </div>
                    </div>

                    <p class="form-message" id="guestMessage"></p>

                    <div class="step-btns">
                        <button type="button" class="step-btn step-btn-outline" onclick="showStep(2)"> Back </button>
                        <button type="button" class="step-btn" onclick="goStep4()"> Next </button>
                    </div>
                </div>

                <!-- Step 4: Confirmation  -->
                <div class="booking-card step-panel" id="step4">
                    <h4> Review and confirm your booking </h4>

                    <div class="summary-box" id="reviewBox"></div>

                    <div class="mt-3" id="bookingAlertBox"></div>

                    <div class="step-btns">
                        <button type="button" class="step-btn step-btn-outline" onclick="showStep(3)"> Back </button>
                        <button type="button" class="step-btn" id="confirmBtn" onclick="confirmBooking()"> Confirm Booking </button>
                    </div>
                </div>

            </div>

            <!-- Booking done -->
            <div class="booking-card text-center" id="bookingDone" style="display: none;">
                <h3> Booking submitted! </h3>
                <p class="mb-4" id="doneMessage"></p>
                <a class="step-btn step-btn-outline text-decoration-none d-inline-block me-2" href="offers.php"> Book Another </a>
                <a class="step-btn text-decoration-none d-inline-block" href="my_reservations.php"> View My Reservations </a>
            </div>

		<?php endif; ?>

			</div>
		</section>
	</main>

	<footer>
		<div class="container">
			<p class="mb-0">
				&copy; 2026 MERVZ Place Beach Resort.
                All Rights Reserved.
			</p>
		</div>
	</footer>

	<?php include 'includes/login.php' ?>
	<?php include 'includes/register.php' ?>

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/auth.js"></script>

    <script>
        var canBook = <?php echo $isAdmin ? 'false' : 'true'; ?>;
        var preId = <?php echo isset($_GET['id']) ? (int) $_GET['id'] : 0; ?>;
        var today = '<?php echo date('Y-m-d'); ?>';
    </script>

    <script src="assets/js/reservations.js"></script>
        
</body>
</html>