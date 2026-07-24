@extends('frontend.app')

@section('title', 'Contact the Wowcard team')

@section('content')
<main class="wow-contact">
    <section class="contact-hero">
        <div class="contact-orb contact-orb-one"></div>
        <div class="contact-orb contact-orb-two"></div>
        <div class="contact-container contact-hero-grid">
            <div>
                <div class="contact-eyebrow"><span></span> We’re here to help</div>
                <h1>Let’s talk about your next <em>wow</em> moment.</h1>
            </div>
            <div class="contact-hero-copy">
                <p>Whether you need help choosing a card, planning a group gift, or setting up a corporate programme, our team is ready to point you in the right direction.</p>
                <div class="contact-availability"><i></i><span><strong>Support is available</strong><small>Monday–Friday, 9:00 AM–5:00 PM</small></span></div>
            </div>
        </div>
    </section>

    <section class="contact-main">
        <div class="contact-container contact-layout">
            <div class="contact-form-card">
                <div class="contact-form-heading">
                    <div>
                        <span>Send us a message</span>
                        <h2>How can we help?</h2>
                    </div>
                    <p>Share a few details and we’ll get back to you as soon as possible.</p>
                </div>

                @if($errors->any())
                    <div class="contact-alert contact-alert-error">
                        <strong>Please check the form.</strong>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @if(session('message'))
                    <div class="contact-alert contact-alert-success">
                        <strong>Message received.</strong>
                        <span>{{ session('message') }}</span>
                    </div>
                @endif

                <form action="{{ route('contact.save') }}" method="post" class="contact-form">
                    @csrf
                    <input class="contact-honeypot" type="text" name="form_botcheck" value="" tabindex="-1" autocomplete="off" aria-hidden="true">

                    <div class="contact-fields">
                        <div class="contact-field">
                            <label for="contact-name">Your name</label>
                            <input id="contact-name" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Ada Okafor" autocomplete="name" required>
                            @error('name')<small>{{ $message }}</small>@enderror
                        </div>
                        <div class="contact-field">
                            <label for="contact-email">Email address</label>
                            <input id="contact-email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required>
                            @error('email')<small>{{ $message }}</small>@enderror
                        </div>
                        <div class="contact-field">
                            <label for="contact-phone">Phone number</label>
                            <input id="contact-phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="+234 800 000 0000" autocomplete="tel" required>
                            @error('phone')<small>{{ $message }}</small>@enderror
                        </div>
                        <div class="contact-field">
                            <label for="contact-subject">What is this about?</label>
                            <input id="contact-subject" type="text" name="subject" value="{{ old('subject') }}" placeholder="Cards, orders, business..." required>
                            @error('subject')<small>{{ $message }}</small>@enderror
                        </div>
                    </div>
                    <div class="contact-field">
                        <label for="contact-message">Tell us more</label>
                        <textarea id="contact-message" name="message" placeholder="How can the Wowcard team help you?" required>{{ old('message') }}</textarea>
                        @error('message')<small>{{ $message }}</small>@enderror
                    </div>
                    <div class="contact-submit-row">
                        <p>By sending this form, you agree that we may contact you about your enquiry.</p>
                        <button type="submit">Send message <span>→</span></button>
                    </div>
                </form>
            </div>

            <aside class="contact-sidebar">
                <section class="contact-info-card contact-info-primary">
                    <div class="contact-info-icon">✉</div>
                    <span>Email us</span>
                    <h3>Prefer your inbox?</h3>
                    <p>Send us a note and our support team will respond.</p>
                    <a href="mailto:info@wowcard.com.ng">info@wowcard.com.ng <b>→</b></a>
                </section>

                <section class="contact-info-card">
                    <div class="contact-info-icon">⌕</div>
                    <span>Call our team</span>
                    <h3>Speak to a person.</h3>
                    <p>For urgent card or order support during business hours.</p>
                    <a href="tel:+2348122073786">0812 207 3786</a>
                    <a href="tel:+2348084719407">0808 471 9407</a>
                </section>

                <section class="contact-info-card">
                    <div class="contact-info-icon">⌖</div>
                    <span>Visit our office</span>
                    <h3>Find us in Lagos.</h3>
                    <p>160 Awolowo Road,<br>Ikoyi, Lagos, Nigeria.</p>
                    <a href="https://www.google.com/maps/search/?api=1&query=160+Awolowo+Road+Ikoyi+Lagos" target="_blank" rel="noopener">Get directions <b>↗</b></a>
                </section>
            </aside>
        </div>
    </section>

    <section class="contact-help">
        <div class="contact-container">
            <div class="contact-help-heading">
                <div><span>Before you send</span><h2>You may find your answer faster here.</h2></div>
                <p>Quick routes to the things customers ask us about most often.</p>
            </div>
            <div class="contact-help-grid">
                <a href="{{ route('shop.index') }}"><i>01</i><div><h3>Choosing a card</h3><p>Browse gift and prepaid cards for every occasion.</p></div><span>→</span></a>
                <a href="{{ route('gifting') }}"><i>02</i><div><h3>Group gifting</h3><p>Learn how to bring everyone into one meaningful gift.</p></div><span>→</span></a>
                <a href="{{ route('product') }}"><i>03</i><div><h3>Corporate cards</h3><p>Explore smarter card options for teams and businesses.</p></div><span>→</span></a>
            </div>
        </div>
    </section>
