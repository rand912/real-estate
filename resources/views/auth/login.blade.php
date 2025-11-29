@extends('layouts.auth')

@section('title', 'تسجيل الدخول')

@section('content')
<body class="login-page">
	<div class="login-header box-shadow">
		<div class="container-fluid d-flex justify-content-between align-items-center">
			<div class="brand-logo">
				<a href="login.html">
					<img src="assets/images/deskapp-logo.svg" alt="">
				</a>
			</div>
			<div class="login-menu">
				<ul>
					<li><a href="{{ route('register') }}">Register</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-md-6 col-lg-7">
					<img src="assets/images/login-page-img.png" alt="">
				</div>
				<div class="col-md-6 col-lg-5">
					<div class="login-box bg-white box-shadow border-radius-10">
						<div class="login-title">
							<h2 class="text-center text-primary">Login To DeskApp</h2>
						</div>
                        <form method="POST" action="{{ route('auth') }}" >
                        @csrf
                        <div class="input-group custom">
								<input type="tel" class="form-control form-control-lg" placeholder="PhoneNumber" id="phone" 
                                 name="phone"
                                  value="{{ old('phone') }}"
                                  required
                                  autofocus>
								  @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="icon-copy dw dw-user1"></i></span>
								</div>
                         
							</div>
                       

                           <div class="input-group custom">
								<input type="password" class="form-control form-control-lg"  id="password"
                                 name="password" placeholder="**********">
								 @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-padlock1"></i></span>
								</div>
                
							</div>
							
							
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										<!--
											use code for form submit
											<input class="btn btn-primary btn-lg btn-block" type="submit" value="Sign In">
										-->
										<button type="submit" class="btn btn-primary btn-lg btn-block">Sign In</button>
									</div>
									
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	
</body>
</html>