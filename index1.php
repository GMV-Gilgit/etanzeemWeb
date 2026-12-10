<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>e-Tanzeem | Financial Core</title>
<meta name="description" content="e-Tanzeem Financial Core: structured digital finance for village organizations across Pakistan.">
<link rel="canonical" href="https://etanzeem.com/">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
<style>
:root{--green:#2b8a3e;--green-d:#1f6d2f;--ink:#1c1f1d;--muted:#6b8a74;--body:#4f6157;--line:#dfeadf;--soft:#f1f8f2}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;background:#fff;color:var(--ink);font:16px/1.75 "DM Sans","Segoe UI",Roboto,Arial,sans-serif}
h1,h2,h3,.btn,.eyebrow{font-family:"Plus Jakarta Sans","DM Sans","Segoe UI",Arial,sans-serif}
a{color:var(--green)}
.nav{position:sticky;top:0;z-index:5;background:#fff;border-top:5px solid #2d2d2d;box-shadow:0 2px 10px rgba(0,0,0,.08)}
.nav-in{max-width:1120px;margin:auto;padding:8px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px}
.nav img{height:52px;display:block}
.nav-links{display:flex;gap:10px}
.pill{display:inline-block;padding:9px 22px;border-radius:6px;font-size:14px;font-weight:700;text-decoration:none;border:1.5px solid var(--green);font-family:"Plus Jakarta Sans","DM Sans",Arial,sans-serif}
.pill.ghost{color:var(--green);background:#fff}
.pill.solid{background:var(--green);color:#fff}
.hero{text-align:center;padding:60px 20px 90px;background:radial-gradient(#d9e8dc 1px,transparent 1px) 0 0/26px 26px,linear-gradient(#eef7ef,#fff 75%)}
.hero img{height:96px;margin-bottom:22px}
.hero h1{margin:0 0 14px;font-size:clamp(34px,6.5vw,60px);line-height:1.1;font-weight:800;letter-spacing:-.02em}
.hero h1 em{display:block;color:var(--green);font-style:normal}
.hero p{margin:0 auto;max-width:560px;color:var(--muted);font-size:17px}
.hero .btns{margin-top:26px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
.eyebrow{display:block;color:var(--green);font-size:12.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase}
main{max-width:1040px;margin:-48px auto 50px;padding:0 20px}
.meta{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-bottom:22px}
.meta span{background:#fff;border:1px solid var(--line);border-radius:999px;padding:5px 16px;font-size:14px;color:var(--muted)}
.highlights{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:22px}
.hl{background:#fff;border:1px solid var(--line);border-radius:14px;padding:22px;box-shadow:0 4px 16px rgba(43,138,62,.08)}
.hl .ic{font-size:28px}
.hl h3{margin:6px 0 4px;font-size:17px}
.hl p{margin:0;color:var(--body);font-size:15px}
.card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:28px;margin-bottom:18px;box-shadow:0 3px 14px rgba(0,0,0,.04)}
.card h2{margin:2px 0 10px;font-size:24px;font-weight:800;letter-spacing:-.01em}
.card p,.card li{color:var(--body)}
.card strong{color:var(--ink)}
ul{padding-left:22px;margin:8px 0}
.toc{columns:2;column-gap:30px;list-style:none;padding:0;margin:8px 0 0}
.toc li{margin:4px 0}.toc a{text-decoration:none;font-weight:500}
.table-wrap{overflow-x:auto}
table{border-collapse:collapse;width:100%;font-size:15px}
th,td{text-align:left;padding:10px 12px;border-bottom:1px solid var(--line);vertical-align:top}
th{color:var(--green)}td{color:var(--body)}
.note{background:var(--soft);border-left:4px solid var(--green);border-radius:8px;padding:12px 16px;margin-top:12px;color:var(--ink)}
.cta{background:var(--green);color:#fff;border-radius:18px;text-align:center;padding:42px 20px;margin-top:26px}
.cta .eyebrow{color:#d6f0db}
.cta h2{color:#fff;margin:4px 0 8px;font-size:28px;font-weight:800}.cta p{color:#e6f5e9;margin:0 0 20px}
.cta .pill.solid{background:#fff;color:var(--green);border-color:#fff}
.cta .pill.ghost{background:transparent;color:#fff;border-color:#fff}
footer{background:#1d2a21;color:#b9cdbf;text-align:center;padding:30px 20px;font-size:14px}
footer img{height:54px;margin-bottom:10px}
footer a{color:#7fd08f}
@media(max-width:600px){.toc{columns:1}.card{padding:20px}.nav img{height:42px}.nav-links .ghost{display:none}}

section.s{max-width:1040px;margin:0 auto;padding:56px 20px}
.head{text-align:center;margin-bottom:28px}
.head h2{margin:6px 0 8px;font-size:clamp(26px,4vw,38px);font-weight:800;letter-spacing:-.02em}
.head p{color:var(--muted);max-width:620px;margin:0 auto}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px}
.vid{background:#fff;border:1px solid var(--line);border-radius:14px;overflow:hidden;box-shadow:0 3px 14px rgba(0,0,0,.05)}
.vid video{width:100%;display:block;background:#000;aspect-ratio:16/9}
.vid div{padding:16px 18px}.vid h3{margin:2px 0 4px;font-size:18px}.vid p{margin:0;color:var(--body);font-size:15px}
.two{display:grid;grid-template-columns:1fr 1fr;gap:34px;align-items:center}
.two img{width:100%;border-radius:14px;border:1px solid var(--line)}
.two p{color:var(--body)}
.band{background:var(--soft)}
.price{text-align:center}.price .amt{font-size:34px;font-weight:800;color:var(--green);font-family:"Plus Jakarta Sans",sans-serif}
.partners{display:flex;gap:30px;justify-content:center;align-items:center;flex-wrap:wrap}
.partners div{text-align:center;color:var(--body)}.partners img{height:60px;display:block;margin:0 auto 6px}
.store{display:inline-flex;gap:10px;align-items:center}
@media(max-width:760px){.two{grid-template-columns:1fr}}
.cta2{background:var(--green);color:#fff;text-align:center;padding:50px 20px}
.cta2 h2{margin:0 0 8px;font-size:30px;font-weight:800}.cta2 p{margin:0 0 20px;color:#e6f5e9}
.cta2 .pill.solid{background:#fff;color:var(--green)}.cta2 .pill.ghost{background:transparent;color:#fff;border-color:#fff}
footer .links{margin-bottom:10px}
footer .logos{display:flex;justify-content:center;gap:16px;flex-wrap:wrap;margin-bottom:14px}footer .logos img{height:44px;background:#fff;border-radius:8px;padding:4px;margin:0}</style>
</head>
<body>
<nav class="nav"><div class="nav-in">
  <a href="/"><img src="https://etanzeem.com/images/E%20Tanzeem%20logo.png" alt="e-Tanzeem Financial Core"></a>
  <div class="nav-links"><a class="pill ghost" href="https://app.etanzeem.com">Login</a><a class="pill solid" href="https://etanzeem.com/registrationform">Register</a></div>
</div></nav>
<header class="hero">
  <img src="https://etanzeem.com/images/E%20Tanzeem%20logo.png" alt="e-Tanzeem">
  <h1>Financial Core for<em>Village Organizations</em></h1>
  <p>A joint initiative by Grey Matter Ventures &amp; Cologixs, bringing structured digital finance to small community organizations across Pakistan.</p>
  <div class="btns"><a class="pill solid" href="https://www.registration.etanzeem.com">Get Started</a><a class="pill ghost" href="#features">Explore Features</a></div>
</header>
<section class="s" id="videos">
  <div class="head"><span class="eyebrow">Walkthroughs</span><h2>Watch How Each Module Works</h2><p>Short walkthroughs covering every core feature of e-Tanzeem, from onboarding members to tracking loans.</p></div>
  <div class="grid"><div class="vid"><video controls preload="none" src="https://etanzeem.com/videos/Members%20Module.mp4"></video><div><span class="eyebrow">Module 01</span><h3>Members Module</h3><p>Explore member profiles, information, and management features.</p></div></div><div class="vid"><video controls preload="none" src="https://etanzeem.com/videos/member-mangement.mp4"></video><div><span class="eyebrow">Module 02</span><h3>Member Saving Management</h3><p>Learn how to add members, assign roles, and maintain organized records.</p></div></div><div class="vid"><video controls preload="none" src="https://etanzeem.com/videos/Lending%20Portal%20Module.mp4"></video><div><span class="eyebrow">Module 03</span><h3>Lending &amp; Loan Tracking</h3><p>Walkthrough of loan disbursement, repayment schedules, and balances.</p></div></div><div class="vid"><video controls preload="none" src="https://etanzeem.com/videos/Profit%20Allocation.mp4"></video><div><span class="eyebrow">Module 04</span><h3>Profit Allocation</h3><p>How profit distribution is automated and kept transparent.</p></div></div><div class="vid"><video controls preload="none" src="https://etanzeem.com/videos/Journal%20Ledger.mp4"></video><div><span class="eyebrow">Module 05</span><h3>Journal &amp; Ledger</h3><p>Review journal entries and ledger transactions to keep your accounts organized.</p></div></div><div class="vid"><video controls preload="none" src="https://etanzeem.com/videos/Financial%20Reports.mp4"></video><div><span class="eyebrow">Module 06</span><h3>Financial Reports</h3><p>Learn how to generate and review financial reports for better decision-making.</p></div></div></div>
</section>
<div class="band"><section class="s two">
  <div><span class="eyebrow">What is e-Tanzeem</span><h2 style="margin:6px 0 10px;font-size:32px;font-weight:800">Built for Village Small Financial Organizations</h2>
  <p>e-Tanzeem is a purpose-built financial management platform helping community-level savings and lending groups operate with clarity, compliance, and confidence.</p>
  <p>From member records to loan portfolios, everything in one secure, offline-capable system that syncs to the cloud when you're ready.</p></div>
  <img src="https://etanzeem.com/images/E%20Tanzeem%20Brocher.jpeg" alt="e-Tanzeem brochure">
</section></div>
<section class="s" id="features">
  <div class="head"><span class="eyebrow">Core Capabilities</span><h2>Everything Your Organization Needs</h2><p>Comprehensive tools tailored for village financial groups: simple enough for any member, powerful enough for any auditor.</p></div>
  <div class="highlights" style="grid-template-columns:repeat(auto-fit,minmax(280px,1fr))"><div class="hl"><div class="ic">👥</div><h3>Member Management</h3><p>Maintain complete profiles for all members with role-based access and organized records.</p></div><div class="hl"><div class="ic">💰</div><h3>Monthly Savings Tracking</h3><p>Record and monitor monthly contributions with automated calculations and history.</p></div><div class="hl"><div class="ic">🏦</div><h3>Lending &amp; Loan Tracking</h3><p>Manage the full loan lifecycle: disbursement, repayment schedules, and outstanding balances.</p></div><div class="hl"><div class="ic">📊</div><h3>Profit Allocation</h3><p>Automate profit distribution among members with transparent, auditable calculations.</p></div><div class="hl"><div class="ic">🔒</div><h3>AES-256 Local Storage</h3><p>Data stays encrypted on device with cloud sync on demand: offline-first reliability.</p></div><div class="hl"><div class="ic">📱</div><h3>Mobile App for Members</h3><p>Members can check balances, savings, and loan status right from their smartphones.</p></div></div>
</section>
<div class="band"><section class="s two">
  <div><span class="eyebrow">Mobile Access</span><h2 style="margin:6px 0 10px;font-size:32px;font-weight:800">Stay Connected with Your Finances</h2>
  <p>Members can check their balances, savings, and loan status anytime, anywhere, directly from their smartphones using the e-Tanzeem mobile app.</p>
  <a class="pill solid" href="https://play.google.com/store/apps/details?id=YOUR_APP_ID">Download from Play Store</a></div>
  <img src="https://etanzeem.com/mobile.png" alt="e-Tanzeem mobile app">
</section></div>
<section class="s" id="pricing">
  <div class="head"><span class="eyebrow">Pricing</span><h2>Simple, Transparent Plans</h2><p>No hidden fees. Start with a one-time setup and stay current with an affordable annual subscription.</p></div>
  <div class="grid">
    <div class="card price"><span class="eyebrow">One-Time Setup</span><div class="amt">50,000 PKR</div><p>Includes full installation &amp; comprehensive staff training &amp; First Year Subscription included.</p></div>
    <div class="card price"><span class="eyebrow">Annual Subscription</span><div class="amt">30,000 PKR/yr</div><p>Continuous updates, technical support &amp; system maintenance.</p></div>
  </div>
</section>
<section class="s">
  <div class="head"><span class="eyebrow">In Partnership</span><h2>Backed by Two Trusted Names</h2><p>e-Tanzeem is jointly brought to you by Grey Matter Ventures and Cologixs, combining technology expertise with financial innovation.</p></div>
  <div class="partners"><div><img src="https://etanzeem.com/images/Gery%20Matter%20logo.png" alt="Grey Matter Ventures">Grey Matter Ventures</div><div><img src="https://etanzeem.com/images/Cologixs%20logo.png" alt="Cologixs">Cologixs</div></div>
</section>
<section class="cta2"><h2>Empower Your Community, Streamline Your Finances</h2><p>Get in touch to bring e-Tanzeem to your organization today.</p>
<a class="pill solid" href="mailto:greymatterventure@gmail.com">Contact Us</a> <a class="pill ghost" href="https://greymatter.com.pk">Visit Website</a></section>
<footer>
  <div class="logos"><img src="https://etanzeem.com/images/Gery%20Matter%20logo.png" alt="Grey Matter Ventures"><img src="https://etanzeem.com/images/E%20Tanzeem%20logo.png" alt="e-Tanzeem"><img src="https://etanzeem.com/images/Cologixs%20logo.png" alt="Cologixs"></div>
  <div class="links"><a href="privacy-policy.html">Privacy Policy</a></div>
  © 2026 e-Tanzeem · A Product of <a href="https://greymatter.com.pk">Grey Matter Ventures Pvt Ltd</a> in partnership with <a href="https://cologixs.webflow.io/">Cologixs</a>
</footer>
</body>
</html>