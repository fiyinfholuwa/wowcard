@extends('frontend.app')
@section('title', 'home')
@section('content')
<!-- Bnner Section -->

<section id="hero">

    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-7 pt-5 pt-lg-0 order-2 order-lg-1 d-flex align-items-center">
                <div data-aos="zoom-out">
                    <h1>Wow Card Solutions<span></span></h1>
                    <h2>We create the best card products and services to help our customers achieve their goal of giving their loved ones the freedom to choose their own gift, and helping our corporate clients streamline cash-based businesses processes with the use of a card.
                    </h2>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="btn-home">
                                <a target="_blank" rel="noopener" style="background:white; padding: 20px 30px; border-radius: 10px; color: coral; font-weight: 700; margin-top: 20px;" href="{{ config('app.appstore_url') }}">Download on the App Store <i class="fa fa-apple"></i> </a>
                            </div>

                        </div>
                        <div class="col-lg-6">
                            <div class="btn-home">
                                <a target="_blank" rel="noopener" style="background:white; padding: 20px 30px; border-radius: 10px; color: coral; font-weight: 700; margin-top:20px;" href="{{ config('app.playstore_url') }}">Download on Play Store <i class="fa fa-google"></i> </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="300">
                <img src="{{asset('https://img.cdndtl.co.uk/q6b740ajikod/2d31697b-a2fc-4331-a8ab-a6fd48469ad7/d221c86d6ae21d32b912ab1c6407e03a/Cards-Generic-Hero-Desktop.png?auto=format&s=2a1e1e31fa2913636baa9734b52e5b77')}}" class="img-fluid animated" alt="">
            </div>
        </div>
    </div>

    <svg class="hero-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28 " preserveAspectRatio="none">
        <defs>
            <path id="wave-path" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z">
        </defs>
        <g class="wave1">
            <use xlink:href="#wave-path" x="50" y="3" fill="rgba(255,255,255, .1)">
        </g>
        <g class="wave2">
            <use xlink:href="#wave-path" x="50" y="0" fill="rgba(255,255,255, .2)">
        </g>
        <g class="wave3">
            <use xlink:href="#wave-path" x="50" y="9" fill="#fff">
        </g>
    </svg>

</section><!-- End Hero -->

<main id="main">

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
        <div class="container">

            <div class="row">
                <div class="col-xl-5 col-lg-6 video-box d-flex justify-content-center align-items-stretch" data-aos="fade-right">
                    <a href="{{asset('frontend/images/video2.mp4')}}" class="glightbox play-btn mb-4"></a>
                </div>

                <div class="col-xl-7 col-lg-6 icon-boxes d-flex flex-column align-items-stretch justify-content-center py-5 px-lg-5" data-aos="fade-left">
                    <h3>ECS’s Credo
                    </h3>

                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="100">
                        <div class="icon"><i class="bx bx-fingerprint"></i></div>
                        <h4 class="title"><a href="">People First
                            </a></h4>
                        <p class="description">ECS it’s all about relationships. We believe that if we focus on helping our customers achieve their objectives, the company will achieve its own objective at the same time. We strongly advocate; People first, products second, profits third.
                        </p>
                    </div>

                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="200">
                        <div class="icon"><i class="bx bx-gift"></i></div>
                        <h4 class="title"><a href="">Products Second</a></h4>
                        <p class="description">We create the best card products and services to help our customers achieve their goal of giving their loved ones the freedom to choose their own gift, and helping our corporate clients streamline cash-based businesses processes with the use of a card.
                        </p>
                    </div>

                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="300">
                        <div class="icon"><i class="bx bx-atom"></i></div>
                        <h4 class="title"><a href="">Profits Third
                            </a></h4>
                        <p class="description">If our focus is on people first and products and services second, then profits will inevitably follow.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </section><!-- End About Section -->

    <!-- ======= Features Section ======= -->
    <section id="features" class="features">
        <div class="container">

            <div class="section-title" data-aos="fade-up">
                <h2>Features</h2>
                <p>Check The Features</p>
            </div>

            <div class="row" data-aos="fade-left">
                <div class="col-lg-3 col-md-4">
                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="50">
                        <i class="ri-store-line" style="color: #ffbb2c;"></i>
                        <h3>Cashless Convenience
                        </h3>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 mt-4 mt-md-0">
                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="100">
                        <i class="ri-bar-chart-box-line" style="color: #5578ff;"></i>
                        <h3>Versatile Spending</h3>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 mt-4 mt-md-0">
                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="150">
                        <i class="ri-calendar-todo-line" style="color: #e80368;"></i>
                        <h3>Freedom of Choice</h3>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 mt-4 mt-lg-0">
                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="200">
                        <i class="ri-paint-brush-line" style="color: #e361ff;"></i>
                        <h3>Time and Cost Saving</h3>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 mt-4">
                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="250">
                        <i class="ri-database-2-line" style="color: #47aeff;"></i>
                        <h3>Secure Online Shopping</h3>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 mt-4">
                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="300">
                        <i class="ri-gradienter-line" style="color: #ffa76e;"></i>
                        <h3>Nationwide ATM Access</h3>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 mt-4">
                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="350">
                        <i class="ri-file-list-3-line" style="color: #11dbcf;"></i>
                        <h3>Lost/Stolen Protection</h3>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 mt-4">
                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="400">
                        <i class="ri-price-tag-2-line" style="color: #4233ff;"></i>
                        <h3>Transparent Costs
                        </h3>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 mt-4">
                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="450">
                        <i class="ri-anchor-line" style="color: #b2904f;"></i>
                        <h3>No Maintenance Fees
                        </h3>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 mt-4">
                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="500">
                        <i class="ri-disc-line" style="color: #b20969;"></i>
                        <h3>Reward Program
                        </h3>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 mt-4">
                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="550">
                        <i class="ri-base-station-line" style="color: #ff5828;"></i>
                        <h3>Excellent Customer Service
                        </h3>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 mt-4">
                    <div class="icon-box" data-aos="zoom-in" data-aos-delay="600">
                        <i class="ri-fingerprint-line" style="color: #29cc61;"></i>
                        <h3>Easy Registration
                        </h3>
                    </div>
                </div>
            </div>

        </div>
    </section><!-- End Features Section -->

    <!-- ======= Counts Section ======= -->

    <!-- ======= Details Section ======= -->

    <!-- ======= Gallery Section ======= -->
{{--    <section id="gallery" class="gallery">--}}
{{--        <div class="container">--}}

