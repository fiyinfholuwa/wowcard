@extends('frontend.app')
@section('title', 'blog')

@section('content')
<!-- Page Title -->
<!-- Page Title -->
<section class="page-title" style="background-image:url({{asset('frontend/images/bg4.jpg')}})">
        <div class="auto-container">
            <div class="content-box">
                <h1>Category: {{$category_info->name}}</h1>
                <ul class="bread-crumb">
                    <li><a class="home" href="#!"><span class="fa fa-home"></span></a></li>
                    <li>Blog Category</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="sidebar-page-container">
        <div class="auto-container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="post-wrapper">

                        @if(count($blogs) > 0)
                            @foreach($blogs as $blog)
                                <div class="news-block-three">
                                    <div class="inner-box wow fadeInUp" data-wow-delay="200ms">
                                        <div class="image">
                                            <a href="{{route('blog.detail', $blog->slug)}}"><img src="{{asset($blog->image)}}" alt=""></a>
                                            <div class="post-meta-info">
                                                {{--                                        <a href="#"><span class="flaticon-eye"></span>14</a>--}}
                                                {{--                                        <a href="#"><span class="flaticon-comment"></span>03</a>--}}
                                            </div>
                                        </div>
                                        <div class="lower-content">
                                            <h2><a href="#!">{{$blog->subject}}</a></h2>
                                            <div class="post-info">
                                                <div class="author">
                                                    <div class="image"><img src="{{asset('frontend/images/resource/author-thumb-1.jpg')}}" alt=""></div>
                                                    <div class="author-title"><a href="#">Admin</a></div>
                                                </div>
                                                <div class="date"><span class="flaticon-clock"></span>@php
                                                        $inputDate = new DateTime($blog->created_at);
                                                        $datePart = $inputDate->format('Y-m-d');
                                                        $outputDateString = DateTime::createFromFormat('Y-m-d', $datePart)->format('j M. Y');
                                                    @endphp
                                                    {{$outputDateString}}</div>
                                                <div class="category"><span class="flaticon-folder"></span>{{optional($blog->cat)->name}}</div>
                                            </div>
                                            <div class="text">{!! (\Illuminate\Support\Str::limit($blog->content, 30, '...')) !!}</div>
                                            <div class="share-info">
                                                <div class="link-btn"><a href="{{route('blog.detail', $blog->slug)}}" class="theme-btn btn-style-one"><span>Read More</span></a></div>
                                                <div class="share-icon style-two post-share-icon">
                                                    <div class="share-btn"><img src="{{asset('frontend/images/resource/dotted.png')}}')}}" alt=""></div>
                                                    <ul>
                                                        <li><a href="#"><span class="fa fa-facebook"></span></a></li>
                                                        <li><a href="#"><span class="fa fa-twitter"></span></a></li>
                                                        <li><a href="#"><span class="fa fa-skype"></span></a></li>
                                                    </ul>
                                                </div>
                                                <!-- <div class="text">Share This Post</div> -->
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                                {{$blogs->links('frontend.paginate')}}
                        @else
                            <div><h3 style="color:coral; font-weight: bolder;">No Blog Post(s) yet</h3></div>
                        @endif
                        <!-- News Block Three -->


                    </div>
                </div>
                <div class="col-lg-4">
                   @include('frontend.blog_sidebar')
                </div>
            </div>
        </div>
    </div>

@endsection
