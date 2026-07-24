@extends('frontend.app')

@section('title', $category_info->name . ' articles')

@section('content')
<main class="wow-blog">
    <section class="blog-hero blog-hero-compact">
        <div class="blog-container">
            <a class="blog-back" href="{{ route('blog.index') }}">← All articles</a>
            <div class="blog-eyebrow"><span></span> Browse by category</div>
            <h1>{{ $category_info->name }}</h1>
        </div>
    </section>
    <section class="blog-content">
        <div class="blog-container blog-layout">
            <div>
                <div class="blog-section-heading">
                    <div><span>Category</span><h2>{{ $category_info->name }}</h2></div>
                    <p>{{ $blogs->total() }} {{ \Illuminate\Support\Str::plural('article', $blogs->total()) }}</p>
                </div>
                @include('frontend.blog_grid')
            </div>
            @include('frontend.blog_sidebar')
        </div>
    </section>
</main>
@include('frontend.blog_styles')
@endsection
