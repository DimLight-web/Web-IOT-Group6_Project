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


/* ---------- CUSTOMERS ----------- */
// Retrieves the users: admin and customers
if ($action === 'fetch_users') {
	// Never send the passwords
	$sql = "SELECT id, full_name, contact_number, email, role, created_at FROM users ORDER BY id";
	$result = $conn->query($sql);

	$users = array();
	if ($result && $result->num_rows > 0) {
		while ($row = $result->fetch_assoc()) {
			$users[] = $row;
		}
	}

	$response['status'] = 'success';
	$response['data'] = $users;

	echo json_encode($response);
	exit;
}

// Retrieves the information of one customer (for the View button in Customers)
if ($action === 'customer_details') {
    $id = (int)($_GET['id'] ?? 0);
    $today = date('Y-m-d');

    $result = $conn->query("SELECT id, full_name, contact_number, email, created_at 
                            FROM users WHERE id = $id AND role = 'customer'");

    if ($result->num_rows === 0) {
        $response['status'] = 'error';
        $response['msg'] = 'Customer not found.';

        echo json_encode($response);
        exit;
    }

    $customer = $result->fetch_assoc();

    // All the bookings of this customer, the latest check-in first
    $sql = "SELECT b.id, b.check_in, b.check_out, b.guests, b.status,
                a.name AS accommodation_name, a.type AS accommodation_type,
                IF(a.type = 'table', a.price, a.price * DATEDIFF(b.check_out, b.check_in)) AS total
            FROM bookings b
            JOIN accommodations a ON a.id = b.accommodation_id
            WHERE b.user_id = $id
            ORDER BY b.check_in DESC";
    $result = $conn->query($sql);

    $bookings = array();
    $pending = 0;
    $cancelled = 0;
    $visits = 0;           // confirmed bookings where the check-in date already came
    $totalSpent = 0;
    $lastVisit = null;
    $upcoming = null;
    $timesBooked = array(); // how many times each accommodation was booked

    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;

        if ($row['status'] === 'pending') {
            $pending++;
        }

        if ($row['status'] === 'cancelled') {
            $cancelled++;
            continue;
        }

        $name = $row['accommodation_name'];
        if (!isset($timesBooked[$name])) {
            $timesBooked[$name] = 0;
        }
        $timesBooked[$name]++;

        if ($row['status'] === 'confirmed') {
            if ($row['check_in'] <= $today) {
                $visits++;
                $totalSpent = $totalSpent + $row['total'];

                // The bookings are sorted by date, so the first one found is the latest
                if ($lastVisit === null) {
                    $lastVisit = $row;
                }

            } else {
                // The upcoming stay is the nearest date (the last one found)
                $upcoming = $row;
            }
        }
    }

    // The accommodation that the customer booked the most
    $favorite = '';
    if (count($timesBooked) > 0) {
        arsort($timesBooked);
        $favorite = key($timesBooked); // key() gives the first one after sorting
    }

    $response['status'] = 'success';
    $response['customer'] = $customer;
    $response['total_bookings'] = count($bookings);
    $response['pending'] = $pending;
    $response['cancelled'] = $cancelled;
    $response['visits'] = $visits;
    $response['total_spent'] = $totalSpent;
    $response['last_visit'] = $lastVisit;
    $response['upcoming'] = $upcoming;
    $response['favorite'] = $favorite;
    $response['recent'] = array_slice($bookings, 0, 5);

    echo json_encode($response);
    exit;
}

