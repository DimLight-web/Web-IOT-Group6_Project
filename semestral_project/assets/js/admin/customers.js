$(document).ready(function() {

    // Retrieves the users
    function retrieveUsers() {
        $.ajax({
            url: `../admin_actions/customers.php?action=fetch_users`,
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                let rows ='';
                let number = 0;

                if (res.status && res.data.length > 0) {
                    res.data.forEach((user) => {

                    // Skip the admin role
                    if (user.role === 'admin') {
                        return;
                    }

                    number++;
                    rows += `<tr>
                                <td> CM-${number} </td>
                                <td> ${user.full_name} </td>
                                <td> ${user.contact_number} </td>
                                <td> ${user.email} </td>
                                <td>
                                    <button class="action-btn btn-view" style="margin-left: 14px;" data-id="${user.id}" title="View customer"> 
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>`;
                    });

                } else {
                    rows = 
                        `<tr>
                            <td colspan="5" class="text-center"> No Users Record Found... </td>
                        </tr>`;

                    }

                $("#usersInfo").html(rows);
            }
        });
    }   

    // Makes a date like 2026-12-03 look like December 3, 2026
    function formatDate(dateStr) {
        if (!dateStr) {
            return '-';
        }
        // Use the first 10 characters so it also works with a date and time
        const parts = dateStr.substring(0, 10).split('-');
        const date = new Date(parts[0], parts[1] - 1, parts[2]);
        return date.toLocaleDateString('en-PH', { year: 'numeric', month: 'long', day: 'numeric' });
    }

    // Makes one small box of information
    function detailBox(label, value, small) {
        return `<div class="detail-box">
                    <p class="detail-label"> ${label} </p>
                    <p class="detail-value"> ${value} </p>
                    <small> ${small} </small>
                </div>`;
    }

    const customerModal = new bootstrap.Modal(document.getElementById('customerModal'));

    // View button: show the information of the customer
    $(document).on('click', '.btn-view', function() {
        const id = $(this).data('id');

        $("#customerDetails").html('<p class="text-center my-4"> Loading... </p>');
        customerModal.show();

        $.ajax({
            url: `../admin_actions/customers.php?action=customer_details&id=${id}`,
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.status !== 'success') {
                    $("#customerDetails").html(`<p class="text-center my-4"> ${res.msg} </p>`);
                    return;
                }

                const c = res.customer;

                // Last visit
                let lastVisit = 'No visit yet';
                let lastVisitSmall = '&nbsp;';
                if (res.last_visit) {
                    lastVisit = formatDate(res.last_visit.check_in);
                    lastVisitSmall = res.last_visit.accommodation_name;
                }

                // The latest reservations of the customer
                let recentRows = '';
                res.recent.forEach((booking) => {
                    const statusName = booking.status.charAt(0).toUpperCase() + booking.status.slice(1);
                    const amount = booking.total.toLocaleString('en-PH', { minimumFractionDigits: 2 });

                    recentRows += `<tr>
                                        <td> BK-${booking.id.padStart(3, '0')} </td>
                                        <td> ${booking.accommodation_name} </td>
                                        <td> ${formatDate(booking.check_in)} </td>
                                        <td> ₱${amount} </td>
                                        <td> <span class="status status-${booking.status}"> ${statusName} </span> </td>
                                    </tr>`;
                });

                if (recentRows === '') {
                    recentRows = '<tr><td colspan="5" class="text-center"> No reservations yet... </td></tr>';
                }

                $("#customerDetails").html(`
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="customer-avatar"> ${c.full_name.charAt(0).toUpperCase()} </div>

                        <div>
                            <h5 class="mb-1"> ${c.full_name} </h5>
                            <div class="small"> <i class="bi bi-telephone me-1"></i> ${c.contact_number} </div>
                            <div class="small"> <i class="bi bi-envelope me-1"></i> ${c.email} </div>
                            <div class="small"> <i class="bi bi-calendar3 me-1"></i> Registered on ${formatDate(c.created_at)} </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6 col-lg-4">
                            ${detailBox('Total Visits', res.visits, 'Confirmed and already visited')}
                        </div>

                        <div class="col-6 col-lg-4">
                            ${detailBox('Last Visit', lastVisit, lastVisitSmall)}
                        </div>

                        <div class="col-12 col-lg-4">
                            ${detailBox( 'Total Reservations', res.total_bookings, res.pending + ' pending, ' + res.cancelled + ' cancelled')}
                        </div>
                    </div>

                    <h6 class="fw-bold" style="color: #303b2a;"> Recent Reservations </h6>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th> Booking ID </th>
                                    <th> Booking </th>
                                    <th> Check In </th>
                                    <th> Amount </th>
                                    <th> Status </th>
                                </tr>
                            </thead>
                            <tbody> ${recentRows} </tbody>
                        </table>
                    </div>
                `);
            }
        });
    });

    retrieveUsers();
});

