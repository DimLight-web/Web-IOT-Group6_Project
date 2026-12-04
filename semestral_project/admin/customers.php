<?php

$page = 'customers';
$pageTitle = 'Customers';

include 'includes/header.php';

?>

<div class="page-content">
    <section class="admin-page" id="reservation"> 
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"> 
            <div> 
                <h2 class="section-heading"> Customer Management </h2>
                <p class="small mb-0"> View registered customers and their information. </p>
            </div>
        </div>

        <div class="content-card"> 
            <div class="row p-3"> 
                <div class="col-md-8">
                    <h5> Registered Customers </h5> 
                </div>

                <div class="col-md-4">
                    <input type="search" class="form-control search-box" placeholder="Search customers..." oninput="filterTable(this, 'customerTable')">
                </div>
            </div>

            <div class="table-responsive"> 
                <table class="table" id="customerTable"> 
                    <thead> 
                        <tr> 
                            <th> Customer ID </th>
                            <th> Full Name </th>
                            <th> Contact Number </th>
                            <th> Email </th>
                            <th> Actions </th>
                        </tr>
                    </thead>

                    <tbody id="usersInfo"> </tbody>
                </table>
            </div>
        </div>

        <!-- Customer Information Modal -->
        <div class="modal fade" id="customerModal" tabindex="-1" aria-hidden="true"> 
            <div class="modal-dialog modal-dialog-centered modal-lg"> 
                <div class="modal-content"> 
                    <div class="card p-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="modal-title fs-3"> Customer Information </h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div id="customerDetails"> 
                            <!-- The customer information goes here -->
                        </div>

                        <div class="modal-footer mt-3">
                            <button type="button" class="btn cancel-btn" data-bs-dismiss="modal"> Close </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>

  </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> 

<script src="../assets/js/admin/customers.js"></script>

<?php include 'includes/footer.php'; ?>
