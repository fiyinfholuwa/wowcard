<aside class="blog-sidebar">
    <section class="blog-search-card">
        <span>Looking for something?</span>
        <h3>Search the journal</h3>
        <form method="get" action="{{ route('blog.search') }}">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Gift ideas, occasions..." required>
            <button type="submit" aria-label="Search">⌕</button>
        </form>
    </section>

    <section class="blog-side-section">
        <div class="blog-side-title"><span>Explore</span><h3>Categories</h3></div>
        <div class="blog-categories">
            @foreach($categories as $category)
                <a href="{{ route('blog.category', $category->category_url) }}">
                    <span>{{ $category->name }}</span><b>{{ $category->blogs_count }}</b>
                </a>
            @endforeach
        </div>
    </section>

    @if($features->isNotEmpty())
        <section class="blog-side-section">
            <div class="blog-side-title"><span>Worth a read</span><h3>Recent stories</h3></div>
            <div class="blog-recent-list">
                @foreach($features->take(4) as $feature)
                    <a href="{{ route('blog.detail', $feature->slug) }}">
                        <img src="{{ asset($feature->image) }}" alt="">
                        <span><small>{{ $feature->created_at->format('j M Y') }}</small><strong>{{ $feature->subject }}</strong></span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="blog-side-cta">
        <span>Give them the freedom to choose</span>
        <h3>Find a Wowcard for their next big moment.</h3>
        <a href="{{ route('shop.index') }}">Explore cards →</a>
    </section>
</aside>
