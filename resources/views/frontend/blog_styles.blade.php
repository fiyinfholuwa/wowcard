<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap');
    :root { --wb-ink:#21142f; --wb-purple:#60269e; --wb-orange:#ff5f15; --wb-lilac:#eadcff; --wb-cream:#faf7ff; --wb-line:#e8dff1; }
    .wow-blog { overflow:hidden; color:var(--wb-ink); background:#fff; font-family:'DM Sans',sans-serif; }
    .wow-blog *,.wow-blog *:before,.wow-blog *:after { box-sizing:border-box; }
    .blog-container { width:min(1180px,calc(100% - 48px)); margin:0 auto; }
    .article-container { width:min(920px,calc(100% - 48px)); margin:0 auto; }
    .wow-blog h1,.wow-blog h2,.wow-blog h3 { margin:0; color:inherit; font-family:'Manrope',sans-serif; letter-spacing:-.045em; }
    .wow-blog p { margin:0; }
    body:has(.wow-blog) .main-header .header-upper { background:var(--wb-cream); border-bottom:1px solid rgba(33,20,47,.08); }
    body:has(.wow-blog) .main-header .header-upper .wrapper-box { min-height:86px; }
    body:has(.wow-blog) .main-header .header-upper .nav-outer:before { display:none; }
    body:has(.wow-blog) .main-menu .navigation>li>a { color:var(--wb-ink); font-family:'DM Sans',sans-serif; font-size:14px; font-weight:600; text-transform:none; letter-spacing:0; }

    .blog-hero { padding:105px 0 95px; background:var(--wb-cream); }
    .blog-hero-inner { display:grid; grid-template-columns:1.15fr .65fr; align-items:end; gap:90px; }
    .blog-eyebrow { display:flex; align-items:center; gap:11px; margin-bottom:24px; color:var(--wb-purple); font-size:12px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; }
    .blog-eyebrow span { width:8px; height:8px; border-radius:50%; background:var(--wb-orange); box-shadow:0 0 0 5px rgba(255,95,21,.14); }
    .blog-hero h1 { font-size:clamp(52px,5.5vw,78px); line-height:1.02; }
    .blog-hero h1 em { color:var(--wb-purple); font-style:normal; }
    .blog-hero-inner>p { padding-bottom:8px; color:#665a70; font-size:17px; line-height:1.75; }
    .blog-hero-compact { padding:75px 0 70px; }
    .blog-hero-compact h1 { max-width:900px; font-size:clamp(42px,5vw,68px); }
    .blog-back { display:inline-block; margin-bottom:28px; color:#766b7e; font-size:12px; font-weight:700; }
    .blog-back:hover { color:var(--wb-purple); }

    .blog-content { padding:105px 0 120px; }
    .blog-layout { display:grid; grid-template-columns:minmax(0,1fr) 320px; gap:70px; align-items:start; }
    .blog-section-heading { display:flex; align-items:end; justify-content:space-between; gap:30px; margin-bottom:38px; }
    .blog-section-heading span,.blog-side-title span,.blog-search-card>span { display:block; margin-bottom:7px; color:var(--wb-purple); font-size:10px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; }
    .blog-section-heading h2 { font-size:38px; }
    .blog-section-heading>p { color:#8a8091; font-size:12px; }
    .blog-grid { display:grid; grid-template-columns:1fr 1fr; gap:25px; }
    .blog-card { overflow:hidden; border:1px solid var(--wb-line); border-radius:20px; background:#fff; transition:.3s ease; }
    .blog-card:hover { transform:translateY(-5px); box-shadow:0 22px 45px rgba(33,20,47,.1); }
    .blog-card-image { position:relative; height:235px; display:block; overflow:hidden; background:var(--wb-lilac); }
    .blog-card-image img { width:100%; height:100%; object-fit:cover; transition:.45s ease; }
    .blog-card:hover .blog-card-image img { transform:scale(1.04); }
    .blog-card-image>span { position:absolute; left:16px; top:16px; padding:7px 11px; border-radius:20px; color:var(--wb-purple); background:rgba(255,255,255,.94); font-size:9px; font-weight:700; text-transform:uppercase; }
    .blog-card-body { padding:25px; }
    .blog-meta { display:flex; align-items:center; gap:9px; color:#938999; font-size:9px; font-weight:600; text-transform:uppercase; }
    .blog-meta i { width:3px; height:3px; border-radius:50%; background:var(--wb-orange); }
    .blog-card h2 { margin:14px 0 12px; font-size:23px; line-height:1.2; letter-spacing:-.035em; }
    .blog-card h2 a { color:inherit; }
    .blog-card p { min-height:65px; color:#706578; font-size:13px; line-height:1.65; }
    .blog-read { display:flex; justify-content:space-between; margin-top:22px; padding-top:18px; border-top:1px solid #eee8f2; color:var(--wb-purple); font-size:11px; font-weight:700; }
    .blog-read:hover { color:var(--wb-orange); }
    .blog-empty { padding:70px 30px; border:1px dashed #d8c9e5; border-radius:20px; text-align:center; background:var(--wb-cream); }
    .blog-empty>span { color:var(--wb-orange); font-size:28px; }
    .blog-empty h2 { margin:12px 0; font-size:28px; }
    .blog-empty p { color:#766b7e; }
    .blog-empty a { display:inline-block; margin-top:20px; color:var(--wb-purple); font-weight:700; }

    .blog-sidebar { position:sticky; top:110px; display:grid; gap:32px; }
    .blog-search-card { padding:28px; border-radius:20px; background:var(--wb-purple); color:#fff; }
    .blog-search-card>span { color:#e4cef8; }
    .blog-search-card h3 { margin-bottom:20px; font-size:24px; }
    .blog-search-card form { position:relative; }
    .blog-search-card input { width:100%; height:50px; padding:0 48px 0 15px; border:0; border-radius:10px; background:#fff; color:var(--wb-ink); font-size:12px; }
    .blog-search-card button { position:absolute; right:5px; top:5px; width:40px; height:40px; border:0; border-radius:8px; color:#fff; background:var(--wb-orange); font-size:20px; }
    .blog-side-section { padding-top:2px; }
    .blog-side-title { margin-bottom:17px; }
    .blog-side-title h3 { font-size:24px; }
    .blog-categories { border-top:1px solid var(--wb-line); }
    .blog-categories a { display:flex; align-items:center; justify-content:space-between; padding:14px 0; border-bottom:1px solid var(--wb-line); color:#625769; font-size:12px; font-weight:600; }
    .blog-categories a:hover { padding-left:5px; color:var(--wb-purple); }
    .blog-categories b { width:25px; height:25px; display:grid; place-items:center; border-radius:50%; color:var(--wb-purple); background:var(--wb-lilac); font-size:9px; }
    .blog-recent-list { display:grid; gap:14px; }
    .blog-recent-list>a { display:grid; grid-template-columns:72px 1fr; align-items:center; gap:13px; color:var(--wb-ink); }
    .blog-recent-list img { width:72px; height:62px; border-radius:10px; object-fit:cover; }
    .blog-recent-list small,.blog-recent-list strong { display:block; }
    .blog-recent-list small { margin-bottom:5px; color:#968b9c; font-size:8px; text-transform:uppercase; }
    .blog-recent-list strong { font-size:11px; line-height:1.35; }
    .blog-side-cta { padding:28px; border-radius:20px; color:#fff; background:var(--wb-ink); }
    .blog-side-cta>span { color:#d6c7e1; font-size:9px; letter-spacing:.1em; text-transform:uppercase; }
    .blog-side-cta h3 { margin:14px 0 25px; font-size:25px; line-height:1.18; }
    .blog-side-cta a { color:#fff; font-size:11px; font-weight:700; }

    .blog-pagination { display:flex; align-items:center; justify-content:space-between; gap:18px; margin-top:42px; padding-top:28px; border-top:1px solid var(--wb-line); }
    .blog-pagination>div { display:flex; gap:6px; }
    .blog-pagination a,.blog-pagination span { min-width:36px; height:36px; display:inline-flex; align-items:center; justify-content:center; padding:0 10px; border-radius:8px; color:#6e6376; font-size:10px; font-weight:700; }
    .blog-pagination a:hover,.blog-pagination .active { color:#fff; background:var(--wb-purple); }
    .blog-pagination .disabled { opacity:.4; }

    .article-header { padding:90px 0 75px; text-align:center; background:var(--wb-cream); }
    .article-header .blog-back { display:block; }
    .article-category { display:inline-block; margin-bottom:20px; padding:8px 13px; border-radius:20px; color:var(--wb-purple); background:var(--wb-lilac); font-size:9px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; }
    .article-header h1 { font-size:clamp(44px,5.5vw,72px); line-height:1.06; }
    .article-header>div>p { max-width:700px; margin:24px auto 0; color:#6d6275; font-size:17px; line-height:1.7; }
    .article-meta { display:flex; align-items:center; justify-content:center; gap:18px; margin-top:30px; color:#8a8091; font-size:10px; text-transform:uppercase; }
    .article-meta>i { width:4px; height:4px; border-radius:50%; background:var(--wb-orange); }
    .article-author { display:flex; align-items:center; gap:9px; text-align:left; text-transform:none; }
    .article-author>span { width:38px; height:38px; display:grid; place-items:center; border-radius:50%; color:#fff; background:var(--wb-purple); font-family:'Manrope'; font-weight:800; }
    .article-author strong,.article-author small { display:block; }
    .article-author strong { color:var(--wb-ink); font-size:10px; }
    .article-author small { margin-top:2px; font-size:8px; }
    .article-image { margin-top:60px; }
    .article-image img { width:100%; max-height:580px; border-radius:24px; object-fit:cover; box-shadow:0 24px 55px rgba(33,20,47,.12); }
    .article-layout { display:grid; grid-template-columns:55px minmax(0,1fr); gap:45px; padding-top:70px; padding-bottom:95px; }
    .article-share { position:sticky; top:120px; align-self:start; display:flex; flex-direction:column; align-items:center; gap:10px; }
    .article-share>span { margin-bottom:4px; color:#93899a; font-size:8px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; }
    .article-share a { width:38px; height:38px; display:grid; place-items:center; border:1px solid var(--wb-line); border-radius:50%; color:var(--wb-purple); font-size:11px; font-weight:700; }
    .article-share a:hover { color:#fff; background:var(--wb-purple); border-color:var(--wb-purple); }
    .article-prose { color:#4f4557; font-size:17px; line-height:1.9; }
    .article-prose p { margin:0 0 26px; }
    .article-prose h2,.article-prose h3 { margin:45px 0 18px; color:var(--wb-ink); line-height:1.2; }
    .article-prose h2 { font-size:34px; }
    .article-prose h3 { font-size:26px; }
    .article-prose ul,.article-prose ol { margin:0 0 28px; padding-left:24px; }
    .article-prose li { margin-bottom:10px; }
    .article-prose a { color:var(--wb-purple); text-decoration:underline; }
    .article-prose blockquote { margin:38px 0; padding:28px 32px; border-left:4px solid var(--wb-orange); border-radius:0 16px 16px 0; color:var(--wb-ink); background:var(--wb-cream); font-family:'Manrope'; font-size:22px; font-weight:600; line-height:1.5; }
    .article-end { margin-top:55px; padding:30px; border-radius:18px; text-align:center; background:var(--wb-ink); color:#fff; }
    .article-end>span { color:var(--wb-orange); font-size:20px; }
    .article-end p { margin:8px 0 16px; font-family:'Manrope'; font-size:19px; font-weight:700; }
    .article-end a { color:#d8b7f4; font-size:11px; font-weight:700; }

    .article-discussion { padding:95px 0 110px; background:var(--wb-cream); }
    .discussion-grid { width:min(1050px,calc(100% - 48px)); display:grid; grid-template-columns:1fr 400px; align-items:start; gap:80px; }
    .discussion-title>span,.comment-form-card>span { color:var(--wb-purple); font-size:9px; font-weight:700; letter-spacing:.13em; text-transform:uppercase; }
    .discussion-title h2,.comment-form-card h2 { margin-top:7px; font-size:32px; }
    .comment-list { margin-top:28px; }
    .comment-item { display:grid; grid-template-columns:46px 1fr; gap:15px; padding:23px 0; border-top:1px solid #dfd5e8; }
    .comment-avatar { width:46px; height:46px; display:grid; place-items:center; border-radius:50%; color:#fff; background:var(--wb-purple); font-family:'Manrope'; font-weight:700; }
    .comment-head { display:flex; justify-content:space-between; gap:20px; }
    .comment-head strong { font-size:12px; }
    .comment-head span { color:#948a9a; font-size:8px; text-transform:uppercase; }
    .comment-item p { margin-top:8px; color:#6e6376; font-size:13px; line-height:1.65; }
    .comment-empty { padding:28px 0; border-top:1px solid #dfd5e8; color:#756a7d; font-size:13px; }
    .comment-empty span { display:block; margin-bottom:8px; font-size:24px; }
    .comment-form-card { padding:34px; border-radius:22px; background:#fff; box-shadow:0 20px 45px rgba(33,20,47,.08); }
    .comment-form-card>p { margin:12px 0 24px; color:#786d80; font-size:12px; line-height:1.6; }
    .comment-form-card label { display:block; margin:15px 0 7px; color:#615668; font-size:10px; font-weight:700; }
    .comment-form-card input,.comment-form-card textarea { width:100%; border:1px solid #ded4e7; border-radius:10px; background:#fdfbff; color:var(--wb-ink); font:inherit; font-size:12px; }
    .comment-form-card input { height:48px; padding:0 14px; }
    .comment-form-card textarea { min-height:125px; padding:14px; resize:vertical; }
    .comment-form-card input:focus,.comment-form-card textarea:focus { border-color:var(--wb-purple); outline:0; box-shadow:0 0 0 3px rgba(96,38,158,.09); }
    .comment-form-card button { width:100%; min-height:50px; display:flex; align-items:center; justify-content:space-between; margin-top:18px; padding:0 18px; border:0; border-radius:10px; color:#fff; background:var(--wb-purple); font-size:11px; font-weight:700; }

    @media(max-width:991px) {
        .blog-hero-inner { grid-template-columns:1fr; gap:30px; }
        .blog-layout { grid-template-columns:1fr; }
        .blog-sidebar { position:static; grid-template-columns:1fr 1fr; }
        .blog-search-card,.blog-side-cta { min-height:220px; }
        .discussion-grid { grid-template-columns:1fr; gap:50px; }
    }
    @media(max-width:767px) {
        .blog-container,.article-container,.discussion-grid { width:min(100% - 32px,1180px); }
        .blog-hero { padding:70px 0 65px; }
        .blog-hero h1 { font-size:45px; }
        .blog-content { padding:75px 0 85px; }
        .blog-layout { gap:55px; }
        .blog-grid,.blog-sidebar { grid-template-columns:1fr; }
        .blog-card-image { height:220px; }
        .blog-section-heading { align-items:flex-start; flex-direction:column; }
        .blog-pagination>div { display:none; }
        .article-header { padding:65px 0 60px; }
        .article-header h1 { font-size:42px; }
        .article-header>div>p { font-size:15px; }
        .article-meta { flex-wrap:wrap; }
        .article-meta>i { display:none; }
        .article-author { width:100%; justify-content:center; }
        .article-image { margin-top:35px; }
        .article-image img { min-height:280px; }
        .article-layout { grid-template-columns:1fr; gap:30px; padding-top:45px; padding-bottom:70px; }
        .article-share { position:static; flex-direction:row; justify-content:center; }
        .article-share>span { margin:0 5px 0 0; }
        .article-prose { font-size:16px; }
        .article-discussion { padding:75px 0; }
        .comment-form-card { padding:25px; }
    }
</style>
