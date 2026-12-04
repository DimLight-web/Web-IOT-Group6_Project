// Default photos, used when the admin did not upload a photo yet
var defaultImages = {room: 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=85',
                        cottage: 'https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?auto=format&fit=crop&w=800&q=85',
                        table: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=85'
                    };

var monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];


// 2026-12-03 -> December 3, 2026
function formatDate(dateStr) {
    var parts = dateStr.split('-');
    return monthNames[parseInt(parts[1]) - 1] + ' ' + parseInt(parts[2]) + ', ' + parts[0];
}

function loadReservations() {
    $.ajax({
        url: 'actions/reservations.php',
        type: 'GET',
        data: { action: 'my_bookings' },
        dataType: 'json',
        success: function(res) {
            var cards = '';
            var updates = '';
            var hasNew = false;

            if (res.status !== 'success' || res.data.length === 0) {
                $('#myReservations').html(
                    '<div class="col-12 text-center">' + 
                        '<p class="py-5"> You have no reservations yet. <a href="offers.php" style="color: #829354;"> Book now </a> </p>' + 
                    '</div>'
                );
                return;
            }

            $.each(res.data, function(i, item) {
                var picture = defaultImages[item.accommodation_type];
                if (item.image) {
                    picture = 'uploads/' + item.image;
                }

                var statusName = item.status.charAt(0).toUpperCase() + item.status.slice(1);
                var amount = item.total.toLocaleString('en-PH', { minimumFractionDigits: 2 });

                // Date text: a table has only one date
                var dates = '<p><i class="bi bi-calendar-event me-1"></i> ' + formatDate(item.check_in) + '</p>';
                if (item.accommodation_type !== 'table') {
                    dates = '<p><i class="bi bi-calendar-event me-1"></i> ' + formatDate(item.check_in) + ' to ' + formatDate(item.check_out) + '</p>';
                }

                // A message for each status
                var note = '';
                var cancelBtn = '';

                if (item.status === 'pending') {
                    note = 'Waiting for the resort to confirm your reservation. The status will change here once the resort replies.';
                    cancelBtn = '<br><button type="button" class="cancel-btn" onclick="cancelReservation(' + item.id + ')"> Cancel Reservation </button>';
                
                } else if (item.status === 'confirmed') {
                    note = 'Your reservation is confirmed. See you at the resort!';
                
                } else {
                    note = 'This reservation was cancelled.';
                }

                // Top messages for the updates the customer did not see yet
                var newTag = '';
                if (item.seen_by_customer == 0) {
                    hasNew = true;
                    newTag = '<span class="new-update"> NEW </span>';

                    if (item.status === 'confirmed') {
                        updates += '<div class="alert alert-success">' + 
                                        '<i class="bi bi-check-circle me-2"></i>'  + 
                                        'Good news! Your reservation for <strong>' + item.accommodation_name + '</strong> on ' + 
                                        formatDate(item.check_in) + ' was <strong> ' + 'confirmed</strong>. ' + 
                                    '</div>';
                    } else if (item.status === 'cancelled') {
                        updates += '<div class="alert alert-danger">' + 
                                        '<i class="bi bi-x-circle me-2"></i> Your reservation for <strong>' + 
                                        item.accommodation_name + '</strong> on ' + formatDate(item.check_in) + 
                                        ' was <strong>cancelled</strong>.' +
                                    '</div>';
                    }
                }

                cards += '<div class="col-md-6 col-lg-4">' +
                            '<div class="res-card">' +
                                '<img src="' + picture + '" alt="' + item.accommodation_name + '">' +
                                '<div class="res-card-body">' +
                                    '<span class="res-id"> BK-' + String(item.id).padStart(3, '0') + '</span>' + newTag +
                                    '<h3>' + item.accommodation_name + '</h3>' + dates +
                                    '<p><i class="bi bi-people me-1"></i> ' + item.guests + ' guests</p>' +
                                    '<p><i class="bi bi-cash me-1"></i> &#8369;' + amount + '</p>' +
                                    '<p class="mt-3"><span class="status status-' + item.status + '">' + statusName + '</span></p>' +
                                    '<p class="res-note">' + note + cancelBtn + '</p>' +
                                '</div>' +
                            '</div>' +
                        '</div>';
            });

            $('#updateBox').html(updates);
            $('#myReservations').html(cards);

            // The customer saw the updates, so the number in the navbar can go away next time
            if (hasNew) {
                $.post('actions/reservations.php', { action: 'mark_seen' });
                $('.notif-badge').remove();
            }
        }
    });
}

function cancelReservation(id) {
    if (!confirm('Are you sure you want to cancel this reservation?')) {
        return;
    }

    $.ajax({
        url: 'actions/reservations.php',
        type: 'POST',
        data: { action: 'cancel_my_booking', id: id },
        dataType: 'json',
        success: function(res) {
            var type = 'danger';
            if (res.status === 'success') {
                type = 'success';
            }

            loadReservations();
            $('#updateBox').html('<div class="alert alert-' + type + '">' + res.message + '</div>');
        }
    });
}

$(document).ready(function() {
    loadReservations();
})
