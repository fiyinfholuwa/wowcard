

<!DOCTYPE html>
<html lang="en">

<!-- Goodsoul_html/contact.html  20 Nov 2019 03:32:18 GMT -->
<head>
<meta charset="utf-8">
<title>Wowcard - @yield('title')</title>
<meta name="description" content="Wowcard prepaid, gift, and corporate cards">
    <meta name="keywords" content=" Gift Cards, Prepaid cards, Gift solutions, Corporate Cards, Best Gift Cards in Nigeria, Best Gifts, Multistore cards, Cashless policy, Freedom to choose">

<link rel="shortcut icon" href="{{asset('frontend/images/logo.png')}}" type="image/x-icon">
<link rel="icon" href="{{asset('frontend/images/logo.png')}}" type="image/x-icon">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css?family=Prata|Rubik:300,400,500,700&amp;display=swap" rel="stylesheet">

<!-- Stylesheets -->
<link href="{{asset('frontend/css/bootstrap.css')}}" rel="stylesheet">
<link href="{{asset('frontend/css/jquery-ui.css')}}" rel="stylesheet">
<link href="{{asset('frontend/css/swiper.min.css')}}" rel="stylesheet">
<link href="{{asset('frontend/css/flaticon.css')}}" rel="stylesheet">
<link href="{{asset('frontend/css/font-awesome.css')}}" rel="stylesheet">
<link href="{{asset('frontend/css/animate.css')}}" rel="stylesheet">
<link href="{{asset('frontend/css/custom-animate.css')}}" rel="stylesheet">
<link href="{{asset('frontend/css/jquery.fancybox.min.css')}}" rel="stylesheet">
<link href="{{asset('frontend/css/owl.css')}}" rel="stylesheet">

    <link href="{{asset('landing_page/assets/css/style.css')}}" rel="stylesheet">


<link href="{{asset('frontend/css/style.css')}}" rel="stylesheet">
<link href="{{asset('frontend/css/responsive.css')}}" rel="stylesheet">
<link href="{{asset('frontend/css/shop.css')}}" rel="stylesheet">

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css" >

{{--    landing page css--}}

    <link href="{{asset('landing_page/assets/vendor/aos/aos.css')}}" rel="stylesheet">
    <link href="{{asset('landing_page/assets/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">
    <link href="{{asset('landing_page/assets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">
    <link href="{{asset('landing_page/assets/vendor/remixicon/remixicon.css')}}" rel="stylesheet">

    <!-- Template Main CSS File -->

<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
<!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->
</head>

<body>


<div class="page-wrapper">
    <!-- Preloader -->
    <!-- <div class="loader-wrap">
        <div class="preloader"></div>
        <div class="layer layer-one"><span class="overlay"></span></div>
        <div class="layer layer-two"><span class="overlay"></span></div>
        <div class="layer layer-three"><span class="overlay"></span></div>
    </div> -->

    <!-- Main Header-->
    <header class="main-header">

        <!-- Header Upper -->
        <div class="header-upper">
            <div class="auto-container">
                <div class="wrapper-box">
                    <div class="logo-column">
                        <div class="logo-box">
                            <div class="logo"><a href="{{url('/')}}"><img style="height:60px; width: 100px;" src="{{ asset('assets/logo.png')}}" alt="Wowcard" title="Wowcard"></a></div>
                        </div>
                    </div>
                    <div class="right-column">
                        <div class="option-wrapper">
                            <div class="nav-outer">

                                <!-- Main rtisanMenu -->
                                <nav class="main-menu navbar-expand-xl navbar-dark">

                                    <div class="collapse navbar-collapse">
                                        <ul class="navigation">
                                            <li class="{{ Request::is('/') ? 'current' : '' }}"><a href="{{url('/')}}">Home</a>

                                            </li>
                                            <li class="{{ Request::is('about') ? 'current' : '' }}"><a href="{{url('/about')}}">About Us</a>

                                            </li>

                                            <li class="{{ Request::is('product') ? 'current' : '' }}"><a href="{{url('/product')}}">Products</a></li>
                                            <li class="{{ Request::is('group/gifting') ? 'current' : '' }}"><a href="{{url('/group/gifting')}}">Group Gifting</a></li>
                                            <li class="{{ Request::is('blog') ? 'current' : '' }}"><a href="{{url('/blog')}}">Blog</a></li>
                                            <li class="{{ Request::is('contact') ? 'current' : '' }}"><a href="{{url('/contact')}}">Contact</a></li>

{{--                                            <li class="{{ Request::is('login') ? 'current' : '' }}"><a href="{{route('login')}}">Login</a></li>--}}

{{--                                            <li class="{{ Request::is('register') ? 'current' : '' }}"><a href="{{route('register')}}">Register</a></li>--}}

                                        </ul>
                                    </div>
                                </nav><!-- Main Menu End-->
                            </div>
                            <!--Search Box-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--End Header Upper-->

        <!--End Header Upper-->
        <div class="sticky-header">
            <div class="auto-container">
                <div class="wrapper-box">
                    <div class="logo-column">
                        <div class="logo-box">
                            <div class="logo"><a href="{{url('/')}}"><img style="height:60px; width: 100px;" src="{{ asset('assets/logo.png')}}" alt="Wowcard" title="Wowcard"></a></div>
                        </div>
                    </div>
                    <div class="menu-column">
                        <div class="nav-outer">

                            <div class="nav-inner">

                                <!-- Main Menu -->
                                <nav class="main-menu navbar-expand-xl navbar-dark">

                                    <div class="collapse navbar-collapse">
                                        <ul class="navigation">
                                        </ul>
                                    </div>
                                </nav><!-- Main Menu End-->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu  -->
        <div class="mobile-menu style-one">
            <div class="menu-box">
                <div class="logo"><a href="{{url('/')}}"><img style="height:60px; width: 100px;" src="{{ asset('assets/logo.png')}}" alt="Wowcard" title="Wowcard"></a></div>
                <!-- Main Menu -->
                <nav class="main-menu navbar-expand-xl navbar-dark">
                    <div class="navbar-header">
                        <!-- Toggle Button -->
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="flaticon-menu"></span>
                        </button>
                    </div>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navigation">

                        </ul>
                    </div>
                </nav>
                <!-- Main Menu End-->
                <!--Search Box-->

            </div>

        </div>
        <!-- End Mobile Menu -->

        <div class="nav-overlay">
            <div class="cursor"></div>
            <div class="cursor-follower"></div>
        </div>
    </header>
    <!-- End Main Header -->

        @yield('content')
