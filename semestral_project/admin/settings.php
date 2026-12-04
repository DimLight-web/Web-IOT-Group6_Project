<?php

$page = 'settings';
$pageTitle = 'Settings';

include 'includes/header.php';
include '../includes/get_info.php';

?>

<div class="page-content">
    <section class="admin-page" id="settings">

        <div class="mb-4">
            <h2 class="section-heading"> Settings </h2>
            <p class="small"> Manage administrator and resort information. </p>
        </div>

        <div class="profile-page"> 
            <div class="row g-4"> 

                <!-- Left column -->
                <div class="col-lg-4"> 
                    <div class="profile-sidebar">
                        <div class="profile-avatar" id="adminAvatar">
                            <i class="bi bi-person-fill"></i> 
                        </div>

                        <h5 id="sidebarName"> <!-- The admin Full name --> </h5>
                        <p class="profile-email" id="sidebarEmail"> <!-- The admin email --> </p> <hr>

                        <a href="#profileInformation" class="profile-menu" id="#profile">
                            <i class="bi bi-person"></i>
                            Profile
                        </a>

                        <a href="#resortInformation" class="profile-menu">
                            <i class="bi bi-building"></i>
                            Resort Information
                        </a>

                        <a href="#accountSecurity" class="profile-menu">
                            <i class="bi bi-shield-lock"></i>
                            Account Settings
                        </a>

                        <a href="../logout.php" class="profile-menu logout" onclick="return confirm('Are you sure you want to logout?');">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </a>
                    </div>
                </div>

                <!-- Right column -->
                <div class="col-lg-8 mb-3"> 

                    <!-- Admin information -->
                    <div class="profile-content-card profile-section" id="profileInformation">
                        
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5> 
                                <i class="bi bi-person-lines-fill me-1"></i>
                                Profile Information 
                            </h5>

                            <button type="button" class="edit-btn" id="editBtn"> 
                                <i class="bi bi-pencil-square me-1"></i>
                                Edit Profile 
                            </button>
                        </div>

                        <div id="infoAlertBox" class="mt-2 mb-5"> 
                            <!-- Container for the message--> 
                        </div>

                        <form id="settingsForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label profile-label"> Username </label>
                                    <input type="text" name="full_name" class="form-control profile-input mb-3" id="adminName" disabled required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label profile-label"> Email Address </label>
                                    <input type="email" name="email" class="form-control profile-input mb-3" id="adminEmail" disabled required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label profile-label"> Contact Number </label>
                                    <input type="text" name="contact_number" class="form-control profile-input mb-3" id="contactNumber" disabled required>
                                </div>
                            </div>

                            <div class="text-end mt-3">
                                <button type="button" class="cancel-btn me-2" id="cancelBtn" style="display: none;"> Cancel </button>
                                <button type="submit" class="save-btn" id="saveBtn" style="display: none;"> Save Changes </button>
                            </div>
                        </form>
                    </div>

                    <!-- Resort information -->
                    <div class="profile-content-card profile-section" id="resortInformation">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5>
                                <i class="bi bi-building me-2"></i>
                                Resort Information
                            </h5>

                            <button type="button" class="edit-btn" id="resortEditBtn"> 
                                <i class="bi bi-pencil-square me-1"></i>
                                Edit Information 
                            </button>
                        </div>

                        <p class="small text-muted"> 
                            These details are shown in the Contact section and footer of the homepage. 
                            <a href="../index.php#contact" style="color: #829354;"> View homepage </a>
                        </p>

                        <div id="resortAlertBox" class="mt-2 mb-4"> 
                            <!-- Container for the message--> 
                        </div>

                        <form id="resortForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label profile-label"> Resort Name </label>
                                    <input type="text" class="form-control profile-input mb-3" value="MERVZ Place Beach Resort" disabled>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label profile-label"> Contact Number </label>
                                    <input type="text" name="phone" class="form-control profile-input mb-3 resort-field" id="resortPhone" value="<?= htmlspecialchars($info['phone']); ?>" disabled required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label profile-label"> Email Address </label>
                                    <input type="email" name="email" class="form-control profile-input mb-3 resort-field" id="resortEmail" value="<?= htmlspecialchars($info['email']); ?>" disabled required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label profile-label"> Resort Address </label>
                                    <input type="text" name="address" class="form-control profile-input mb-3 resort-field" id="resortAddress" value="<?= htmlspecialchars($info['address']); ?>" disabled required>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label profile-label"> Business Hours </label>
                                    <textarea name="hours" rows="2" class="form-control profile-input mb-3 resort-field" id="resortHours" disabled required><?= htmlspecialchars($info['hours']); ?></textarea>
                                </div>
                            </div>

                            <div class="text-end mt-3">
                                <button type="button" class="cancel-btn me-2" id="resortCancelBtn" style="display: none;"> Cancel </button>
                                <button type="submit" class="save-btn" id="resortSaveBtn" style="display: none;"> Save Changes </button>
                            </div>
                        </form>
                    </div>

                    <!-- Account Security -->
                    <div class="profile-content-card profile-section" id="accountSecurity">
                        <h5>
                            <i class="bi bi-shield-lock me-2"></i>
                            Account Security
                        </h5> 

                        <div id="passwordAlertBox" class="mt-2 mb-5"> 
                            <!-- Container for the message--> 
                        </div>

                        <form id="passwordForm">
                            <div class="mb-3">
                                <label class="form-label profile-label"> Current Password </label>
                                <input type="password" class="form-control profile-input" id="currentPassword" name="current_password" placeholder="Enter current password" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label profile-label"> New Password </label>
                                    <input type="password" class="form-control profile-input" name="new_password" id="newPassword" minlength="6" placeholder="Enter new password" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label profile-label"> Confirm New Password </label>
                                    <input type="password" class="form-control profile-input" name="confirm_password" id="confirmPassword" placeholder="Confirm password" required>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="change-btn mt-4">
                                    <i class="bi bi-lock me-1"></i>
                                    Change Password
                                </button>
                            </div>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script src="../assets/js/admin/settings.js"></script>

<?php include 'includes/footer.php'; ?>