</main>

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap');
    :root { --ct-ink:#21142f; --ct-purple:#60269e; --ct-orange:#ff5f15; --ct-lilac:#eadcff; --ct-cream:#faf7ff; --ct-line:#e8dff1; }
    .wow-contact { overflow:hidden; color:var(--ct-ink); background:#fff; font-family:'DM Sans',sans-serif; }
    .wow-contact *,.wow-contact *:before,.wow-contact *:after { box-sizing:border-box; }
    .contact-container { width:min(1180px,calc(100% - 48px)); margin:0 auto; }
    .wow-contact h1,.wow-contact h2,.wow-contact h3 { margin:0; color:inherit; font-family:'Manrope',sans-serif; letter-spacing:-.045em; }
    .wow-contact p { margin:0; }
    body:has(.wow-contact) .main-header .header-upper { background:var(--ct-cream); border-bottom:1px solid rgba(33,20,47,.08); }
    body:has(.wow-contact) .main-header .header-upper .wrapper-box { min-height:86px; }
    body:has(.wow-contact) .main-header .header-upper .nav-outer:before { display:none; }
    body:has(.wow-contact) .main-menu .navigation>li>a { color:var(--ct-ink); font-family:'DM Sans',sans-serif; font-size:14px; font-weight:600; text-transform:none; letter-spacing:0; }

    .contact-hero { position:relative; padding:100px 0 90px; background:var(--ct-cream); isolation:isolate; }
    .contact-hero-grid { display:grid; grid-template-columns:1.15fr .65fr; align-items:end; gap:95px; }
    .contact-eyebrow { display:flex; align-items:center; gap:11px; margin-bottom:25px; color:var(--ct-purple); font-size:12px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; }
    .contact-eyebrow span { width:8px; height:8px; border-radius:50%; background:var(--ct-orange); box-shadow:0 0 0 5px rgba(255,95,21,.14); }
    .contact-hero h1 { max-width:760px; font-size:clamp(54px,5.7vw,80px); line-height:1.02; }
    .contact-hero h1 em { color:var(--ct-purple); font-style:normal; }
    .contact-hero-copy>p { color:#685d70; font-size:17px; line-height:1.75; }
    .contact-availability { display:flex; align-items:center; gap:12px; margin-top:24px; padding-top:22px; border-top:1px solid #ded4e7; }
    .contact-availability>i { width:10px; height:10px; border-radius:50%; background:#37bd79; box-shadow:0 0 0 6px rgba(55,189,121,.13); }
    .contact-availability strong,.contact-availability small { display:block; }
    .contact-availability strong { font-size:11px; }
    .contact-availability small { margin-top:3px; color:#8b8191; font-size:9px; }
    .contact-orb { position:absolute; z-index:-1; border-radius:50%; }
    .contact-orb-one { width:150px; height:150px; left:-80px; top:65px; border:38px solid rgba(255,95,21,.09); }
    .contact-orb-two { width:95px; height:95px; right:32%; bottom:-50px; background:rgba(234,220,255,.8); }

    .contact-main { padding:110px 0; }
    .contact-layout { display:grid; grid-template-columns:minmax(0,1fr) 340px; align-items:start; gap:40px; }
    .contact-form-card { padding:44px; border:1px solid var(--ct-line); border-radius:24px; background:#fff; box-shadow:0 20px 55px rgba(33,20,47,.07); }
    .contact-form-heading { display:flex; align-items:end; justify-content:space-between; gap:35px; margin-bottom:32px; }
    .contact-form-heading span,.contact-info-card>span,.contact-help-heading span { display:block; margin-bottom:8px; color:var(--ct-purple); font-size:10px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; }
    .contact-form-heading h2 { font-size:38px; }
    .contact-form-heading>p { max-width:270px; padding-bottom:3px; color:#776c7f; font-size:12px; line-height:1.6; }
    .contact-alert { display:flex; flex-direction:column; gap:3px; margin-bottom:25px; padding:14px 16px; border-radius:10px; font-size:11px; }
    .contact-alert-error { color:#8b2934; background:#fff0f1; border:1px solid #ffd6da; }
    .contact-alert-success { color:#17663e; background:#ecfbf3; border:1px solid #ccefdc; }
    .contact-alert span { font-size:10px; opacity:.8; }
    .contact-honeypot { position:absolute!important; left:-9999px!important; width:1px!important; height:1px!important; opacity:0!important; }
    .contact-fields { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    .contact-field { margin-bottom:20px; }
    .contact-field label { display:block; margin-bottom:8px; color:#5f5466; font-size:10px; font-weight:700; }
    .contact-field input,.contact-field textarea { width:100%; border:1px solid #ded4e7; border-radius:11px; color:var(--ct-ink); background:#fdfbff; font:inherit; font-size:12px; transition:.2s ease; }
    .contact-field input { height:52px; padding:0 15px; }
    .contact-field textarea { min-height:155px; padding:15px; resize:vertical; }
    .contact-field input:focus,.contact-field textarea:focus { border-color:var(--ct-purple); outline:0; background:#fff; box-shadow:0 0 0 3px rgba(96,38,158,.09); }
    .contact-field>small { display:block; margin-top:6px; color:#b03643; font-size:9px; }
    .contact-submit-row { display:flex; align-items:center; justify-content:space-between; gap:25px; padding-top:6px; }
    .contact-submit-row p { max-width:340px; color:#918797; font-size:9px; line-height:1.5; }
    .contact-submit-row button { min-width:180px; min-height:54px; display:flex; align-items:center; justify-content:space-between; gap:25px; padding:0 20px; border:0; border-radius:11px; color:#fff; background:var(--ct-purple); box-shadow:0 12px 28px rgba(96,38,158,.18); font-size:11px; font-weight:700; transition:.25s ease; }
    .contact-submit-row button:hover { transform:translateY(-2px); background:#4d1d82; }

    .contact-sidebar { display:grid; gap:18px; }
    .contact-info-card { padding:28px; border:1px solid var(--ct-line); border-radius:20px; background:#fbf9fd; }
    .contact-info-primary { color:#fff; background:var(--ct-purple); border:0; }
    .contact-info-icon { width:44px; height:44px; display:grid; place-items:center; margin-bottom:28px; border-radius:50%; color:var(--ct-purple); background:var(--ct-lilac); font-size:18px; font-style:normal; }
    .contact-info-primary .contact-info-icon { color:var(--ct-orange); background:#fff; }
    .contact-info-primary>span { color:#e2cdf6; }
    .contact-info-card h3 { font-size:24px; }
    .contact-info-card p { margin:11px 0 20px; color:#746a7c; font-size:12px; line-height:1.65; }
    .contact-info-primary p { color:#e3d8eb; }
    .contact-info-card a { display:flex; justify-content:space-between; margin-top:7px; color:var(--ct-purple); font-size:11px; font-weight:700; }
    .contact-info-primary a { color:#fff; }

    .contact-help { padding:100px 0 115px; background:var(--ct-cream); }
    .contact-help-heading { display:grid; grid-template-columns:1fr .55fr; align-items:end; gap:80px; margin-bottom:38px; }
    .contact-help-heading h2 { max-width:700px; font-size:clamp(38px,4vw,56px); line-height:1.08; }
    .contact-help-heading>p { padding-bottom:5px; color:#736879; font-size:14px; line-height:1.7; }
    .contact-help-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:18px; }
    .contact-help-grid>a { min-height:180px; display:grid; grid-template-columns:36px 1fr 25px; align-items:start; gap:15px; padding:27px; border:1px solid var(--ct-line); border-radius:18px; color:var(--ct-ink); background:#fff; transition:.25s ease; }
    .contact-help-grid>a:hover { transform:translateY(-4px); box-shadow:0 16px 35px rgba(33,20,47,.08); }
    .contact-help-grid i { color:#9b8da5; font-size:9px; font-style:normal; }
    .contact-help-grid h3 { font-size:20px; letter-spacing:-.025em; }
    .contact-help-grid p { margin-top:10px; color:#756a7d; font-size:11px; line-height:1.6; }
    .contact-help-grid>a>span { color:var(--ct-purple); font-weight:700; }

    @media(max-width:991px) {
        .contact-hero-grid { grid-template-columns:1fr; gap:35px; }
        .contact-layout { grid-template-columns:1fr; }
        .contact-sidebar { grid-template-columns:repeat(3,1fr); }
        .contact-help-heading { gap:40px; }
    }
    @media(max-width:767px) {
        .contact-container { width:min(100% - 32px,1180px); }
        .contact-hero { padding:70px 0 65px; }
        .contact-hero h1 { font-size:47px; }
        .contact-main { padding:75px 0; }
        .contact-form-card { padding:25px; }
        .contact-form-heading { align-items:flex-start; flex-direction:column; gap:12px; }
        .contact-fields { grid-template-columns:1fr; gap:0; }
        .contact-submit-row { align-items:flex-start; flex-direction:column; }
        .contact-submit-row button { width:100%; }
        .contact-sidebar { grid-template-columns:1fr; }
        .contact-help { padding:75px 0 85px; }
        .contact-help-heading,.contact-help-grid { grid-template-columns:1fr; }
        .contact-help-heading { gap:18px; }
    }
</style>
@endsection
