@extends('frontend.app')

@section('title', 'Group gifting made simple')

@section('content')
<main class="group-gifting">
    <section class="group-hero">
        <div class="group-orb group-orb-one"></div>
        <div class="group-orb group-orb-two"></div>
        <div class="group-container group-hero-grid">
            <div class="group-hero-copy">
                <div class="group-eyebrow"><span></span> Better gifts, together</div>
                <h1>Turn many little gestures into one <em>wow</em> moment.</h1>
                <p>Bring friends, family, or colleagues together to contribute towards a meaningful Wowcard gift—without awkward reminders, cash collection, or last-minute stress.</p>
                <div class="group-actions">
                    <a href="{{ config('app.appstore_url') }}" target="_blank" rel="noopener" class="group-button group-button-primary">
                        Start in the app <span>→</span>
                    </a>
                    <a href="#how-it-works" class="group-button group-button-secondary">See how it works</a>
                </div>
                <div class="group-trust">
                    <span><i>✓</i> Easy contributions</span>
                    <span><i>✓</i> One memorable gift</span>
                    <span><i>✓</i> Secure and transparent</span>
                </div>
            </div>

            <div class="group-hero-visual">
                <div class="group-card-halo"></div>
                <img class="group-card group-card-back" src="{{ asset('designs/wowcard-payroll-card-premium.png') }}" alt="Wowcard group gifting card">
                <img class="group-card group-card-front" src="{{ asset('designs/wowcard-just-for-you-card.png') }}" alt="Wowcard just for you gift card">
                <div class="group-contribution group-contribution-one"><b>AO</b><span><strong>Ada joined</strong><small>Contribution received</small></span><i>✓</i></div>
                <div class="group-contribution group-contribution-two"><b>TM</b><span><strong>Tunde joined</strong><small>Contribution received</small></span><i>✓</i></div>
                <div class="group-total"><small>Group gift total</small><strong>₦125,000</strong><span>8 contributors</span></div>
            </div>
        </div>
    </section>

    <section class="group-strip">
        <div class="group-container">
            <p>Perfect for</p>
            <div>
                <span>Birthdays</span>
                <span>Weddings</span>
                <span>Farewells</span>
                <span>Baby showers</span>
                <span>Team rewards</span>
            </div>
        </div>
    </section>

    <section class="group-section group-benefits">
        <div class="group-container">
            <div class="group-heading">
                <div>
                    <div class="group-kicker">Why gift as a group?</div>
                    <h2>More meaning.<br>Less coordination.</h2>
                </div>
                <p>Everyone contributes what works for them. Together, the group creates a gift with more choice, more impact, and a personal touch.</p>
            </div>

            <div class="group-benefit-grid">
                <article class="group-benefit group-benefit-featured">
                    <span class="group-number">01</span>
                    <div class="group-benefit-icon">◎</div>
                    <h3>Bring everyone together</h3>
                    <p>Create one shared moment for the people who matter, wherever they are.</p>
                    <div class="group-avatars"><b>AO</b><b>TM</b><b>NK</b><b>+5</b></div>
                </article>
                <article class="group-benefit">
                    <span class="group-number">02</span>
                    <div class="group-benefit-icon">₦</div>
                    <h3>Give more, comfortably</h3>
                    <p>Small individual contributions add up to a gift that feels genuinely special.</p>
                </article>
                <article class="group-benefit group-benefit-dark">
                    <span class="group-number">03</span>
                    <div class="group-benefit-icon">✓</div>
                    <h3>Keep it simple</h3>
                    <p>Leave the cash collection and confusing transfers behind. Everything stays organised in one place.</p>
                </article>
                <article class="group-benefit">
                    <span class="group-number">04</span>
                    <div class="group-benefit-icon">✦</div>
                    <h3>Let them choose</h3>
                    <p>The recipient gets the freedom of Wowcard, so your thoughtful gesture always lands well.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="group-how" id="how-it-works">
        <div class="group-container group-how-grid">
            <div class="group-how-copy">
                <div class="group-kicker">Simple by design</div>
                <h2>From group chat to great gift in three steps.</h2>
                <div class="group-steps">
                    <article><span>1</span><div><h3>Create the gift</h3><p>Choose the occasion, recipient, target amount, and contribution deadline.</p></div></article>
                    <article><span>2</span><div><h3>Invite your people</h3><p>Share the group gift and let everyone contribute an amount that suits them.</p></div></article>
                    <article><span>3</span><div><h3>Make their moment</h3><p>Complete the collection and send a ready-to-spend Wowcard gift.</p></div></article>
                </div>
            </div>

            <div class="group-phone-wrap">
                <div class="group-phone">
                    <div class="group-phone-top"><span>9:41</span><i></i><span>●●●</span></div>
                    <div class="group-phone-brand">wow<span>card</span></div>
                    <div class="group-phone-label">Birthday gift for Amaka</div>
                    <div class="group-progress">
                        <div><span>₦125,000 raised</span><b>83%</b></div>
                        <i><b></b></i>
                        <small>₦150,000 goal · 3 days left</small>
                    </div>
                    <div class="group-phone-list">
                        <p>Recent contributions <span>8 people</span></p>
                        <div><b>AO</b><span><strong>Ada Okafor</strong><small>Just now</small></span><em>₦25,000</em></div>
                        <div><b>TM</b><span><strong>Tunde Musa</strong><small>12 min ago</small></span><em>₦15,000</em></div>
                        <div><b>NK</b><span><strong>Ngozi Kalu</strong><small>1 hour ago</small></span><em>₦20,000</em></div>
                    </div>
                    <button type="button">Invite contributors</button>
                </div>
            </div>
        </div>
    </section>

    <section class="group-occasions">
        <div class="group-container">
            <div class="group-kicker">For every kind of celebration</div>
            <div class="group-occasion-grid">
                <div class="group-occasion-copy">
                    <h2>One thoughtful idea, shared by everyone.</h2>
                    <p>From close friends planning a birthday surprise to teams celebrating a colleague, Wowcard makes the collective gesture feel personal.</p>
                </div>
                <article><i>🎂</i><h3>Milestones</h3><p>Birthdays, graduations, anniversaries, and new beginnings.</p></article>
                <article><i>💼</i><h3>Work moments</h3><p>Farewells, promotions, team rewards, and staff appreciation.</p></article>
                <article><i>💜</i><h3>Life events</h3><p>Weddings, baby showers, housewarmings, and support for loved ones.</p></article>
            </div>
        </div>
    </section>

    <section class="group-final">
        <div class="group-container group-final-inner">
            <div>
                <div class="group-kicker group-kicker-light">Ready to make someone’s day?</div>
                <h2>Start a group gift worth remembering.</h2>
            </div>
            <div class="group-actions">
                <a href="{{ config('app.appstore_url') }}" target="_blank" rel="noopener" class="group-button group-button-white">Download for iPhone</a>
                <a href="{{ config('app.playstore_url') }}" target="_blank" rel="noopener" class="group-button group-button-outline">Get it on Android</a>
            </div>
        </div>
    </section>
