<!DOCTYPE html>
   <html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css" crossorigin="">
      <link rel="stylesheet" href="/css/authentic.css">
	  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

      <title>Register Admin form - BaBuk</title>
   </head>
   <body>

	  <div class="login">
		<img src="/img/bglibrary.jpg" alt="image" class="login__bg">
	
		<form action="/register/admin" method="POST" class="login__form">
			@csrf
			<h1 class="login__title">Register Admin</h1>
	
			@if (session('loginError'))
				<p class="text-center alert alert-danger">{{ session('loginError') }}</p>
			@endif
	
			<div class="login__inputs">
                <div class="pesanKesalahan">
                    <input type="hidden" name="name" class="login__input @error('name') is-invalid @enderror" placeholder="Name" required value="{{ old('name') }}">
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="login__box mt-0">
                    <input type="text" name="name" class="login__input @error('name') is-invalid @enderror" placeholder="Name" required value="{{ old('name') }}">
					<i class="ri-mail-fill"></i>
				</div>

                <div class="pesanKesalahan">
                    <input type="hidden" name="username" class="login__input @error('username') is-invalid @enderror" placeholder="Username" required value="{{ old('username') }}">
                    @error('username')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="login__box mt-0">
                    <input type="text" name="username" class="login__input @error('username') is-invalid @enderror" placeholder="Username" required value="{{ old('username') }}">
					<i class="ri-mail-fill"></i>
				</div>

                <div class="pesanKesalahan">
                    <input type="hidden" name="email" class="login__input @error('email') is-invalid @enderror" placeholder="Email" required value="{{ old('email') }}">
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="login__box mt-0">
                    <input type="email" name="email" class="login__input @error('email') is-invalid @enderror" placeholder="Email" required value="{{ old('email') }}">
					<i class="ri-mail-fill"></i>
				</div>

                <div class="login__box mt-0">
                    <input type="password" name="password" class="login__input @error('password') is-invalid @enderror" placeholder="Password" required value="{{ old('password') }}">
                    <i class="ri-lock-2-fill"></i>
				</div>
	
			</div>
	
			<button type="submit" class="login__button">Register</button>
	
			<div class="login__register">
				Already account? <a href="/login">Login</a>
			</div>
		</form>
	</div>

   </body>
</html>