{{--            <div class="section-title" data-aos="fade-up">--}}
{{--                <h2>Gallery</h2>--}}
{{--                <p>Check our Gallery</p>--}}
{{--            </div>--}}

{{--            <div class="row g-0" data-aos="fade-left">--}}

{{--                <div class="col-lg-3 col-md-4">--}}
{{--                    <div class="gallery-item" data-aos="zoom-in" data-aos-delay="100">--}}
{{--                        <a href="assets/img/gallery/gallery-1.jpg" class="gallery-lightbox">--}}
{{--                            <img src="assets/img/gallery/gallery-1.jpg" alt="" class="img-fluid">--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div class="col-lg-3 col-md-4">--}}
{{--                    <div class="gallery-item" data-aos="zoom-in" data-aos-delay="150">--}}
{{--                        <a href="assets/img/gallery/gallery-2.jpg" class="gallery-lightbox">--}}
{{--                            <img src="assets/img/gallery/gallery-2.jpg" alt="" class="img-fluid">--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div class="col-lg-3 col-md-4">--}}
{{--                    <div class="gallery-item" data-aos="zoom-in" data-aos-delay="200">--}}
{{--                        <a href="assets/img/gallery/gallery-3.jpg" class="gallery-lightbox">--}}
{{--                            <img src="assets/img/gallery/gallery-3.jpg" alt="" class="img-fluid">--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div class="col-lg-3 col-md-4">--}}
{{--                    <div class="gallery-item" data-aos="zoom-in" data-aos-delay="250">--}}
{{--                        <a href="assets/img/gallery/gallery-4.jpg" class="gallery-lightbox">--}}
{{--                            <img src="assets/img/gallery/gallery-4.jpg" alt="" class="img-fluid">--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div class="col-lg-3 col-md-4">--}}
{{--                    <div class="gallery-item" data-aos="zoom-in" data-aos-delay="300">--}}
{{--                        <a href="assets/img/gallery/gallery-5.jpg" class="gallery-lightbox">--}}
{{--                            <img src="assets/img/gallery/gallery-5.jpg" alt="" class="img-fluid">--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div class="col-lg-3 col-md-4">--}}
{{--                    <div class="gallery-item" data-aos="zoom-in" data-aos-delay="350">--}}
{{--                        <a href="assets/img/gallery/gallery-6.jpg" class="gallery-lightbox">--}}
{{--                            <img src="assets/img/gallery/gallery-6.jpg" alt="" class="img-fluid">--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div class="col-lg-3 col-md-4">--}}
{{--                    <div class="gallery-item" data-aos="zoom-in" data-aos-delay="400">--}}
{{--                        <a href="assets/img/gallery/gallery-7.jpg" class="gallery-lightbox">--}}
{{--                            <img src="assets/img/gallery/gallery-7.jpg" alt="" class="img-fluid">--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div class="col-lg-3 col-md-4">--}}
{{--                    <div class="gallery-item" data-aos="zoom-in" data-aos-delay="450">--}}
{{--                        <a href="assets/img/gallery/gallery-8.jpg" class="gallery-lightbox">--}}
{{--                            <img src="assets/img/gallery/gallery-8.jpg" alt="" class="img-fluid">--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--            </div>--}}

