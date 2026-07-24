@extends('frontend.app')

@section('title', 'Modern prepaid cards for every moment')

@section('content')
<div class="fintech-home">
    <section class="fintech-hero">
        <div class="fintech-orb fintech-orb-one"></div>
        <div class="fintech-orb fintech-orb-two"></div>
        <div class="fintech-container fintech-hero-grid">
            <div class="fintech-hero-copy">
                <div class="fintech-eyebrow"><span></span> Built for how Nigeria spends</div>
                <h1>Give money more <em>meaning.</em></h1>
                <p>Secure prepaid cards for thoughtful gifts, smarter team spending, and everyday freedom—accepted wherever your recipient wants to spend.</p>
                <div class="fintech-actions">
                    <a class="fintech-button fintech-button-primary" href="{{ route('shop.index') }}">
                        Explore cards
                        <span aria-hidden="true">→</span>
                    </a>
                    <a class="fintech-button fintech-button-secondary" href="{{ route('gifting') }}">For businesses</a>
                </div>
                <div class="fintech-trust-row">
                    <div><strong>Secure</strong><span>Protected card funds</span></div>
                    <div><strong>Flexible</strong><span>Spend across Nigeria</span></div>
                    <div><strong>Personal</strong><span>A card for every moment</span></div>
                </div>
            </div>

            <div class="fintech-card-stage" aria-label="Wowcard prepaid card preview">
                <div class="fintech-card-glow"></div>
                <img class="fintech-card fintech-card-back" src="{{ asset('designs/wowcard-payroll-card-premium.png') }}" alt="Wowcard payroll card">
                <img class="fintech-card fintech-card-front" src="{{ asset('designs/wowcard-happy-birthday-card.png') }}" alt="Wowcard birthday gift card">
                <div class="fintech-float fintech-float-top">
                    <span class="fintech-float-icon">✓</span>
                    <span><small>Card status</small><strong>Ready to spend</strong></span>
                </div>
                <div class="fintech-float fintech-float-bottom">
                    <span class="fintech-pulse"></span>
                    <span><small>Works nationwide</small><strong>POS · Online · ATM</strong></span>
                </div>
            </div>
        </div>
    </section>

    <section class="fintech-proof">
        <div class="fintech-container fintech-proof-inner">
            <p>One card. More possibilities.</p>
            <div class="fintech-proof-items">
                <span><b>01</b> Instant choice</span>
                <span><b>02</b> Transparent costs</span>
                <span><b>03</b> Easy card control</span>
                <span><b>04</b> Human support</span>
            </div>
        </div>
    </section>

    <section class="fintech-section">
        <div class="fintech-container">
            <div class="fintech-section-heading">
                <div>
                    <div class="fintech-kicker">Designed around real life</div>
                    <h2>One platform.<br>Three smarter ways to pay.</h2>
                </div>
                <p>From birthdays to business expenses, Wowcard gives every naira a clear purpose—without limiting where it can go.</p>
            </div>

            <div class="fintech-solutions">
                <a href="{{ route('shop.index') }}" class="fintech-solution fintech-solution-featured">
                    <div>
                        <span class="fintech-solution-number">01</span>
                        <h3>Gift cards</h3>
                        <p>Give them the freedom to choose, wrapped in a card that still feels personal.</p>
                    </div>
                    <img src="{{ asset('designs/wowcard-just-for-you-card.png') }}?v=2" alt="Wowcard just for you gift card">
                    <span class="fintech-link">Find the perfect card →</span>
                </a>
                <a href="{{ route('gifting') }}" class="fintech-solution">
                    <div class="fintech-solution-icon">◎</div>
                    <span class="fintech-solution-number">02</span>
                    <h3>Corporate cards</h3>
                    <p>Handle incentives, payroll extras, and operational spending with less cash and more control.</p>
                    <span class="fintech-link">Explore business gifting →</span>
                </a>
                <a href="{{ route('product') }}" class="fintech-solution fintech-solution-dark">
                    <div class="fintech-solution-icon">↗</div>
                    <span class="fintech-solution-number">03</span>
                    <h3>Everyday prepaid</h3>
                    <p>Load what you need and spend confidently online, at POS terminals, or at ATMs nationwide.</p>
                    <span class="fintech-link">See card products →</span>
                </a>
            </div>
        </div>
    </section>

    <section class="fintech-how">
        <div class="fintech-container fintech-how-grid">
            <div class="fintech-how-visual">
                <div class="fintech-phone">
                    <div class="fintech-phone-top"><span></span><b>9:41</b><span>●●●</span></div>
                    <div class="fintech-phone-brand">wow<span>card</span></div>
                    <p>Available balance</p>
                    <h3>₦125,000<span>.00</span></h3>
                    <div class="fintech-mini-card">
                        <small>WOWCARD PREPAID</small>
                        <b>•••• &nbsp; 4821</b>
                        <span>VALID THRU &nbsp; 08/29</span>
                    </div>
                    <div class="fintech-phone-actions">
                        <span><i>＋</i>Top up</span><span><i>↗</i>Send</span><span><i>⌁</i>More</span>
                    </div>
                </div>
            </div>
            <div class="fintech-how-copy">
                <div class="fintech-kicker">Simple by design</div>
                <h2>From thoughtful idea to ready-to-spend.</h2>
                <div class="fintech-steps">
                    <div><span>1</span><p><strong>Choose a card</strong>Pick a design that fits the person, purpose, or occasion.</p></div>
                    <div><span>2</span><p><strong>Set the value</strong>Load an amount that works for you, with clear costs upfront.</p></div>
                    <div><span>3</span><p><strong>Send and delight</strong>We prepare the card for delivery, ready for secure activation.</p></div>
                </div>
                <a class="fintech-text-link" href="{{ route('shop.index') }}">Start with a card <span>→</span></a>
            </div>
        </div>
    </section>

    <section class="fintech-security">
        <div class="fintech-container fintech-security-grid">
            <div>
                <div class="fintech-kicker fintech-kicker-light">Confidence comes standard</div>
                <h2>Money deserves serious protection.</h2>
            </div>
            <div class="fintech-security-copy">
                <p>Your card is delivered inactive and brought to life securely by you. If it is misplaced, card controls help you act quickly.</p>
                <div class="fintech-security-points">
                    <span><i>✓</i>Secure activation</span>
                    <span><i>✓</i>Lost-card protection</span>
                    <span><i>✓</i>Balance visibility</span>
                    <span><i>✓</i>Dedicated support</span>
                </div>
            </div>
        </div>
    </section>

    @if($testimonials->isNotEmpty())
        <section class="fintech-section fintech-stories">
            <div class="fintech-container">
                <div class="fintech-kicker">Customer stories</div>
                <h2>Trusted for moments that matter.</h2>
                <div class="fintech-testimonial-grid">
                    @foreach($testimonials->take(3) as $testimonial)
                        <article class="fintech-testimonial">
                            <div class="fintech-stars">★★★★★</div>
                            <blockquote>“{{ $testimonial->content }}”</blockquote>
                            <div class="fintech-person">
                                <img src="{{ asset($testimonial->image) }}" alt="{{ $testimonial->name }}">
                                <span><strong>{{ $testimonial->name }}</strong><small>{{ $testimonial->title }}</small></span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="fintech-final">
        <div class="fintech-container fintech-final-inner">
            <div>
                <div class="fintech-kicker fintech-kicker-light">Ready when you are</div>
                <h2>A better card for every kind of giving.</h2>
            </div>
            <a class="fintech-button fintech-button-white" href="{{ route('shop.index') }}">Choose your card <span>→</span></a>
        </div>
    </section>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap');

    :root { --ft-ink:#21142f; --ft-green:#60269e; --ft-mint:#eadcff; --ft-cream:#faf7ff; --ft-line:#e8dff1; --ft-orange:#ff5f15; }
    .fintech-home { color:var(--ft-ink); background:#fff; font-family:'DM Sans',sans-serif; overflow:hidden; }
    .fintech-home *, .fintech-home *:before, .fintech-home *:after { box-sizing:border-box; }
    .fintech-container { width:min(1180px, calc(100% - 48px)); margin:0 auto; }
    .fintech-home h1,.fintech-home h2,.fintech-home h3 { font-family:'Manrope',sans-serif; color:inherit; margin:0; letter-spacing:-.045em; }
    .fintech-home p { margin:0; }

    body:has(.fintech-home) .main-header .header-upper { background:var(--ft-cream); border-bottom:1px solid rgba(33,20,47,.08); }
    body:has(.fintech-home) .main-header .header-upper .wrapper-box { min-height:86px; }
    body:has(.fintech-home) .main-header .header-upper .nav-outer:before { display:none; }
    body:has(.fintech-home) .main-menu .navigation>li>a { color:var(--ft-ink); font-family:'DM Sans',sans-serif; font-size:14px; font-weight:600; text-transform:none; letter-spacing:0; }
    body:has(.fintech-home) .main-header .logo img { object-fit:contain; }

    .fintech-hero { position:relative; min-height:730px; padding:90px 0 78px; background:var(--ft-cream); isolation:isolate; }
    .fintech-hero-grid { min-height:560px; display:grid; grid-template-columns:1.03fr .97fr; align-items:center; gap:70px; }
    .fintech-eyebrow,.fintech-kicker { color:var(--ft-green); text-transform:uppercase; letter-spacing:.16em; font-size:12px; font-weight:700; }
    .fintech-eyebrow { display:flex; align-items:center; gap:10px; margin-bottom:25px; }
    .fintech-eyebrow span { width:8px; height:8px; border-radius:50%; background:var(--ft-orange); box-shadow:0 0 0 5px rgba(255,95,21,.14); }
    .fintech-hero h1 { max-width:620px; font-size:clamp(58px,6vw,86px); line-height:.98; font-weight:700; }
    .fintech-hero h1 em { color:var(--ft-green); font-style:normal; }
    .fintech-hero-copy>p { max-width:590px; margin-top:28px; color:#5f536b; font-size:19px; line-height:1.7; }
    .fintech-actions { display:flex; gap:12px; margin-top:38px; }
    .fintech-button { min-height:56px; display:inline-flex; align-items:center; justify-content:center; gap:24px; padding:0 25px; border-radius:12px; font-size:15px; font-weight:700; transition:.25s ease; }
    .fintech-button:hover { transform:translateY(-2px); }
    .fintech-button-primary { color:#fff; background:var(--ft-green); box-shadow:0 15px 35px rgba(96,38,158,.22); }
    .fintech-button-primary:hover { color:#fff; background:#4d1d82; }
    .fintech-button-secondary { color:var(--ft-ink); border:1px solid #d9cde5; background:rgba(255,255,255,.5); }
    .fintech-button-secondary:hover { color:var(--ft-green); border-color:var(--ft-green); }
    .fintech-trust-row { display:flex; gap:25px; margin-top:45px; padding-top:25px; border-top:1px solid #ded4e8; }
    .fintech-trust-row div { display:flex; flex-direction:column; gap:4px; }
    .fintech-trust-row strong { font-size:13px; }
    .fintech-trust-row span { color:#77817d; font-size:11px; }
    .fintech-card-stage { position:relative; height:500px; }
    .fintech-card { position:absolute; width:390px; border-radius:20px; filter:drop-shadow(0 30px 35px rgba(18,43,35,.22)); }
    .fintech-card-front { top:165px; right:5px; z-index:3; transform:rotate(-5deg); }
    .fintech-card-back { top:55px; right:80px; z-index:2; transform:rotate(8deg); }
    .fintech-card-glow { position:absolute; width:390px; height:390px; right:20px; top:45px; border-radius:50%; background:var(--ft-mint); filter:blur(2px); opacity:.8; }
    .fintech-float { position:absolute; z-index:4; display:flex; align-items:center; gap:12px; padding:12px 16px; border:1px solid rgba(255,255,255,.8); border-radius:14px; background:rgba(255,255,255,.9); box-shadow:0 15px 30px rgba(16,28,25,.12); backdrop-filter:blur(12px); }
    .fintech-float-top { top:34px; right:-20px; }
    .fintech-float-bottom { left:-25px; bottom:53px; }
    .fintech-float small,.fintech-float strong { display:block; }
    .fintech-float small { color:#7a8782; font-size:10px; margin-bottom:2px; }
    .fintech-float strong { font-size:12px; }
    .fintech-float-icon { width:31px; height:31px; display:grid; place-items:center; color:#fff; border-radius:9px; background:var(--ft-green); }
    .fintech-pulse { width:9px; height:9px; border-radius:50%; background:var(--ft-orange); box-shadow:0 0 0 5px rgba(255,95,21,.15); }
    .fintech-orb { position:absolute; border-radius:50%; z-index:-1; }
    .fintech-orb-one { width:160px;height:160px;left:-90px;top:75px;border:40px solid rgba(255,122,69,.12); }
    .fintech-orb-two { width:110px;height:110px;right:37%;bottom:-65px;background:rgba(234,220,255,.8); }

    .fintech-proof { background:var(--ft-ink); color:#fff; }
    .fintech-proof-inner { min-height:100px; display:flex; align-items:center; justify-content:space-between; gap:35px; }
    .fintech-proof-inner>p { font-family:'Manrope'; font-weight:700; font-size:17px; white-space:nowrap; }
    .fintech-proof-items { display:flex; flex:1; justify-content:flex-end; gap:40px; }
    .fintech-proof-items span { color:#c3ccc8; font-size:13px; }
    .fintech-proof-items b { color:#caa7f4; margin-right:7px; font-size:10px; }

    .fintech-section { padding:120px 0; }
    .fintech-section-heading { display:grid; grid-template-columns:1.2fr .8fr; align-items:end; gap:80px; margin-bottom:55px; }
    .fintech-kicker { margin-bottom:18px; }
    .fintech-section-heading h2,.fintech-how h2,.fintech-stories>div>h2 { font-size:clamp(38px,4.2vw,58px); line-height:1.08; }
    .fintech-section-heading>p { color:#61706b; line-height:1.75; font-size:16px; padding-bottom:6px; }
    .fintech-solutions { display:grid; grid-template-columns:1.35fr .825fr .825fr; gap:18px; }
    .fintech-solution { position:relative; min-height:420px; padding:35px; display:flex; flex-direction:column; color:var(--ft-ink); background:#faf7fd; border:1px solid var(--ft-line); border-radius:22px; overflow:hidden; transition:.3s ease; }
    .fintech-solution:hover { color:var(--ft-ink); transform:translateY(-5px); box-shadow:0 22px 45px rgba(23,45,37,.09); }
    .fintech-solution-featured { color:#fff; background:var(--ft-green); border:0; }
    .fintech-solution-featured:hover,.fintech-solution-dark:hover { color:#fff; }
    .fintech-solution-dark { color:#fff; background:var(--ft-ink); border:0; }
    .fintech-solution-number { display:block; margin-bottom:24px; color:#799087; font-size:11px; }
    .fintech-solution-featured .fintech-solution-number { color:#dac3f2; }
    .fintech-solution h3 { font-size:29px; margin-bottom:14px; }
    .fintech-solution p { color:#67746f; font-size:14px; line-height:1.65; }
    .fintech-solution-featured p,.fintech-solution-dark p { color:rgba(255,255,255,.68); max-width:260px; }
    .fintech-solution img { position:absolute; width:280px; right:-35px; bottom:35px; transform:rotate(-9deg); filter:drop-shadow(0 18px 22px rgba(0,0,0,.25)); }
    .fintech-link { margin-top:auto; font-size:13px; font-weight:700; }
    .fintech-solution-featured .fintech-link { position:relative; z-index:2; }
    .fintech-solution-icon { width:48px; height:48px; margin-bottom:55px; display:grid; place-items:center; border-radius:50%; color:var(--ft-green); background:#eee1fc; font-size:22px; }

    .fintech-how { padding:110px 0; background:var(--ft-cream); }
    .fintech-how-grid { display:grid; grid-template-columns:.9fr 1.1fr; align-items:center; gap:120px; }
    .fintech-how-visual { min-height:620px; display:grid; place-items:center; border-radius:32px; background:linear-gradient(145deg,#f0e5ff,#c7a2ef); }
    .fintech-phone { width:290px; min-height:550px; padding:22px; border:8px solid var(--ft-ink); border-radius:38px; background:#fdfbff; box-shadow:0 30px 60px rgba(96,38,158,.24); }
    .fintech-phone-top { display:flex; justify-content:space-between; font-size:9px; }
    .fintech-phone-brand { margin:45px 0 40px; color:var(--ft-green); font-family:'Manrope'; font-size:19px; font-weight:800; }
    .fintech-phone-brand span { color:var(--ft-orange); }
    .fintech-phone>p { color:#75817d; font-size:11px; }
    .fintech-phone>h3 { margin:6px 0 24px; font-size:31px; letter-spacing:-.04em; }
    .fintech-phone>h3 span { font-size:17px; }
    .fintech-mini-card { height:154px; padding:22px; display:flex; flex-direction:column; border-radius:18px; color:#fff; background:linear-gradient(135deg,#7d38bd,#4a176f); box-shadow:0 15px 30px rgba(96,38,158,.28); }
    .fintech-mini-card small { font-size:8px; letter-spacing:.12em; }
    .fintech-mini-card b { margin:auto 0 10px; font-size:16px; }
    .fintech-mini-card span { font-size:8px; }
    .fintech-phone-actions { display:flex; justify-content:space-around; margin-top:30px; color:#64716c; font-size:9px; text-align:center; }
    .fintech-phone-actions span { display:flex; flex-direction:column; gap:8px; }
    .fintech-phone-actions i { width:34px;height:34px;display:grid;place-items:center;margin:auto;border-radius:50%;color:var(--ft-green);background:#eee4f7;font-style:normal;font-size:16px; }
    .fintech-how-copy>h2 { margin-bottom:42px; }
    .fintech-steps>div { display:grid; grid-template-columns:42px 1fr; gap:18px; padding:22px 0; border-top:1px solid #ded4e8; }
    .fintech-steps>div>span { width:32px;height:32px;display:grid;place-items:center;border-radius:50%;background:#eadcf8;color:var(--ft-green);font-size:12px;font-weight:700; }
    .fintech-steps p { color:#68746f; font-size:14px; line-height:1.65; }
    .fintech-steps strong { display:block; margin-bottom:5px; color:var(--ft-ink); font-size:16px; }
    .fintech-text-link { display:inline-flex;gap:30px;margin-top:28px;color:var(--ft-green);font-weight:700;border-bottom:1px solid var(--ft-green);padding-bottom:5px; }

    .fintech-security { padding:100px 0; color:#fff; background:var(--ft-green); }
    .fintech-security-grid { display:grid; grid-template-columns:1fr 1fr; gap:110px; align-items:center; }
    .fintech-kicker-light { color:#e2cafc; }
    .fintech-security h2 { max-width:520px; font-size:clamp(40px,4.5vw,60px); line-height:1.08; }
    .fintech-security-copy>p { color:#eadcf8; font-size:17px; line-height:1.75; }
    .fintech-security-points { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-top:35px; }
    .fintech-security-points span { display:flex;align-items:center;gap:10px;font-size:13px;font-weight:600; }
    .fintech-security-points i { width:24px;height:24px;display:grid;place-items:center;border-radius:50%;color:var(--ft-green);background:var(--ft-mint);font-style:normal;font-size:11px; }

    .fintech-stories { background:#fff; }
    .fintech-stories>div>h2 { margin-bottom:45px; }
    .fintech-testimonial-grid { display:grid;grid-template-columns:repeat(3,1fr);gap:18px; }
    .fintech-testimonial { padding:32px;border:1px solid var(--ft-line);border-radius:18px;background:#fafbf8; }
    .fintech-stars { color:#f3a52a;letter-spacing:3px;font-size:12px; }
    .fintech-testimonial blockquote { min-height:120px;margin:20px 0;color:#394640;font-size:15px;line-height:1.7; }
    .fintech-person { display:flex;align-items:center;gap:12px; }
    .fintech-person img { width:42px;height:42px;border-radius:50%;object-fit:cover; }
    .fintech-person strong,.fintech-person small { display:block; }
    .fintech-person strong { font-size:13px; }
    .fintech-person small { color:#818c87;font-size:10px;margin-top:2px; }

    .fintech-final { padding:85px 0;color:#fff;background:var(--ft-ink); }
    .fintech-final-inner { display:flex;align-items:center;justify-content:space-between;gap:40px; }
    .fintech-final h2 { max-width:720px;font-size:clamp(38px,4vw,58px);line-height:1.08; }
    .fintech-button-white { flex-shrink:0;color:var(--ft-ink);background:#fff; }
    .fintech-button-white:hover { color:var(--ft-green); }

    @media(max-width:991px) {
        .fintech-hero-grid,.fintech-how-grid,.fintech-security-grid { grid-template-columns:1fr; }
        .fintech-hero { padding-top:70px; }
        .fintech-hero-grid { gap:25px; }
        .fintech-card-stage { width:min(550px,100%); margin:auto; }
        .fintech-solutions { grid-template-columns:1fr 1fr; }
        .fintech-solution-featured { grid-column:1/-1; }
        .fintech-section-heading { gap:40px; }
        .fintech-proof-inner { padding:24px 0;align-items:flex-start; }
        .fintech-proof-items { display:grid;grid-template-columns:1fr 1fr;gap:18px; }
        .fintech-how-grid { gap:70px; }
        .fintech-how-visual { min-height:600px; }
        .fintech-security-grid { gap:45px; }
        .fintech-testimonial-grid { grid-template-columns:1fr; }
        .fintech-testimonial blockquote { min-height:auto; }
    }
    @media(max-width:767px) {
        .fintech-container { width:min(100% - 32px,1180px); }
        .fintech-hero { min-height:auto;padding:65px 0 50px; }
        .fintech-hero h1 { font-size:50px; }
        .fintech-hero-copy>p { font-size:16px; }
        .fintech-actions { flex-direction:column; }
        .fintech-trust-row { display:grid;grid-template-columns:1fr 1fr; }
        .fintech-card-stage { height:370px;margin-top:35px; }
        .fintech-card { width:270px;border-radius:14px; }
        .fintech-card-back { top:40px;right:45px; }
        .fintech-card-front { top:135px;right:0; }
        .fintech-card-glow { width:300px;height:300px;right:5px; }
        .fintech-float-top { right:0;top:5px; }
        .fintech-float-bottom { left:0;bottom:5px; }
        .fintech-proof-inner { display:block; }
        .fintech-proof-items { margin-top:22px; }
        .fintech-section { padding:80px 0; }
        .fintech-section-heading { grid-template-columns:1fr;gap:20px; }
        .fintech-solutions { grid-template-columns:1fr; }
        .fintech-solution-featured { grid-column:auto; }
        .fintech-solution { min-height:370px; }
        .fintech-solution img { width:235px; }
        .fintech-how { padding:75px 0; }
        .fintech-how-visual { min-height:530px; }
        .fintech-phone { transform:scale(.88); }
        .fintech-security { padding:75px 0; }
        .fintech-security-points { grid-template-columns:1fr; }
        .fintech-final-inner { align-items:flex-start;flex-direction:column; }
        .fintech-button-white { width:100%; }
    }
</style>
@endsection
