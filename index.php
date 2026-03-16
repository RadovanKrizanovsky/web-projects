<?php
?><!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Web Tech Projects</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root { --bg:#0f1115; --fg:#f4f4f8; --muted:#9aa0b5; --card:#191c22; --accent:#6cf; }
    * { box-sizing:border-box; }
    body { margin:0; background:radial-gradient(circle at 20% 20%, rgba(108,255,255,0.05), transparent 35%), radial-gradient(circle at 80% 0%, rgba(108,255,255,0.08), transparent 30%), var(--bg); color:var(--fg); font-family:'Space Grotesk',sans-serif; min-height:100vh; display:flex; flex-direction:column; }
    header { padding:32px; display:flex; justify-content:space-between; align-items:center; max-width:1100px; width:100%; margin:0 auto; }
    nav a { color:var(--muted); margin-left:18px; text-decoration:none; font-weight:600; letter-spacing:0.2px; }
    nav a:hover { color:var(--fg); }
    main { flex:1; display:flex; align-items:center; justify-content:center; padding:32px; }
    .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:18px; width:100%; max-width:1100px; }
    .card { background:var(--card); border:1px solid rgba(255,255,255,0.05); border-radius:16px; padding:22px; display:flex; flex-direction:column; gap:12px; box-shadow:0 20px 40px rgba(0,0,0,0.25); transition:transform 0.2s ease, border-color 0.2s ease; }
    .card:hover { transform:translateY(-4px); border-color:rgba(108,255,255,0.4); }
    .tag { display:inline-flex; align-items:center; gap:8px; font-size:13px; color:var(--muted); }
    .tag span { width:8px; height:8px; border-radius:50%; background:var(--accent); }
    a.btn { margin-top:auto; background:var(--accent); color:#000; padding:10px 14px; border-radius:12px; text-decoration:none; font-weight:700; text-align:center; }
    h1 { margin:0; font-size:28px; letter-spacing:-0.5px; }
    p { margin:0; color:var(--muted); line-height:1.5; }
    footer { padding:20px 32px 36px; color:var(--muted); text-align:center; font-size:14px; }
  </style>
</head>
<body>
  <header>
    <h1>Web Technologies Showcase</h1>
    <nav>
      <a href="#olympics">Olympics</a>
      <a href="#menus">Menus API</a>
      <a href="#pong">Pong</a>
      <a href="#geo">Geo Portal</a>
    </nav>
  </header>
  <main>
    <div class="grid">
      <div class="card" id="olympics">
        <div class="tag"><span></span>PHP + MySQL + OAuth + 2FA</div>
        <h2>Olympic Winners</h2>
        <p>Sortable athlete records, Google login, 2FA, and admin CRUD over placements.</p>
        <a class="btn" href="apps/olympics/index.php">Open Module</a>
      </div>
      <div class="card" id="menus">
        <div class="tag"><span></span>REST API + CURL</div>
        <h2>Lunch Menus API</h2>
        <p>Scrapes nearby canteens, stores weekly menus, exposes REST endpoints, and has a tester UI.</p>
        <a class="btn" href="apps/menus/index.php">Open Module</a>
      </div>
      <div class="card" id="pong">
        <div class="tag"><span></span>WebSocket + Canvas</div>
        <h2>Multiplayer Pong</h2>
        <p>Real-time 1–4 player Pong powered by Workerman, rendered on canvas.</p>
        <a class="btn" href="apps/pong/index.html">Open Module</a>
      </div>
      <div class="card" id="geo">
        <div class="tag"><span></span>Maps + Weather</div>
        <h2>Geo Portal</h2>
        <p>Place search with weather, coordinates, and visitor analytics with map visualization.</p>
        <a class="btn" href="apps/geo/index.php">Open Module</a>
      </div>
    </div>
  </main>
  <footer>
    Configure databases in .env and run composer install before using any module.
  </footer>
</body>
</html>
