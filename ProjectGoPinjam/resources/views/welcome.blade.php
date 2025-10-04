<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GoPinjam | Homepage</title>

  <!-- Bulma -->
  <link href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    * { box-sizing: border-box; scroll-behavior: smooth; }
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      overflow-x: hidden;
      background: linear-gradient(135deg, #f9fafb 0%, #ffffff 100%);
    }

    /* NAVBAR TETAP */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 10;
      background-color: rgba(255,255,255,0.9);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid #eee;
      transition: background 0.4s ease;
    }
    .navbar-item strong { color: #111; }
    .navbar-item:hover { color: #00AA13 !important; background: transparent !important; }
    .button.is-dark { background-color: #00AA13; border: none; }
    .button.is-dark:hover { background-color: #009a11; }

    /* ANIMASI LATAR BULAT */
    .animated-bg {
      position: fixed;
      width: 100%;
      height: 100%;
      top: 0; left: 0;
      overflow: hidden;
      z-index: 0;
    }
    .circle {
      position: absolute;
      border-radius: 50%;
      background: rgba(0,170,19,0.1);
      animation: float 10s ease-in-out infinite;
    }
    .circle:nth-child(1) { width: 180px; height: 180px; top: 10%; left: 15%; animation-delay: 0s; }
    .circle:nth-child(2) { width: 250px; height: 250px; bottom: 15%; right: 10%; animation-delay: 2s; }
    .circle:nth-child(3) { width: 120px; height: 120px; top: 60%; left: 35%; animation-delay: 4s; }

    @keyframes float {
      0%, 100% { transform: translateY(0) scale(1); opacity: 0.7; }
      50% { transform: translateY(-30px) scale(1.1); opacity: 0.4; }
    }

    /* HERO SECTION */
    .hero {
      text-align: center;
      padding-top: 180px;
      position: relative;
      z-index: 1;
    }
    .hero h1 {
      font-size: 2.8rem;
      font-weight: 700;
      color: #111;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeUp 1s ease forwards;
    }
    .hero p {
      font-size: 1.1rem;
      margin: 1rem 0 2rem;
      color: #444;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeUp 1s ease 0.4s forwards;
    }
    .hero .button {
      font-weight: 600;
      transition: all 0.3s ease;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeUp 1s ease 0.8s forwards;
    }
    .hero .button:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* FOOTER */
    .footer {
      text-align: center;
      padding: 30px 0;
      background: #f8f9fa;
      font-size: 0.85rem;
      color: #00AA13;
      position: relative;
      z-index: 1;
      animation: fadeIn 1.2s ease 1.2s forwards;
      opacity: 0;
    }
    @keyframes fadeIn { from{opacity:0;} to{opacity:1;} }

    a { color: #00AA13; }
    a:hover { text-decoration: underline; }
  </style>
</head>

<body>
  <!-- ANIMATED BACKGROUND -->
  <div class="animated-bg">
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
  </div>

  <!-- NAVBAR -->
  <nav class="navbar" role="navigation" aria-label="main navigation">
    <div class="navbar-brand">
      <a class="navbar-item" href="{{ route('welcome') }}">
        <img src="image/gojek.jpeg" width="32" height="32" alt="Logo GoPinjam">
        <strong style="margin-left:8px;">GoPinjam</strong>
      </a>
    </div>

    <div id="navbarBasic" class="navbar-menu">
      <div class="navbar-start">
      </div>

      <div class="navbar-end">
        <div class="navbar-item">
          <div class="buttons">
            <a href="{{ route('register') }}" class="button">Sign Up</a>
            <a href="{{ route('login') }}" class="button is-dark">Login</a>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-body">
      <h1>Kelola peminjaman barang <br> lebih mudah, efisien & praktis</h1>
      <p><b>GoPinjam</b> membantu Anda mengatur peminjaman barang, meminimalisir masalah, dan meningkatkan pengalaman pengguna.</p>
      <a href="{{ route('login') }}" class="button is-rounded is-dark is-medium">
      Get Started
      </a>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="content has-text-centered">
      <p>
        <strong>GoPinjam</strong> — Aplikasi Inventaris Barang untuk mata kuliah <em>Pemrograman Web</em><br>
        <a href="mailto:224443066@mhs.polman-bandung.ac.id">224443066@mhs.polman-bandung.ac.id</a>
      </p>
      <p style="font-size:0.75rem; color:#777; margin-top:5px;">
        &copy; 2025 Polman Bandung. All rights reserved.
      </p>
    </div>
  </footer>
</body>
</html>
