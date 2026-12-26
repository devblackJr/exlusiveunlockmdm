<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="Professional FRP bypass and Fastboot-to-EDL tools. Fast, secure and built for technicians.">
<meta name="theme-color" content="#0b1714">
<title>{{ $siteTitle ?? config('app.name', 'ExclusiveUnlock') }}</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

<style>
:root{
    --p:#0f7d68; --p-dk:#0b6655; --p-lt:rgba(15,125,104,.08); --accent:#2cc9aa;
    --bg:#f6f5f1; --surface:#fff; --surface-2:#faf9f6;
    --line:#e6e3db; --line-lt:#efede7;
    --ink:#17211e; --ink-2:#4d5955; --muted:#5c6763;
    --dark:#0b1714; --btn-ink:#fff;
    --shadow:0 1px 2px rgba(23,33,30,.04),0 4px 12px -6px rgba(23,33,30,.08);
    --shadow-lg:0 1px 2px rgba(23,33,30,.04),0 24px 40px -24px rgba(23,33,30,.28);
    --ok:#15803d; --warn:#b45309;
}
@media (prefers-color-scheme:dark){
    :root{
        --p:#2cc9aa; --p-dk:#1abb9c; --p-lt:rgba(44,201,170,.12);
        --bg:#0c1513; --surface:#131e1b; --surface-2:#101a17;
        --line:rgba(255,255,255,.09); --line-lt:rgba(255,255,255,.05);
        --ink:#e8eeeb; --ink-2:#b9c4c0; --muted:#9aa8a3; --btn-ink:#08201b;
        --shadow:0 4px 12px -6px rgba(0,0,0,.5); --shadow-lg:0 24px 40px -24px rgba(0,0,0,.7);
        --ok:#4ade80; --warn:#fbbf24;
        color-scheme:dark;
    }
}
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:80px}
body{margin:0;background:var(--bg);color:var(--ink);font-family:'Instrument Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;font-size:15px;line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:hidden}
a{text-decoration:none}
h1,h2,h3,h4{font-family:inherit}
img{max-width:100%;height:auto}
:focus-visible{outline:2px solid var(--p);outline-offset:2px}
::selection{background:rgba(15,125,104,.28)}
.skip-link{position:absolute;left:12px;top:-60px;z-index:100;padding:8px 14px;border-radius:8px;background:var(--accent);color:#08201b;font-weight:600;transition:top .15s}
.skip-link:focus{top:12px;color:#08201b}

/* ── Navbar ── */
.nav-eu{position:fixed;inset:0 0 auto 0;z-index:50;height:66px;display:flex;align-items:center;transition:background .25s,border-color .25s,backdrop-filter .25s;border-bottom:1px solid transparent}
.nav-eu.scrolled{background:rgba(11,23,20,.82);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border-color:rgba(255,255,255,.08)}
.nav-eu .container{display:flex;align-items:center;justify-content:space-between;gap:16px}
.brand{display:flex;align-items:center;gap:10px;color:#fff;font-weight:600;font-size:1.05rem;letter-spacing:-.01em}
.brand:hover{color:#fff}
.brand img{display:block;width:auto;max-width:250px;max-height:40px}
.nav-links{display:flex;align-items:center;gap:6px;margin:0;padding:0;list-style:none}
.nav-links a{display:inline-flex;align-items:center;height:36px;padding:0 13px;border-radius:8px;color:#b9c9c3;font-size:.86rem;font-weight:500;transition:background .15s,color .15s}
.nav-links a:hover{background:rgba(255,255,255,.07);color:#fff}
.nav-links a.cta{background:linear-gradient(180deg,#34d9b8,#1fb99b);color:#08201b;font-weight:600;margin-inline-start:6px}
.nav-links a.cta:hover{filter:brightness(1.06);color:#08201b}
.nav-toggle{display:none;width:38px;height:38px;border:1px solid rgba(255,255,255,.18);border-radius:8px;background:transparent;color:#fff}
@media (max-width:767.98px){
    .nav-toggle{display:grid;place-items:center}
    .nav-links{position:absolute;inset:66px 0 auto 0;flex-direction:column;align-items:stretch;gap:2px;padding:10px 16px 16px;background:rgba(11,23,20,.97);border-bottom:1px solid rgba(255,255,255,.08);display:none}
    .nav-links.open{display:flex}
    .nav-links a{height:42px}
    .nav-links a.cta{margin:6px 0 0;justify-content:center}
}

/* ── Hero ── */
.hero{position:relative;overflow:hidden;min-height:760px;display:flex;align-items:center;padding:145px 0 100px;color:#dfe9e5;
    background:
      radial-gradient(900px 500px at 0% 0%,rgba(44,201,170,.18),transparent 60%),
      radial-gradient(700px 500px at 100% 100%,rgba(15,125,104,.32),transparent 60%),
      var(--dark)}
.hero::before{content:"";position:absolute;inset:0;pointer-events:none;opacity:.5;
    background-image:radial-gradient(rgba(255,255,255,.09) 1px,transparent 1px);background-size:22px 22px;
    -webkit-mask-image:linear-gradient(180deg,#000 0%,transparent 80%);mask-image:linear-gradient(180deg,#000 0%,transparent 80%)}
.hero .container{position:relative;z-index:1}
.hero-tag{display:inline-flex;align-items:center;gap:9px;padding:6px 14px;margin-bottom:24px;border:1px solid rgba(44,201,170,.35);border-radius:999px;background:rgba(44,201,170,.1);color:var(--accent);font-size:.72rem;font-weight:600;letter-spacing:.07em;text-transform:uppercase}
.live{width:7px;height:7px;border-radius:50%;background:#4ade80;box-shadow:0 0 0 4px rgba(74,222,128,.15);animation:pulse 1.8s infinite}
@keyframes pulse{50%{box-shadow:0 0 0 7px rgba(74,222,128,0);opacity:.65}}
.hero h1{margin:0 0 18px;color:#fff;font-weight:600;font-size:clamp(2.8rem,6.5vw,5.2rem);line-height:1.05;letter-spacing:-.035em}
.hero h1 em{font-style:normal;background:linear-gradient(90deg,#5eead4,#2cc9aa);-webkit-background-clip:text;background-clip:text;color:transparent}
.hero-type{min-height:34px;margin-bottom:16px;color:var(--accent);font-size:1.1rem;font-weight:600}
.tcur{display:inline-block;width:2px;height:1em;margin-left:2px;vertical-align:middle;background:var(--accent);animation:blink .8s step-end infinite}
@keyframes blink{50%{opacity:0}}
.hero p.desc{max-width:490px;margin:0 0 30px;color:#9fb1aa;font-size:1rem;line-height:1.8}
.hbtns{display:flex;flex-wrap:wrap;gap:12px}
.hbtn-p,.hbtn-s{display:inline-flex;align-items:center;justify-content:center;gap:9px;height:46px;padding:0 22px;border-radius:10px;font-size:.88rem;font-weight:600;transition:transform .15s,box-shadow .2s,background .2s,border-color .2s}
.hbtn-p{color:#08201b;background:linear-gradient(180deg,#34d9b8,#1fb99b);box-shadow:0 10px 22px -10px rgba(44,201,170,.8)}
.hbtn-p:hover{color:#08201b;transform:translateY(-2px);filter:brightness(1.05)}
.hbtn-s{color:#dfe9e5;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.14)}
.hbtn-s:hover{color:#fff;border-color:var(--accent);background:rgba(44,201,170,.1);transform:translateY(-2px)}
.hero-right{min-height:430px;display:flex;align-items:center;justify-content:center;position:relative}
.hero-right img{width:250px;height:250px;object-fit:contain;position:relative;z-index:3;filter:drop-shadow(0 24px 30px rgba(0,0,0,.45));animation:float 5s ease-in-out infinite}
@keyframes float{50%{transform:translateY(-12px)}}
.hero-glow-bg{position:absolute;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(44,201,170,.28),transparent 68%);filter:blur(8px)}
.hero-ring{position:absolute;width:330px;height:330px;border:1px solid rgba(255,255,255,.14);border-radius:50%;animation:rotate 22s linear infinite}
.hero-ring::after{content:'';position:absolute;top:35px;left:16px;width:9px;height:9px;border-radius:50%;background:var(--accent);box-shadow:0 0 0 5px rgba(44,201,170,.15)}
.hero-ring-2{width:410px;height:410px;border-style:dashed;border-color:rgba(44,201,170,.25);animation-duration:35s;animation-direction:reverse}
.hero-ring-2::after{top:80px;left:auto;right:13px;background:#5eead4}
@keyframes rotate{to{transform:rotate(360deg)}}

/* ── Section heads ── */
.section-head{margin-bottom:44px}
.section-tag{display:inline-block;margin-bottom:12px;padding:3px 12px;border:1px solid rgba(15,125,104,.3);border-radius:999px;background:var(--p-lt);color:var(--p);font-size:.7rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase}
.section-head h2{margin:0 0 10px;color:var(--ink);font-weight:600;font-size:clamp(1.8rem,3.5vw,2.6rem);line-height:1.2;letter-spacing:-.025em}
.section-head p{max-width:500px;margin:0;color:var(--muted);font-size:.95rem;line-height:1.75}
.section-head.text-center p{margin-inline:auto}
.section-line{width:42px;height:3px;margin-top:18px;border-radius:10px;background:linear-gradient(90deg,var(--p),var(--accent))}
.section-head.text-center .section-line{margin-inline:auto}

/* ── Cards ── */
.dl-sec{padding:100px 0;background:var(--bg)}
.dcard{height:100%;display:flex;flex-direction:column;padding:24px;position:relative;overflow:hidden;background:var(--surface);border:1px solid var(--line);border-radius:14px;box-shadow:var(--shadow);transition:transform .25s,border-color .25s,box-shadow .25s}
.dcard::before{content:'';position:absolute;inset:0 0 auto 0;height:3px;background:linear-gradient(90deg,var(--p),var(--accent));transform:scaleX(0);transform-origin:left;transition:transform .3s}
.dcard:hover{transform:translateY(-4px);border-color:var(--p);box-shadow:var(--shadow-lg)}
.dcard:hover::before{transform:scaleX(1)}
.dc-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:18px}
.dc-icon,.fic{display:flex;align-items:center;justify-content:center;color:var(--p);background:var(--p-lt)}
.dc-icon{width:48px;height:48px;border-radius:12px;font-size:1.1rem;transition:background .2s,color .2s}
.dcard:hover .dc-icon{color:#08201b;background:var(--accent)}
.dc-badge{padding:4px 10px;border:1px solid currentColor;border-radius:999px;font-size:.65rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;background:rgba(0,0,0,.03);opacity:.85}
.dc-badge-new{color:var(--ok)}.dc-badge-top{color:var(--warn)}.dc-badge-pro{color:var(--p)}
@media (prefers-color-scheme:dark){.dc-badge{background:rgba(255,255,255,.05)}}
.dc-name{margin:0 0 8px;color:var(--ink);font-weight:600;font-size:1.05rem;overflow-wrap:anywhere}
.dc-desc{flex:1;margin:0 0 18px;color:var(--muted);font-size:.85rem;line-height:1.7}
.dc-meta{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:18px}
.dc-chip{display:inline-flex;align-items:center;gap:6px;padding:4px 9px;border:1px solid var(--line);border-radius:999px;color:var(--ink-2);background:var(--surface-2);font-size:.7rem;font-weight:500}
.dc-chip i{color:var(--p);font-size:.65rem}
.dc-foot{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:auto;padding-top:15px;border-top:1px solid var(--line-lt)}
.dc-size{color:var(--muted);font-size:.75rem}
.dc-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;height:36px;padding:0 15px;border-radius:8px;color:var(--btn-ink);background:var(--p);font-size:.78rem;font-weight:600;white-space:nowrap;transition:background .2s,transform .15s}
.dc-btn:hover{background:var(--p-dk);transform:translateY(-1px);color:var(--btn-ink)}
.dc-btn[aria-disabled="true"]{opacity:.5;pointer-events:none;cursor:not-allowed}
.dl-empty{padding:60px 25px;text-align:center;border:2px dashed var(--line);border-radius:14px;background:var(--surface);color:var(--muted)}
.dl-empty i{margin-bottom:15px;color:var(--p);font-size:2.4rem;opacity:.7}
.dl-empty h3{color:var(--ink);font-weight:600;font-size:1.2rem}

/* ── Stats ── */
.stats{padding:64px 0;background:var(--surface);border-block:1px solid var(--line)}
.stat{padding:15px;text-align:center;position:relative}
.stat+.stat::before{content:'';position:absolute;top:20%;bottom:20%;left:0;width:1px;background:var(--line)}
.stat-n{margin-bottom:6px;font-weight:600;font-size:2.4rem;letter-spacing:-.03em;background:linear-gradient(90deg,var(--p),var(--accent));-webkit-background-clip:text;background-clip:text;color:transparent;font-variant-numeric:tabular-nums}
.stat-l{color:var(--muted);font-size:.72rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase}

/* ── Services ── */
.srv{padding:100px 0;background:var(--bg)}
.pop-tabs{display:flex;gap:8px;flex-wrap:wrap;justify-content:center;margin:0 0 28px;padding:0;list-style:none;border:0}
.pop-tabs .nav-link{border:1px solid var(--line);border-radius:999px;padding:8px 18px;color:var(--ink-2);background:var(--surface);font-size:.82rem;font-weight:600;transition:all .15s}
.pop-tabs .nav-link:hover{border-color:var(--p);color:var(--p)}
.pop-tabs .nav-link.active{color:var(--btn-ink);background:var(--p);border-color:var(--p)}
.sk{height:170px;border-radius:14px;background:var(--surface);border:1px solid var(--line);animation:sk 1.1s ease-in-out infinite alternate}
@keyframes sk{to{opacity:.45}}
.srv-empty{padding:40px;text-align:center;color:var(--muted)}

/* ── Features ── */
.feat{padding:100px 0;background:var(--surface);border-top:1px solid var(--line)}
.frow{display:flex;align-items:center;gap:16px;height:calc(100% - 10px);margin-bottom:10px;padding:18px;border:1px solid transparent;border-radius:12px;transition:background .2s,border-color .2s,box-shadow .2s}
.frow:hover{background:var(--surface-2);border-color:var(--line);box-shadow:var(--shadow)}
.fic{width:46px;height:46px;min-width:46px;border-radius:12px;font-size:1.05rem;transition:background .2s,color .2s}
.frow:hover .fic{color:#08201b;background:var(--accent)}
.frow h3{margin:0 0 4px;color:var(--ink);font-size:.95rem;font-weight:600}
.frow p{margin:0;color:var(--muted);font-size:.82rem;line-height:1.6}

/* ── Announcements (solo lectura) ── */
.ann{padding:80px 0;background:var(--bg);border-top:1px solid var(--line)}
.announcement-feed{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;align-items:start}
@media(max-width:991.98px){.announcement-feed{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:575.98px){.announcement-feed{grid-template-columns:1fr}}
.announcement-entry{display:flex;flex-direction:column;gap:8px;padding:14px;position:relative;overflow:hidden;background:var(--surface);border:1px solid var(--line);border-radius:12px;box-shadow:var(--shadow);transition:transform .25s,border-color .25s,box-shadow .25s}
.announcement-entry:hover{transform:translateY(-3px);border-color:var(--p);box-shadow:var(--shadow-lg)}
.announcement-entry::before{content:'';position:absolute;inset:0 0 auto 0;height:3px;background:linear-gradient(90deg,var(--p),var(--accent));transform:scaleX(0);transform-origin:left;transition:transform .3s}
.announcement-entry:hover::before{transform:scaleX(1)}
.announcement-date{flex:0 0 auto;align-self:flex-start;display:flex;flex-direction:row;align-items:baseline;gap:5px;padding:3px 10px;border-radius:8px;background:var(--p-lt);color:var(--p);text-align:center;line-height:1.1}
.announcement-date .day{font-size:.9rem;font-weight:700;letter-spacing:-.02em}
.announcement-date .month{font-size:.6rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;opacity:.85}
.announcement-content{flex:1;min-width:0}
.announcement-content header{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:2px}
.announcement-content h3{margin:0;color:var(--ink);font-weight:600;font-size:.88rem;letter-spacing:-.01em}
.badge-new{padding:2px 7px;border:1px solid currentColor;border-radius:999px;color:var(--ok);background:rgba(0,0,0,.03);font-size:.58rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase}
@media (prefers-color-scheme:dark){.badge-new{background:rgba(255,255,255,.05)}}
.item-meta{margin:0 0 6px;color:var(--muted);font-size:.7rem}
.announcement-body{color:var(--ink-2);font-size:.76rem;line-height:1.6;overflow-wrap:anywhere}
.announcement-body.is-collapsible{max-height:4.8em;overflow:hidden;position:relative;transition:max-height .35s ease;-webkit-mask-image:linear-gradient(180deg,#000 60%,transparent);mask-image:linear-gradient(180deg,#000 60%,transparent)}
.announcement-body.is-collapsible.expanded{max-height:none;-webkit-mask-image:none;mask-image:none}
.ann-toggle{display:none;align-items:center;gap:6px;margin-top:6px;padding:0;border:0;background:none;color:var(--p);font-size:.74rem;font-weight:600;cursor:pointer}
.ann-toggle:hover{color:var(--p-dk);text-decoration:underline}
.ann-toggle i{font-size:.65rem;transition:transform .2s}
.ann-toggle[aria-expanded="true"] i{transform:rotate(180deg)}
.ann-toggle.show{display:inline-flex}
.announcement-pager{margin-top:28px;display:flex;justify-content:center}
.announcement-pager .page-link{color:var(--p);background:var(--surface);border-color:var(--line)}
.announcement-pager .page-item.active .page-link{color:var(--btn-ink);background:var(--p);border-color:var(--p)}
.announcement-pager .page-item.disabled .page-link{color:var(--muted);background:var(--surface-2)}
@media(max-width:575.98px){
    .announcement-entry{padding:12px}
}

/* ── Footer ── */
.foot{position:relative;padding:64px 0 0;background:var(--dark);color:#9fb1aa;font-size:.85rem;overflow:hidden}
.foot::before{content:"";position:absolute;inset:0 0 auto 0;height:1px;background:linear-gradient(90deg,transparent,var(--accent),transparent);opacity:.5}
.foot::after{content:"";position:absolute;inset:auto 0 0 0;height:260px;pointer-events:none;background:radial-gradient(600px 260px at 50% 120%,rgba(44,201,170,.14),transparent 70%)}
.foot .container{position:relative;z-index:1}
.foot-grid{display:grid;grid-template-columns:1.6fr 1fr 1fr 1.2fr;gap:36px;padding-bottom:44px}
@media(max-width:991.98px){.foot-grid{grid-template-columns:1fr 1fr;gap:30px}}
@media(max-width:575.98px){.foot-grid{grid-template-columns:1fr;gap:26px;text-align:center}}
.foot-brand .brand{display:inline-flex;margin-bottom:16px}
.foot-brand .brand img{max-width:230px}
.foot-brand p{max-width:300px;margin:0 0 18px;color:#8fa39c;font-size:.83rem;line-height:1.75}
@media(max-width:575.98px){.foot-brand p{margin-inline:auto}}
.foot-social{display:flex;gap:9px;margin:0;padding:0;list-style:none}
@media(max-width:575.98px){.foot-social{justify-content:center}}
.foot-social a{display:grid;place-items:center;width:36px;height:36px;border:1px solid rgba(255,255,255,.12);border-radius:9px;color:#b9c9c3;font-size:.9rem;transition:background .2s,color .2s,border-color .2s,transform .15s}
.foot-social a:hover{color:#08201b;background:var(--accent);border-color:var(--accent);transform:translateY(-2px)}
.foot-col h2{margin:0 0 16px;color:#fff;font-size:.78rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase}
.foot-col ul{margin:0;padding:0;list-style:none}
.foot-col li{margin-bottom:10px}
.foot-col a{color:#9fb1aa;font-size:.83rem;transition:color .15s,padding-left .15s}
.foot-col a:hover{color:var(--accent);padding-left:4px}
@media(max-width:575.98px){.foot-col a:hover{padding-left:0}}
.foot-contact li{display:flex;align-items:flex-start;gap:10px;color:#9fb1aa;font-size:.83rem;line-height:1.6}
.foot-contact i{margin-top:3px;color:var(--accent);font-size:.8rem;width:14px;text-align:center}
.foot-contact a:hover{padding-left:0}
.foot-badge{display:inline-flex;align-items:center;gap:8px;margin-top:16px;padding:6px 13px;border:1px solid rgba(44,201,170,.3);border-radius:999px;background:rgba(44,201,170,.08);color:var(--accent);font-size:.7rem;font-weight:600;letter-spacing:.05em;text-transform:uppercase}
.foot-bottom{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;padding:20px 0;border-top:1px solid rgba(255,255,255,.08);color:#7f938c;font-size:.78rem}
.foot-bottom a{color:#9fb1aa}
.foot-bottom a:hover{color:#fff}
.foot-legal{display:flex;flex-wrap:wrap;gap:18px;margin:0;padding:0;list-style:none}
@media(max-width:767.98px){.foot-bottom{justify-content:center;text-align:center}.foot-legal{justify-content:center;gap:14px}}

@media(max-width:991.98px){
    .hero-right img{width:220px;height:220px}.hero-ring{width:290px;height:290px}.hero-ring-2{width:355px;height:355px}
}
@media(max-width:767.98px){
    .hero{min-height:auto;padding:125px 0 70px;text-align:center}
    .hero p.desc{margin:0 auto 25px}.hbtns{justify-content:center}
    .hero-right{min-height:330px;margin-top:10px}.hero-right img{width:175px;height:175px}
    .hero-ring{width:235px;height:235px}.hero-ring-2{width:285px;height:285px}
    .stat+.stat::before{display:none}
    .frow{align-items:flex-start}
    .dc-foot{align-items:stretch;flex-direction:column}.dc-btn{width:100%}
    .dl-sec,.srv,.feat,.ann{padding:72px 0}
}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
</style>
</head>
<body>

@php
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Str;

    $siteName = $siteTitle ?? config('app.name', 'ExclusiveUnlock');
    $siteLogo = $siteLogo ?? asset('resource/logo.png');

    // Devuelve la ruta si existe; si no, el valor de respaldo (evita RouteNotFoundException).
    $r = fn (string $name, array $params = [], ?string $fallback = '#') =>
        Route::has($name) ? route($name, $params, false) : $fallback;

    $homeUrl   = $r('home', [], '/');
    $loginUrl  = $r('login', [], '/login');
    $statusUrl = $r('serverstatus');

    // Un solo dashboard para cualquier usuario autenticado.
    $dashboardUrl = auth()->check() ? $r('user.dashboard', [], $homeUrl) : null;

    // Endpoint de las pestañas de servicios: el del controlador o, si no llega, la ruta.
    $homeDataUrl = $homeDataUrl ?? $r('fetch_homepage_data', [], null);

   

    $siteHost = parse_url(config('app.url'), PHP_URL_HOST) ?: request()->getHost();
@endphp

<a class="skip-link" href="#downloads">Skip to content</a>

{{-- ============ NAVBAR ============ --}}
<nav class="nav-eu" id="nav" aria-label="Main navigation">
    <div class="container">
        <a class="brand" href="{{ $homeUrl }}" aria-label="{{ $siteName }}">
            <img src="{{ $siteLogo }}" alt="{{ $siteName }}" width="160" height="32" loading="eager" decoding="async">
        </a>
        <button class="nav-toggle" id="navToggle" type="button" aria-label="Toggle menu" aria-controls="navLinks" aria-expanded="false"><i class="fas fa-bars" aria-hidden="true"></i></button>
        <ul class="nav-links" id="navLinks">
            <li><a href="#downloads">Downloads</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#announcements">Announcements</a></li>
            <li><a href="{{ $statusUrl }}">Status</a></li>
            @if($dashboardUrl)
                <li><a href="{{ $dashboardUrl }}" class="cta">Dashboard</a></li>
            @else
                <li><a href="{{ $loginUrl }}" class="cta">Log in</a></li>
            @endif
        </ul>
    </div>
</nav>

<main>
{{-- ============ HERO ============ --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7" data-aos="fade-up" data-aos-duration="800">
                <div class="hero-tag"><span class="live" aria-hidden="true"></span> All Systems Operational</div>
                <h1>{{ $siteName }}<br><em>Tool</em></h1>
                <div class="hero-type" aria-live="off"><span id="typed">FRP Removal Solutions</span><span class="tcur" aria-hidden="true"></span></div>
                <p class="desc">The most trusted solution for FRP bypass and Fastboot-to-EDL conversion. Built for professionals who demand reliability, speed, and security.</p>
                <div class="hbtns">
                    <a href="#downloads" class="hbtn-p"><i class="fas fa-download" aria-hidden="true"></i> Download Tool</a>
                    <a href="{{ $statusUrl }}" class="hbtn-s"><i class="fas fa-chart-line" aria-hidden="true"></i> Live Status</a>
                </div>
            </div>
            <div class="col-lg-5" data-aos="fade-up" data-aos-duration="800" data-aos-delay="150">
                <div class="hero-right" aria-hidden="true">
                    <div class="hero-glow-bg"></div><div class="hero-ring"></div><div class="hero-ring hero-ring-2"></div>
                    <img src="{{ $siteLogo }}" alt="" onerror="this.style.display='none'" loading="eager">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ DOWNLOADS ============ --}}
<section class="dl-sec" id="downloads">
    <div class="container">
        <div class="section-head" data-aos="fade-up">
            <span class="section-tag">Downloads</span>
            <h2>Get {{ $siteName }}</h2>
            <p>Every build tested, verified, and ready for production.</p>
            <div class="section-line"></div>
        </div>
        @if(isset($savedTools) && count($savedTools))
            @php
                $badges = [['class'=>'dc-badge-new','text'=>'New'],['class'=>'dc-badge-top','text'=>'Popular'],['class'=>'dc-badge-pro','text'=>'Pro']];
                $descriptions = ['Official release with the latest features and security improvements. Recommended for all users.','Battle-tested build with proven stability. Perfect for production environments.','Advanced toolkit with extended capabilities for power users and professionals.'];
            @endphp
            <div class="row g-4">
                @foreach($savedTools as $index => $tool)
                    @php
                        $isFile = strtolower((string) data_get($tool, 'type', 'file')) === 'file';
                        $toolPath = trim((string) data_get($tool, 'path', ''));
                        if ($toolPath === '' || $toolPath === '#') {
                            $toolUrl = '#';
                        } elseif (Str::startsWith($toolPath, ['http://', 'https://', '//'])) {
                            $toolUrl = $toolPath;
                        } else {
                            $toolUrl = asset(ltrim($toolPath, '/'));
                        }
                        $badge = $badges[$index % 3];
                        $icon  = $isFile ? 'fa-download' : 'fa-arrow-up-right-from-square';
                    @endphp
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 80 }}">
                        <article class="dcard">
                            <div class="dc-top"><div class="dc-icon"><i class="fas {{ $icon }}" aria-hidden="true"></i></div><span class="dc-badge {{ $badge['class'] }}">{{ $badge['text'] }}</span></div>
                            <h3 class="dc-name">{{ data_get($tool, 'name', 'Untitled tool') }}</h3>
                            <p class="dc-desc">{{ $descriptions[$index % 3] }}</p>
                            <div class="dc-meta">
                                <span class="dc-chip"><i class="fas fa-desktop" aria-hidden="true"></i> Windows</span>
                                <span class="dc-chip"><i class="fas fa-shield-halved" aria-hidden="true"></i> Verified</span>
                                <span class="dc-chip"><i class="fas fa-circle-check" aria-hidden="true"></i> Clean</span>
                            </div>
                            <div class="dc-foot">
                                <span class="dc-size"><i class="fas fa-file me-1" aria-hidden="true"></i> {{ $isFile ? 'Downloadable file' : 'External resource' }}</span>
                                <a href="{{ $toolUrl }}" class="dc-btn"
                                   @if($toolUrl === '#') aria-disabled="true" tabindex="-1"
                                   @elseif($isFile) download
                                   @else target="_blank" rel="noopener noreferrer" @endif>
                                   <i class="fas {{ $icon }}" aria-hidden="true"></i> {{ $isFile ? 'Download' : 'Open' }}
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @else
            <div class="dl-empty" data-aos="fade-up">
                <i class="fas fa-box-open d-block" aria-hidden="true"></i>
                <h3>Tools Coming Soon</h3>
                <p class="mb-0">We're preparing something extraordinary. Stay tuned.</p>
            </div>
        @endif
    </div>
</section>

{{-- ============ STATS ============ --}}
<section class="stats" aria-label="Platform statistics">
    <div class="container"><div class="row">
        <div class="col-6 col-md-3" data-aos="fade-up"><div class="stat"><div class="stat-n" data-count="50000">50,000</div><div class="stat-l">Active Users</div></div></div>
        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="80"><div class="stat"><div class="stat-n" data-count="100000">100,000</div><div class="stat-l">Devices Unlocked</div></div></div>
        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="160"><div class="stat"><div class="stat-n" data-count="150">150</div><div class="stat-l">Countries</div></div></div>
        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="240"><div class="stat"><div class="stat-n">24/7</div><div class="stat-l">Premium Support</div></div></div>
    </div></div>
</section>

{{-- ============ SERVICES ============ --}}
<section class="srv" id="services">
    <div class="container">
        <div class="section-head text-center" data-aos="fade-up">
            <span class="section-tag">Services</span>
            <h2>What We Do Best</h2>
            <p>Pick a service type and order in seconds.</p>
            <div class="section-line"></div>
        </div>

        <div class="mt-5 pt-3 page-top-info-loader" aria-hidden="true">
            <div class="row g-4">@for ($i = 0; $i < 6; $i++)<div class="col-lg-4 col-md-6"><div class="sk"></div></div>@endfor</div>
        </div>
        <div class="mt-5 pt-3 service-tab" style="display:none">
            <ul class="nav pop-tabs" role="tablist">
                <li class="nav-item" role="presentation"><button class="nav-link active" id="hot-tab" data-bs-toggle="tab" data-bs-target="#hot-tab-pane" type="button" role="tab" aria-controls="hot-tab-pane" aria-selected="true">Hot</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="trending-tab" data-bs-toggle="tab" data-bs-target="#trending-tab-pane" type="button" role="tab" aria-controls="trending-tab-pane" aria-selected="false">Trending</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="recent-tab" data-bs-toggle="tab" data-bs-target="#recent-tab-pane" type="button" role="tab" aria-controls="recent-tab-pane" aria-selected="false">Recent</button></li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="hot-tab-pane" role="tabpanel" aria-labelledby="hot-tab"><div class="row g-4" id="hot-services"></div></div>
                <div class="tab-pane fade" id="trending-tab-pane" role="tabpanel" aria-labelledby="trending-tab"><div class="row g-4" id="trending-services"></div></div>
                <div class="tab-pane fade" id="recent-tab-pane" role="tabpanel" aria-labelledby="recent-tab"><div class="row g-4" id="recent-services"></div></div>
            </div>
        </div>
    </div>
</section>

{{-- ============ FEATURES ============ --}}
<section class="feat" id="features">
    <div class="container">
        <div class="section-head" data-aos="fade-up">
            <span class="section-tag">Why {{ $siteName }}</span>
            <h2>The Advantage</h2>
            <p>What sets us apart from everything else.</p>
            <div class="section-line"></div>
        </div>
        <div class="row">
            @foreach ([
                ['fa-bolt','Lightning Fast','Efficient tools designed to reduce waiting time.'],
                ['fa-shield-halved','Security Focused','Carefully maintained software and a security-conscious workflow.'],
                ['fa-headset','Support','Help and guidance for technicians and platform users.'],
                ['fa-trophy','Professional Tools','Purpose-built utilities for everyday device servicing tasks.'],
                ['fa-rotate','Regular Updates','Ongoing improvements and compatibility updates.'],
                ['fa-tags','Fair Pricing','Professional features with straightforward access options.'],
            ] as $i => $f)
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="{{ ($i % 2) * 60 }}">
                <div class="frow"><div class="fic"><i class="fas {{ $f[0] }}" aria-hidden="true"></i></div><div><h3>{{ $f[1] }}</h3><p>{{ $f[2] }}</p></div></div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ ANNOUNCEMENTS (SOLO LECTURA) ============ --}}
<section class="ann" id="announcements">
    <div class="container">
        <div class="section-head" data-aos="fade-up">
            <span class="section-tag">Announcements</span>
            <h2>Latest News</h2>
            <p>Updates, releases and important notices from the team.</p>
            <div class="section-line"></div>
        </div>

        @if(isset($announcements) && $announcements->count())
            <div class="announcement-feed">
                @foreach($announcements as $announcement)
                    @php $created = $announcement->created_at; @endphp
                    <article class="announcement-entry" id="announcement-{{ $announcement->id }}" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 60 }}">
                        <div class="announcement-date" aria-hidden="true">
                            <span class="day">{{ $created->format('d') }}</span>
                            <span class="month">{{ $created->translatedFormat('M') }}</span>
                        </div>
                        <div class="announcement-content">
                            <header>
                                <h3>{{ $announcement->title }}</h3>
                                @if($created->gt(now()->subDays(7)))
                                    <span class="badge-new">New</span>
                                @endif
                            </header>
                            <p class="item-meta"><time datetime="{{ $created->toIso8601String() }}">{{ $created->diffForHumans() }}</time></p>
                            {{-- Texto escapado (seguro). Si necesitas HTML enriquecido, sanitízalo con mews/purifier antes de usar {!! !!}. --}}
                            <div class="announcement-body" id="ann-body-{{ $announcement->id }}">{!! nl2br(e($announcement->body)) !!}</div>
                            <button type="button" class="ann-toggle" aria-expanded="false" aria-controls="ann-body-{{ $announcement->id }}" data-more="Read more" data-less="Show less"><span>Read more</span> <i class="fas fa-chevron-down" aria-hidden="true"></i></button>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($announcements->hasPages())
                <nav class="announcement-pager" aria-label="Announcements pagination">
                    {{ $announcements->links('pagination::bootstrap-5') }}
                </nav>
            @endif
        @else
            <div class="dl-empty" data-aos="fade-up">
                <i class="fas fa-bullhorn d-block" aria-hidden="true"></i>
                <h3>No announcements yet</h3>
                <p class="mb-0">Check back soon for updates.</p>
            </div>
        @endif
    </div>
</section>
</main>

{{-- ============ FOOTER ============ --}}
<footer class="foot">
    <div class="container">
        <div class="foot-grid">

            <div class="foot-brand">
                <a class="brand" href="{{ $homeUrl }}" aria-label="{{ $siteName }}">
                    <img src="{{ $siteLogo }}" alt="{{ $siteName }}" width="150" height="26" loading="lazy" decoding="async">
                </a>
                <p>The most trusted solution for FRP bypass and Fastboot-to-EDL conversion. Built for professionals who demand reliability, speed and security.</p>
                <ul class="foot-social" aria-label="Social media">
                    <li><a href="#" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a></li>
                    <li><a href="#" aria-label="Telegram"><i class="fab fa-telegram-plane" aria-hidden="true"></i></a></li>
                    <li><a href="#" aria-label="YouTube"><i class="fab fa-youtube" aria-hidden="true"></i></a></li>
                    <li><a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a></li>
                    <li><a href="#" aria-label="GitHub"><i class="fab fa-github" aria-hidden="true"></i></a></li>
                </ul>
            </div>

            <div class="foot-col">
                <h2>Explore</h2>
                <ul>
                    <li><a href="#downloads">Downloads</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#announcements">Announcements</a></li>
                    <li><a href="{{ $statusUrl }}">Live Status</a></li>
                    @if($dashboardUrl)
                        <li><a href="{{ $dashboardUrl }}">Dashboard</a></li>
                    @else
                        <li><a href="{{ $loginUrl }}">Log in</a></li>
                    @endif
                </ul>
            </div>

            <div class="foot-col">
                <h2>Support</h2>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Documentation</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Report an Issue</a></li>
                </ul>
            </div>

            <div class="foot-col">
                <h2>Get in Touch</h2>
                <ul class="foot-contact">
                    <li><i class="fas fa-envelope" aria-hidden="true"></i><a href="mailto:support@{{ $siteHost }}">support@{{ $siteHost }}</a></li>
                    <li><i class="fas fa-headset" aria-hidden="true"></i><span>24/7 Premium Support</span></li>
                    <li><i class="fas fa-globe" aria-hidden="true"></i><span>Serving 150+ countries</span></li>
                </ul>
                <div class="foot-badge"><span class="live" aria-hidden="true"></span> All Systems Operational</div>
            </div>

        </div>

        <div class="foot-bottom">
            <span>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</span>
            <ul class="foot-legal">
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
                <li><a href="#">Refund Policy</a></li>
                <li><a href="#">Cookies</a></li>
            </ul>
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>

// Endpoint JSON de servicios (puede ser null si el controlador no lo pasó a la vista).
window.homeDataUrl = @json($homeDataUrl);

$(function () {
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    AOS.init({ once: true, duration: 700, easing: 'ease-out-cubic', disable: reduceMotion });

    // ── Navbar ──
    var nav = document.getElementById('nav');
    var links = document.getElementById('navLinks');
    var toggle = document.getElementById('navToggle');
    var toggleIcon = toggle ? toggle.querySelector('i') : null;
    if (nav) {
        var onScroll = function () { nav.classList.toggle('scrolled', window.scrollY > 24); };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }
    if (toggle && links && nav) {
        toggle.addEventListener('click', function () {
            var open = links.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            nav.classList.add('scrolled');
            if (toggleIcon) {
                toggleIcon.classList.toggle('fa-bars', !open);
                toggleIcon.classList.toggle('fa-xmark', open);
            }
        });
        links.addEventListener('click', function (e) {
            if (e.target.closest('a')) {
                links.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
                if (toggleIcon) { toggleIcon.classList.add('fa-bars'); toggleIcon.classList.remove('fa-xmark'); }
            }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && links.classList.contains('open')) {
                links.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
                if (toggleIcon) { toggleIcon.classList.add('fa-bars'); toggleIcon.classList.remove('fa-xmark'); }
                toggle.focus();
            }
        });
    }

    // ── Services ──
    var routes = window.serviceRoutes || {};

    function esc(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (ch) {
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch];
        });
    }
    function safePrice(v) {
        var n = parseFloat(v);
        return isNaN(n) ? '0.00' : n.toFixed(2);
    }

    function render(items, target, cur) {
        var $t = $(target);
        if (!$t.length) return;
        $t.empty();
        if (!Array.isArray(items) || !items.length) {
            $t.append('<div class="col-12"><div class="srv-empty">No services available yet.</div></div>');
            return;
        }
        var html = items.map(function (s) {
            var r = routes[s.service_type] || {label:'Service', list:'#', icon:'fa-cube'};
            var link = r.list || '#';
            var disabled = link === '#' ? ' aria-disabled="true" tabindex="-1"' : '';
            return '' +
              '<div class="col-lg-4 col-md-6"><article class="dcard">' +
                '<div class="dc-top"><div class="dc-icon"><i class="fas ' + esc(r.icon) + '" aria-hidden="true"></i></div>' +
                  '<a href="' + esc(r.list) + '" class="dc-badge dc-badge-pro">' + esc(r.label) + '</a></div>' +
                '<h3 class="dc-name">' + esc(s.title) + '</h3>' +
                '<div class="dc-meta">' +
                  '<span class="dc-chip"><i class="fas fa-tag" aria-hidden="true"></i> ' + esc(cur || '') + safePrice(s.price) + '</span>' +
                  '<span class="dc-chip"><i class="fas fa-clock" aria-hidden="true"></i> ' + esc(s.delivery_time || 'N/A') + '</span>' +
                '</div>' +
                '<div class="dc-foot"><span class="dc-size"><i class="fas fa-circle-check me-1" aria-hidden="true"></i> Available</span>' +
                  '<a href="' + esc(link) + '" class="dc-btn"' + disabled + '><i class="fas fa-cart-shopping" aria-hidden="true"></i> Order</a></div>' +
              '</article></div>';
        }).join('');
        $t.html(html);
    }

    function showServiceError() {
        ['#hot-services','#trending-services','#recent-services'].forEach(function (sel) {
            $(sel).html('<div class="col-12"><div class="srv-empty">Unable to load services right now. Please try again later.</div></div>');
        });
    }

    if (window.homeDataUrl) {
        $.ajax({
            url: window.homeDataUrl, type: 'GET', dataType: 'json', timeout: 15000,
            complete: function () {
                $('.page-top-info-loader').hide();
                $('.service-tab').show();
            },
            success: function (res) {
                if (!res) { showServiceError(); return; }
                render(res.hotServices, '#hot-services', res.currencyIcon);
                render(res.trendingServices, '#trending-services', res.currencyIcon);
                render(res.recentServices, '#recent-services', res.currencyIcon);
            },
            error: showServiceError
        });
    } else {
        // No se recibió el endpoint desde el controlador: no disparamos la
        // petición (antes esto hacía que jQuery pidiera la URL actual) y
        // mostramos el estado vacío directamente.
        $('.page-top-info-loader').hide();
        $('.service-tab').show();
        showServiceError();
    }

    // ── Announcements: expandir / contraer textos largos ──
    var annBodies = document.querySelectorAll('.announcement-body');
    function setupAnn() {
        annBodies.forEach(function (body) {
            var btn = body.parentElement.querySelector('.ann-toggle');
            if (!btn || body.classList.contains('expanded')) return;
            body.classList.add('is-collapsible');
            var overflow = body.scrollHeight > body.clientHeight + 2;
            btn.classList.toggle('show', overflow);
            if (!overflow) body.classList.remove('is-collapsible');
        });
    }
    setupAnn();
    window.addEventListener('load', setupAnn);
    window.addEventListener('resize', function () {
        clearTimeout(window._annT);
        window._annT = setTimeout(function () {
            annBodies.forEach(function (b) { if (!b.classList.contains('expanded')) b.classList.remove('is-collapsible'); });
            setupAnn();
        }, 200);
    });
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.ann-toggle');
        if (!btn) return;
        var body = document.getElementById(btn.getAttribute('aria-controls'));
        var open = body.classList.toggle('expanded');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        btn.querySelector('span').textContent = open ? btn.dataset.less : btn.dataset.more;
        if (!open) body.closest('.announcement-entry').scrollIntoView({block: 'nearest', behavior: 'smooth'});
    });

    // ── Typewriter (se omite con "reducir movimiento") ──
    var typed = document.getElementById('typed');
    if (typed && !reduceMotion) {
        var words = ['FRP Removal Solutions','Fastboot to EDL Utilities','Professional Device Servicing','Tools for Mobile Technicians','Support when you need it'];
        var w = 0, c = 0, del = false;
        (function loop() {
            var word = words[w];
            typed.textContent = del ? word.substring(0, --c) : word.substring(0, ++c);
            var d = del ? 35 : 65;
            if (!del && c === word.length) { del = true; d = 1500; }
            else if (del && c === 0) { del = false; w = (w + 1) % words.length; d = 300; }
            setTimeout(loop, d);
        })();
    }

    // ── Counters (el valor final ya está en el HTML como respaldo) ──
    var stats = document.querySelector('.stats');
    if (stats && !reduceMotion) {
        var run = function () {
            stats.querySelectorAll('[data-count]').forEach(function (el) {
                var target = Number(el.dataset.count), start = performance.now();
                (function step(now) {
                    var p = Math.min((now - start) / 1300, 1);
                    el.textContent = Math.floor(target * (1 - Math.pow(1 - p, 3))).toLocaleString();
                    if (p < 1) requestAnimationFrame(step);
                })(start);
            });
        };
        if ('IntersectionObserver' in window) {
            var ob = new IntersectionObserver(function (e) { if (e[0].isIntersecting) { run(); ob.disconnect(); } }, {threshold: .25});
            ob.observe(stats);
        } else { run(); }
    }
});
</script>
</body>
</html>