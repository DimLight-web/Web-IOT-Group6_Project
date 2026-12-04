$(document).ready(function() {

    // Get today's date
    $("#currentDate").text(new Date().toLocaleDateString("en-PH", {
        year: "numeric",
        month: "long",
        day: "numeric"
    }));

    // Retrieves reservations
    $.ajax({
        url: '../admin_actions/reservations.php?action=top_five',
        type: 'GET',
        dataType: 'json',

        success: function(res) {
            if (res.status !== 'success') {
                return;
            }

            $("#statCheckins").text(res.checkins);
            $("#statPending").text(res.pending);
            $("#statConfirmed").text(res.confirmed);
            $("#statCustomers").text(res.customers);

            let rows = '';

            if (res.recent.length > 0) {
                res.recent.forEach((booking) => {
                    // Converts first letter of status to uppercase
                    const statusName = booking.status.charAt(0).toUpperCase() + booking.status.slice(1);
                    const amount = Number(booking.total).toLocaleString('en-PH', { minimumFractionDigits: 2 });

                    rows += `
                        <tr>
                            <td class="customer-name"> ${booking.full_name} </td>
                            <td> ${booking.accommodation_name} (${booking.accommodation_type}) </td>
                            <td> ${booking.check_in} </td>
                            <td> ₱${amount} </td>
                            <td> <span class="status status-${booking.status}"> ${statusName} </span> </td>
                        </tr>`;
                });
            } else {
                rows = `
                    <tr>
                        <td colspan="5" class="text-center"> No Reservations Yet... </td>
                    </tr>`;
            }

            $("#recentReservations").html(rows);
        }
    });
});
