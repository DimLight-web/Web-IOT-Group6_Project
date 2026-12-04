var redirectAfterLogin = '';

var loginModal;
var registerModal;

function showMessage(box, message, type) {
    $(box).html(`
        <div class="alert alert-${type} alert-dismissible fade show mt-3 mb-0" role="alert">
            ${message}
        </div>
    `);
}

function showError(box, xhr) {
	var detail = 'Something went wrong. (Status ' + xhr.status + ') ' + (xhr.responseText || '').substring(0, 300);
	$(box).html($(
		'<div class="alert alert-danger mt-3 mb-0"></div>'
	).text(detail));
}

function openLogin(redirectUrl, message) {
	redirectAfterLogin = redirectUrl || '';

	$('#loginAlertBox').empty();
	if (message) {
		$('#loginAlertBox').html(
			'<div class="alert alert-info mt-3 mb-0">' + message + '</div>'
		);
	}

	loginModal.show();
}

$(document).ready(function() {
	loginModal = new bootstrap.Modal(document.getElementById("loginModal"));
	registerModal = new bootstrap.Modal(document.getElementById("registerModal"));

	$('#openLogin').on('click', function() {
		openLogin('','');
	});

	$('#openRegister').on('click', function() {
		loginModal.hide();
		setTimeout(function() {
			registerModal.show();
		}, 300);
	});

	$('#registerToLogin').on('click', function() {
		registerModal.hide();
		setTimeout(function() {
			loginModal.show();
		}, 300);
	});

	$('#loginForm').on('submit', function(e) {
		e.preventDefault();

		$.ajax({
			url: 'actions/authentication.php',
			type: 'POST',
			data: $(this).serialize() + '&action=login',
			dataType: 'json',
			success: function(res) {
				if (res.status === 'success') {
					if (res.role === 'admin') {
						window.location.href = 'admin/dashboard.php';
					} else if (redirectAfterLogin !== '') {
						window.location.href = redirectAfterLogin;
					} else {
						window.location.reload();
					}
				} else {
					showMessage('#loginAlertBox', res.message, 'danger');
				}
			},

			error: function(xhr) {
				showError('#loginAlertBox', xhr);
			}
		});
	});

	$('#registerForm').on('submit', function(e) {
		e.preventDefault();

		$.ajax({
			url: 'actions/authentication.php',
			type: 'POST',
			data: $(this).serialize() + '&action=register',
			dataType: 'json',
			success: function(res) {
				if (res.status === 'success') {
					showMessage('#registerAlertBox', res.message, 'success');
					$('#registerForm')[0].reset();

					setTimeout(function() {
						$('#registerAlertBox').empty();
						registerModal.hide()
						setTimeout(function() {
							loginModal.show();
						}, 300);
					}, 1500);
				} else {
					showMessage('#registerAlertBox', res.message, 'danger');
				}
			},
			
			error: function(xhr) {
				showError('#registerAlertBox', xhr);
			}
		});
	});
})
