@extends('frontend.app')

@section('title', 'About Wowcard')

@section('content')
<main class="wow-about">
    <section class="about-hero">
        <div class="about-orb about-orb-one"></div>
        <div class="about-orb about-orb-two"></div>
        <div class="about-container about-hero-grid">
            <div class="about-hero-copy">
                <div class="about-eyebrow"><span></span> About Wowcard</div>
                <h1>We make giving feel personal—and spending feel <em>purposeful.</em></h1>
                <p>Wowcard creates prepaid card experiences that give people more choice and help businesses manage everyday payments with less cash and more control.</p>
                <div class="about-actions">
                    <a href="{{ route('shop.index') }}" class="about-button about-button-primary">Explore our cards <span>→</span></a>
                    <a href="{{ route('contact') }}" class="about-button about-button-secondary">Talk to our team</a>
                </div>
            </div>
            <div class="about-hero-visual">
                <div class="about-card-shape"></div>
                <img class="about-card about-card-back" src="{{ asset('designs/wowcard-payroll-card-premium.png') }}" alt="Wowcard payroll card">
                <img class="about-card about-card-front" src="{{ asset('designs/wowcard-happy-birthday-card.png') }}" alt="Wowcard birthday gift card">
                <div class="about-float about-float-one"><i>✓</i><span><small>Made for Nigeria</small><strong>Flexible nationwide use</strong></span></div>
                <div class="about-float about-float-two"><i>✦</i><span><small>Designed for choice</small><strong>Personal and practical</strong></span></div>
            </div>
        </div>
    </section>

    <section class="about-strip">
        <div class="about-container">
            <p>One platform, many possibilities</p>
            <div><span>Thoughtful gifting</span><span>Team rewards</span><span>Everyday spending</span><span>Business control</span></div>
        </div>
    </section>

    <section class="about-story">
        <div class="about-container about-story-grid">
            <div class="about-story-heading">
                <div class="about-kicker">Our story</div>
                <h2>Choice is what turns a card into a better experience.</h2>
            </div>
            <div class="about-story-copy">
                <p>Finding the right gift should feel joyful, not stressful. Managing business payments should feel clear, not complicated. Wowcard brings both ideas together through prepaid cards designed around real people and real needs.</p>
                <p>Our cards help gift-givers stop guessing, give recipients the freedom to choose, and provide organisations with practical alternatives to cash for payroll support, incentives, office expenses, fuel, and customer appreciation.</p>
                <div class="about-story-signoff"><img src="{{ asset('assets/logo.png') }}" alt="Wowcard"><span><strong>Freedom to choose.</strong><small>That is the idea behind every Wowcard.</small></span></div>
            </div>
        </div>
    </section>

    <section class="about-video">
        <div class="about-container">
            <div class="about-video-heading">
                <div>
                    <div class="about-kicker">Our story in motion</div>
                    <h2>See what choice looks like.</h2>
                </div>
                <p>A closer look at the ideas, products, and people behind the Wowcard experience.</p>
            </div>
            <div class="about-video-frame">
                <video controls playsinline preload="metadata" poster="{{ asset('frontend/images/c/Travel Allowance.png') }}">
                    <source src="{{ asset('frontend/images/video1.mp4') }}" type="video/mp4">
                    Your browser does not support embedded video.
                </video>
                <div class="about-video-note"><span>▶</span><div><strong>Meet Wowcard</strong><small>Giving people the freedom to choose</small></div></div>
            </div>
        </div>
    </section>

    <section class="about-purpose">
        <div class="about-container about-purpose-grid">
            <article>
                <span>01 / Mission</span>
                <h2>Make modern card payments useful to more people.</h2>
                <p>We create thoughtful payment-card solutions for individuals and organisations—encouraging electronic payments, supporting financial inclusion, and reducing the risks and friction of carrying cash.</p>
            </article>
            <article>
                <span>02 / Vision</span>
                <h2>Become Nigeria’s most trusted card for giving and purpose-led spending.</h2>
                <p>We want every Wowcard experience to feel easy, flexible, dependable, and genuinely useful—whether it marks a celebration or solves a business need.</p>
            </article>
        </div>
    </section>

    <section class="about-solutions">
        <div class="about-container">
            <div class="about-heading">
                <div><div class="about-kicker">What we make possible</div><h2>Cards designed around real life.</h2></div>
                <p>From a birthday surprise to better control over operational spending, each solution begins with a clear purpose.</p>
            </div>
            <div class="about-solution-grid">
                <a href="{{ route('shop.index') }}" class="about-solution about-solution-featured">
                    <span>For people</span>
                    <h3>Gift cards</h3>
                    <p>Occasion-ready cards that feel personal while giving the recipient freedom to choose what they truly want.</p>
                    <img src="{{ asset('designs/wowcard-just-for-you-card.png') }}" alt="Wowcard gift card">
                    <b>Find a gift card →</b>
                </a>
                <a href="{{ route('product') }}" class="about-solution">
                    <span>For everyday needs</span>
                    <div class="about-solution-icon">↗</div>
                    <h3>Prepaid cards</h3>
                    <p>Load a defined amount and spend with greater control at supported POS terminals, online, or through available card channels.</p>
                    <b>Explore prepaid cards →</b>
                </a>
                <a href="{{ route('product') }}" class="about-solution about-solution-dark">
                    <span>For organisations</span>
                    <div class="about-solution-icon">◎</div>
                    <h3>Corporate cards</h3>
                    <p>Practical options for payroll support, office expenses, fuel, staff incentives, and customer appreciation.</p>
                    <b>See business solutions →</b>
                </a>
            </div>
        </div>
    </section>

    <section class="about-features">
        <div class="about-container about-features-grid">
            <div class="about-feature-intro">
                <div class="about-kicker">Built to be useful</div>
                <h2>A better alternative to cash and one-store vouchers.</h2>
                <p>Wowcard combines everyday flexibility with the boundaries and visibility of a prefunded card.</p>
                <a href="{{ route('contact') }}">Ask us about the right solution <span>→</span></a>
            </div>
            <div class="about-feature-list">
                <article><i>01</i><div><h3>Flexible spending</h3><p>Designed for use across supported payment channels and merchant locations.</p></div></article>
                <article><i>02</i><div><h3>Safer than carrying cash</h3><p>Spend only the amount loaded on the card, with card-support options if it is misplaced.</p></div></article>
                <article><i>03</i><div><h3>Personal or co-branded</h3><p>Choose occasion-specific designs, personalisation, or corporate branding for eligible orders.</p></div></article>
                <article><i>04</i><div><h3>Clearer business control</h3><p>Give teams defined spending power and improve visibility over operational payments.</p></div></article>
                <article><i>05</i><div><h3>Convenient fulfilment</h3><p>Order cards for delivery to you or directly to the person receiving the gift.</p></div></article>
                <article><i>06</i><div><h3>Human support</h3><p>Get help from a local team that understands personal and business card needs.</p></div></article>
            </div>
        </div>
    </section>

    <section class="about-values">
        <div class="about-container">
            <div class="about-heading">
                <div><div class="about-kicker about-kicker-light">How we work</div><h2>The values behind every Wowcard.</h2></div>
                <p>SPICE is the standard we use to make decisions, serve customers, and keep improving.</p>
            </div>
            <div class="about-values-grid">
                <article><span>S</span><h3>Service</h3><p>We put people first and treat every customer with care, respect, and attention.</p></article>
                <article><span>P</span><h3>Persistence</h3><p>We stay resourceful and keep moving until the right solution is found.</p></article>
                <article><span>I</span><h3>Integrity</h3><p>We communicate honestly, keep our promises, and take responsibility.</p></article>
                <article><span>C</span><h3>Creativity</h3><p>We turn changing needs into useful new card products and experiences.</p></article>
                <article><span>E</span><h3>Excellence</h3><p>We care about quality in every card, interaction, and detail.</p></article>
            </div>
        </div>
    </section>

    <section class="about-final">
        <div class="about-container about-final-inner">
            <div><div class="about-kicker about-kicker-light">Make the next moment count</div><h2>Find the Wowcard that fits your purpose.</h2></div>
            <div class="about-actions">
                <a href="{{ route('shop.index') }}" class="about-button about-button-white">Choose a card <span>→</span></a>
                <a href="{{ route('contact') }}" class="about-button about-button-outline">Contact us</a>
            </div>
        </div>
    </section>
