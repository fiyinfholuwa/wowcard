@extends('frontend.app')
@section('title', $design->label)

@section('content')
<!-- Page Title -->
    <section class="page-title" style="background-image:url({{asset('frontend/images/bg4.jpg')}})">
        <div class="auto-container">
            <div class="content-box">
                <h1>{{ $design->label }}</h1>
                <ul class="bread-crumb">
                    <li><a class="home" href="{{url('/')}}"><span class="fa fa-home"></span></a></li>
                    <li>{{ $design->label }}</li>
                </ul>
            </div>
        </div>
    </section>

    <!--Single Product section-->
    <section id="shop-area" class="single-shop-area">
        <div class="auto-container">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <div class="shop-content">
                        <!--Start single shop content-->
                        <div class="single-shop-content">
                            <div class="row">
                                <div class="col-lg-6 pr-lg-5">
                                    @if($design->design)
                                        <img src="{{ asset('designs/'.$design->design) }}" alt="{{ $design->label }}"/>
                                    @endif
                                </div>
                                <div class="col-lg-6">
                                    <div class="content-box">
                                        <h2>{{ $design->label }}</h2>
                                        <span class="price">₦{{ number_format($design->type->card_cost, 2) }} card cost</span>
                                        <div class="text">
                                            <p>{{ $design->type->message }}</p>
                                            <p>Load from ₦{{ number_format($design->type->min_deposit, 2) }} up to ₦{{ number_format($design->type->max_deposit, 2) }}.</p>
                                        </div>
                                        <div class="product-info">
                                            <div class="cart-btn">
                                                <a href="{{ config('app.appstore_url') }}" target="_blank" rel="noopener" class="theme-btn btn-style-thirteen"><span>Get This Card &mdash; Download the App</span></a>
                                                <div class="category"><span>Category:</span> {{ $design->type->name }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--End single shop content-->

                        @if($locations->count())
                        <div class="row">
                            <div class="col-md-12">
                                <div class="shop-page-title">
                                    <div class="title">Delivery Locations</div>
                                </div>
                                <ul>
                                    @foreach($locations as $location)
                                        <li>{{ $location->label }} &mdash; ₦{{ number_format($location->delivery_fee, 2) }} delivery fee</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @endif

                        @if($testimonials->count())
                        <div class="row">
                            <div class="col-md-12">
                                <div class="shop-page-title">
                                    <div class="title">What Our Customers Say</div>
                                </div>
                                @foreach($testimonials as $testimonial)
                                    <blockquote>&ldquo;{{ $testimonial->content }}&rdquo; &mdash; <strong>{{ $testimonial->name }}</strong>, {{ $testimonial->title }}</blockquote>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!--Start related product box-->
                        @if($related->count())
                        <div class="related-product">
                            <div class="shop-page-title">
                                <div class="title">Related Designs</div>
                            </div>
                            <div class="row">
                                @foreach($related as $r)
                                    <div class="col-lg-4 col-md-6">
                                        <div class="single-product-item text-center wow fadeInUp">
                                            <div class="img-holder">
                                                @if($r->design)
                                                    <img src="{{ asset('designs/'.$r->design) }}" alt="{{ $r->label }}">
                                                @endif
                                            </div>
                                            <div class="title-holder text-center">
                                                <div class="static-content">
                                                    <h3 class="title text-center"><a href="{{ route('shop.detail', $r->slug) }}">{{ $r->label }}</a></h3>
                                                </div>
                                                <div class="overlay-content">
                                                    <ul class="clearfix">
                                                        <li>
                                                            <a href="{{ route('shop.detail', $r->slug) }}"><span class="flaticon-refresh"></span>
                                                                <div class="toltip-content">
                                                                    <p>View Detail</p>
                                                                </div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        <!--End related product box-->
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
