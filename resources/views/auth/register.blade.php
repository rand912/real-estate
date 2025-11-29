@extends('layouts.auth')

@section('title', 'إنشاء حساب جديد')

@section('content')

<body class="login-page" dir="ltr">
	<div class="login-header box-shadow">
		<div class="container-fluid d-flex justify-content-between align-items-center">
			<div class="brand-logo">
				<a href="login.html">
					<img src="assets/images/deskapp-logo.svg" alt="">
				</a>
			</div>
			<div class="login-menu">
				<ul>
					<li><a href="{{ route('login') }}">login</a></li>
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
							<h2 class="text-center text-primary">Register </h2>
						</div>
							
                        <form method="POST" action="{{ route('signup') }}" >
                            @csrf

								<section>
									<div class="form-wrap max-width-600 mx-auto">
										
										<div class="form-group row">
											<label class="col-sm-4 col-form-label">Username*</label>
											<div class="col-sm-8">
												<input
                type="text"
                id="name"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                required
                autofocus
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
											</div>


										</div>
										<div class="form-group row">
											<label class="col-sm-4 col-form-label">PhoneNumber*</label>
											<div class="col-sm-8">
												<input input
                type="tel"
                id="phone"
                name="phone"
                class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone') }}"
                required
            >
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
											</div>
										</div>
																				
										<div class="form-group row">
											<label class="col-sm-4 col-form-label">Address*</label>
											<div class="col-sm-8">
												<input
                type="text"
                id="address"
                name="address"
                class="form-control @error('address') is-invalid @enderror"
                value="{{ old('address') }}"
                
                autofocus
            >
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
											</div>
                                        
										</div>
									
										<div class="form-group row">
											<label class="col-sm-4 col-form-label"> Password*</label>
											<div class="col-sm-8">
												<input  
                type="password"
                id="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                required
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
											</div>

										</div>
                                        <div class="form-group row">
											<label class="col-sm-4 col-form-label"> Password*</label>
											<div class="col-sm-8">
												<input  
                                                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-control"
                required
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
											</div>

										</div>
                                        <div class="col-md-6 col-sm-12">
									<label class="weight-600">Custom Radio</label>

									<div class="custom-control custom-radio mb-5">
										<input  type="radio"
										id="1"
                        name="type"
                        
                        value="{{App\Enums\UserTypeEnum::OWNER->value}}"
                        required  name="customRadio" class="custom-control-input"
                        >
										<label class="custom-control-label" for="1">   
											OWNER                 
                                   
									</div>
                                    
									</label>
									<div class="custom-control custom-radio mb-5">

										<input  type="radio"
                        name="type"
                        id="2"
                        value="{{App\Enums\UserTypeEnum::CUSTOMER->value}}"
                        required  name="customRadio" class="custom-control-input"
                        >
										<label class="custom-control-label" for="2">   
											CUSTOMER  
</div>               
                                        </label>
									
								</div>
										
        
									</div>
								</section>
								<div class="row">
									<div class="col-sm-12">
										<div class="input-group mb-0">
											<!--
												use code for form submit
												<input class="btn btn-primary btn-lg btn-block" type="submit" value="Sign In">
											-->
											<button type="submit" class="btn btn-primary btn-lg btn-block">Register</button>
										</div>
										
									</div>
								</div>
							
							
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
    </form>

	
</body>







