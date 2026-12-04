<?php

$page = 'accommodations';
$pageTitle = 'Resort Facilities';

include 'includes/header.php';

?>

<div class="page-content">
    <section class="admin-page" id="accommodation"> 
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"> 
            <div> 
                <h2 class="section-heading"> Accommodation Management </h2>
                <p class="small mb-0"> Manage accommodation availability and details. </p>
            </div>

            <button type="button" class="primary-btn" id="openAccModal">
                <i class="bi bi-plus-lg me-2"></i>
                Add Unit
            </button>
        </div>

        <div id="accommodationAlertBox" class="mt-2 mb-5"> 
            <!-- Container for the message--> 
        </div>

        <div class="content-card"> 
            <div class="mb-3"> 
              <ul class="nav nav-tabs mb-3"> 
                <li class="nav-item">
                  <a class="nav-link active" data-bs-toggle="tab" href="#tRooms"> Rooms </a> 
                </li>

                <li class="nav-item">
                  <a class="nav-link" data-bs-toggle="tab" href="#tTables"> Tables </a> 
                </li>

                <li class="nav-item">
                  <a class="nav-link" data-bs-toggle="tab" href="#tCottages"> Cottages </a> 
                </li>
              </ul>
            </div>
            
            <div class="tab-content"> 
                <!-- Rooms section-->
                <div class="tab-pane fade show active" id="tRooms">
                    <h5 class="p-3"> All Rooms </h5> 
                    <div class="row g-4 px-3 pb-3" id="roomCards"> </div>
                </div> 

                <!-- Tables section -->
                <div class="tab-pane fade" id="tTables">
                    <h5 class="p-3"> All Tables </h5> 
                    <div class="row g-4 px-3 pb-3" id="tableCards"> </div>
                </div>

                <!-- Cottages section -->
                <div class="tab-pane fade" id="tCottages">
                    <h5 class="p-3"> All Cottages </h5> 
                    <div class="row g-4 px-3 pb-3" id="cottageCards"> </div>
                </div>

            </div>
        </div>
        
        <!-- Add Accommodation Modal -->
        <div class="modal fade" id="addAccModal" tabindex="-1" aria-hidden="true"> 
            <div class="modal-dialog modal-dialog-centered"> 
                <div class="modal-content"> 
                   <form id="addAccForm"> 

                        <div class="card p-4">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="modal-title fs-3" id="modalTitle">  </h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="modal-body"> 
                                <div class="row">
                                    <input type="hidden" name="id" id="accommodationId">

                                    <div class="col-md-12 mb-3"> 
                                        <label for="accommodationType" class="form-label"> Unit Type </label>
                                        <select class="form-select" name="type" id="accommodationType" required> 
                                            <option value=""> Select Unit Type </option>
                                            <option value="room"> Room </option>
                                            <option value="table"> Table </option>
                                            <option value="cottage"> Cottage </option> 
                                        </select>
                                    </div>

                                    <div class="col-md-12 mb-3"> 
                                        <label for="accommodationName" class="form-label"> Unit Name </label>
                                        <input type="text" class="form-control" name="name" id="accommodationName" required>
                                    </div>

                                    <div class="col-md-12 mb-3"> 
                                        <label for="accommodationDescription" class="form-label"> Description </label>
                                        <textarea class="form-control" name="description" id="accommodationDescription" rows="3" maxlength="500" placeholder="Example: Room with 2 beds, aircon and a private bathroom. Good for families or small groups."></textarea>
                                        <small class="text-muted"> Just information to help the customer picture it. There is no guest limit. </small>
                                    </div>

                                    <div class="col-md-6 mb-3"> 
                                        <label for="accommodationPrice" class="form-label"> Price </label>
                                        <input type="number" class="form-control" name="price" id="accommodationPrice" min="0" step="0.01" required>
                                    </div>

                                    <div class="col-md-12 mb-3"> 
                                        <label for="accommodationStatus" class="form-label"> Status </label>
                                        <select class="form-select" name="status" id="accommodationStatus" required> 
                                            <option value=""> Select Status </option>
                                            <option value="available"> Available </option>
                                            <option value="unavailable"> Unavailable </option>
                                        </select>
                                    </div>

                                    <div class="col-md-12 mb-3"> 
                                        <label for="accommodationImage" class="form-label"> Photo </label>
                                        <input type="file" class="form-control" name="image" id="accommodationImage" accept="image/png, image/jpeg, image/webp">
                                        <small class="text-muted"> JPG, PNG or WEBP. Maximum of 2MB. </small>

                                        <img src="" alt="Photo preview" id="imagePreview" class="img-fluid rounded mt-2" style="display: none; max-height: 170px;">
                                    </div>

                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn cancel-btn" data-bs-dismiss="modal"> Cancel </button>
                                <button type="submit" class="btn edit-btn" id="saveButton">Save unit</button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>

    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> 

<script src="../assets/js/admin/accommodations.js"></script>

<?php include 'includes/footer.php'; ?>
