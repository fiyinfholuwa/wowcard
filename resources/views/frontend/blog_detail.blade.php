@extends('frontend.app')
@section('title', 'blog details')

@section('content')
<!-- Page Title -->
    <section class="page-title" style="background-image:url({{asset('frontend/images/bg4.jpg')}})">
        <div class="auto-container">
            <div class="content-box">
                <h1>{{$blog->subject}}</h1>
                <ul class="bread-crumb">
                    <li><a class="home" href="#!"><span class="fa fa-home"></span></a></li>
                    <li>Blog detail</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="sidebar-page-container">
        <div class="auto-container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="post-wrapper">
                        <!-- Single Blog Post -->
                        <div class="single-blog-post">
                            <div class="inner-box">
                                <div class="top-content">
                                    <h2>{{$blog->subject}}</h2>
                                    <div class="post-info">
                                        <div class="author">
                                            <div class="author-thumb"><img style="height:70px; width:70px; border-radius:10%;" src="{{asset('frontend/images/resource/author-thumb-1.jpg')}}" alt="Awesome Image"></div>
                                            <div class="author-title"><a href="#">Admin</a></div>
                                        </div>
                                        <div class="date"><span class="flaticon-clock"></span>@php
                                                $inputDate = new DateTime($blog->created_at);
                                                $datePart = $inputDate->format('Y-m-d');
                                                $outputDateString = DateTime::createFromFormat('Y-m-d', $datePart)->format('j M. Y');
                                            @endphp
                                            {{$outputDateString}}</div>
                                        <div class="category"><span class="flaticon-folder"></span>{{optional($blog->cat)->name}}</div>
{{--                                        <div class="views"><span class="flaticon-eye"></span>21 Views</div>--}}
                                    </div>
                                    <div class="image"><img src="{{asset($blog->image)}}" alt=""></div>
                                    <div class="text">{{$blog->content}}</div>



                                    <div class="post-tag">

                                        <?php $currentUrl = URL::current(); ?>
                                        <ul class="social-icon-three">
                                            <li><a href="http://www.facebook.com/share.php?u={{$currentUrl}}" target="_blank"><span class="fa fa-facebook"></span></a></li>
                                            <li><a href="https://twitter.com/share?url={{$currentUrl}}&amp;text={{$blog->subject}}&amp;hashtags=" target="_blank"><span class="fa fa-twitter"></span></a></li>
{{--                                            <li><a href="#"><span class="fa fa-skype"></span></a></li>--}}
                                            <li><a href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{$currentUrl}}" target="_blank"><span class="fa fa-linkedin"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">

                                    <div class="comments-area">
                                        <div class="group-title">
                                            <h2>Read Comments ({{count($comments)}})</h2>
                                        </div>

                                        @if(count($comments) > 0)
                                            @foreach($comments as $comment)


                                            <div class="comment-box">
                                                <div class="comment">
                                                    <div class="author-thumb"><img style="height:70px; width:70px; border-radius:10%;" src="https://thumbs.dreamstime.com/b/person-icon-flat-design-template-isolated-avatar-sign-vector-illustration-symbol-205838170.jpg" alt="Awesome Image"></div>
                                                    <div class="comment-inner">
                                                        <div class="comment-info">{{$comment->name}}<span class="date">@php
                                                                    $inputDate = new DateTime($comment->created_at);
                                                                    $datePart = $inputDate->format('Y-m-d');
                                                                    $outputDateString = DateTime::createFromFormat('Y-m-d', $datePart)->format('j M. Y');
                                                                @endphp
                                                                {{$outputDateString}}</span></div>
                                                        <div class="text">{{$comment->message}} </div>

                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        @else
                                            <h3  style="color:chocolate; font-weight: bolder; margin: 40px 0px;" class="">No Comment Yet</h3>
                                        @endif
                                        <!--Comment Box-->

                                        <!--Comment Box-->

                                    </div>
                                    <!-- Comment form -->
                                    <div class="comment-form">
                                        <div class="group-title">
                                            <h2>Leave a Reply</h2>
                                        </div>
                                        <form method="post" action="{{route('comment.save')}}">
                                            @csrf
                                            <input type="hidden"  name="post_id" value="{{$blog->id}}"/>
                                            @auth
                                                <div class="row clearfix">

                                                    <div class="col-md-12 form-group">
                                                        <input type="hidden" name="name" value="{{Auth::user()->name}}" placeholder="Name*">
                                                    </div>

                                                    <div class="col-md-12 form-group">
                                                        <textarea required name="message" placeholder="Comment..."></textarea>
                                                    </div>

                                                @else
                                                <div class="row clearfix">

                                                    <div class="col-md-12 form-group">
                                                        <input type="text" name="name" placeholder="Name*" required="">
                                                    </div>

                                                    <div class="col-md-12 form-group">
                                                        <textarea required name="message" placeholder="Comment..."></textarea>
                                                    </div>

                                                    @endauth

                                                <div class="col-md-12 form-group">
                                                    <button class="theme-btn btn-style-one" type="submit" name="submit-form"><span>Post Comment</span></button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- End Form -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    @include('frontend.blog_sidebar')
                </div>
            </div>
        </div>
    </div>

    <!-- <div id="video-placeholder"></div> -->


@endsection