</main>

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap');
    :root { --ab-ink:#21142f; --ab-purple:#60269e; --ab-orange:#ff5f15; --ab-lilac:#eadcff; --ab-cream:#faf7ff; --ab-line:#e8dff1; }
    .wow-about { overflow:hidden; color:var(--ab-ink); background:#fff; font-family:'DM Sans',sans-serif; }
    .wow-about *,.wow-about *:before,.wow-about *:after { box-sizing:border-box; }
    .about-container { width:min(1180px,calc(100% - 48px)); margin:0 auto; }
    .wow-about h1,.wow-about h2,.wow-about h3 { margin:0; color:inherit; font-family:'Manrope',sans-serif; letter-spacing:-.045em; }
    .wow-about p { margin:0; }
    body:has(.wow-about) .main-header .header-upper { background:var(--ab-cream); border-bottom:1px solid rgba(33,20,47,.08); }
    body:has(.wow-about) .main-header .header-upper .wrapper-box { min-height:86px; }
    body:has(.wow-about) .main-header .header-upper .nav-outer:before { display:none; }
    body:has(.wow-about) .main-menu .navigation>li>a { color:var(--ab-ink); font-family:'DM Sans',sans-serif; font-size:14px; font-weight:600; text-transform:none; letter-spacing:0; }
    .about-eyebrow,.about-kicker { color:var(--ab-purple); font-size:12px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; }
    .about-eyebrow { display:flex; align-items:center; gap:11px; margin-bottom:25px; }
    .about-eyebrow span { width:8px; height:8px; border-radius:50%; background:var(--ab-orange); box-shadow:0 0 0 5px rgba(255,95,21,.14); }
    .about-kicker { margin-bottom:18px; }
    .about-kicker-light { color:#dec4f5; }
    .about-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:36px; }
    .about-button { min-height:56px; display:inline-flex; align-items:center; justify-content:center; gap:24px; padding:0 25px; border-radius:12px; font-size:14px; font-weight:700; transition:.25s ease; }
    .about-button:hover { transform:translateY(-2px); }
    .about-button-primary { color:#fff; background:var(--ab-purple); box-shadow:0 15px 35px rgba(96,38,158,.22); }
    .about-button-primary:hover { color:#fff; background:#4d1d82; }
    .about-button-secondary { color:var(--ab-ink); border:1px solid #d9cde5; background:rgba(255,255,255,.55); }
    .about-button-secondary:hover { color:var(--ab-purple); border-color:var(--ab-purple); }

    .about-hero { position:relative; padding:92px 0 82px; background:var(--ab-cream); isolation:isolate; }
    .about-hero-grid { min-height:585px; display:grid; grid-template-columns:1.05fr .95fr; align-items:center; gap:70px; }
    .about-hero h1 { max-width:720px; font-size:clamp(54px,5.8vw,80px); font-weight:700; line-height:1.01; }
    .about-hero h1 em { color:var(--ab-purple); font-style:normal; }
    .about-hero-copy>p { max-width:620px; margin-top:28px; color:#685c71; font-size:18px; line-height:1.75; }
    .about-hero-visual { position:relative; height:550px; }
    .about-card-shape { position:absolute; width:430px; height:430px; right:15px; top:55px; border-radius:50%; background:linear-gradient(145deg,#eadcff,#c49ae9); }
    .about-card { position:absolute; width:385px; border-radius:20px; filter:drop-shadow(0 28px 32px rgba(33,20,47,.22)); }
    .about-card-back { top:65px; right:70px; transform:rotate(7deg); }
    .about-card-front { top:220px; right:0; z-index:2; transform:rotate(-5deg); }
    .about-float { position:absolute; z-index:3; display:flex; align-items:center; gap:11px; padding:13px 15px; border:1px solid rgba(255,255,255,.8); border-radius:14px; background:rgba(255,255,255,.94); box-shadow:0 15px 30px rgba(33,20,47,.13); }
    .about-float-one { top:28px; right:-20px; }
    .about-float-two { left:-20px; bottom:25px; }
    .about-float i { width:34px; height:34px; display:grid; place-items:center; border-radius:10px; color:#fff; background:var(--ab-purple); font-size:11px; font-style:normal; }
    .about-float-two i { background:var(--ab-orange); }
    .about-float strong,.about-float small { display:block; }
    .about-float small { margin-bottom:2px; color:#8d8294; font-size:8px; }
    .about-float strong { font-size:10px; }
    .about-orb { position:absolute; z-index:-1; border-radius:50%; }
    .about-orb-one { width:145px; height:145px; left:-78px; top:75px; border:36px solid rgba(255,95,21,.09); }
    .about-orb-two { width:95px; height:95px; right:38%; bottom:-48px; background:rgba(234,220,255,.85); }

    .about-strip { color:#fff; background:var(--ab-ink); }
    .about-strip .about-container { min-height:105px; display:flex; align-items:center; justify-content:space-between; gap:50px; }
    .about-strip p { font-family:'Manrope'; font-size:16px; font-weight:700; }
    .about-strip div div { flex:1; display:flex; justify-content:flex-end; gap:38px; color:#cec4d5; font-size:11px; }
    .about-strip span:before { content:'✦'; margin-right:8px; color:var(--ab-orange); font-size:7px; }

    .about-story { padding:120px 0; }
    .about-story-grid { display:grid; grid-template-columns:.9fr 1.1fr; gap:125px; }
    .about-story-heading h2,.about-heading h2,.about-feature-intro h2 { font-size:clamp(38px,4.2vw,58px); line-height:1.08; }
    .about-story-copy>p { margin-bottom:22px; color:#64596c; font-size:17px; line-height:1.85; }
    .about-story-signoff { display:flex; align-items:center; gap:18px; margin-top:38px; padding-top:28px; border-top:1px solid var(--ab-line); }
    .about-story-signoff img { width:82px; height:50px; object-fit:contain; }
    .about-story-signoff strong,.about-story-signoff small { display:block; }
    .about-story-signoff strong { font-size:13px; }
    .about-story-signoff small { margin-top:3px; color:#8b8191; font-size:10px; }

    .about-video { padding:0 0 120px; }
    .about-video-heading { display:grid; grid-template-columns:1fr .55fr; align-items:end; gap:80px; margin-bottom:38px; }
    .about-video-heading h2 { font-size:clamp(38px,4.2vw,58px); line-height:1.08; }
    .about-video-heading>p { padding-bottom:5px; color:#706578; font-size:15px; line-height:1.75; }
    .about-video-frame { position:relative; overflow:hidden; border-radius:28px; background:var(--ab-ink); box-shadow:0 28px 65px rgba(33,20,47,.16); }
    .about-video-frame video { width:100%; max-height:650px; display:block; object-fit:cover; background:var(--ab-ink); }
    .about-video-note { position:absolute; left:24px; bottom:24px; display:flex; align-items:center; gap:12px; padding:13px 17px; border:1px solid rgba(255,255,255,.25); border-radius:14px; color:#fff; background:rgba(33,20,47,.82); backdrop-filter:blur(12px); pointer-events:none; }
    .about-video-note>span { width:34px; height:34px; display:grid; place-items:center; border-radius:50%; background:var(--ab-orange); font-size:10px; }
    .about-video-note strong,.about-video-note small { display:block; }
    .about-video-note strong { font-size:11px; }
    .about-video-note small { margin-top:2px; color:#d8cedf; font-size:8px; }

    .about-purpose { padding:100px 0; color:#fff; background:var(--ab-purple); }
    .about-purpose-grid { display:grid; grid-template-columns:1fr 1fr; gap:0; }
    .about-purpose article { padding:25px 70px; }
    .about-purpose article:first-child { padding-left:0; border-right:1px solid rgba(255,255,255,.2); }
    .about-purpose article:last-child { padding-right:0; }
    .about-purpose span { color:#dfc7f5; font-size:9px; font-weight:700; letter-spacing:.13em; text-transform:uppercase; }
    .about-purpose h2 { margin:19px 0; font-size:35px; line-height:1.18; }
    .about-purpose p { color:#e3d8ec; font-size:14px; line-height:1.75; }

    .about-solutions { padding:120px 0; }
    .about-heading { display:grid; grid-template-columns:1.1fr .7fr; align-items:end; gap:90px; margin-bottom:52px; }
    .about-heading>p { padding-bottom:5px; color:#6e6376; font-size:15px; line-height:1.75; }
    .about-solution-grid { display:grid; grid-template-columns:1.25fr .875fr .875fr; gap:18px; }
    .about-solution { position:relative; min-height:440px; display:flex; flex-direction:column; padding:34px; overflow:hidden; border:1px solid var(--ab-line); border-radius:22px; color:var(--ab-ink); background:#fbf9fd; transition:.3s ease; }
    .about-solution:hover { transform:translateY(-5px); color:var(--ab-ink); box-shadow:0 22px 45px rgba(33,20,47,.09); }
    .about-solution-featured { color:#fff; background:var(--ab-purple); border:0; }
    .about-solution-dark { color:#fff; background:var(--ab-ink); border:0; }
    .about-solution-featured:hover,.about-solution-dark:hover { color:#fff; }
    .about-solution>span { color:#908497; font-size:9px; font-weight:700; letter-spacing:.11em; text-transform:uppercase; }
    .about-solution-featured>span,.about-solution-dark>span { color:#d8c6e6; }
    .about-solution h3 { margin:22px 0 14px; font-size:30px; }
    .about-solution p { color:#6f6477; font-size:13px; line-height:1.7; }
    .about-solution-featured p,.about-solution-dark p { max-width:270px; color:rgba(255,255,255,.7); }
    .about-solution img { position:absolute; width:290px; right:-40px; bottom:46px; transform:rotate(-8deg); filter:drop-shadow(0 18px 22px rgba(0,0,0,.24)); }
    .about-solution b { position:relative; z-index:2; margin-top:auto; font-size:11px; }
    .about-solution-icon { width:48px; height:48px; display:grid; place-items:center; margin:45px 0 15px; border-radius:50%; color:var(--ab-purple); background:var(--ab-lilac); font-size:20px; }
    .about-solution-dark .about-solution-icon { color:var(--ab-orange); background:rgba(255,255,255,.1); }

    .about-features { padding:110px 0; background:var(--ab-cream); }
    .about-features-grid { display:grid; grid-template-columns:.75fr 1.25fr; align-items:start; gap:110px; }
    .about-feature-intro { position:sticky; top:120px; }
    .about-feature-intro>p { margin-top:25px; color:#716678; font-size:15px; line-height:1.75; }
    .about-feature-intro>a { display:inline-flex; gap:30px; margin-top:30px; padding-bottom:5px; border-bottom:1px solid var(--ab-purple); color:var(--ab-purple); font-size:11px; font-weight:700; }
    .about-feature-list { display:grid; grid-template-columns:1fr 1fr; }
    .about-feature-list article { min-height:190px; display:grid; grid-template-columns:35px 1fr; gap:14px; padding:30px 25px; border-top:1px solid #ddd3e5; }
    .about-feature-list article:nth-child(odd) { border-right:1px solid #ddd3e5; padding-left:0; }
    .about-feature-list i { color:#9b8ea4; font-size:9px; font-style:normal; }
    .about-feature-list h3 { margin-bottom:10px; font-size:20px; letter-spacing:-.025em; }
    .about-feature-list p { color:#756a7d; font-size:12px; line-height:1.65; }

    .about-values { padding:110px 0 120px; color:#fff; background:var(--ab-ink); }
    .about-values .about-heading>p { color:#cfc5d5; }
    .about-values-grid { display:grid; grid-template-columns:repeat(5,1fr); border-top:1px solid rgba(255,255,255,.16); }
    .about-values-grid article { min-height:300px; padding:30px 25px; border-right:1px solid rgba(255,255,255,.16); }
    .about-values-grid article:last-child { border-right:0; }
    .about-values-grid span { width:42px; height:42px; display:grid; place-items:center; border-radius:50%; color:var(--ab-orange); background:rgba(255,255,255,.1); font-family:'Manrope'; font-weight:800; }
    .about-values-grid h3 { margin:75px 0 13px; font-size:22px; letter-spacing:-.025em; }
    .about-values-grid p { color:#c7bdcd; font-size:11px; line-height:1.7; }

    .about-final { padding:90px 0; color:#fff; background:var(--ab-purple); }
    .about-final-inner { display:flex; align-items:center; justify-content:space-between; gap:50px; }
    .about-final h2 { max-width:700px; font-size:clamp(38px,4vw,56px); line-height:1.08; }
    .about-final .about-actions { flex-shrink:0; margin-top:0; }
    .about-button-white { color:var(--ab-purple); background:#fff; }
    .about-button-white:hover { color:var(--ab-purple); }
    .about-button-outline { color:#fff; border:1px solid rgba(255,255,255,.5); }
    .about-button-outline:hover { color:#fff; border-color:#fff; }

    @media(max-width:991px) {
        .about-hero-grid { grid-template-columns:1fr; gap:25px; }
        .about-hero-visual { width:min(560px,100%); margin:auto; }
        .about-story-grid { gap:60px; }
        .about-solution-grid { grid-template-columns:1fr 1fr; }
        .about-solution-featured { grid-column:1/-1; }
        .about-features-grid { grid-template-columns:1fr; gap:60px; }
        .about-feature-intro { position:static; }
        .about-values-grid { grid-template-columns:repeat(3,1fr); }
        .about-values-grid article { border-bottom:1px solid rgba(255,255,255,.16); }
        .about-final-inner { align-items:flex-start; flex-direction:column; }
    }
    @media(max-width:767px) {
        .about-container { width:min(100% - 32px,1180px); }
        .about-hero { padding:65px 0 55px; }
        .about-hero h1 { font-size:47px; }
        .about-hero-copy>p { font-size:16px; }
        .about-actions { flex-direction:column; }
        .about-button { width:100%; }
        .about-hero-visual { height:410px; margin-top:30px; }
        .about-card-shape { width:300px; height:300px; right:0; }
        .about-card { width:270px; }
        .about-card-back { right:40px; top:60px; }
        .about-card-front { right:0; top:170px; }
        .about-float-one { right:0; top:15px; }
        .about-float-two { left:0; bottom:0; }
        .about-strip .about-container { display:block; padding:25px 0; }
        .about-strip div div { display:grid; grid-template-columns:1fr 1fr; margin-top:18px; gap:14px; }
        .about-story { padding:80px 0; }
        .about-story-grid,.about-purpose-grid,.about-heading,.about-video-heading { grid-template-columns:1fr; gap:30px; }
        .about-video { padding-bottom:80px; }
        .about-video-frame { border-radius:18px; }
        .about-video-frame video { min-height:300px; }
        .about-video-note { left:14px; bottom:14px; }
        .about-purpose { padding:70px 0; }
        .about-purpose article,.about-purpose article:first-child,.about-purpose article:last-child { padding:30px 0; border-right:0; }
        .about-purpose article:first-child { border-bottom:1px solid rgba(255,255,255,.2); }
        .about-solutions { padding:80px 0; }
        .about-solution-grid,.about-feature-list { grid-template-columns:1fr; }
        .about-solution-featured { grid-column:auto; }
        .about-solution { min-height:390px; }
        .about-feature-list article:nth-child(odd) { border-right:0; padding-left:25px; }
        .about-features { padding:80px 0; }
        .about-values { padding:80px 0; }
        .about-values-grid { grid-template-columns:1fr; }
        .about-values-grid article { min-height:auto; border-right:0; }
        .about-values-grid h3 { margin-top:35px; }
        .about-final { padding:75px 0; }
        .about-final .about-actions { width:100%; }
    }
</style>
@endsection
