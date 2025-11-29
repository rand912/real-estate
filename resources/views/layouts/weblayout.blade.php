<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />

  <title>@yield('title')</title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="{{asset('../assets/styles/bootstrap.css')}}" />

  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,700|Raleway:400,700&display=swap" rel="stylesheet">

  <!-- Custom styles for this template -->
  <link href="{{asset('../assets/styles/style.cs')}}s" rel="stylesheet" />

  <!-- responsive style -->
  <link href="{{asset('../assets/styles/responsive.css')}}" rel="stylesheet" />
</head>

<body>
  <div class="hero_area">
    <!-- header section strats -->
    <header class="header_section">
      <div class="container-fluid">
        <nav class="navbar navbar-expand-lg custom_nav-container">
          <a class="navbar-brand" href="index.html">
            <img src="images/logo.png" alt="" />
          </a>
          <div class="navbar-collapse" id="">
            <ul class="navbar-nav justify-content-between ">
              <div class="User_option">
                <li class="">
                  <a class="mr-4" href="{{route('login')}}">
                    Login
                  </a>
                  <a class="" href="{{route('register')}}">
                    Sign up
                  </a>
                </li>
              </div>
            </ul>

            <div class="custom_menu-btn">
              <button onclick="openNav()">
                <span class="s-1">

                </span>
                <span class="s-2">

                </span>
                <span class="s-3">

                </span>
              </button>
            </div>
            <div id="myNav" class="overlay">
              <div class="overlay-content">
                <a href="#index">HOME</a>
                <a href="#about">ABOUT</a>
                <a href="#real">HOUSE</a>
                <a href="#feedback">CONTACT US</a>
              </div>
            </div>
          </div>
        </nav>
      </div>
    </header>
    <!-- end header section -->
    <!-- slider section -->
    <section class="slider_section " id="index">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-4 offset-md-1">
            <div class="detail-box">
              <h1>
                <span> Real Estate</span> <br>
                 In<br>
                Homs
              </h1>
              <p>
                It is a long established fact that a reader will be distracted by the readable content of
              </p>
              
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end slider section -->
  </div>

  {{-- content here --}}
  

            <div class="content">

                @yield('content')

            </div>
  {{--end content here --}}


  
  <!-- info section -->
  <section class="info_section ">
    <div class="container">
      <div class="row">
        <div class="col-md-3">
          <div class="info_contact">
            <h5>
              About Our Website
            </h5>
            <div>
              <div class="img-box">
                <img src="./assets/images/location.png" width="18px" alt="">
              </div>
              <p>
                Address
              </p>
            </div>
            <div>
              <div class="img-box">
                <img src="./assets/images/phone.png" width="12px" alt="">
              </div>
              <p>
                +963 956118599
              </p>
            </div>
            <div>
              <div class="img-box">
                <img src="./assets/images/mail.png" width="18px" alt="">
              </div>
              <p>
                ict@gmail.com
              </p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="info_info">
            <h5>
              Information
            </h5>
            <p>
              ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
            </p>
          </div>
        </div>

        <div class="col-md-3">
          <div class="info_links">
            <h5>
              Useful Link
            </h5>
            <ul>
              <li>
                <a href="">
                  There are many
                </a>
              </li>
              <li>
                <a href="">
                  variations of
                </a>
              </li>
              <li>
                <a href="">
                  passages of
                </a>
              </li>
              <li>
                <a href="">
                  Lorem Ipsum
                </a>
              </li>
              <li>
                <a href="">
                  available, but
                </a>
              </li>
              <li>
                <a href="">
                  the i
                </a>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-md-3">
          <div class="info_form ">
        
            <div class="social_box">
              <a href="">
                <img src="./assets/images/fb.png" alt="">
              </a>
              <a href="">
                <img src="./assets/images/twitter.png" alt="">
              </a>
              <a href="">
                <img src="./assets/images/linkedin.png" alt="">
              </a>
              <a href="">
                <img src="images/youtube.png" alt="">
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- end info_section -->


  <!-- footer section -->
  <section class="container-fluid footer_section ">
    <div class="container">
      <p>
        &copy; <span id="displayYear"></span> All Rights Reserved By ict student
      </p>
    </div>
  </section>
  <!-- end  footer section -->


  <script type="text/javascript" src="{{asset('../assets/script/jquery-3.4.1.min.js')}}"></script>
  <script type="text/javascript" src="{{asset('../assets/script/bootstrap.js')}}"></script>
  <script type="text/javascript" src="{{'../assets/script/custom.js'}}"></script>
  @yield('script')
</body>

</html>

