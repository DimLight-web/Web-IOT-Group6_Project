<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			
			<div class="card p-4">

				<h5 class="fs-3 mt-3 text-center"> 
					Welcome Back to 
					<span class="title"> MERVZ </span>
					Place
				</h5>
				<small class="text-muted text-center"> Login your account to book a reservation. </small>

				<div id="loginAlertBox"> 
					<!-- Container for the message--> 
				</div>
					
				<div class="card-body p-0 mt-4">
					<form id="loginForm" method="post">

						<div class="mb-3">
							<label class="form-label"> Email </label>
							<input type="email" name="email" class="form-control" placeholder="Enter your email" required>
						</div>

						<div class="mb-3">
							<label class="form-label pt-3"> Password </label>
							<input type="password" name="password" class="form-control" placeholder="Enter your password" required>
						</div>

						<button type="submit" name="login" class="login-register-btn w-100 my-4"> Log-in </button>

						<p class="text-center"> 
							Are you new here? 
							<button type="button" id="openRegister" class="account"> Register here </button>
						</p>
					</form>
				</div>

			</div>

		</div>
	</div>
</div>
