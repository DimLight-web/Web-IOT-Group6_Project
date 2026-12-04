$(document).ready(function() {

    // Function for messages (alerts)
    function showMessage(box, message, type) {
        $(box).html(`
            <div class="alert alert-${type} alert-dismissible fade show mb-0" role="alert">
                ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `);
    }

    // Retrieve all the reservations
    function retrieveReservations() {
        $.ajax({
                url: '../admin_actions/reservations.php?action=read_reservations',
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                let rows = '';

                if (res.status === 'success' && res.data.length > 0) {
                    res.data.forEach((booking) => {
                        const statusName = booking.status.charAt(0).toUpperCase() + booking.status.slice(1);
                        const checkInText = escapeHtml(booking.check_in);
                        const checkOutText = escapeHtml(booking.check_out);
                        const amount = Number(booking.total).toLocaleString('en-PH', { minimumFractionDigits: 2 });

                        // a cancelled or confirmed booking cannot be confirmed again
                        const confirmOff = booking.status !== 'pending' ? 'disabled' : '';
                        const cancelOff = booking.status === 'cancelled' ? 'disabled' : '';

                        rows += `
                            <tr>
                                <td> BK-${String(booking.id).padStart(3, '0')} </td>
                                <td> 
                                    <span class="customer-name"> ${booking.full_name} </span> <br>
                                    <small> ${escapeHtml(booking.contact_number)} </small>
                                </td>
                                <td> ${booking.accommodation_name} (${booking.accommodation_type}) </td>
                                <td> ${checkInText} </td>
                                <td> ${checkOutText} </td>
                                <td> ₱${amount} </td>
                                <td> <span class="status status-${booking.status}"> ${statusName} </span> </td>
                                <td>
                                    <button class="action-btn btn-confirm" data-id="${booking.id}" title="Confirm" ${confirmOff}>
                                        <i class="bi bi-check-lg"></i>
                                    </button>

                                    <button class="action-btn btn-cancel" data-id="${booking.id}" title="Cancel" ${cancelOff}>
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </td>
                            </tr>`;
                    });

                } else {
                    rows = `
                        <tr>
                            <td colspan="8" class="text-center"> No Reservations Found... </td>
                        </tr>`;
                }

                    $("#reservationsTable").html(rows);
            },
            error: function() {
                $("#reservationsTable").html(
                    '<tr><td colspan="8" class="text-center text-danger">' +
                    'Could not load reservations. Please refresh the page and try again.' +
                    '</td></tr>'
                );
            }
        });
    }

    // Update the status
    function updateReservation(id, status) {
        $.ajax({
            url: '../admin_actions/reservations.php?action=update_reservation',
            type: 'POST',
            data: { id: id, status: status },
            dataType: 'json',

            success: function(res) {
                retrieveReservations();

                if (res.status === 'success') {
                    showMessage('#reservationAlertBox', res.msg, 'success');
                } else {
                    showMessage('#reservationAlertBox', res.msg, 'danger');
                }
            }
        });
        }

    $(document).on('click', '.btn-confirm', function() {
        updateReservation($(this).data('id'), 'confirmed');
        });

    $(document).on('click', '.btn-cancel', function() {
        if (confirm('Are you sure you want to cancel this reservation?')) {
            updateReservation($(this).data('id'), 'cancelled');
        }
        });

    retrieveReservations();
});
