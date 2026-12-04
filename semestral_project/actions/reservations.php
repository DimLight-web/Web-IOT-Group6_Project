<?php 

session_start();
include '../includes/dbconn.php';

date_default_timezone_set('Asia/Manila');

header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';
$response = array();

// Send a messag back and stop
function reply($status, $message='', $data = null) {
	$response['status'] = $status;

	if ($message !== '') {
        $response['message'] = $message;
    }

	if ($data !== null) {
        $response['data'] = $data;
    }

	echo json_encode($response);
	exit;
}

/* ---------------- BOOKINGS ---------------- */

// Reads the dates that are already booked for one accommodation (for the calendar)
if ($action === 'booked_dates') {
	$id = (int) ($_GET['id'] ?? 0);
	$today = date('Y-m-d');

	// Cancelled bookings do not block the dates
	$result = $conn->query("SELECT check_in, check_out FROM bookings 
	                        WHERE accommodation_id = $id 
	                        AND status != 'cancelled' 
	                        AND check_out >= '$today'");

	$dates = [];
	while ($row = $result->fetch_assoc()) {
		$dates[] = $row;
	}

	reply('success', '', $dates);
}

// Create a new reservation (the status starts as "pending")
if ($action === 'create_booking') {
	if (!isset($_SESSION['user_id'])) {
		reply('error', 'Please log in first to book a reservation.');
	}

	if ($_SESSION['role'] !== 'customer') {
		reply('error', 'Admin accounts cannot make a reservation.');
	}

	$user_id = (int) $_SESSION['user_id'];
	$accommodation_id = (int) ($_POST['accommodation_id'] ?? 0);
	$check_in = $_POST['check_in'] ?? '';
	$check_out = $_POST['check_out'] ?? '';
	$guests = (int) ($_POST['guests'] ?? 0);
	$today = date('Y-m-d');

	// The dates must be real dates like 2026-12-25
	if (date('Y-m-d', strtotime($check_in)) !== $check_in || date('Y-m-d', strtotime($check_out)) !== $check_out) {
		reply('error', 'Please select valid dates.');
	}

	// Get the accommodation
	$result = $conn->query("SELECT * FROM accommodations WHERE id = $accommodation_id");
	if ($result->num_rows === 0) {
		reply('error', 'Accommodation not found.');
	}
	$accommodation = $result->fetch_assoc();

	if ($accommodation['status'] !== 'available') {
		reply('error', 'Sorry, this accommodation is not available right now.');
	}

	if ($check_in < $today) {
		reply('error', 'You cannot book a date that already passed.');
	}

	// A table is only for one day. Rooms and cottages need a check-out after the check-in
	if ($accommodation['type'] === 'table') {
		$check_out = $check_in;
		$sameDates = "check_in = '$check_in'";
	} else {
		if ($check_out <= $check_in) {
			reply('error', 'Check-out date must be after the check-in date.');
		}
		$sameDates = "check_in < '$check_out' AND check_out > '$check_in'";
	}

	// Make sure nobody else booked the same dates
	$result = $conn->query("SELECT id FROM bookings 
	                        WHERE accommodation_id = $accommodation_id 
	                        AND status != 'cancelled' 
	                        AND $sameDates");
	if ($result->num_rows > 0) {
		reply('error', 'Sorry, those dates were already booked. Please choose other dates.');
	}

	// Get the customer information
	$result = $conn->query("SELECT full_name, contact_number, email FROM users WHERE id = $user_id");
	$user = $result->fetch_assoc();

	$full_name = $user['full_name'];
	$contact_number = $user['contact_number'];
	$email = $user['email'];

	$sql = "INSERT INTO bookings (accommodation_id, user_id, full_name, contact_number, email, check_in, check_out, guests, status)
	        VALUES ($accommodation_id, $user_id, '$full_name', '$contact_number', '$email', '$check_in', '$check_out', $guests, 'pending')";

	if ($conn->query($sql)) {
		reply('success', 'Your reservation was sent and is now waiting for the resort to confirm it. You can see the update in My Reservations.');
	}

	reply('error', 'Failed to save your reservation. Please try again.');
}

// Reads the reservations of the customer who is logged in
if ($action === 'my_bookings') {
	if (!isset($_SESSION['user_id'])) {
		reply('error', 'Please log in first.');
	}

	$user_id = (int) $_SESSION['user_id'];

	$sql = "SELECT b.id, b.check_in, b.check_out, b.guests, b.status, b.seen_by_customer,
	            a.name AS accommodation_name, a.type AS accommodation_type, a.image,
	            IF(a.type = 'table', a.price, a.price * DATEDIFF(b.check_out, b.check_in)) AS total
	        FROM bookings b
	        JOIN accommodations a ON a.id = b.accommodation_id
	        WHERE b.user_id = $user_id
	        ORDER BY b.created_at DESC";

	$result = $conn->query($sql);

	$bookings = [];
	while ($row = $result->fetch_assoc()) {
		$bookings[] = $row;
	}

	reply('success', '', $bookings);
}

// The customer saw the updates, so the red number in the navbar goes away
if ($action === 'mark_seen') {
	if (!isset($_SESSION['user_id'])) {
		reply('error', 'Please log in first.');
	}

	$user_id = (int) $_SESSION['user_id'];
	$conn->query("UPDATE bookings SET seen_by_customer = 1 WHERE user_id = $user_id");

	reply('success');
}

// The customer cancels his / her own reservation (only while it is still pending)
if ($action === 'cancel_my_booking') {
	if (!isset($_SESSION['user_id'])) {
		reply('error', 'Please log in first.');
	}

	$user_id = (int) $_SESSION['user_id'];
	$id = (int) ($_POST['id'] ?? 0);

	$conn->query("UPDATE bookings SET status = 'cancelled' 
	              WHERE id = $id AND user_id = $user_id AND status = 'pending'");

	if ($conn->affected_rows > 0) {
		reply('success', 'Your reservation was cancelled.');
	}

	reply('error', 'This reservation can no longer be cancelled here. Please contact the resort.');
}
/* ------------------ END ------------------ */

?>
