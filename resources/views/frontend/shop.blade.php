@extends('frontend.app')
@section('title', 'shop')

@section('content')
<!-- Page Title -->
<section class="page-title" style="background-image:url({{asset('frontend/images/bg4.jpg')}})">
        <div class="auto-container">
            <div class="content-box">
                <h1>Shop Cards</h1>
                <ul class="bread-crumb">
                    <li><a class="home" href="{{url('/')}}"><span class="fa fa-home"></span></a></li>
                    <li>Shop</li>
                </ul>
            </div>
        </div>
    </section>

    <!--Product section-->
    <section id="shop-area" class="main-shop-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12">
                    <div class="shop-content">

                        @forelse($cardTypes as $type)
                            <div class="row">
                                <div class="col-md-12">
                                    <h3>{{ $type->name }}</h3>
                                    <p>{{ $type->message }}</p>
                                    <p><strong>Load from ₦{{ number_format($type->min_deposit, 2) }} to ₦{{ number_format($type->max_deposit, 2) }}</strong> &middot; Card cost ₦{{ number_format($type->card_cost, 2) }}</p>
                                </div>
                            </div>
                            <div class="row">
                                @forelse($type->designs as $design)
                                    <div class="col-lg-6 col-md-6">
                                        <div class="single-product-item text-center wow fadeInUp">
                                            <div class="img-holder">
                                                @if($design->design)
                                                    <img src="{{ asset('designs/'.$design->design) }}" alt="{{ $design->label }}">
                                                @endif
                                            </div>
                                            <div class="title-holder text-center">
                                                <div class="static-content">
                                                    <h3 class="title text-center"><a href="{{ route('shop.detail', $design->slug) }}">{{ $design->label }}</a></h3>
                                                </div>
                                                <div class="overlay-content">
                                                    <ul class="clearfix">
                                                        <li>
                                                            <a href="{{ route('shop.detail', $design->slug) }}"><span class="flaticon-refresh"></span>
                                                                <div class="toltip-content">
                                                                    <p>View Details</p>
                                                                </div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12"><p>No designs uploaded yet for this card.</p></div>
                                @endforelse
                            </div>
                        @empty
                            <div><h3 style="color:coral; font-weight: bolder;">No cards available yet</h3></div>
                        @endforelse

                    </div>
                </div>

                <!--Start sidebar Wrapper-->
                <div class="col-lg-4 col-md-8">
                    <div class="shop-sidebar-wrapper">
                        <!--Start single sidebar-->
                        <div class="single-sidebar-box pdbtm">
                            <div class="shop-sidebar-title">
                                <h3>Card Types</h3>
                            </div>
                            <ul class="categories clearfix">
                                @foreach($cardTypes as $type)
                                    <li><a href="{{ route('product') }}">{{ $type->name }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        <!--End single sidebar-->
                        <!--Start single sidebar-->
                        <div class="single-sidebar-box pdbtm">
                            <div class="shop-sidebar-title">
                                <h3>Delivery Locations</h3>
                            </div>
                            <ul class="categories clearfix">
                                @forelse($locations as $location)
                                    <li>{{ $location->label }} &mdash; ₦{{ number_format($location->delivery_fee, 2) }}</li>
                                @empty
                                    <li>Delivery locations coming soon.</li>
                                @endforelse
                            </ul>
                        </div>
                        <!--End single sidebar-->
                        <!--Start single sidebar-->
                        <div class="single-sidebar-box">
                            <div class="shop-sidebar-title">
                                <h3>Popular Designs</h3>
                            </div>
                            <ul class="products-post">
                                @foreach($trending as $design)
                                    <li>
                                        <div class="img-holder">
                                            @if($design->design)
                                                <img src="{{ asset('designs/'.$design->design) }}" alt="{{ $design->label }}">
                                            @endif
                                        </div>
                                        <div class="title-holder">
                                            <h5 class="post-title"><a href="{{ route('shop.detail', $design->slug) }}">{{ $design->label }}</a></h5>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <!--End single sidebar-->
                    </div>
                </div>
                <!--End Sidebar Wrapper-->

            </div>
        </div>
    </section>
    <!--End Shop Section-->

@endsection
