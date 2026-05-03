<!DOCTYPE html>
   <html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css" crossorigin="">
      <link rel="stylesheet" href="/css/authentic.css">
	  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
	  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.all.min.js"></script>
	  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.min.css" rel="stylesheet">

      <title>Login form - BaBuk</title>
	  <link rel="icon" href="/img/avatar.png">
   </head>
   <body>

	@if (session('success'))
		<script>
			const Toast = Swal.mixin({
			toast: true,
			position: "top-end",
			showConfirmButton: false,
			timer: 3000,
			timerProgressBar: true,
			didOpen: (toast) => {
				toast.onmouseenter = Swal.stopTimer;
				toast.onmouseleave = Swal.resumeTimer;
			}
			});
			Toast.fire({
				icon: "success",
				title: "{{ session('success') }}"
			});
		</script>
	@endif

	  <div class="login">
		<img src="img/bglibrary.jpg" alt="image" class="login__bg">
	
		<form action="/login" method="POST" class="login__form">
			@csrf
			<h1 class="login__title">Login</h1>
	
			@if (session('loginError'))
				<p class="text-center alert alert-danger">{{ session('loginError') }}</p>
			@endif
	
			<div class="login__inputs">
				<div class="login__box">
					<input type="email" name="email" placeholder="Email ID" required class="login__input">
					<i class="ri-mail-fill"></i>
				</div>
	
				<div class="login__box">
					<input type="password" name="password" placeholder="Password" required class="login__input">
					<i class="ri-lock-2-fill"></i>
				</div>
			</div>
	
			<div class="login__check">
				<div class="login__check-box">
					<input type="checkbox" class="login__check-input" id="user-check" name="remember">
					<label for="user-check" class="login__check-label">Remember me</label>
				</div>
	
				<a href="#" class="login__forgot">Forgot Password?</a>
			</div>
	
			<button type="submit" class="login__button">Login</button>
	
			<div class="login__register">
				Don't have an account? <a href="/register">Register</a>
			</div>
		</form>
	</div>

   </body>
</html>