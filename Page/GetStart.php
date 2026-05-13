<!DOCTYPE html>
<html lang="km">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600;700&family=Noto+Sans+Khmer:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Angkor&family=Content:wght@400;700&family=Dancing+Script:wght@400..700&family=Fasthand&family=Freehand&family=Khmer&family=Koulen&family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
<style>
  :root {
    --cream: #FFF8EE;
    --deep-green: #1A2E1A;
    --lime: #7CBF3A;
    --orange: #FF6B35;
    --mango: #FFAB00;
  }
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family:'DM Sans',sans-serif; overflow-x:hidden; }

  /* ════ PAGE ════ */
  #landing {
    background: var(--deep-green);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
  }
  .landing-bg {
    position:absolute; inset:0; pointer-events:none;
    background:
      radial-gradient(ellipse at 20% 50%, rgba(124,191,58,0.18) 0%, transparent 60%),
      radial-gradient(ellipse at 80% 20%, rgba(255,107,53,0.15) 0%, transparent 50%),
      radial-gradient(ellipse at 60% 80%, rgba(255,171,0,0.12) 0%, transparent 50%);
  }

  /* ════ NAV ════ */
  .landing-nav {
    display:flex; align-items:center; justify-content:space-between;
    padding:32px 64px; position:relative; z-index:10;
    animation: fadeDown 0.8s ease both;
  }
  .logo {
    font-family:'Playfair Display',serif;
    font-size:26px; font-weight:900; color:var(--cream);
    display:flex; align-items:center; gap:10px; cursor:pointer;
  }
  .nav-btns { display:flex; gap:14px; }

  /* ════ BUTTONS ════ */
  .btn {
    padding:12px 28px; border:none; border-radius:50px;
    font-family:'DM Sans',sans-serif; font-size:15px; font-weight:600;
    cursor:pointer; transition:all 0.25s ease;
    display:inline-flex; align-items:center; gap:8px;
  }
  .btn-ghost {
    background:transparent; color:var(--cream);
    border:1.5px solid rgba(255,248,238,0.35);
  }
  .btn-ghost:hover { background:rgba(255,248,238,0.1); border-color:var(--cream); }
  .btn-primary { background:var(--lime); color:var(--deep-green); }
  .btn-primary:hover { background:#8fd44a; transform:translateY(-2px); box-shadow:0 8px 24px rgba(124,191,58,0.4); }

  /* GetStart pulse button */
  .btn-getstart {
    background:var(--lime); color:var(--deep-green);
    font-size:17px; padding:18px 44px; font-weight:700;
    position:relative; overflow:hidden;
  }
  .btn-getstart::after {
    content:''; position:absolute; inset:0; border-radius:50px;
    animation: pulse 2s ease-in-out infinite;
  }
  .btn-getstart:hover { background:#8fd44a; transform:translateY(-3px); box-shadow:0 12px 32px rgba(124,191,58,0.5); }

  /* ════ HERO ════ */
  .landing-hero {
    flex:1; display:flex; align-items:center; justify-content:center;
    flex-direction:column; text-align:center;
    padding:60px 40px 80px; position:relative; z-index:5;
  }
  .hero-badge {
    background:rgba(124,191,58,0.2); border:1px solid rgba(124,191,58,0.4);
    color:var(--lime); padding:8px 22px; border-radius:50px;
    font-size:13px; font-weight:500; letter-spacing:0.05em;
    margin-bottom:30px; display:inline-block;
    animation: fadeUp 0.8s 0.2s ease both;
  }
  .hero-title {
    font-family:'Playfair Display',serif;
    font-size:clamp(54px,8vw,96px); font-weight:900;
    line-height:1.0; color:var(--cream); margin-bottom:20px;
    animation: fadeUp 0.8s 0.35s ease both;
  }
  .hero-title .accent  { color:var(--lime); font-style:italic; }
  .hero-title .accent2 { color:var(--mango); }
  .hero-sub {
    font-size:17px; color:rgba(255,248,238,0.65);
    max-width:500px; line-height:1.7; margin-bottom:44px;
    animation: fadeUp 0.8s 0.5s ease both;
  }
  .hero-actions {
    display:flex; gap:16px; flex-wrap:wrap; justify-content:center;
    animation: fadeUp 0.8s 0.65s ease both;
  }

  /* ════ FLOATING FRUITS ════ */
  .fruit-float {
    position:absolute; pointer-events:none;
    animation: floatFruit 5s ease-in-out infinite;
  }
  .fruit{
    display: none;
  }

  /* ════ STATS BAR ════ */
  .stats-bar {
    display:flex; justify-content:center; gap:56px; flex-wrap:wrap;
    padding:28px 60px;
    border-top:1px solid rgba(255,248,238,0.1);
    position:relative; z-index:5;
    animation: fadeUp 0.8s 0.8s ease both;
  }
  .stat { text-align:center; }
  .stat-num { font-family:'Playfair Display',serif; font-size:30px; font-weight:900; color:var(--lime); }
  .stat-label { font-size:12px; color:rgba(255,248,238,0.5); margin-top:4px; }
  .hero-sub{
  font-family: "Fasthand", cursive;
  }

  /* ════ ANIMATIONS ════ */
  @keyframes fadeUp {
    from { opacity:0; transform:translateY(30px); filter:blur(8px); }
    to   { opacity:1; transform:translateY(0); filter:blur(0); }
  }
  @keyframes fadeDown {
    from { opacity:0; transform:translateY(-24px); }
    to   { opacity:1; transform:translateY(0); }
  }
  @keyframes floatFruit {
    0%,100% { transform:translateY(0) rotate(0deg); }
    50%      { transform:translateY(-22px) rotate(8deg); }
  }
  @keyframes pulse {
    0%  { box-shadow:0 0 0 0 rgba(124,191,58,0.6); }
    70% { box-shadow:0 0 0 16px rgba(124,191,58,0); }
    100%{ box-shadow:0 0 0 0 rgba(124,191,58,0); }
  }
</style>
</head>
<body>

<div id="landing">
  <div class="landing-bg"></div>

  <!-- Floating Fruits -->
  <span class="fruit-float" style="top:14%;left:7%;font-size:58px;animation-delay:0s;">🍇</span>
  <span class="fruit-float" style="top:22%;right:9%;font-size:44px;animation-delay:1.6s;opacity:0.7;">🍊</span>
  <span class="fruit-float" style="bottom:22%;left:14%;font-size:76px;animation-delay:3.2s;opacity:0.5;">🍉</span>
  <span class="fruit-float" style="bottom:30%;right:6%;font-size:50px;animation-delay:2s;opacity:0.6;">🍍</span>

  <!-- Navbar -->
  <nav class="landing-nav">
    <div class="logo">🍃 FruitStore</div>
    <div class="nav-btns">
      <button class="btn btn-ghost">Sign In</button>
    </div>
  </nav>

  <!-- Hero -->
  <div class="landing-hero">
    <span class="hero-badge">🌿 100% Organic & Fresh · ធម្មជាតិ 100%</span>

    <h1 class="hero-title">
      Fresh <span class="accent">Fruits</span><br>
      Delivered <span class="accent2">Daily</span>
    </h1>

    <p class="hero-sub">
      Premium seasonal fruits sourced directly from local farms.<br>
      ផ្លែឈើធម្មជាតិ ស្រស់ ថ្លៃថ្នូ ដឹកជញ្ជូនដល់ទ្វារ
    </p>

    <div class="hero-actions">
      <!-- ✅ ចុចទៅ HomePage -->
      <button class="btn btn-getstart" onclick="goToHome()">
        🛒 Get Started
      </button>
      <button class="btn btn-ghost" onclick="goToLogin()" style="font-size:16px;padding:16px 32px;">
        Sign In →
      </button>
    </div>
  </div>

  <!-- Stats -->
  <div class="stats-bar">
    <div class="stat"><div class="stat-num">500+</div><div class="stat-label">Fruit Varieties</div></div>
    <div class="stat"><div class="stat-num">12K</div><div class="stat-label">Happy Customers</div></div>
    <div class="stat"><div class="stat-num">48h</div><div class="stat-label">Farm to Door</div></div>
    <div class="stat"><div class="stat-num">4.9★</div><div class="stat-label">Average Rating</div></div>
  </div>
</div>

<script>
  function goToHome() {
    window.location.href = 'index.php?T=defualt&P=Home';
  }
  function goToLogin() {
    window.location.href = 'index.php?T=defualt&P=Login';
  }
</script>

</body>
</html>