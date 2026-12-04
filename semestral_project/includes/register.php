<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			
			<div class="card p-4">

				<h5 class="fs-3 mt-3 text-center"> 
					Join
					<span class="title"> MERVZ </span>
					Place
				</h5>
				<small class="text-muted text-center"> Register your account to make and manage reservations. </small>

				<div id="registerAlertBox"> 
					<!-- COnteiner for the message--> 
				</div>
					
				<div class="card-body p-0 mt-4">
					<form id="registerForm" method="post">

						<div class="mb-3">
							<label class="form-label"> Full Name </label>
							<input type="text" name="full_name" class="form-control" placeholder="Enter your full name" required>
						</div>

						<div class="mb-3">
							<label class="form-label"> Contact Number </label>
							<input type="text" name="contact_number" class="form-control" placeholder="Enter your contact number" required>
						</div>

						<div class="mb-3">
							<label class="form-label"> Email </label>
							<input type="email" name="email" class="form-control" placeholder="Enter your email" required>
						</div>

						<div class="mb-3">
							<label class="form-label"> Password </label>
							<input type="password" name="password" class="form-control" placeholder="Enter your password" minlength="6" required>
							<small class="text-muted"> Password must be at least 6 characters. </small>
						</div>

						<button type="submit" name="register" class="login-register-btn w-100 my-4"> Register </button>

						<p class="text-center"> 
							Already registered? 
							<button type="button" id="registerToLogin" class="account"> Login </button>
						</p>
					</form>
				</div>

			</div>

		</div>
	</div>
</div>
