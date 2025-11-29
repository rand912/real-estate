<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'منصة العقارات')</title>
   <!-- Site favicon -->
	<link rel="apple-touch-icon" sizes="180x180" href="../assets/images/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="../assets/images/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon-16x16.png">

	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="../assets/styles/core.css">
	<link rel="stylesheet" type="text/css" href="../assets/styles/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="../assets/styles/style1.css">

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'UA-119386393-1');
	</script>
</head>
{{-- <body>
   <div class="pre-loader">
		<div class="pre-loader-box">
			<div class="loader-logo"><img src="assets/images/deskapp-logo.svg" alt=""></div>
			<div class='loader-progress' id="progress_div">
				<div class='bar' id='bar1'></div>
			</div>
			<div class='percent' id='percent1'>0%</div>
			<div class="loading-text">
				Loading...
			</div>
		</div>
	</div> --}}

	<div class="header">
		<div class="header-left">
			<div class="user-info-dropdown">
				<div class="dropdown">
					<a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
						<span class="user-icon">
							<img src="assets/images/photo1.jpg" alt="">
						</span>
						<span class="user-name">{{Auth::user()->name}}</span>
					</a>
					<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
						
						<a class="dropdown-item" href="{{route('logout')}}"><i class="dw dw-logout"></i> Log Out</a>
					</div>
				</div>
			</div>
			
	</div>



	<div class="left-side-bar">
		<div class="brand-logo">
			<a href="index.html">
				<img src="assets/images/deskapp-logo.svg" alt="" class="dark-logo">
				<img src="assets/images/deskapp-logo-white.svg" alt="" class="light-logo">
			</a>
			<div class="close-sidebar" data-toggle="left-sidebar-close">
				<i class="ion-close-round"></i>
			</div>
		</div>
		<div class="menu-block customscroll">
			<div class="sidebar-menu">
				<ul id="accordion-menu">
					<li class="dropdown">
						<a href="{{route('manager.dashboard')}}" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-house-1"></span><span class="mtext">Dashboard</span>
						</a>
					</li>
					<li class="dropdown">
						<a href="{{route('users')}}" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-edit2"></span><span class="mtext">Users</span>
						</a>
					</li>
					<li class="dropdown">
						<a href="{{route('address.index')}}" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-library"></span><span class="mtext">Address</span>
						</a>
						
					</li>
					<li>
						<a href="{{route('image.index')}}" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-calendar1"></span><span class="mtext">images</span>
						</a>
					</li>
					<li class="dropdown">
						<a href="{{route('type.index')}}" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-apartment"></span><span class="mtext">type</span>
						</a>
					
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-paint-brush"></span><span class="mtext">RealEstates</span>
						</a>
						
					</li>
					<li class="dropdown">
						<a href="{{route('feedbacks.index')}}" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-analytics-21"></span><span class="mtext">feedback</span>
						</a>
					
					</li>

				</ul>
			</div>
		</div>
	</div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
		
                @yield('content')

			
    <!-- js -->
	<script src="assets/scripts/core.js"></script>
	<script src="assets/scripts/script.min.js"></script>
	<script src="assets/scripts/process.js"></script>
	<script src="assets/scripts/layout-settings.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>


