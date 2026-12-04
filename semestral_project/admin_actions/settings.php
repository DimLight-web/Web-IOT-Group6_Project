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

function reply($status, $message='', $data = null) {
	$response['status'] = $status;

	if ($message !== '') {
        $response['msg'] = $message;
    }

	if ($data !== null) {
        $response['data'] = $data;
    }

	echo json_encode($response);
	exit;
}

// Updates the administrator information (not the password)
if ($action === 'update_admin') {
	$id = (int) ($_SESSION['user_id'] ?? 0);

	$full_name = $_POST['full_name'] ?? '';
	$email = $_POST['email'] ?? '';
	$contact_number = $_POST['contact_number'] ?? '';

    // Checks if the fields are empty
	if ($full_name === '' || $email === '' || $contact_number === '') {
        reply('error', 'Please complete all fields.');

	} else {
		$sql = "UPDATE users SET full_name = '$full_name', 
                       email = '$email', contact_number = '$contact_number'
				WHERE id = $id AND role = 'admin'";

		$result = $conn->query($sql);
		if ($result) {
			$_SESSION['full_name'] = $full_name;
			$_SESSION['email'] = $email;

            reply('success', 'Administrator information updated successfully!');

		} else {
            reply('error', 'Failed to update administrator information.');
		}
	}
}

// Change administrator password (the password)
if ($action === 'change_password') {
    $id = (int) ($_SESSION['user_id'] ?? 0);

    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if fields are empty
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        reply('error', 'Please complete all password fields.');

    // Check if new password and confirm password match
    } elseif ($new_password !== $confirm_password) {
        reply('error', 'New passwords do not match.');

    // Check password length
    } elseif (strlen($new_password) < 6) {
        reply('error', 'Password must be at least 6 characters.');

    } else {
        // Get the current password from the database
        $sql = "SELECT password FROM users WHERE id = $id AND role = 'admin'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $admin = $result->fetch_assoc();

            // Check if current password is correct
            if (password_verify($current_password, $admin['password'])) {

                // Hash the new password
                $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);

                // Update password in database
                $sql = "UPDATE users SET password = '$new_password_hash'
                        WHERE id = $id AND role = 'admin'";

                if ($conn->query($sql)) {
                    reply('success', 'Password updated successfully.');

                } else {
                    reply('error', 'Failed to update password. Please try again later.');
                }

            } else {
               reply('error', 'Current password is incorrect.');
            }

        } else {
            reply('error', 'Administrator not found.');
        }
    }
}

// Update the resort contact information (shown on the homepage)
if ($action === 'update_resort_info') {
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $hours = trim($_POST['hours'] ?? '');

    if ($address === '' || $phone === '' || $email === '' || $hours === '') {
        reply('error', 'Please complete all fields.');

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        reply('error', 'Please enter a valid email address.');

    } else {
        $fields = array('address' => $address, 'phone' => $phone, 'email' => $email, 'hours' => $hours);

        foreach ($fields as $key => $value) {
            $value = $conn->real_escape_string($value);

            // Adds the row if it does not exist yet, or updates it
            $conn->query("INSERT INTO resort_info (info_key, info_value) 
                          VALUES ('$key', '$value') 
                          ON DUPLICATE KEY UPDATE info_value = '$value'");
        }

        reply('success', 'Resort information updated. The homepage now shows the new details.');
    }
}



