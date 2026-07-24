@extends('frontend.app')
@section('title', 'products')
@section('content')
 <!-- Page Title -->
 <section class="page-title" style="background-image:url({{asset('frontend/images/bg1.jpg')}})">
        <div class="auto-container">
            <div class="content-box">
                <h1>Our Products</h1>
                <ul class="bread-crumb">
                    <li><a class="home" href="{{url('/')}}"><span class="fa fa-home"></span></a></li>
                    <li>Our Product</li>
                </ul>
            </div>
        </div>
    </section>

     <!-- Gallery Section five -->
    <section class="gallery-section-five">
        <div class="sortable-masonry">

            <div class="auto-container">
                <div class="text-center mb-30">
                    <a href="{{ route('shop.index') }}" class="theme-btn btn-style-one"><span>Browse Cards by Type</span></a>
                </div>
                <!--Filter-->
                <div class="filters text-center mb-50 clearfix">
                    <ul class="filter-tabs filter-btns clearfix">
                        <li class="active filter" data-role="button" data-filter=".all"><span>View All</span></li>
                        @foreach($designs->pluck('type')->filter()->unique('id') as $type)
                            <li class="filter" data-role="button" data-filter=".category-{{ $type->id }}"><span>{{ $type->name }}</span></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="auto-container">
                <div class="items-container row">
                    @forelse($designs as $design)
                        <div class="col-lg-4 col-md-6 gallery-block-four all category-{{ $design->card_type_id }}">
                            <div class="inner-box">
                                <div class="image">
                                    @if($design->design)
                                        <img src="{{ asset('designs/'.$design->design) }}" alt="{{ $design->label }}">
                                    @endif
                                    <div class="overlay">
                                        <a href="{{ route('shop.detail', $design->slug) }}" class="zoom-btn"><span class="flaticon-more-1"></span></a>
                                    </div>
                                </div>
                                <div class="caption-title">
                                    <h5><a href="{{ route('shop.detail', $design->slug) }}">{{ $design->label }}</a></h5>
                                    <h6>{{ optional($design->type)->name }}</h6>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12"><p>No card designs available yet.</p></div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

@endsection
