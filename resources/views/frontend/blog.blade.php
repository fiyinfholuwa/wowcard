@extends('frontend.app')

@section('title', 'Ideas, stories and smarter gifting')

@section('content')
<main class="wow-blog">
    <section class="blog-hero">
        <div class="blog-container blog-hero-inner">
            <div>
                <div class="blog-eyebrow"><span></span> The Wowcard journal</div>
                <h1>Ideas worth sharing.<br><em>Moments worth giving.</em></h1>
            </div>
            <p>Fresh thinking on thoughtful gifting, meaningful celebrations, and smarter ways to make money feel personal.</p>
        </div>
    </section>

    <section class="blog-content">
        <div class="blog-container blog-layout">
            <div>
                <div class="blog-section-heading">
                    <div><span>Latest stories</span><h2>From the journal</h2></div>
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
