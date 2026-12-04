<?php
/* Counts the reservations that the resort already confirmed / cancelled
but the customer has not looked at yet (shows as a red number)*/

$newUpdates = 0;

if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'customer') {
	include_once __DIR__ . '/dbconn.php';

	$userId = (int) $_SESSION['user_id'];
	$result = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE user_id = $userId AND seen_by_customer = 0");
	$newUpdates = $result->fetch_assoc()['total'];
}
?>

<style>
	#present-user {
		color: #303b2a;
		font-size: 14px;
		text-decoration: none;
	}
	.dashboard-btn, .my-reservations-link {
		color: #829354;
		background: white;
		border: 1px solid #a9b879; border-radius: 4px;
		padding: 6px 15px; margin-left: 10px;
		font-weight: 700; font-size: 14px;
		text-decoration: none;
		transition: 0.3s;
	}
	.dashboard-btn:hover, .my-reservations-link:hover {
		color: white;
		background: #a9b879;
	}
	.my-login-btn {
		color: #555b50;
		background: none;
		padding: 10px 20px;
		font-weight: 700;
		border: none;
		transition: 0.3s;
	}
	.my-login-btn:hover {
		color:  #829354;
	} 
	.logout-btn {
		color: white;	
		background: #a9b879;
		border: none; border-radius: 4px;
		padding: 7px 15px; margin-left: 10px;
		font-weight: 700;
		text-decoration: none;
		transition: 0.3s;
	}
	.logout-btn:hover {
		background: #829354;
	}
	.notif-badge {
		color: white;
		background: #b5534a;
		font-size: 11px; font-weight: 800;
		border-radius: 20px;
		padding: 2px 7px; margin-left: 4px;
	}

	@media (max-width: 991px) {
		.logout-btn, .dashboard-btn, .my-reservations-link {
			width: 100%;
			display: block; text-align: center;
			margin-left: 0; margin-top: 10px;
		}
		.my-login-btn {
			color: white;
			background: #a9b879;
			font-weight: 800; text-decoration: none;
			padding-top: 10px; padding-bottom: 10px; margin-top: 10px;
			border-radius: 3px;
			display: inline-block;
			width: 100%;
			transition: 0.3s;
		}
		.my-login-btn:hover {
			background: #829354;
			color: white;
		}
	}
</style>

<?php if (isset($_SESSION['user_id'])): ?>

	<span class="ms-lg-auto me-lg-2 fw-bold" id="present-user">
		Hi, <?= htmlspecialchars($_SESSION['full_name']); ?>
	</span>

	<?php if ($_SESSION['role'] === 'admin'): ?>
		<a class="dashboard-btn" href="admin/dashboard.php">
			<i class="bi bi-grid-1x2 me-2"></i>
			Back to Dashboard
		</a>
	<?php else: ?>
		<a class="my-reservations-link" href="my_reservations.php">
			<i class="bi bi-calendar-check me-1"></i>
			My Reservations
			<?php if ($newUpdates > 0): ?>
				<span class="notif-badge"> <?= $newUpdates; ?> </span>
			<?php endif; ?>
		</a>
	<?php endif; ?>

	<a class="logout-btn" href="logout.php">
		<i class="bi bi-box-arrow-right me-2"></i>
		Log out
	</a>

<?php else: ?>
	<button type="button" class="my-login-btn ms-lg-auto" id="openLogin"> 
		<i class="bi bi-person me-2"></i>
		Log in
	</button>

<?php endif; ?>
