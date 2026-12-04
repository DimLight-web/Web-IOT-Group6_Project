  	// Default photos, used when the admin did not upload a photo yet
  	var defaultImages = {
  		room: 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=85',
  		cottage: 'https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?auto=format&fit=crop&w=800&q=85',
  		table: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=85'
  	};

  	function loadOffers(type) {
  		$('.filter-btn').removeClass('active');
  		$('#btn-' + type).addClass('active');

  		$.ajax({
  			url: 'actions/accommodations.php',
  			type: 'GET',
  			data: {action: 'read_all', type: type},
  			dataType: 'json',
  			success: function(res) {
  				let rows = '';

  				if (res.status === 'success' && res.data.length > 0) {
  					$.each(res.data, function(i, item) {
						var statusClass = 'status-available';
						var displayStatus = 'Check dates';
					var bookBtn = '<button type="button" class="reserve-btn" onclick="bookNow(' + item.id + ')"> Reserve Now </button>';
					if (isAdmin) {
						bookBtn = '<button type="button" class="reserve-btn" disabled title="Admin accounts cannot make reservations"> Reserve Now </button>';
					}

  						// Use the photo the admin uploaded, or the default photo
  						var picture = defaultImages[item.type];
  						if (item.image) {
  							picture = 'uploads/' + item.image;
  						}

  						var card = '<div class="col-md-6 col-lg-4 mb-4">' +
                                        '<div class="card">' +
                                            '<img src="' + picture + '" class="card-img-top" alt="' + item.name + '">' +
                                            '<div class="card-body">' +
                                                '<h3>' + item.name + '</h3>' +
                                                '<p class="offer-info"><i class="bi bi-people"></i> Capacity: ' + item.capacity + ' persons</p>' +
                                                '<p class="offer-price">&#8369;' + parseFloat(item.price).toFixed(2) + '</p>' +
                                                '<p><span class="' + statusClass + '">' + displayStatus + '</span></p>' + bookBtn +
                                            '</div>' +
                                        '</div>' +
                                    '</div>';
	                    rows += card;
  					});

  					$('#offersList').html(rows);

  				} else {
  					$('#offersList').html(
  						'<div class="col-12 text-center"> <p class="no-offers"> No offers found. </p> </div>'
                        
  					);
  				}
  			}
  		});
  	}


  	function bookNow(id) {
  		// Admins cannot reserve
  		if (isAdmin) {
  			return;
  		}

  		// Not logged in: show the login modal, then continue to the reservation
  		if (!isLoggedIn) {
  			openLogin('reservations.php?id=' + id, 'Please log in first to make a reservation.');
  			return;
  		}
  		window.location.href = 'reservations.php?id=' + id;
  	}

  	$(document).ready(function() {
  		loadOffers(offerType);

  		if (showLogin && !isLoggedIn) {
  			openLogin('', 'Please log in first to make a reservation.');
  		}
  	})
