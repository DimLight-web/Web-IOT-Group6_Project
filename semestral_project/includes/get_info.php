<?php 

include_once __DIR__ . '/dbconn.php';

$info = [];

$result = $conn->query("SELECT info_key, info_value FROM resort_info");
if ($result && $result->num_rows > 0) {
	while ($row = $result->fetch_assoc()) {
		$info[$row['info_key']] = $row['info_value'];
	}
}