{{--        </div>--}}
{{--    </section><!-- End Gallery Section -->--}}

    @if(count($testimonials) > 0)
        <section id="testimonials" class="testimonials">
            <div class="container">

                <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="100">
                    <div class="swiper-wrapper">

                        @foreach($testimonials as $test)
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <img src="{{asset($test->image)}}" class="testimonial-img" alt="">
                                    <h3>{{$test->name}}</h3>
                                    <h4>{{$test->title}}</h4>
                                    <p>
                                        <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                                       {{$test->content}}
                                        <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                                    </p>
                                </div>
                            </div><!-- End testimonial item -->

                        @endforeach

                    </div>
                    <div class="swiper-pagination"></div>
                </div>

            </div>
        </section><!-- End Testimonials Section -->

    @endif
    <!-- ======= Testimonials Section ======= -->

</main><!-- End #main -->


    <section class="client-section">
        <div class="auto-container">
            <div class="sponsors-carousel owl-carousel owl-theme owl-nav-none owl-dots-none">
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Busy Bee Events.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Byge Collections.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top"><a href="#"><img src="{{asset('frontend/images/cl/Cherie Blair Foundation.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top"><a href="#"><img src="{{asset('frontend/images/cl/Coscharis group.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Elevation-Church-logo.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Enterprise Development Centre.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Exxon Mobil.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/First Bank.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Hephzibah Eye Care.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Immad Schools Lekki.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Inspiration FM.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Kinetic Associates.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/LBS.jpg')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Max FM Lagos Logo.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Pinnacle Medical Services.jpg')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/She Leads Africa.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Swift Networks.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/TVC Entertainment Logo.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/TVC News logo.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Verve.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Wichtech.png')}}" alt=""></a></div>
                <div class="image" data-toggle="tooltip" data-placement="top" ><a href="#"><img src="{{asset('frontend/images/cl/Yeschilli-logo.png')}}" alt=""></a></div>

            </div>
        </div>
    </section>

  <!--Faq section-->
  <section style="margin-top:-150px; margin-bottom: -10px;" class="faq-section">
    <div class="auto-container">
        <h3 style="padding: 30px 50px; color: coral; font-weight:700;" >Frequently Asked Questions</h3>
        <div class="faq-content-box">
            <div class="accordion-box">
                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>What are Gift Cards?</h4></div>
                    <div class="accord-content">
                        <div class="text">If you want to buy someone a gift but you're having trouble figuring out what to get for them, a gift card can be a great solution. Maybe you don't know them well enough to be sure of what they want. Or maybe the person is someone close you but you simply don't know what they want at that time. That’s why we are here. There's no need to guess. With an Emerald gift card, they can choose whatever they actually want from any merchant or vendor of their choice.
                        </div>
                    </div>
                </div>
                <!--End single accordion box-->
                <!--Start single accordion box-->
                <div class="accordion accordion-block active">
                    <div class="accord-btn"><span class="count"></span><h4>What are Emerald Gift Cards used for?</h4></div>
                    <div class="accord-content collapsed">
                        <div class="text">The Emerald Gift Cards are occasion-specific prepaid payment cards which can be pre-loaded with cash and given to friends, family and loved ones as a gift for them to spend at a store of their choice. The Emerald Gift Cards come in a wide range of design varieties like; Merry Christmas, Happy Married Life, Happy Valentine, Barka De Sallah, Happy Birthday, New Baby, etc. The cards are accepted nationwide as a means of payment for goods and services and at thousands of locations and numerous ATMs around the country. It can also be used to purchase goods online for e-commerce stores within Nigeria like; Jumia, Konga, Quickteller, and any indigenous online store which accepts web payments.
                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>How do I purchase any of the Emerald Cards?</h4></div>
                    <div class="accord-content">
                        <div class="text">You can purchase the Emerald Gift Cards through our website, by calling our customer care lines; 081-2207-3786, or through the Emerald Cards App on IOS or Android store.
                        </div>
                    </div>
                </div>
                <!--End single accordion box-->
                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>How much are the Emerald Cards?</h4></div>
                    <div class="accord-content">
                        <div class="text">The Emerald Cards are only N2,000</div>
                    </div>
                </div>
                <!--End single accordion box-->
                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>How much can be loaded on an Emerald card?</h4></div>
                    <div class="accord-content">
                        <div class="text">The cards be loaded with as low as N,1000 to a maximum of N500,000 at any point in time.
                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>Where can you use the Emerald Cards?</h4></div>
                    <div class="accord-content">
                        <div class="text">The Emerald Gift Card can be used at ANY store across the nation. It can be used in Grocery Stores, Salons, Restaurants, Spas, Retail shops, and even Online Nigerian Stores. ALL stores accept our cards, provided there is a POS machine to take the payment.
                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>Doesn't the government already give plenty of foreign aid?</h4></div>
                    <div class="accord-content">
                        <div class="text">We denounce with righteous indignation and dislike men who are so beguiled and demoralized by the charms of pleasure of the moment, so blinded by desire, that they cannot foresee the pain and trouble that are bound to ensue.</div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>Who can use the Emerald Card?</h4></div>
                    <div class="accord-content">
                        <div class="text">Everyone! Students, Professionals, Youths, Elderly, etc.  Emerald Cards can be used by anyone at all and in any part of the country as long as there is POS machine to accept payment.                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>How soon will the card be delivered when I buy an Emerald Gift Card?</h4></div>
                    <div class="accord-content">
                        <div class="text">Your Gift Card will be delivered to you the next day if you won’t be including any name on the card. However, if you want us to personalise the card by adding your name or the final recipient’s name, then your card will be ready for delivery three (3) days from the date of order.
                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>Is there a for delivery charge and how much?
                    </h4></div>
                    <div class="accord-content">
                        <div class="text">Yes, a delivery charge but it ranges depending on your location so, see please see the options provided at checkout.
                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>Can I buy more than one card at a time?</h4></div>
                    <div class="accord-content">
                        <div class="text">Yes, you can buy more than one Gift Card but upon activation of the cards, the details of the intended or final beneficiaries will be required.
                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>How do I check the balance on the card?
                    </h4></div>
                    <div class="accord-content">
                        <div class="text"> Your balance can be seen on the Emerald Cards App once you have downloaded it and registered. You can also do a lot of other activities via the App like accessing your card statement, blocking your card if it is lost, loading your card, etc.

                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>Can I reload my Emerald Card?</h4></div>
                    <div class="accord-content">
                        <div class="text">The cards can be reloaded via the Emerald Cards App. You’ll find a section on there that reads “Top up/ Reload your Card”. Reload fees apply.
                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>Can someone send money to my Emerald Card?
                    </h4></div>
                    <div class="accord-content">
                        <div class="text">Yes, you will find more information about this on the welcome envelope which contains your card. The information regarding the account details linked to your card is also shown on the back of the card. You can simply send this to your friend and they will be able to send funds to your Emerald Card.

                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>Can the Emerald Gift Cards be used abroad?
                    </h4></div>
                    <div class="accord-content">
                        <div class="text">No, majority of the Emerald Gift Cards sit on the Verve platform which are predominantly for usage within Nigeria. If you require a prepaid Visa or MasterCard for use abroad, please contact our customer care line as those cards are made available on demand If you require a digital USD Visa or MasterCard which can be used to pay for items or bills on international sites such as Netflix, Prime Video, etc, abroad, that is available via the Emerald Cards App.

                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>What is the difference between the Emerald Gift Card and the Debit Card from my bank?
                    </h4></div>
                    <div class="accord-content">
                        <div class="text">The Emerald Cards are not linked to your current or savings account. The funds on your card sits in a virtual account. The transactions you carry out are limited to whatever amount you have pre-loaded on the card. Unlike your debit card which is linked to your bank account and everything in your current or savings account can be accessed

                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>Does the Emerald card expire?
                    </h4></div>
                    <div class="accord-content">
                        <div class="text">Yes. Although, the cards have a validity / expiry date for security reasons, the funds on the card never expire.
                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>What happens if I still have funds on my card but the card has expired?</h4></div>
                    <div class="accord-content">
                        <div class="text">If your card has expired and you still have funds on it, no problem at all. Just order a replacement card and reach out to our customer care line for us to transfer the remaining balance onto your new card.

                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>How do I Activate my Emerald Card?
                    </h4></div>
                    <div class="accord-content">
                        <div class="text">For your security, all Emerald cards are delivered inactivated.  We will require you to activate by visiting the Emerald Cards App and click on the button that says ‘Activate Your Card’ and within a few minutes, you can be ready to use.
                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

                <!--Start single accordion box-->
                <div class="accordion accordion-block">
                    <div class="accord-btn"><span class="count"></span><h4>Are my funds secure?
                    </h4></div>
                    <div class="accord-content">
                        <div class="text">Yes, Emerald Cards Solutions is a registered scheme with Sterling Bank, regulated by the Central Bank of Nigeria (CBN), thus all funds on the cards are protected by Nigeria Deposit Insurance Corporation. (NDIC)
                        </div>
                    </div>
                </div>
                <!--End single accordion box-->

            </div>
        </div>
    </div>
</section>

    <style>

        .btn-home{
            margin-top:20px;
        }

        .btn-home a{

        }

        @media(max-width: 768px){
            .btn-home{
                margin-top:50px;
            }
        }
    </style>


@endsection
