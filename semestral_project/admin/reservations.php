<?php

$page = 'reservations';
$pageTitle = 'Reservation';

include 'includes/header.php';

?>

<div class="page-content">
    <section class="admin-page" id="reservation"> 
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"> 
            <div> 
                <h2 class="section-heading"> Reservation </h2>
                <p class="small mb-0"> Manage customer bookings and reservation status. </p>
            </div>
        </div>

      <div id="reservationAlertBox" class="mb-3"> 
          <!-- Container for the message--> 
      </div>

      <div class="content-card"> 
        <div class="row p-3"> 
            <div class="col-md-8">
                <h5> All Reservations </h5> 
            </div>
        </div>

        <div class="table-responsive"> 
            <table class="table" id="reservationTable"> 
                <thead> 
                    <tr> 
                        <th> Booking ID </th>
                        <th> Customer </th>
                        <th> Type </th>
                        <th> Check In </th>
                        <th> Check Out </th>
                        <th> Amount </th>
                        <th> Status </th>
                        <th> Action </th>
                    </tr>
                </thead>

                <tbody id="reservationsTable"> </tbody>
            </table>
        </div>
      </div>
    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script src="../assets/js/admin/reservations.js"></script>

<?php include 'includes/footer.php'; ?>
