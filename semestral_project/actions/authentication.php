<?php 

session_start();
include '../includes/dbconn.php';

date_default_timezone_set('Asia/Manila');

header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';
$response = array();

// Send a messag back and stop
function reply($status, $message='', $role = null) {
	$response['status'] = $status;

	if ($message !== '') {
        $response['message'] = $message;
    }

	if ($role !== null) {
        $response['role'] = $role;
    }

	echo json_encode($response);
	exit;
}

// Register
if ($action === 'register') {
	$full_name = $_POST['full_name'] ?? '';
	$contact_number = $_POST['contact_number'] ?? '';
	$email = $_POST['email'] ?? '';
	$password = $_POST['password'] ?? '';

	// Checks if all fields are complete
	if ($full_name === '' || $contact_number === '' || $email === '' || $password === '') {
		reply('error', 'Please fill up all the fields.');
	}

	// Email validation
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		reply('error', 'Please enter a valid email address.');
	}

	// Password length validation
	if(strlen($password) < 6) {
		reply('error', 'Password must be at least 6 characters.');
	}

	// Email duplication checker
	$result = $conn->query("SELECT id FROM users WHERE email = '$email'");
	if ($result->num_rows > 0) {
		reply('error', 'This email is already registered.');
	}

	// Password hasshing
	$hashed = password_hash($password, PASSWORD_DEFAULT);
	$sql = "INSERT INTO users (full_name, contact_number, email, password)
            VALUES ('$full_name', '$contact_number', '$email', '$hashed')";

	 if ($conn->query($sql)) {
	  	reply('success', 'Successfully registered, You can now log in.');
	  }

	 reply('error', 'Failed to create your account. Please try again.');
}

// Log in
if ($action === 'login') {
	$email = $_POST['email'] ?? '';
	$password = $_POST['password'] ?? '';

	$result = $conn->query("SELECT id, full_name, password, role FROM users WHERE email='$email'");

	$valid = false;
	if ($result && $result->num_rows > 0) {
		$user = $result->fetch_assoc();

		// Checks if the enteres password is the same as the password stored in database
		if (password_verify($password, $user['password'])) {
			$valid = true;
		
		} 
		// Checks whether the password is md5 to convert it to hash password
		elseif ($user['password'] === md5($password)) {
			$valid = true;

			$newHash = password_hash($password, PASSWORD_DEFAULT);
			$conn->query("UPDATE users SET password='$newHash' WHERE id={$user['id']}");
		}
	}

	if (!$valid) {
		reply('error','Incorrect email or password');
	}

	// Store user information in session
	$_SESSION['user_id'] = $user['id'];
	$_SESSION['full_name'] = $user['full_name'];
	$_SESSION['role'] = $user['role'];

	reply('success', 'Successfully logged in.', $user['role']);

}

?>