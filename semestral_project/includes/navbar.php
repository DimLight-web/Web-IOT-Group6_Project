<?php 

/* The page that includes this file sets $currentPage first:
   'index', 'services', 'reservations' or 'my_reservations' */
if (!isset($currentPage)) {
	$currentPage = 'index';
}

/* On the home page the links just scroll down.
   On the other pages they go back to index.php first.*/
$home = '';
if ($currentPage !== 'index') {
	$home = 'index.php';
}

$servicesLink = '#services';
if ($currentPage !== 'index') {
	$servicesLink = 'offers.php';
}
?>

<header>
	<nav class="navbar navbar-expand-lg fixed-top">
		<div class="container px-4 px-lg-0">
			
			<a class="navbar-brand" href="<?= $home; ?>#home">
				<span class="fw-bold"> MERVZ </span>
				<small style="font-size: 12px; letter-spacing: 3px;"> BEACH RESORT </small>
			</a>

			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navBarDropdown">
				<span class="navbar-toggler-icon"> </span> 
			</button>

			<div class="collapse navbar-collapse" id="navBarDropdown">
				<ul class="navbar-nav align-items-lg-center gap-lg-2">
					<li class="nav-item">
						<a class="nav-link <?= ($currentPage === 'index') ? 'active' : '' ?>" href="<?= $home; ?>#home"> Home </a>
					</li>

					<li class="nav-item">
						<a class="nav-link" href="<?= $home; ?>#about"> About Us </a>
					</li>

					<li class="nav-item">
						<a class="nav-link <?= ($currentPage === 'services' || $currentPage === 'reservations') ? 'active' : '' ?>" href="<?= $servicesLink; ?>"> Services </a>
					</li>

					<li class="nav-item">
						<a class="nav-link" href="<?= $home; ?>#contact"> Contact </a>
					</li>
				</ul>

				<?php include 'includes/user_navbar.php' ?>

			</div>
		</div>
	</nav>
</header>