</main>

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap');

    :root { --gg-ink:#21142f; --gg-purple:#60269e; --gg-orange:#ff5f15; --gg-lilac:#eadcff; --gg-cream:#faf7ff; --gg-line:#e8dff1; }
    .group-gifting { overflow:hidden; color:var(--gg-ink); background:#fff; font-family:'DM Sans',sans-serif; }
    .group-gifting *,.group-gifting *:before,.group-gifting *:after { box-sizing:border-box; }
    .group-container { width:min(1180px,calc(100% - 48px)); margin:0 auto; }
    .group-gifting h1,.group-gifting h2,.group-gifting h3 { margin:0; color:inherit; font-family:'Manrope',sans-serif; letter-spacing:-.045em; }
    .group-gifting p { margin:0; }
    body:has(.group-gifting) .main-header .header-upper { background:var(--gg-cream); border-bottom:1px solid rgba(33,20,47,.08); }
    body:has(.group-gifting) .main-header .header-upper .wrapper-box { min-height:86px; }
    body:has(.group-gifting) .main-header .header-upper .nav-outer:before { display:none; }
    body:has(.group-gifting) .main-menu .navigation>li>a { color:var(--gg-ink); font-family:'DM Sans',sans-serif; font-size:14px; font-weight:600; text-transform:none; letter-spacing:0; }

    .group-hero { position:relative; padding:92px 0 82px; background:var(--gg-cream); isolation:isolate; }
    .group-hero-grid { min-height:580px; display:grid; grid-template-columns:1.02fr .98fr; align-items:center; gap:65px; }
    .group-eyebrow,.group-kicker { color:var(--gg-purple); font-size:12px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; }
    .group-eyebrow { display:flex; align-items:center; gap:11px; margin-bottom:25px; }
    .group-eyebrow span { width:8px; height:8px; border-radius:50%; background:var(--gg-orange); box-shadow:0 0 0 5px rgba(255,95,21,.14); }
    .group-hero h1 { max-width:680px; font-size:clamp(54px,5.8vw,82px); font-weight:700; line-height:1; }
    .group-hero h1 em { color:var(--gg-purple); font-style:normal; }
    .group-hero-copy>p { max-width:610px; margin-top:28px; color:#61556d; font-size:18px; line-height:1.72; }
    .group-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:36px; }
    .group-button { min-height:56px; display:inline-flex; align-items:center; justify-content:center; gap:24px; padding:0 25px; border-radius:12px; font-size:14px; font-weight:700; transition:.25s ease; }
    .group-button:hover { transform:translateY(-2px); }
    .group-button-primary { color:#fff; background:var(--gg-purple); box-shadow:0 15px 35px rgba(96,38,158,.22); }
    .group-button-primary:hover { color:#fff; background:#4d1d82; }
    .group-button-secondary { color:var(--gg-ink); border:1px solid #d9cde5; background:rgba(255,255,255,.55); }
    .group-button-secondary:hover { color:var(--gg-purple); border-color:var(--gg-purple); }
    .group-trust { display:flex; flex-wrap:wrap; gap:21px; margin-top:38px; padding-top:24px; border-top:1px solid #dfd5e8; color:#74697e; font-size:11px; }
    .group-trust span { display:flex; align-items:center; gap:7px; }
    .group-trust i { color:var(--gg-purple); font-style:normal; font-weight:700; }

    .group-hero-visual { position:relative; height:570px; }
    .group-card-halo { position:absolute; width:430px; height:430px; right:25px; top:55px; border-radius:50%; background:linear-gradient(145deg,#eadcff,#cba5f0); }
    .group-card { position:absolute; width:385px; border-radius:20px; filter:drop-shadow(0 28px 32px rgba(33,20,47,.23)); }
    .group-card-back { top:75px; right:75px; transform:rotate(7deg); }
    .group-card-front { top:220px; right:0; z-index:2; transform:rotate(-5deg); }
    .group-contribution { position:absolute; z-index:3; min-width:235px; display:grid; grid-template-columns:38px 1fr 22px; align-items:center; gap:10px; padding:12px; border:1px solid rgba(255,255,255,.8); border-radius:14px; background:rgba(255,255,255,.94); box-shadow:0 14px 32px rgba(33,20,47,.13); }
    .group-contribution-one { top:38px; right:-20px; }
    .group-contribution-two { left:-20px; bottom:32px; }
    .group-contribution>b,.group-avatars b { display:grid; place-items:center; border-radius:50%; color:#fff; background:var(--gg-purple); font-size:10px; }
    .group-contribution>b { width:38px; height:38px; }
    .group-contribution span strong,.group-contribution span small { display:block; }
    .group-contribution span strong { font-size:11px; }
    .group-contribution span small { margin-top:2px; color:#8a8091; font-size:9px; }
    .group-contribution>i { width:20px; height:20px; display:grid; place-items:center; border-radius:50%; color:#fff; background:var(--gg-orange); font-size:9px; font-style:normal; }
    .group-total { position:absolute; z-index:4; left:-35px; top:160px; width:150px; padding:16px; border-radius:16px; color:#fff; background:var(--gg-ink); box-shadow:0 16px 30px rgba(33,20,47,.2); }
    .group-total small,.group-total strong,.group-total span { display:block; }
    .group-total small { color:#cfc6d5; font-size:9px; }
    .group-total strong { margin:5px 0; font-family:'Manrope'; font-size:20px; }
    .group-total span { color:#d9bdf5; font-size:9px; }
    .group-orb { position:absolute; z-index:-1; border-radius:50%; }
    .group-orb-one { width:140px; height:140px; left:-75px; top:80px; border:35px solid rgba(255,95,21,.1); }
    .group-orb-two { width:95px; height:95px; right:41%; bottom:-50px; background:rgba(234,220,255,.8); }

    .group-strip { color:#fff; background:var(--gg-ink); }
    .group-strip .group-container { min-height:105px; display:flex; align-items:center; gap:70px; }
    .group-strip p { flex-shrink:0; font-family:'Manrope'; font-size:16px; font-weight:700; }
    .group-strip div div { flex:1; display:flex; justify-content:space-between; gap:35px; color:#d1c8d8; font-size:12px; }
    .group-strip span:before { content:'✦'; margin-right:9px; color:var(--gg-orange); font-size:8px; }

    .group-section { padding:120px 0; }
    .group-heading { display:grid; grid-template-columns:1.15fr .85fr; align-items:end; gap:90px; margin-bottom:55px; }
    .group-kicker { margin-bottom:18px; }
    .group-heading h2,.group-how h2,.group-occasion-copy h2 { font-size:clamp(38px,4.2vw,58px); line-height:1.08; }
    .group-heading>p { padding-bottom:5px; color:#675c70; font-size:16px; line-height:1.75; }
    .group-benefit-grid { display:grid; grid-template-columns:1.2fr .8fr .8fr; gap:18px; }
    .group-benefit { min-height:350px; display:flex; flex-direction:column; padding:32px; border:1px solid var(--gg-line); border-radius:22px; background:#fbf9fd; }
    .group-benefit-featured { grid-row:span 2; color:#fff; background:var(--gg-purple); border:0; }
    .group-benefit-dark { color:#fff; background:var(--gg-ink); border:0; }
    .group-number { color:#8b7e94; font-size:10px; }
    .group-benefit-featured .group-number,.group-benefit-dark .group-number { color:#d6c5e5; }
    .group-benefit-icon { width:48px; height:48px; display:grid; place-items:center; margin:52px 0 32px; border-radius:50%; color:var(--gg-purple); background:var(--gg-lilac); font-family:'Manrope'; font-size:21px; font-weight:700; }
    .group-benefit-featured .group-benefit-icon { color:#fff; background:rgba(255,255,255,.14); }
    .group-benefit-dark .group-benefit-icon { color:var(--gg-orange); background:rgba(255,255,255,.1); }
    .group-benefit h3 { margin-bottom:14px; font-size:27px; line-height:1.12; }
    .group-benefit p { color:#6e6376; font-size:14px; line-height:1.7; }
    .group-benefit-featured p,.group-benefit-dark p { max-width:320px; color:rgba(255,255,255,.7); }
    .group-avatars { display:flex; margin-top:auto; padding-top:45px; }
    .group-avatars b { width:46px; height:46px; margin-right:-8px; border:3px solid var(--gg-purple); background:#fff; color:var(--gg-purple); font-size:11px; }
    .group-avatars b:nth-child(2) { color:#fff; background:var(--gg-orange); }
    .group-avatars b:last-child { color:var(--gg-ink); background:var(--gg-lilac); }

    .group-how { padding:115px 0; background:var(--gg-cream); }
    .group-how-grid { display:grid; grid-template-columns:1fr .85fr; align-items:center; gap:125px; }
    .group-how h2 { max-width:610px; margin-bottom:42px; }
    .group-steps article { display:grid; grid-template-columns:46px 1fr; gap:18px; padding:23px 0; border-top:1px solid #dfd5e8; }
    .group-steps article>span { width:34px; height:34px; display:grid; place-items:center; border-radius:50%; color:var(--gg-purple); background:var(--gg-lilac); font-size:12px; font-weight:700; }
    .group-steps h3 { margin-bottom:6px; font-size:17px; letter-spacing:-.02em; }
    .group-steps p { color:#6e6376; font-size:14px; line-height:1.65; }
    .group-phone-wrap { min-height:660px; display:grid; place-items:center; border-radius:34px; background:linear-gradient(145deg,#eadcff,#b982e7); }
    .group-phone { width:310px; min-height:590px; padding:22px; border:8px solid var(--gg-ink); border-radius:40px; background:#fff; box-shadow:0 30px 65px rgba(96,38,158,.28); }
    .group-phone-top { display:flex; align-items:center; justify-content:space-between; font-size:9px; }
    .group-phone-top i { width:65px; height:17px; border-radius:10px; background:var(--gg-ink); }
    .group-phone-brand { margin:27px 0 25px; color:var(--gg-purple); font-family:'Manrope'; font-size:19px; font-weight:800; }
    .group-phone-brand span { color:var(--gg-orange); }
    .group-phone-label { margin-bottom:17px; font-family:'Manrope'; font-size:17px; font-weight:700; }
    .group-progress>div { display:flex; justify-content:space-between; font-size:10px; }
    .group-progress>i { height:8px; display:block; margin:9px 0; overflow:hidden; border-radius:5px; background:#eee8f2; }
    .group-progress>i b { width:83%; height:100%; display:block; border-radius:5px; background:linear-gradient(90deg,var(--gg-purple),var(--gg-orange)); }
    .group-progress>small { color:#897f90; font-size:8px; }
    .group-phone-list { margin-top:28px; }
    .group-phone-list>p { display:flex; justify-content:space-between; margin-bottom:12px; font-size:10px; font-weight:700; }
    .group-phone-list>p span { color:#918797; font-weight:400; }
    .group-phone-list>div { display:grid; grid-template-columns:34px 1fr auto; align-items:center; gap:9px; padding:10px 0; border-top:1px solid #eee9f1; }
    .group-phone-list>div>b { width:34px; height:34px; display:grid; place-items:center; border-radius:50%; color:#fff; background:var(--gg-purple); font-size:8px; }
    .group-phone-list>div:nth-child(3)>b { background:var(--gg-orange); }
    .group-phone-list strong,.group-phone-list small { display:block; }
    .group-phone-list strong { font-size:9px; }
    .group-phone-list small { margin-top:2px; color:#928999; font-size:7px; }
    .group-phone-list em { color:var(--gg-ink); font-size:9px; font-style:normal; font-weight:700; }
    .group-phone button { width:100%; min-height:44px; margin-top:20px; border:0; border-radius:10px; color:#fff; background:var(--gg-purple); font-size:11px; font-weight:700; }

    .group-occasions { padding:115px 0; background:#fff; }
    .group-occasion-grid { display:grid; grid-template-columns:1.2fr repeat(3,.6fr); gap:18px; }
    .group-occasion-grid>* { min-height:310px; padding:30px; border:1px solid var(--gg-line); border-radius:20px; background:#fbf9fd; }
    .group-occasion-copy { display:flex; flex-direction:column; justify-content:center; border:0; background:var(--gg-ink); color:#fff; }
    .group-occasion-copy p { margin-top:22px; color:#cec5d4; font-size:14px; line-height:1.7; }
    .group-occasion-grid article { display:flex; flex-direction:column; }
    .group-occasion-grid article i { font-size:30px; font-style:normal; }
    .group-occasion-grid article h3 { margin-top:auto; font-size:21px; letter-spacing:-.025em; }
    .group-occasion-grid article p { margin-top:10px; color:#716678; font-size:12px; line-height:1.6; }

    .group-final { padding:90px 0; color:#fff; background:var(--gg-purple); }
    .group-final-inner { display:flex; align-items:center; justify-content:space-between; gap:50px; }
    .group-kicker-light { color:#e3cdf8; }
    .group-final h2 { max-width:700px; font-size:clamp(38px,4vw,56px); line-height:1.08; }
    .group-final .group-actions { flex-shrink:0; margin-top:0; }
    .group-button-white { color:var(--gg-purple); background:#fff; }
    .group-button-white:hover { color:var(--gg-purple); }
    .group-button-outline { color:#fff; border:1px solid rgba(255,255,255,.5); }
    .group-button-outline:hover { color:#fff; border-color:#fff; }

    @media(max-width:991px) {
        .group-hero-grid,.group-how-grid { grid-template-columns:1fr; }
        .group-hero-grid { gap:35px; }
        .group-hero-visual { width:min(560px,100%); margin:auto; }
        .group-heading { gap:40px; }
        .group-benefit-grid { grid-template-columns:1fr 1fr; }
        .group-benefit-featured { grid-row:auto; grid-column:1/-1; }
        .group-how-grid { gap:70px; }
        .group-occasion-grid { grid-template-columns:1fr 1fr; }
        .group-occasion-copy { grid-column:1/-1; }
        .group-final-inner { align-items:flex-start; flex-direction:column; }
    }
    @media(max-width:767px) {
        .group-container { width:min(100% - 32px,1180px); }
        .group-hero { padding:65px 0 55px; }
        .group-hero h1 { font-size:48px; }
        .group-hero-copy>p { font-size:16px; }
        .group-actions { flex-direction:column; }
        .group-button { width:100%; }
        .group-trust { display:grid; grid-template-columns:1fr; }
        .group-hero-visual { height:420px; margin-top:25px; }
        .group-card-halo { width:310px; height:310px; right:0; }
        .group-card { width:275px; }
        .group-card-back { right:40px; top:65px; }
        .group-card-front { right:0; top:180px; }
        .group-contribution { min-width:185px; }
        .group-contribution-one { right:0; top:15px; }
        .group-contribution-two { left:0; bottom:0; }
        .group-total { display:none; }
        .group-strip .group-container { display:block; padding:25px 0; }
        .group-strip div div { display:grid; grid-template-columns:1fr 1fr; margin-top:18px; gap:14px; }
        .group-section,.group-occasions { padding:80px 0; }
        .group-heading { grid-template-columns:1fr; gap:20px; }
        .group-benefit-grid,.group-occasion-grid { grid-template-columns:1fr; }
        .group-benefit-featured,.group-occasion-copy { grid-column:auto; }
        .group-benefit { min-height:320px; }
        .group-how { padding:80px 0; }
        .group-phone-wrap { min-height:560px; }
        .group-phone { transform:scale(.88); }
        .group-final { padding:75px 0; }
        .group-final .group-actions { width:100%; }
    }
</style>
@endsection
