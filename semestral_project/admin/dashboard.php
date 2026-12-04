<?php

$page = 'dashboard';
$pageTitle = 'Dashboard';

include 'includes/header.php';

?>

<div class="page-content">
    <section class="admin-page active" id="dashboard">
        <div class="welcome-section">
            <div>
                <h2> Welcome Back, Admin! </h2>
                <p> Here's your overall view at MERVZ Place Beach Resort today. </p>
            </div> 

            <div class="date-display"> 
                <i class="bi bi-calendar3 me-2"></i>
                <span id="currentDate"> </span>
            </div>
        </div> 

        <div class="row g-3 mb-4"> 
            <div class="col-md-6 col-xl-3"> 
                <div class="stat-card">
                    <div class="card-body">
                        <div class="stat-top"> 
                            <div>
                                <span class="stat-label"> Today's Check-ins </span> 
                            </div>

                            <div class="stat-icon" style="background: #e7eff7; color: #5e86ad;">
                                <i class="bi bi-box-arrow-in-right"></i>
                            </div>
                        </div>

                        <h3 id="statCheckins"> 0 </h3>
                        <p> Expected guest arrivals </p> 
                    </div>
                </div> 
            </div>

            <div class="col-md-6 col-xl-3"> 
                <div class="stat-card">
                    <div class="card-body">
                        <div class="stat-top"> 
                            <div>
                                <span class="stat-label"> Pending </span> 
                            </div>

                            <div class="stat-icon" style="background: #fff0df; color: #d69751;">
                                <i class="bi bi-clock-history"></i>
                            </div>
                        </div>

                        <h3 id="statPending"> 0 </h3>
                        <p> Awaiting Confirmation </p> 
                    </div>
                </div> 
            </div>

            <div class="col-md-6 col-xl-3"> 
                <div class="stat-card">
                    <div class="card-body">
                        <div class="stat-top"> 
                            <div>
                                <span class="stat-label"> Confirmed </span> 
                            </div>

                            <div class="stat-icon" style="background: #e9eddc; color: #829354;">
                                <i class="bi bi-check"></i>
                            </div>
                        </div>

                        <h3 id="statConfirmed"> 0 </h3>
                        <p> All confirmed reservation </p>
                    </div>
                </div> 
            </div>

            <div class="col-md-6 col-xl-3"> 
                <div class="stat-card">
                    <div class="card-body">
                        <div class="stat-top"> 
                            <div>
                                <span class="stat-label"> Total Customers </span> 
                            </div>

                            <div class="stat-icon" style="background: #f0eafb; color: #9173bd;">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>

                        <h3 id="statCustomers"> 0 </h3>
                        <p> Registered customers </p> 
                    </div>
                </div> 
            </div>
        </div>
    </section> 

    
    <div class="row g-3">
        <div class="col-lg-8"> 
            <div class="content-card"> 
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div> 
                        <h5> Recent Reservations </h5>
                        <span class="subheading"> Latest customer bookings </span>
                    </div> 

                    <a href="reservations.php" class="text-success small fw-bold text-decoration-none"> View All </a>
                </div>

                <div class="table-responsive"> 
                    <table class="table"> 
                        <thead> 
                            <tr> 
                                <th> Customer </th>
                                <th> Booking Type </th>
                                <th> Date </th>
                                <th> Amount </th>
                                <th> Status </th>
                            </tr>
                        </thead>

                        <tbody id="recentReservations"> </tbody>
                    </table>
                </div>
            </div> 
        </div>

       <div class="col-lg-4">
    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="mb-1">RESORT WEATHER</h5>
                <span class="subheading">Live ESP32 sensor readings</span>
            </div>
            <i class="bi bi-cloud-sun fs-3 text-success"></i>
        </div>

        <div class="mb-3 p-3 rounded" style="background:#f5f7f1;">
            <small class="text-muted">Temperature</small>
            <h2 class="mb-0">
                <span id="adminTemperature">--.-</span>°C
            </h2>
        </div>

        <div class="mb-3 p-3 rounded" style="background:#f5f7f1;">
            <small class="text-muted">Humidity</small>
            <h3 class="mb-0">
                <span id="adminHumidity">--</span>%
            </h3>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <span>Rain Sensor</span>
            <strong id="adminRainStatus">Waiting...</strong>
        </div>

        <hr>

        <small class="text-muted" id="adminSensorUpdated">
            Waiting for sensor data...
        </small>
    </div>
</div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script src="../assets/js/admin/dashboard.js"></script>

<script>
async function updateAdminWeather() {
    try {
        const response = await fetch('../api/get_sensor.php', {
            cache: 'no-store'
        });

        if (!response.ok) {
            throw new Error('API error: ' + response.status);
        }

        const result = await response.json();
        const data = result.data || result;

        if (data.temperature === undefined) {
            throw new Error('No sensor readings found');
        }

        document.getElementById('adminTemperature').textContent =
            Number(data.temperature).toFixed(1);

        document.getElementById('adminHumidity').textContent =
            Number(data.humidity).toFixed(1);

        const isWet =
            String(data.rain_status).toUpperCase() === 'WET';

        const rainElement =
            document.getElementById('adminRainStatus');

        rainElement.textContent = isWet ? '🌧️ Rain Detected' : '☀️ No Rain';
        rainElement.style.color = isWet ? '#dc3545' : '#198754';

        document.getElementById('adminSensorUpdated').textContent =
            'Last reading: ' + (data.created_at || 'Recently');

    } catch (error) {
        console.error('Admin weather error:', error);

        document.getElementById('adminSensorUpdated').textContent =
            'Sensor data unavailable. Check connection.';
    }
}

updateAdminWeather();
setInterval(updateAdminWeather, 5000);
</script>

<?php include 'includes/footer.php'; ?>
