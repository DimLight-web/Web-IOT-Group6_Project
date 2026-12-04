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

// Read all offers (accommodations)
if ($action === 'read_all') {
	$type = $_GET['type'] ?? 'all';

	if ($type === 'room' || $type === 'cottage' || $type === 'table') {
    $result = $conn->query("SELECT * FROM accommodations WHERE type = '$type' AND status = 'available'");
	} else {
		$result = $conn->query("SELECT * FROM accommodations WHERE status = 'available'");
	}

	$accomodations = [];
	while ($row = $result->fetch_assoc()) {
		$accomodations[] = $row;
	}

	reply('success', '', $accomodations);
}


?>