  	var offersData = {};
  	var offer = null;
  	var bookedRanges = [];
  	var checkIn = '';
  	var checkOut = '';
  	var guests = 0;

  	var monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    var viewYear = parseInt(today.split('-')[0]);
    var viewMonth = parseInt(today.split('-')[1]) - 1;

    // Default photos, used when the admin did not upload a photo yet
  	var defaultImages = {room: 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=85',
                         cottage: 'https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?auto=format&fit=crop&w=800&q=85',
                         table: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=85'
                        };

  	// 1500 -> 1,500.00
  	function formatMoney(number) {
  		return Number(number).toLocaleString('en-PH', { minimumFractionDigits: 2 });
  	}

  	// 2026-12-03 -> December 3, 2026
  	function formatDate(dateStr) {
  		var parts = dateStr.split('-');
  		return monthNames[parseInt(parts[1]) - 1] + ' ' + parseInt(parts[2]) + ', ' + parts[0];
  	}

  	// (2026, 11, 3) -> 2026-12-03  (month starts at 0 like in JavaScript)
  	function makeDate(year, month, day) {
  		return year + '-' + String(month + 1).padStart(2, '0') + '-' + String(day).padStart(2, '0');
  	}

  	// Add days to a date: ('2026-12-03', 2) -> 2026-12-05
  	function addDays(dateStr, days) {
  		var parts = dateStr.split('-');
  		var d = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]) + days);
  		return makeDate(d.getFullYear(), d.getMonth(), d.getDate());
  	}

  	// How many nights between two dates
  	function countNights(from, to) {
  		var a = new Date(from + 'T00:00:00');
  		var b = new Date(to + 'T00:00:00');
  		return Math.round((b - a) / 86400000);
  	}

  	// Total price: a table is a flat price, rooms and cottages are price x nights
  	function getTotal() {
  		if (offer.type === 'table') {
  			return Number(offer.price);
  		}
  		return Number(offer.price) * countNights(checkIn, checkOut);
  	}

  	/* ------------------- Steps ----------------------- */
  	function showStep(number) {
  		$('.step-panel').removeClass('active');
  		$('#step' + number).addClass('active');

  		for (var i = 1; i <= 4; i++) {
  			$('#stepItem' + i).removeClass('active done');

  			if (i < number) {
  				$('#stepItem' + i).addClass('done');
  			}
  			if (i === number) {
  				$('#stepItem' + i).addClass('active');
  			}
  		}

  		window.scrollTo(0, 0);
  	}

  	/* ------------------- Step 1: choose what to book --------------------- */

  	function loadOffers() {
  		$.ajax({
  			url: 'actions/accommodations.php',
  			type: 'GET',
  			data: { action: 'read_all', type: 'all' },
  			dataType: 'json',
  			success: function(res) {
  				var cards = '';

  				if (res.status === 'success' && res.data.length > 0) {
  					$.each(res.data, function(i, item) {

					// Hide unavailable accommodations from customers
					if (item.status !== 'available') {
						return;
					}

					offersData[item.id] = item;

  						var picture = defaultImages[item.type];
  						if (item.image) {
  							picture = 'uploads/' + item.image;
  						}
						var statusClass = 'status-available';
						var selectBtn = '<button type="button" class="reserve-btn" onclick="selectOffer(' + item.id + ')"> Select Dates </button>';

  						cards += '<div class="col-md-6 col-lg-4">' +
                                    '<div class="offer-card">' +
                                        '<img src="' + picture + '" alt="' + item.name + '">' +
                                        '<span class="section-subtitle">' + item.type + '</span>' +
                                        '<h3>' + item.name + '</h3>' +
                                        '<p><i class="bi bi-people"></i> Capacity: ' + item.capacity + ' persons</p>' +
                                        '<p class="offer-price">&#8369;' + formatMoney(item.price) + '</p>' +
                                        '<p><span class="' + statusClass + '">' + item.status + '</span></p>' +
                                        selectBtn +
                                    '</div>' +
                                '</div>';
  					});

  				} else {
  					cards = '<p> No accommodations found. </p>';
                    
  					}


  				$('#offerList').html(cards);

  				// Came from the Services page, so skip step 1
  				if (preId > 0 && offersData[preId]) {
  					selectOffer(preId);
  				}
  			}
  		});
  	}

  	function selectOffer(id) {
  		offer = offersData[id];
  		checkIn = '';
  		checkOut = '';
  		$('#calMessage').text('');

  		$('#offerType').text(offer.type);
  		$('#offerName').text(offer.name);
  		$('#offerCapacity').text(offer.capacity);
  		$('#offerPrice').text(formatMoney(offer.price));

  		if (offer.type === 'table') {
  			$('#priceNote').text('per reservation');
  			$('#calHelp').text('Click the date you want to reserve this table.');
  		} else {
  			$('#priceNote').text('per night');
  			$('#calHelp').text('Click your check-in date first, then click your check-out date.');
  		}

  		// Get the dates that are already booked
  		$.ajax({
  			url: 'actions/reservations.php',
  			type: 'GET',
  			data: { action: 'booked_dates', id: id },
  			dataType: 'json',
  			success: function(res) {
  				bookedRanges = [];
  				if (res.status === 'success') {
  					bookedRanges = res.data;
  				}

  				viewYear = parseInt(today.split('-')[0]);
  				viewMonth = parseInt(today.split('-')[1]) - 1;

  				drawCalendar();
  				showNextAvailable();
  				updateSummary();
  				showStep(2);
  			}
			,
			error: function() {
				$('#offerList').prepend(
					'<div class="col-12"><div class="alert alert-danger" role="alert">' +
					'Could not load availability. Please try selecting this offer again.' +
					'</div></div>'
				);
			}
  		});
  	}

  	/* --------------- Step 2: calendar --------------- */

  	// Is this date already taken?
  	function isBooked(dateStr) {
  		for (var i = 0; i < bookedRanges.length; i++) {
  			var range = bookedRanges[i];

  			if (offer.type === 'table') {
  				if (dateStr === range.check_in) {
  					return true;
  				}
  			} else if (dateStr >= range.check_in && dateStr < range.check_out) {
  				// The check-out day is free again for the next guest
  				return true;
  			}
  		}
  		return false;
  	}

  	// Are all the nights between check-in and check-out free?
  	function rangeIsFree(from, to) {
  		var day = from;
  		while (day < to) {
  			if (isBooked(day)) {
  				return false;
  			}
  			day = addDays(day, 1);
  		}
  		return true;
  	}

  	function drawCalendar() {
  		$('#calTitle').text(monthNames[viewMonth] + ' ' + viewYear);

  		var dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
  		var html = '';

  		for (var i = 0; i < 7; i++) {
  			html += '<div class="cal-dayname">' + dayNames[i] + '</div>';
  		}

  		// Empty boxes before the 1st day of the month
  		var firstDay = new Date(viewYear, viewMonth, 1).getDay();
  		for (var i = 0; i < firstDay; i++) {
  			html += '<div class="cal-day empty"></div>';
  		}

  		var daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
  		for (var day = 1; day <= daysInMonth; day++) {
  			var dateStr = makeDate(viewYear, viewMonth, day);
  			var cls = 'cal-day';

  			if (dateStr < today) {
  				cls += ' past';
  			} else if (isBooked(dateStr)) {
  				cls += ' booked';
  			}

  			if (dateStr === checkIn || dateStr === checkOut) {
  				cls += ' selected';
  			} else if (checkIn !== '' && checkOut !== '' && dateStr > checkIn && dateStr < checkOut) {
  				cls += ' in-range';
  			}

  			html += '<button type="button" class="' + cls + '" data-date="' + dateStr + '">' + day + '</button>';
  		}

  		$('#calGrid').html(html);
  	}

  	function pickDate(dateStr) {
  		$('#calMessage').text('');

  		if (dateStr < today) {
  			return;
  		}

  		if (offer.type === 'table') {
  			if (isBooked(dateStr)) {
  				$('#calMessage').text('This date is already booked.');
  				return;
  			}
  			checkIn = dateStr;
  			checkOut = dateStr;

  		} else if (checkIn === '' || checkOut !== '' || dateStr <= checkIn) {
  			// First click: this is the check-in date
  			if (isBooked(dateStr)) {
  				$('#calMessage').text('This date is already booked.');
  				return;
  			}
  			checkIn = dateStr;
  			checkOut = '';

  		} else {
  			// Second click: this is the check-out date
  			if (!rangeIsFree(checkIn, dateStr)) {
  				$('#calMessage').text('Some of the dates between are already booked. Please choose other dates.');
  				return;
  			}
  			checkOut = dateStr;
  		}

  		drawCalendar();
  		updateSummary();
  	}

  	function updateSummary() {
  		if (checkIn === '') {
  			$('#summaryBox').text('Select your date on the calendar.');
  			return;
  		}

  		var html = '<strong>Check-in:</strong> ' + formatDate(checkIn) + '<br>';

  		if (offer.type === 'table') {
  			html += '<strong>Total:</strong> &#8369;' + formatMoney(offer.price);

  		} else if (checkOut === '') {
  			html += 'Now click your check-out date.';

  		} else {
  			html += '<strong>Check-out:</strong> ' + formatDate(checkOut) + '<br>' +
  				'<strong>Nights:</strong> ' + countNights(checkIn, checkOut) + '<br>' +
  				'<strong>Total:</strong> &#8369;' + formatMoney(getTotal());
  		}

  		$('#summaryBox').html(html);
  	}

  	function showNextAvailable() {
  		var next = '';

  		for (var i = 0; i < 365; i++) {
  			var day = addDays(today, i);
  			if (!isBooked(day)) {
  				next = day;
  				break;
  			}
  		}

  		if (next === '') {
  			$('#nextAvailable').text('No available dates in the next year.');
  		} else if (next === today) {
  			$('#nextAvailable').text('Available today');
  		} else {
  			$('#nextAvailable').text('Next available date: ' + formatDate(next));
  		}
  	}

  	/* -------------- Step 3 and 4 -------------------- */

  	function goStep3() {
  		if (checkIn === '') {
  			$('#calMessage').text('Please select your date first.');
  			return;
  		}

  		if (offer.type !== 'table' && checkOut === '') {
  			$('#calMessage').text('Please select your check-out date.');
  			return;
  		}

  		$('#guestHelp').text('This can fit up to ' + offer.capacity + ' persons.');
  		$('#inputGuests').attr('max', offer.capacity);
  		showStep(3);
  	}

  	function goStep4() {
  		guests = parseInt($('#inputGuests').val());

  		if (!guests || guests < 1) {
  			$('#guestMessage').text('Please enter the number of guests.');
  			return;
  		}

  		if (guests > offer.capacity) {
  			$('#guestMessage').text('This can only fit up to ' + offer.capacity + ' persons.');
  			return;
  		}

  		$('#guestMessage').text('');

  		var html = '<strong>Name:</strong> ' + $('#inputName').val() + '<br>' +
  			'<strong>Contact number:</strong> ' + $('#inputContact').val() + '<br>' +
  			'<strong>Booking:</strong> ' + offer.name + ' (' + offer.type + ')<br>' +
  			'<strong>Check-in:</strong> ' + formatDate(checkIn) + '<br>';

  		if (offer.type !== 'table') {
  			html += '<strong>Check-out:</strong> ' + formatDate(checkOut) + '<br>' +
  				'<strong>Nights:</strong> ' + countNights(checkIn, checkOut) + '<br>';
  		}

  		html += '<strong>Guests:</strong> ' + guests + '<br>' +
  			'<strong>Total:</strong> &#8369;' + formatMoney(getTotal());

  		$('#reviewBox').html(html);
  		$('#bookingAlertBox').empty();
  		showStep(4);
  	}

  	function confirmBooking() {
  		$('#confirmBtn').prop('disabled', true);

  		$.ajax({
  			url: 'actions/reservations.php',
  			type: 'POST',
  			data: {
  				action: 'create_booking',
  				accommodation_id: offer.id,
  				check_in: checkIn,
  				check_out: checkOut,
  				guests: guests
  			},
  			dataType: 'json',
  			success: function(res) {
  				if (res.status === 'success') {
  					$('#stepsArea').hide();
  					$('#doneMessage').text(res.message);
  					$('#bookingDone').show();
  					window.scrollTo(0, 0);

  				} else {
  					$('#bookingAlertBox').html('<div class="alert alert-danger mb-0">' + safe(res.message) + '</div>');
  					$('#confirmBtn').prop('disabled', false);
  				}
  			},
  			error: function() {
  				$('#bookingAlertBox').html('<div class="alert alert-danger mb-0"> Something went wrong. Please try again. </div>');
  				$('#confirmBtn').prop('disabled', false);
  			}
  		});
  	}

  	$(document).ready(function() {
  		if (!canBook) {
  			return;
  		}

  		// Click on a day of the calendar
  		$(document).on('click', '.cal-day', function() {
  			if ($(this).hasClass('empty')) {
  				return;
  			}
  			pickDate($(this).data('date'));
  		});

  		$('#prevMonth').on('click', function() {
  			var thisYear = parseInt(today.split('-')[0]);
  			var thisMonth = parseInt(today.split('-')[1]) - 1;

  			// Cannot go back before the current month
  			if (viewYear === thisYear && viewMonth === thisMonth) {
  				return;
  			}

  			viewMonth--;
  			if (viewMonth < 0) {
  				viewMonth = 11;
  				viewYear--;
  			}
  			drawCalendar();
  		});

  		$('#nextMonth').on('click', function() {
  			viewMonth++;
  			if (viewMonth > 11) {
  				viewMonth = 0;
  				viewYear++;
  			}
  			drawCalendar();
  		});

  		showStep(1);
  		loadOffers();
  	});