<!-- Main Footer -->
<footer class="main-footer">
    <div class="auto-container">
        <div class="widget-wrapper">
            <div class="row">
                <!-- Contact Widget -->
                <div class="col-lg-4 col-md-6 contact-widget footer-widget">
                    <h4 class="widget-title">Contact</h4>
                    <ul>
                        <li>160 Awolowo Road, <br> Ikoyi,<br> Lagos.</li>
                        <li><a href="mailto:info@wowcard.com.ng">info@wowcard.com.ng</a></li>
                    </ul>
                    <h3><a href="tel:+211456789">08084719407</a></h3>
                </div>

                <div class="col-lg-3 col-md-6 link-widget footer-widget">
                    <h4 class="widget-title">Quick Link</h4>
                    <ul>
                        <li><a href="{{url('/')}}">Home</a></li>
                        <li><a href="{{url('/about')}}">About Us</a></li>
                        <li><a href="{{url('/blog')}}">Blog</a></li>
                        <li><a href="{{url('/contact')}}">Contact Us</a></li>

                    </ul>
                </div>
                <!-- Newsletter Widget -->
                <div class="col-lg-4 col-md-6 newsletter-widget footer-widget">
                    <h4 class="widget-title">Newsletter</h4>
                    <div class="text">Subscribe us and get latest news & <br>upcoming events.</div>
                    <form id="newsletter-form" action="{{ route('newsletter.subscribe') }}" method="post">
                        @csrf
                        <input type="email" name="email" required placeholder="Email Address...">
                        <button class="submin-btn" type="submit"><span class="flaticon-next"></span>Subscribe Us</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="left-content">
                <!-- <div class="icon"><img src="images/logo.png" alt=""></div> -->
                <div class="copyright-text"><a href="#!"></a> <br>All rights reserved &copy; Wowcard {{ date('Y') }}</div>
            </div>
            <div class="right-content">
                <ul class="social-icon-three">
                    <li><a target="_blank" href="https://www.instagram.com/emeraldgiftcards/?igshid=YmMyMTA2M2Y%3D"><span class="fa fa-instagram"></span></a></li>
                    <li><a target="_blank" href="https://web.facebook.com/EmeraldCards?mibextid=ZbWKwL"><span class="fa fa-facebook"></span></a></li>

                </ul>
            </div>
        </div>
    </div>
</footer>

    <!--Scroll to top-->
    <div class="scroll-to-top scroll-to-target" data-target="html"><span class="icon flaticon-arrow"></span></div>



</div>
<!--End pagewrapper-->



<!-- JS -->

<script src="{{asset('frontend/js/jquery.js')}}"></script>
<script src="{{asset('frontend/js/popper.min.js')}}"></script>
<script src="{{asset('frontend/js/bootstrap.min.js')}}"></script>
<script src="{{asset('frontend/js/TweenMax.min.js')}}"></script>
<script src="{{asset('frontend/js/wow.js')}}"></script>
<script src="{{asset('frontend/js/owl.js')}}"></script>
<script src="{{asset('frontend/js/appear.js')}}"></script>
<script src="{{asset('frontend/js/swiper.min.js')}}"></script>
<script src="{{asset('frontend/js/jquery.fancybox.js')}}"></script>
<script src="{{asset('frontend/js/menu-nav-btn.js')}}"></script>
<script src="{{asset('frontend/js/jquery-ui.js')}}"></script>
<script src="{{asset('frontend/js/isotope.js')}}"></script>
<!-- Custom JS -->
<script src="{{asset('frontend/js/script.js')}}"></script>
<script src="{{asset('frontend/js/site.js')}}"></script>

<script src="{{asset('landing_page/assets/vendor/aos/aos.js')}}"></script>
<script src="{{asset('landing_page/assets/vendor/glightbox/js/glightbox.min.js')}}"></script>

<!-- Template Main JS File -->
<script src="{{asset('landing_page/assets/js/main.js')}}"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<script>



@if(Session::has('message'))
 var type = "{{ Session::get('alert-type','info') }}"
 switch(type){
    case 'info':
      Toastify({ text: "{{ Session::get('message') }}", duration: 3000,
            style: { background: "linear-gradient(to right, #00b09b, #96c93d)" }
    }).showToast();
    break;

    case 'success':
      Toastify({ text: "{{ Session::get('message') }}", duration: 3000,
        style: { background: "linear-gradient(to right, #00b09b, #96c93d)" }
    }).showToast();
    break;

    case 'warning':
      Toastify({ text: "{{ Session::get('message') }}", duration: 3000,
            style: { background: "linear-gradient(to right, #00b09b, #96c93d)" }
    }).showToast();
    break;

    case 'error':
      Toastify({ text: "{{ Session::get('message') }}", duration: 3000,
            style: { background: "linear-gradient(to right, #DC143C, #D2691E)" }
    }).showToast();
    break;
 }
 @endif


</script>


</body>

<!-- Goodsoul_html/  20 Nov 2019 03:26:36 GMT -->
</html>
