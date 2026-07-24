@extends('frontend.app')

@section('title', $blog->subject)

@section('content')
<main class="wow-blog">
    <article class="blog-article">
        <header class="article-header">
            <div class="article-container">
                <a class="blog-back" href="{{ route('blog.index') }}">← Back to the journal</a>
                <a class="article-category" href="{{ optional($blog->cat)->category_url ? route('blog.category', $blog->cat->category_url) : route('blog.index') }}">
                    {{ optional($blog->cat)->name ?? 'Wowcard journal' }}
                </a>
                <h1>{{ $blog->subject }}</h1>
                <p>{{ \Illuminate\Support\Str::limit(trim(strip_tags($blog->content)), 180) }}</p>
                <div class="article-meta">
                    <div class="article-author"><span>W</span><div><strong>Wowcard team</strong><small>Ideas for better gifting</small></div></div>
                    <i></i>
                    <span>{{ $blog->created_at->format('j F Y') }}</span>
                    <i></i>
                    <span>{{ max(1, ceil(str_word_count(strip_tags($blog->content)) / 200)) }} min read</span>
                </div>
            </div>
        </header>

        <div class="article-container article-image">
            <img src="{{ asset($blog->image) }}" alt="{{ $blog->subject }}">
        </div>

        <div class="article-container article-layout">
            <aside class="article-share">
                <span>Share</span>
                @php($currentUrl = urlencode(URL::current()))
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $currentUrl }}" target="_blank" rel="noopener" aria-label="Share on Facebook">f</a>
                <a href="https://twitter.com/intent/tweet?url={{ $currentUrl }}&text={{ urlencode($blog->subject) }}" target="_blank" rel="noopener" aria-label="Share on X">𝕏</a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $currentUrl }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn">in</a>
            </aside>
            <div>
                <div class="article-prose">{!! $blog->content !!}</div>
                <div class="article-end">
                    <span>✦</span>
                    <p>Thoughtful giving starts with the freedom to choose.</p>
                    <a href="{{ route('shop.index') }}">Explore Wowcards →</a>
                </div>
            </div>
        </div>

        <section class="article-discussion">
            <div class="article-container discussion-grid">
                <div>
                    <div class="discussion-title">
                        <span>Join the conversation</span>
                        <h2>{{ $comments->count() }} {{ \Illuminate\Support\Str::plural('comment', $comments->count()) }}</h2>
                    </div>
                    <div class="comment-list">
                        @forelse($comments as $comment)
                            <article class="comment-item">
                                <div class="comment-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($comment->name, 0, 1)) }}</div>
                                <div>
                                    <div class="comment-head"><strong>{{ $comment->name }}</strong><span>{{ $comment->created_at->format('j M Y') }}</span></div>
                                    <p>{{ $comment->message }}</p>
                                </div>
                            </article>
                        @empty
                            <div class="comment-empty"><span>💬</span><p>No comments yet. Be the first to share your thoughts.</p></div>
                        @endforelse
                    </div>
                </div>

                <div class="comment-form-card">
                    <span>Have something to add?</span>
                    <h2>Leave a reply</h2>
                    <p>Your perspective could make this story even more useful.</p>
                    <form method="post" action="{{ route('comment.save') }}">
                        @csrf
                        <input type="hidden" name="post_id" value="{{ $blog->id }}">
                        @auth
                            <input type="hidden" name="name" value="{{ Auth::user()->name }}">
                        @else
                            <label for="comment-name">Your name</label>
                            <input id="comment-name" type="text" name="name" value="{{ old('name') }}" placeholder="Enter your name" required>
                        @endauth
                        <label for="comment-message">Your comment</label>
                        <textarea id="comment-message" name="message" placeholder="Share your thoughts..." required>{{ old('message') }}</textarea>
                        <button type="submit">Post comment <span>→</span></button>
                    </form>
                </div>
            </div>
        </section>
    </article>
</main>
@include('frontend.blog_styles')
@endsection
