<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>The Swap Market</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="author" content="The Swap Market">
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <meta name="description"
        content="The Swap Market - a peer-to-peer marketplace for buying and selling pre-loved goods.">
    <!-- favicon icon -->
    <link rel="shortcut icon" href="{{asset('logo.png')}}">
    <link rel="apple-touch-icon" href="{{ asset('front/images/apple-touch-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('front/images/apple-touch-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('front/images/apple-touch-icon-114x114.png') }}">
    <!-- google fonts preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- style sheets and font icons  -->
    <link rel="stylesheet" href="{{ asset('front/css/vendors.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/css/icon.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/css/responsive.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/demos/fashion-store/fashion-store.css') }}" />
</head>

<body data-mobile-nav-style="classic">
    <!-- start header -->
    <header class="header-with-topbar">
       
        <!-- start navigation -->
        <nav class="navbar navbar-expand-lg header-light bg-white disable-fixed">
            <div class="container-fluid">
                <div class="col-auto col-lg-5 menu-order position-static">
                    <button class="navbar-toggler float-start" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-label="Toggle navigation">
                        <span class="navbar-toggler-line"></span>
                        <span class="navbar-toggler-line"></span>
                        <span class="navbar-toggler-line"></span>
                        <span class="navbar-toggler-line"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav alt-font">
                            <li class="nav-item"><a href="{{ route('home') }}" class="nav-link">Home</a></li>
                            <li class="nav-item"><a href="{{ route('shop') }}" class="nav-link">Shop</a></li>

                           
                            <li class="nav-item"><a href="{{ route('contact') }}"
                                    class="nav-link">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 justify-content-end justify-content-lg-center">
                   <a class="navbar-brand" href="{{route('home')}}">
                            <img src="{{asset('logo.png')}}" data-at2x="{{asset('logo.png')}}" alt="" class="default-logo" width="108" height="49">
                            <img src="{{asset('logo.png')}}" data-at2x="{{asset('logo.png')}}" alt="" class="alt-logo" width="0" height="0">
                            <img src="{{asset('logo.png')}}" data-at2x="{{asset('logo.png')}}" alt="" class="mobile-logo" width="0" height="0"> 
                        </a>
                </div>
                <div class="col-auto col-lg-5 justify-content-end ms-auto md-pe-0">
                    <div class="header-icon">

                        <div class="header-account-icon icon alt-font">
                            <div class="header-account dropdown">
                                <a href="javascript:void(0);" class="fw-500">
                                    <i class="feather icon-feather-user d-inline-block d-sm-none fs-18"></i>
                                    <span class="d-none d-sm-inline-block">My account</span>
                                </a>
                                <ul class="account-item-list">
                                    @auth
                                        <li class="account-item"><a href="{{ route('cart.index') }}">Cart</a></li>
                                        <li class="account-item"><a href="{{ route('orders.index') }}">Order history</a></li>
                                        <li class="account-item"><a href="{{ route('profile.show') }}">My account</a></li>
                                        <li class="account-item">
                                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="bg-transparent border-0 p-0 fw-500" style="cursor:pointer;">Logout</button>
                                            </form>
                                        </li>
                                    @else
                                        <li class="account-item"><a href="{{ route('login') }}">Login</a></li>
                                        <li class="account-item"><a href="{{ route('register') }}">Register</a></li>
                                        <li class="account-item"><a href="{{ route('filament.admin.auth.register') }}" target="_blank">Become A Seller</a></li>

                                    @endauth
                                </ul>
                            </div>
                        </div>
                        <div class="header-search-icon icon">
                            <a href="javascript:void(0)" class="search-form-icon header-search-form xs-ps-10px"><i
                                    class="feather icon-feather-search"></i></a>
                            <div class="search-form-wrapper">
                                <button title="Close" type="button" class="search-close alt-font">×</button>
                                <form id="search-form" role="search" method="get" class="search-form text-left"
                                    action="{{ route('shop') }}">
                                    <div class="search-form-box">
                                        <h2 class="text-dark-gray text-center mb-5 alt-font fw-600 ls-minus-2px">What
                                            are you looking for?</h2>
                                        <input class="search-input alt-font" id="search-form-input5e219ef164995"
                                            placeholder="Enter your keywords..." name="search" value=""
                                            type="text" autocomplete="off">
                                        <button type="submit" class="search-button">
                                            <i class="feather icon-feather-search" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </nav>
    </header>
    <!-- end header -->
    @yield('content')
    <!-- start footer -->
    <footer class="footer-dark bg-dark-gray p-0">
        <div class="container">
            <div class="row align-items-center pt-35px pb-35px">
                <!-- start footer column -->
                <div class="col-12 col-md-auto sm-mb-15px text-center text-md-start">
                    <a href="{{ route('home') }}" class="footer-logo alt-font fw-700 text-white fs-20">The Swap Market</a>
                </div>
                <!-- end footer column -->
                <!-- start footer column -->
                <div class="col">
                    <ul class="footer-navbar text-center text-md-end">
                        <li class="nav-item"><a href="{{ route('home') }}" class="nav-link">Home</a></li>
                        <li class="nav-item"><a href="{{ route('shop') }}" class="nav-link">Shop</a></li>
                        </li>
                        <li class="nav-item"><a href="{{ route('profile.show') }}" class="nav-link">Account</a></li>
                        <li class="nav-item"><a href="{{ route('contact') }}" class="nav-link">Contact</a>
                        </li>
                    </ul>
                </div>
                <!-- end footer column -->
            </div>

        </div>
    </footer>
    <!-- end footer -->


    <!-- javascript libraries -->
    <script type="text/javascript" src="{{ asset('front/js/jquery.js') }}"></script>
    <script type="text/javascript" src="{{ asset('front/js/vendors.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('front/js/main.js') }}"></script>
</body>

</html>
