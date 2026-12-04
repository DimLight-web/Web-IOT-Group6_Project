<?php

session_start();
include '../includes/dbconn.php';

date_default_timezone_set('Asia/Manila');

header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';
$response = array();

// Only admins can use this file
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
	$response['status'] = 'error';
	$response['msg'] = 'Access denied.';
	echo json_encode($response);
	exit;
}


/* -------------- DASHBOARD --------------- */
// Retrieves the 5 most recent reservations
if ($action === 'top_five') {
    $today = date('Y-m-d');

    // Count pending reservations
    $result = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE status = 'pending'");
    $response['pending'] = $result->fetch_assoc()['total'];

    // Count confirmed reservations
    $result = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE status = 'confirmed'");
    $response['confirmed'] = $result->fetch_assoc()['total'];

    // Count customers
    $result = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'customer'");
    $response['customers'] = $result->fetch_assoc()['total'];

    // Count today's check-ins
    $result = $conn->query("SELECT COUNT(*) AS total FROM bookings 
                            WHERE check_in = '$today' 
                            AND status != 'cancelled'");
    $response['checkins'] = $result->fetch_assoc()['total'];

    // Get the 5 most recent bookings with accommodation details and total amount
    $sql = "SELECT b.id, b.full_name, b.check_in, b.status,
                a.name AS accommodation_name, a.type AS accommodation_type,
                IF(a.type = 'table', a.price, a.price * DATEDIFF(b.check_out, b.check_in)) 
                    AS total
            FROM bookings b
            JOIN accommodations a ON a.id = b.accommodation_id
            ORDER BY b.created_at DESC
            LIMIT 5";

    $result = $conn->query($sql);

    $recent = array();
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $recent[] = $row;
        }
    }

    $response['status'] = 'success';
    $response['recent'] = $recent;

    echo json_encode($response);
    exit;
}
/* ------------------ END ----------------- */


/* ------------ RESERVATIONS -------------- */
if ($action === 'read_reservations') {
    // Get bookings with accommodation details and calculate total amount
    $sql = "SELECT b.id, b.full_name, b.contact_number, b.check_in, b.check_out, b.guests, b.status,
            a.name AS accommodation_name, a.type AS accommodation_type,
            IF(a.type = 'table', a.price, a.price * DATEDIFF(b.check_out, b.check_in)) AS total
            FROM bookings b
            JOIN accommodations a ON a.id = b.accommodation_id
            ORDER BY b.created_at DESC";
    $result = $conn->query($sql);

    $reservations = array();
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $reservations[] = $row;
        }
    }

    $response['status'] = 'success';
    $response['data'] = $reservations;

    echo json_encode($response);
    exit;
}

// Confirm or cancel a reservation
if ($action === 'update_reservation') {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if ($status !== 'confirmed' && $status !== 'cancelled') {
        $response['status'] = 'error';
        $response['msg'] = 'Invalid status.';

        echo json_encode($response);
        exit;
    }

    $result = $conn->query("SELECT status, accommodation_id FROM bookings WHERE id = $id");

    if ($result->num_rows === 0) {
        $response['status'] = 'error';
        $response['msg'] = 'Reservation not found.';

    } else {
        $current = $result->fetch_assoc()['status'];

        // Only a pending reservation can be confirmed, and a cancelled one stays cancelled
        if ($current === 'cancelled' || ($status === 'confirmed' && $current !== 'pending')) {
            $response['status'] = 'error';
            $response['msg'] = 'This reservation can no longer be changed to ' . $status . '.';

        } else {
            // seen_by_customer = 0 makes the customer see the update in the website
            $sql = "UPDATE bookings SET status = '$status', seen_by_customer = 0 WHERE id = $id";

            if ($conn->query($sql)) {
                $response['status'] = 'success';
                $response['msg'] = 'Reservation was ' . $status . '. The customer will see this in My Reservations.';

            } else {
                $response['status'] = 'error';
                $response['msg'] = 'Failed to update the reservation.';
            }
        }
    }

    echo json_encode($response);
    exit;
}
/* ------------------ END ----------------- */


