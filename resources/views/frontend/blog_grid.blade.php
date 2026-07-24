@if($blogs->isNotEmpty())
    <div class="blog-grid">
        @foreach($blogs as $blog)
            <article class="blog-card">
                <a class="blog-card-image" href="{{ route('blog.detail', $blog->slug) }}">
                    <img src="{{ asset($blog->image) }}" alt="{{ $blog->subject }}">
                    <span>{{ optional($blog->cat)->name ?? 'Wowcard' }}</span>
                </a>
                <div class="blog-card-body">
                    <div class="blog-meta">
                        <span>{{ $blog->created_at->format('j M Y') }}</span>
                        <i></i>
                        <span>{{ max(1, ceil(str_word_count(strip_tags($blog->content)) / 200)) }} min read</span>
                    </div>
                    <h2><a href="{{ route('blog.detail', $blog->slug) }}">{{ $blog->subject }}</a></h2>
                    <p>{{ \Illuminate\Support\Str::limit(trim(strip_tags($blog->content)), 125) }}</p>
                    <a class="blog-read" href="{{ route('blog.detail', $blog->slug) }}">Read article <span>→</span></a>
                </div>
            </article>
        @endforeach
    </div>
    {{ $blogs->withQueryString()->links('frontend.paginate') }}
@else
    <div class="blog-empty">
        <span>✦</span>
        <h2>No stories found</h2>
        <p>Try another search or explore all articles in the Wowcard journal.</p>
        <a href="{{ route('blog.index') }}">Browse the journal →</a>
    </div>
@endif
