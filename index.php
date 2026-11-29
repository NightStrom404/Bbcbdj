<?php
// index.php
// File ini berisi HTML, CSS, dan JavaScript untuk tampilan "Hacked By NightStrom404".
// Bisa dijalankan langsung di server PHP atau browser biasa.
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Hacked By NightStrom404</title>
<style>
  :root {
    box-sizing: border-box;
    padding-top: env(safe-area-inset-top, 0px);
    padding-bottom: env(safe-area-inset-bottom, 0px);
    --bg: #04000a;
    --violet: #a855f7;
    --violet-deep: #5b21b6;
    --blood: #ff1744;
    --blood-deep: #7f0019;
    --bone: #f3e8ff;
    --cyber-cyan: #22d3ee;
    --lucifer-gold: #fbbf24;
  }
  html { scroll-padding-top: env(safe-area-inset-top, 0px); }
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
  html, body {
    width: 100%; height: 100%;
    background: var(--bg);
    font-family: 'Courier New', Courier, monospace;
    overflow: hidden;
    color: var(--bone);
  }
  body {
    position: relative;
    display: flex; justify-content: center; align-items: center;
    background: radial-gradient(circle at 50% 40%, #240018 0%, var(--bg) 68%);
  }

  #rain { position: fixed; inset: 0; width: 100%; height: 100%; opacity: .5; z-index: 0; }

  /* CRT + vignette */
  body::before {
    content: ""; position: fixed; inset: 0; z-index: 5; pointer-events: none;
    background:
      repeating-linear-gradient(to bottom, rgba(0,0,0,.3) 0, rgba(0,0,0,.3) 1px, transparent 1px, transparent 3px),
      radial-gradient(circle at center, transparent 45%, rgba(0,0,0,.85) 100%);
  }
  /* red flash overlay */
  #flash {
    position: fixed; inset: 0; z-index: 4; pointer-events: none;
    background: var(--blood); opacity: 0;
  }
  #flash.on { animation: flash .35s steps(2) 1; }
  @keyframes flash { 0% { opacity: .35; } 50% { opacity: 0; } 70% { opacity: .2; } 100% { opacity: 0; } }

  .shake { animation: shake .4s steps(2) 1; }
  @keyframes shake {
    0% { transform: translate(0,0); } 20% { transform: translate(-8px, 3px); }
    40% { transform: translate(7px, -4px); } 60% { transform: translate(-5px, -2px); }
    80% { transform: translate(6px, 4px); } 100% { transform: translate(0,0); }
  }

  .container {
    position: relative; z-index: 2;
    width: min(94vw, 780px);
    max-height: 95%;
    overflow-y: auto;
    text-align: center;
    padding: clamp(20px, 4.5vw, 44px);
    border: 2px solid var(--blood);
    border-radius: 10px;
    background: rgba(14, 0, 14, .82);
    backdrop-filter: blur(4px);
    box-shadow: 0 0 28px var(--blood-deep), 0 0 60px #3b0030 inset;
    animation: breathe 2.4s ease-in-out infinite alternate;
  }
  .container::-webkit-scrollbar { display: none; }
  .container { -ms-overflow-style: none; scrollbar-width: none; }

  @keyframes breathe {
    from { box-shadow: 0 0 18px var(--blood-deep), 0 0 40px #3b0030 inset; border-color: var(--blood-deep); }
    to   { box-shadow: 0 0 50px var(--blood), 0 0 90px #5a0030 inset; border-color: var(--blood); }
  }
  .container::before, .container::after {
    content: ""; position: absolute; width: 30px; height: 30px;
    border: 3px solid var(--violet); filter: drop-shadow(0 0 6px var(--violet));
  }
  .container::before { top: -9px; left: -9px; border-right: 0; border-bottom: 0; }
  .container::after  { bottom: -9px; right: -9px; border-left: 0; border-top: 0; }

  /* ---------- LOGO UTAMA (CYBER CROW NETWORK - PALING ATAS) ---------- */
  .main-logo-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 15px;
  }
  .main-logo {
    width: clamp(90px, 22vw, 130px);
    height: clamp(90px, 22vw, 130px);
    border-radius: 50%;
    border: 3px solid var(--blood);
    box-shadow: 0 0 20px var(--blood), 0 0 50px var(--violet-deep), inset 0 0 20px var(--blood);
    object-fit: cover;
    animation: mainGlitch 3s infinite linear alternate-reverse;
  }
  .main-logo-title {
    margin-top: 10px;
    font-size: clamp(1rem, 3vw, 1.3rem);
    font-weight: bold;
    color: var(--bone);
    letter-spacing: 2px;
    text-transform: uppercase;
    text-shadow: 0 0 10px var(--blood), 0 0 20px var(--violet);
  }
  @keyframes mainGlitch {
    0% { filter: hue-rotate(0deg) drop-shadow(0 0 10px var(--blood)); }
    50% { filter: hue-rotate(-20deg) drop-shadow(0 0 25px var(--violet)); transform: scale(1.05); }
    100% { filter: hue-rotate(0deg) drop-shadow(0 0 10px var(--blood)); }
  }

  /* ---------- LOGO GALLERY (SISA FOTO) ---------- */
  .logo-gallery {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 15px;
  }
  .logo-img {
    width: clamp(40px, 10vw, 60px);
    height: clamp(40px, 10vw, 60px);
    border-radius: 50%;
    border: 2px solid var(--violet);
    box-shadow: 0 0 10px var(--violet-deep);
    object-fit: cover;
    animation: glitchLogo 2s infinite alternate;
  }
  .logo-img:nth-child(1) { animation-delay: 0s; border-color: var(--cyber-cyan); }
  .logo-img:nth-child(2) { animation-delay: 0.2s; border-color: var(--lucifer-gold); }
  .logo-img:nth-child(3) { animation-delay: 0.4s; }
  .logo-img:nth-child(4) { animation-delay: 0.6s; border-color: var(--blood); }
  .logo-img:nth-child(5) { animation-delay: 0.8s; border-color: var(--cyber-cyan); }

  @keyframes glitchLogo {
    0% { filter: hue-rotate(0deg); transform: translateY(0); }
    50% { filter: hue-rotate(-30deg) brightness(1.2); transform: translateY(-3px); }
    100% { filter: hue-rotate(0deg); transform: translateY(0); }
  }

  /* ---------- Credits (Nama-nama) ---------- */
  .credits {
    margin-top: 10px;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 6px;
    font-size: clamp(0.7rem, 2.3vw, 0.85rem);
    letter-spacing: 1px;
  }
  .credit-tag {
    padding: 4px 8px;
    border-radius: 4px;
    background: rgba(255, 23, 68, 0.1);
    border: 1px solid var(--blood);
    color: var(--blood);
    text-shadow: 0 0 5px var(--blood);
    box-shadow: inset 0 0 10px rgba(255, 23, 68, 0.2);
  }
  .credit-tag.lucifer {
    background: rgba(251, 191, 36, 0.1);
    border-color: var(--lucifer-gold);
    color: var(--lucifer-gold);
    text-shadow: 0 0 5px var(--lucifer-gold);
    box-shadow: inset 0 0 10px rgba(251, 191, 36, 0.2);
  }
  .credit-tag.me {
    background: rgba(168, 85, 247, 0.1);
    border-color: var(--violet);
    color: var(--violet);
    text-shadow: 0 0 5px var(--violet);
    box-shadow: inset 0 0 10px rgba(168, 85, 247, 0.2);
  }
  .credit-tag.global {
    background: rgba(34, 211, 238, 0.1);
    border-color: var(--cyber-cyan);
    color: var(--cyber-cyan);
    text-shadow: 0 0 5px var(--cyber-cyan);
    box-shadow: inset 0 0 10px rgba(34, 211, 238, 0.2);
  }

  .divider {
    width: 80%; height: 2px; margin: 18px auto 14px;
    background: linear-gradient(to right, transparent, var(--blood), transparent);
    box-shadow: 0 0 10px var(--blood);
  }

  /* ---------- Eyes ---------- */
  .eyes { display: flex; justify-content: center; gap: clamp(18px, 6vw, 38px); margin-bottom: 16px; }
  .eye {
    position: relative;
    width: clamp(52px, 15vw, 84px); height: clamp(52px, 15vw, 84px);
    border-radius: 50%;
    background: radial-gradient(circle at 40% 35%, #fff 0%, #f6d4dc 55%, #b0143a 100%);
    box-shadow: 0 0 22px var(--blood), 0 0 50px var(--blood-deep), inset 0 -6px 14px rgba(120,0,30,.7);
    overflow: hidden;
    animation: blink 5.5s infinite;
  }
  .pupil {
    position: absolute; left: 50%; top: 50%;
    width: 42%; height: 42%;
    border-radius: 50%;
    background: radial-gradient(circle at 35% 30%, #ff5a7a 0%, #000 45%);
    transform: translate(-50%, -50%);
  }
  .eye::after { /* eyelid */
    content: ""; position: absolute; inset: 0; background: #12000f;
    transform: translateY(-101%);
    animation: lid 5.5s infinite;
  }
  @keyframes lid { 0%, 92%, 100% { transform: translateY(-101%); } 95% { transform: translateY(0); } }
  @keyframes blink { 0%, 100% { filter: none; } 50% { filter: brightness(1.15); } }

  /* ---------- Title ---------- */
  h1 {
    position: relative; display: inline-block;
    color: var(--bone);
    font-size: clamp(1.4rem, 6.5vw, 3.2rem);
    letter-spacing: 3px; line-height: 1.15;
    text-shadow: 0 0 8px var(--blood), 0 0 26px var(--blood), 0 0 50px var(--blood-deep);
    animation: flicker 4s infinite;
  }
  h1::before, h1::after {
    content: attr(data-text); position: absolute; inset: 0; overflow: hidden;
  }
  h1::before { color: var(--cyber-cyan); transform: translate(-3px,0); animation: gA 2.4s infinite steps(1); }
  h1::after  { color: var(--violet); transform: translate(3px,0); animation: gB 1.9s infinite steps(1); }
  @keyframes gA {
    0%,100% { clip-path: inset(0 0 100% 0); }
    8% { clip-path: inset(10% 0 62% 0); transform: translate(-7px,0); }
    10% { clip-path: inset(70% 0 8% 0); transform: translate(6px,0); }
    12% { clip-path: inset(0 0 100% 0); }
    52% { clip-path: inset(40% 0 40% 0); transform: translate(-5px,0); }
    54% { clip-path: inset(0 0 100% 0); }
    90% { clip-path: inset(82% 0 2% 0); transform: translate(7px,0); }
    92% { clip-path: inset(0 0 100% 0); }
  }
  @keyframes gB {
    0%,100% { clip-path: inset(0 0 100% 0); }
    15% { clip-path: inset(55% 0 20% 0); transform: translate(6px,0); }
    17% { clip-path: inset(0 0 100% 0); }
    60% { clip-path: inset(5% 0 78% 0); transform: translate(-6px,0); }
    62% { clip-path: inset(0 0 100% 0); }
    85% { clip-path: inset(30% 0 50% 0); transform: translate(5px,0); }
    87% { clip-path: inset(0 0 100% 0); }
  }
  @keyframes flicker {
    0%,18%,22%,25%,53%,57%,100% { opacity: 1; }
    20%,24%,55% { opacity: .5; }
  }

  .subtitle {
    color: var(--violet);
    font-size: clamp(.8rem, 2.8vw, 1.1rem);
    letter-spacing: clamp(4px, 2vw, 9px);
    text-transform: uppercase;
    text-shadow: 0 0 8px var(--violet);
  }

  /* ---------- Taunt ---------- */
  .taunt {
    margin: 18px auto 0;
    min-height: 3.2em;
    max-width: 560px;
    font-size: clamp(.95rem, 3.6vw, 1.35rem);
    font-weight: bold;
    color: var(--blood);
    text-shadow: 0 0 10px var(--blood), 0 0 24px var(--blood-deep);
    display: flex; align-items: center; justify-content: center;
  }
  .taunt.pop { animation: pop .45s cubic-bezier(.2,1.6,.4,1); }
  @keyframes pop { from { transform: scale(.6) rotate(-2deg); opacity: 0; } to { transform: scale(1); opacity: 1; } }

  /* ---------- Terminal ---------- */
  .terminal {
    margin: 16px auto 0; max-width: 540px; height: 8.8em; overflow: hidden;
    text-align: left;
    font-size: clamp(.68rem, 2.4vw, .86rem); line-height: 1.55;
    color: #7ef0a6; text-shadow: 0 0 6px rgba(126,240,166,.45);
    padding: 12px 14px;
    border: 1px solid rgba(255, 23, 68, .45);
    border-radius: 8px;
    background: rgba(0,0,0,.65);
  }
  .terminal .p { color: var(--violet); text-shadow: 0 0 6px var(--violet); }
  .terminal .w { color: var(--blood); text-shadow: 0 0 6px var(--blood); }
  .cursor {
    display: inline-block; width: .6em; height: 1em; background: #7ef0a6;
    vertical-align: -2px; animation: cur 1s steps(1) infinite;
  }
  @keyframes cur { 50% { opacity: 0; } }

  .status {
    margin-top: 18px; color: var(--blood);
    font-size: clamp(.72rem, 2.5vw, .92rem); letter-spacing: 3px;
    text-shadow: 0 0 10px var(--blood);
    animation: pulse 1.1s ease-in-out infinite;
  }
  .status .line {
    display: inline-block; width: clamp(16px, 6vw, 40px); height: 1px;
    background: var(--blood); margin: 0 12px; vertical-align: middle; box-shadow: 0 0 6px var(--blood);
  }
  @keyframes pulse { 50% { opacity: .35; } }

  @media (max-height: 640px) {
    .eyes { margin-bottom: 8px; }
    .terminal { height: 6.6em; }
  }
  @media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation: none !important; }
    #rain { display: none; }
  }
</style>
</head>
<body>
  <canvas id="rain" aria-hidden="true"></canvas>
  <div id="flash"></div>

  <main class="container" id="box">
    
    <!-- 1. LOGO UTAMA (CYBER CROW NETWORK) -->
    <div class="main-logo-wrapper">
      <img src="https://github.com/NightStrom404/Bbcbdj/blob/main/IMG_20261129_130956_282.jpg?raw=true" alt="Cyber Crow Network" class="main-logo">
      <div class="main-logo-title">Cyber Crow Network</div>
    </div>

    <!-- 2. LOGO GALLERY (SISA FOTO LAINNYA) -->
    <div class="logo-gallery">
      <img src="https://github.com/NightStrom404/Bbcbdj/blob/main/IMG_20261129_130951_759.jpg?raw=true" alt="Logo 1" class="logo-img">
      <img src="https://github.com/NightStrom404/Bbcbdj/blob/main/IMG_20261129_130953_417.jpg?raw=true" alt="Logo 2" class="logo-img">
      <img src="https://github.com/NightStrom404/Bbcbdj/blob/main/IMG_20261129_130954_301.jpg?raw=true" alt="Logo 3" class="logo-img">
      <img src="https://github.com/NightStrom404/Bbcbdj/blob/main/IMG_20261129_130956_626.jpg?raw=true" alt="Logo 5" class="logo-img">
      <img src="https://github.com/NightStrom404/Bbcbdj/blob/main/IMG_20261129_131458_810.jpg?raw=true" alt="Logo 6" class="logo-img">
    </div>

    <!-- 3. NAMA / CREDITS -->
    <div class="credits">
      <span class="credit-tag lucifer">LUCIFER</span>
      <span class="credit-tag me">NightStrom404</span>
      <span class="credit-tag">V3NT1LKUDX</span>
      <span class="credit-tag global">GLOBAL CYBER BLACK</span>
      <span class="credit-tag vip">Golemx999</span>
    </div>

    <div class="divider" style="margin-top: 12px;"></div>

    <div class="eyes" aria-hidden="true">
      <div class="eye"><div class="pupil"></div></div>
      <div class="eye"><div class="pupil"></div></div>
    </div>

    <h1 data-text="Hacked By NightStrom404">Hacked By NightStrom404</h1>
    <div class="divider"></div>
    <div class="subtitle">NightStrom404 sedang mengawasimu</div>

    <div class="taunt" id="taunt">Selamat datang. aku sudah menunggu.</div>

    <div class="terminal" id="term" aria-live="off"></div>

    <div class="status"><span class="line"></span>SYSTEM COMPROMISED<span class="line"></span></div>
  </main>

<script>
  /* ---------- Matrix rain (purple + blood red) ---------- */
  (function () {
    var c = document.getElementById('rain'), ctx = c.getContext('2d');
    var chars = '01アイウエオカキクケコサシスセソ404NIGHTSTROM☠<>/{}[]#$%'.split('');
    var size = 16, cols, drops;
    function resize() {
      c.width = innerWidth; c.height = innerHeight;
      cols = Math.ceil(c.width / size); drops = [];
      for (var i = 0; i < cols; i++) drops.push(Math.random() * -50);
    }
    resize(); addEventListener('resize', resize);
    setInterval(function () {
      ctx.fillStyle = 'rgba(4,0,10,0.12)'; ctx.fillRect(0, 0, c.width, c.height);
      ctx.font = size + 'px "Courier New", monospace';
      for (var i = 0; i < cols; i++) {
        var r = Math.random();
        ctx.fillStyle = r > 0.985 ? '#fff' : (r > 0.8 ? '#ff1744' : (r > 0.45 ? '#a855f7' : '#5b21b6'));
        ctx.fillText(chars[Math.floor(Math.random() * chars.length)], i * size, drops[i] * size);
        if (drops[i] * size > c.height && Math.random() > 0.975) drops[i] = 0;
        drops[i]++;
      }
    }, 55);
  })();

  /* ---------- Eyes follow pointer / touch ---------- */
  (function () {
    var pupils = document.querySelectorAll('.pupil');
    var tx = innerWidth / 2, ty = innerHeight / 2;
    function move(x, y) { tx = x; ty = y; }
    addEventListener('mousemove', function (e) { move(e.clientX, e.clientY); });
    addEventListener('touchmove', function (e) { var t = e.touches[0]; move(t.clientX, t.clientY); }, { passive: true });
    addEventListener('touchstart', function (e) { var t = e.touches[0]; move(t.clientX, t.clientY); }, { passive: true });
    // idle wandering
    setInterval(function () {
      if (Math.random() > 0.6) move(Math.random() * innerWidth, Math.random() * innerHeight);
    }, 2200);
    (function loop() {
      pupils.forEach(function (p) {
        var eye = p.parentElement.getBoundingClientRect();
        var cx = eye.left + eye.width / 2, cy = eye.top + eye.height / 2;
        var a = Math.atan2(ty - cy, tx - cx);
        var d = Math.min(eye.width * 0.22, Math.hypot(tx - cx, ty - cy) / 12);
        p.style.transform = 'translate(calc(-50% + ' + Math.cos(a) * d + 'px), calc(-50% + ' + Math.sin(a) * d + 'px))';
      });
      requestAnimationFrame(loop);
    })();
  })();

  /* ---------- Mocking taunts + jump scare effects ---------- */
  (function () {
    var el = document.getElementById('taunt');
    var flash = document.getElementById('flash');
    var box = document.getElementById('box');
    var taunts = [
      'Firewall kamu? Lucu sekali. \u{1F480}',
      'Aku masuk lewat pintu depan. Tidak dikunci.',
      'Backup terakhir kapan? Oh... belum pernah.',
      'Admin-nya lagi tidur ya?',
      'Keamanan itu bukan hiasan, lek.',
      'Patch update itu gratis, lho.',
      'Jangan panik. Panik pun percuma. \u{1F608}',
      'Sampai jumpa di server berikutnya.'
    ];
    var i = 0;
    function next() {
      el.classList.remove('pop'); void el.offsetWidth;
      el.textContent = taunts[i % taunts.length];
      el.classList.add('pop');
      if (i % 2 === 1) {
        flash.classList.remove('on'); void flash.offsetWidth; flash.classList.add('on');
        box.classList.remove('shake'); void box.offsetWidth; box.classList.add('shake');
      }
      i++;
    }
    setTimeout(next, 1800);
    setInterval(next, 3600);
  })();

  /* ---------- Terminal log ---------- */
  (function () {
    var term = document.getElementById('term');
    var lines = [
      ['$ nmap -sV target.local', 'p'],
      ['> port 22 ........ OPEN (lol)', ''],
      ['> port 80 ........ OPEN (tanpa WAF)', ''],
      ['$ ./exploit --root --no-mercy', 'p'],
      ['> bypass auth ..... BERHASIL', ''],
      ['> dump database ... SELESAI', ''],
      ['> hapus jejak ..... SELESAI', ''],
      ['!! ACCESS: ROOT \u2026 NightStrom404', 'w'],
      ['!! kamu terlambat.', 'w']
    ];
    var li = 0, ci = 0, cur;
    function put() {
      if (li >= lines.length) {
        setTimeout(function () { term.innerHTML = ''; li = 0; ci = 0; put(); }, 3000);
        return;
      }
      if (ci === 0) {
        cur = document.createElement('div');
        if (lines[li][1]) cur.className = lines[li][1];
        term.appendChild(cur);
        term.scrollTop = term.scrollHeight;
      }
      cur.textContent = lines[li][0].slice(0, ++ci);
      var old = term.querySelector('.cursor'); if (old) old.remove();
      var s = document.createElement('span'); s.className = 'cursor'; cur.appendChild(s);
      if (ci >= lines[li][0].length) { li++; ci = 0; setTimeout(put, 380); }
      else setTimeout(put, 22 + Math.random() * 34);
    }
    put();
  })();

  /* ---------- Tab title: kadang berubah mengejek ---------- */
  (function () {
    var base = 'Hacked By NightStrom404';
    var alts = ['H4ck3d By N1ghtSt0rm404', 'Kamu Lengah :)', 'Hacked By NightStrom404'];
    var n = 0;
    setInterval(function () { document.title = alts[n++ % alts.length]; }, 1600);
  })();
</script>
</body>
</html>
