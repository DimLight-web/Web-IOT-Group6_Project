$(document).ready(function () {
    let originalData = {};

    function showMessage(box, message, type) {
        $(box).html(`
            <div class="alert alert-${type} alert-dismissible fade show mt-3 mb-0" role="alert">
                ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `);
    }

    // Retrieve admin information
    function retrieveAdmin() {
        $.ajax({
            url: '../admin_actions/customers.php?action=fetch_users',
            type: 'GET',
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success' && res.data.length > 0) {
                    let admin = res.data.find(user => user.role === 'admin');

                    if (admin) {
                        // Display the name and email of the amdin in the right col
                        $("#sidebarName").text(admin.full_name);
                        $("#sidebarEmail").text(admin.email);

                        // Displays the name, email, contact number on the input fields
                        $("#adminName").val(admin.full_name);
                        $("#adminEmail").val(admin.email);
                        $("#contactNumber").val(admin.contact_number);

                        // Store originall values
                        originalData = {
                            full_name: admin.full_name,
                            email: admin.email,
                            contact_number: admin.contact_number
                        };
                    }
                }
            }
        });
    }

    retrieveAdmin();

    // Enable editing
        $("#editBtn").click(function () {
        $("#adminName").prop("disabled", false);
        $("#adminEmail").prop("disabled", false);
        $("#contactNumber").prop("disabled", false);

        $("#editBtn").hide();
        $("#saveBtn").show();
        $("#cancelBtn").show();
    });

    // Cancel button
    $("#cancelBtn").click(function () {
        // Restore original values
        $("#adminName").val(originalData.full_name);
        $("#adminEmail").val(originalData.email);
        $("#contactNumber").val(originalData.contact_number);

        // Disable fields
        $("#adminName, #adminEmail, #contactNumber").prop("disabled", true);

        // Show Edit button
        $("#editBtn").show();

        // Hide Save and Cancel
        $("#saveBtn").hide();
        $("#cancelBtn").hide();
    });

    // Update administrator information
    $("#settingsForm").submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: '../admin_actions/settings.php?action=update_admin',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    showMessage('#infoAlertBox', res.msg, 'success');

                    // Update sidebar
                    $("#sidebarName").text($("#adminName").val());
                    $("#sidebarEmail").text($("#adminEmail").val());

                    // Update original data with the newly saved values
                    originalData = {
                        full_name: $("#adminName").val(),
                        email: $("#adminEmail").val(),
                        contact_number: $("#contactNumber").val()
                    };

                    // Disable fields again
                    $("#adminName").prop("disabled", true);
                    $("#adminEmail").prop("disabled", true);
                    $("#contactNumber").prop("disabled", true);

                    // Show Edit button
                    $("#saveBtn").hide();
                    $("#cancelBtn").hide();
                    $("#editBtn").show();

                } else {
                    showMessage('#infoAlertBox', res.msg, 'danger');
                
                }
            }
        });
    });


    // Resort information: edit, cancel and save
    let originalResort = {};

    function readResortFields() {
        return {
            phone: $("#resortPhone").val(),
            email: $("#resortEmail").val(),
            address: $("#resortAddress").val(),
            hours: $("#resortHours").val()
        };
    }

    $("#resortEditBtn").click(function () {
        // Remember the values in case the admin cancels
        originalResort = readResortFields();

        $(".resort-field").prop("disabled", false);

        $("#resortEditBtn").hide();
        $("#resortSaveBtn").show();
        $("#resortCancelBtn").show();
    });

    $("#resortCancelBtn").click(function () {
        $("#resortPhone").val(originalResort.phone);
        $("#resortEmail").val(originalResort.email);
        $("#resortAddress").val(originalResort.address);
        $("#resortHours").val(originalResort.hours);

        $(".resort-field").prop("disabled", true);

        $("#resortEditBtn").show();
        $("#resortSaveBtn").hide();
        $("#resortCancelBtn").hide();
    });

    $("#resortForm").submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: '../admin_actions/settings.php?action=update_resort_info',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    showMessage('#resortAlertBox', res.msg, 'success');

                    $(".resort-field").prop("disabled", true);

                    $("#resortEditBtn").show();
                    $("#resortSaveBtn").hide();
                    $("#resortCancelBtn").hide();

                } else {
                    showMessage('#resortAlertBox', res.msg, 'danger');
                }
            }
        });
    });


    // Change administrator password
    $("#passwordForm").submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: '../admin_actions/settings.php?action=change_password',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                // Check if new passwords match
                if ($("#newPassword").val() !== $("#confirmPassword").val()) {
                    showMessage('#passwordAlertBox', res.msg, 'danger');
                    return;
                }

                if (res.status === 'success') {
                    showMessage('#passwordAlertBox', res.msg , 'success');
                    // Clear the password fields
                    $("#passwordForm")[0].reset();

                } else {
                    showMessage('#passwordAlertBox', res.msg, 'danger');

                }
            }
        });
    });
    
});
