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


// Saves an uploaded picture in the uploads folder.
// Returns the new file name, or '' if no picture was chosen.
// If there is a problem it returns false and puts the reason in $imageError.
$imageError = '';

function saveImage($file) {
	global $imageError;

	// No picture was chosen
	if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
		return '';
	}

	if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
		$imageError = 'The picture is too big. The maximum size is 2MB.';
		return false;
	}

	if ($file['error'] !== UPLOAD_ERR_OK) {
		$imageError = 'The picture could not be uploaded. Please try again.';
		return false;
	}

	if ($file['size'] > 2 * 1024 * 1024) {
		$imageError = 'The picture is too big. The maximum size is 2MB.';
		return false;
	}

	// Check if the file is really a picture
	$imageInfo = getimagesize($file['tmp_name']);
	$allowed = array('image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp');

	if ($imageInfo === false || !isset($allowed[$imageInfo['mime']])) {
		$imageError = 'Please upload a JPG, PNG or WEBP picture.';
		return false;
	}

	$folder = '../uploads/';
	if (!is_dir($folder)) {
		mkdir($folder, 0755, true);
	}

	$fileName = 'unit_' . time() . '_' . rand(1000, 9999) . '.' . $allowed[$imageInfo['mime']];

	if (!move_uploaded_file($file['tmp_name'], $folder . $fileName)) {
		$imageError = 'The picture could not be saved. Please try again.';
		return false;
	}

	return $fileName;
}

// Deletes a picture file from the uploads folder
function deleteImage($fileName) {
	if ($fileName != '' && file_exists('../uploads/' . $fileName)) {
		unlink('../uploads/' . $fileName);
	}
}


/* ---------- ACCOMMODATIONS -------------- */
// Retrieves table / room / cottage data
if ($action === 'read_all') {
	$sql = "SELECT * FROM accommodations";
	$result = $conn->query($sql);

	$accommodations = array();
	if ($result && $result->num_rows > 0) {
		while ($row = $result->fetch_assoc()) {
			$accommodations[] = $row;
		}
	}

	$response['status'] = 'success';
	$response['data'] = $accommodations;

	echo json_encode($response);
	exit;
}

// Retrieves one table / room / cottage data
if ($action === 'read_one') {
    $id = (int)$_GET['id'];

    $sql = "SELECT * FROM accommodations WHERE id = $id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $response['status'] = 'success';
        $response['data'] = $result->fetch_assoc();
    } else {
        $response['status'] = 'error';
        $response['msg'] = 'Accommodation not found.';
    }

    echo json_encode($response);
    exit;
}

// Create new table / room / cottage: For adding
if ($action === 'create_accommodation') {

    $type = $_POST['type'] ?? '';
    $name = $conn->real_escape_string(trim($_POST['name'] ?? ''));
     $description = $_POST['description'] ?? '';
    $price = (float) ($_POST['price'] ?? 0);
    $status = $_POST['status'] ?? '';

    // Check if all fields are valid
    if (!in_array($type, array('room', 'table', 'cottage')) || $name == '' || $description == '' || $price < 0 || !in_array($status, array('available', 'unavailable'))) {
        $response['status'] = 'error';
        $response['msg'] = 'Please fill up all the fields correctly.';

    } else {
        // Save the picture (if the admin chose one)
        $image = saveImage($_FILES['image'] ?? null);

        if ($image === false) {
            $response['status'] = 'error';
            $response['msg'] = $imageError;

        } else {
            $imageValue = 'NULL';
            if ($image !== '') {
                $imageValue = "'$image'";
            }

            $sql = "INSERT INTO accommodations (type, name, description, price, status, image) 
                    VALUES ('$type', '$name', '$description', $price, '$status', $imageValue)";

            $result = $conn->query($sql);
            if ($result) {
                $response['status'] = 'success';
                $response['msg'] = 'Successfully added new accommodation: ' . htmlspecialchars($_POST['name']);

            } else {
                $response['status'] = 'error';
                $response['msg'] = 'Something went wrong. Please try again.';
            }
        }
    }

    echo json_encode($response);
    exit;
}

// Update table / room / cottage
if ($action === 'update_accommodation') {
    $id = (int)($_POST['id'] ?? 0);

    $type = $_POST['type'] ?? '';
    $name = $conn->real_escape_string(trim($_POST['name'] ?? ''));
    $description = $_POST['description'] ?? '';
    $price = (float)($_POST['price'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (!in_array($type, array('room', 'table', 'cottage')) || $name == '' || $description == '' || $price < 0 || !in_array($status, array('available', 'unavailable'))) {
        $response['status'] = 'error';
        $response['msg'] = 'Please fill up all the fields correctly.';

        echo json_encode($response);
        exit;
    }

    // Get the old picture
    $result = $conn->query("SELECT image FROM accommodations WHERE id = $id");
    $oldImage = '';
    if ($result && $result->num_rows > 0) {
        $oldImage = (string) $result->fetch_assoc()['image'];
    }

    // Save the new picture (if the admin chose one)
    $image = saveImage($_FILES['image'] ?? null);

    if ($image === false) {
        $response['status'] = 'error';
        $response['msg'] = $imageError;

        echo json_encode($response);
        exit;
    }

    $imageSql = '';
    if ($image !== '') {
        $imageSql = ", image = '$image'";
    }

    $sql = "UPDATE accommodations SET type = '$type',
            name = '$name', description = '$description',
            price = $price, status = '$status' $imageSql
            WHERE id = $id";

    if ($conn->query($sql)) {
        // The old picture is not needed anymore
        if ($image !== '') {
            deleteImage($oldImage);
        }

        $response['status'] = 'success';
        $response['msg'] = 'Accommodation updated successfully!';

    } else {
        $response['status'] = 'error';
        $response['msg'] = 'Failed to update accommodation.';
    }

    echo json_encode($response);
    exit;
}

// Delete table / room / cottage
if ($action === 'delete_accommodation') {
    $id = (int)($_POST['id'] ?? 0);

    $sql = "SELECT id FROM bookings WHERE accommodation_id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
    	$response['status'] = 'error';
    	$response['msg'] = 'This accommodation has bookings, so it cannot be deleted. Set it to unavailable instead.';

    	echo json_encode($response);
    	exit;
    }

    // Get the picture first so the file can be deleted too
    $result = $conn->query("SELECT image FROM accommodations WHERE id = $id");
    $oldImage = '';
    if ($result && $result->num_rows > 0) {
        $oldImage = (string) $result->fetch_assoc()['image'];
    }

    $sql = "DELETE FROM accommodations WHERE id = $id";

    $result = $conn->query($sql);
    if ($result) {
        deleteImage($oldImage);

        $response['status'] = 'success';
        $response['msg'] = 'Accommodation deleted successfully!';

    } else {
        $response['status'] = 'error';
        $response['msg'] = 'Failed to delete accommodation.';
    }

    echo json_encode($response);
    exit;
}
/* ------------------ END ------------------ */


