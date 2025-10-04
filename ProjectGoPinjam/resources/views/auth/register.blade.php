<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register | GoPinjam</title>

  <!-- Bulma CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(145deg, #ffffff, #e8f9ef);
      overflow-x: hidden;
    }

    .navbar-item {
      color: #111;
      transition: color 0.3s ease;
    }
    .navbar-item:hover {
      color: #00AA13 !important;
      background-color: transparent !important;
    }
    .navbar-brand .navbar-item strong {
      color: #111 !important;
      pointer-events: none;
    }

    .login-container {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 80vh;
      flex-direction: column;
      padding: 1rem;
      position: relative;
      overflow: hidden;
    }

    .bg-circle {
      position: absolute;
      border-radius: 50%;
      background: rgba(0, 170, 19, 0.08);
      animation: move 10s infinite ease-in-out alternate;
    }

    .bg-circle.one {
      width: 220px;
      height: 220px;
      top: 15%;
      left: 10%;
      animation-delay: 0s;
    }

    .bg-circle.two {
      width: 300px;
      height: 300px;
      bottom: 10%;
      right: 8%;
      animation-delay: 2s;
    }

    @keyframes move {
      0% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(20px, -20px) scale(1.05); }
      100% { transform: translate(0, 0) scale(1); }
    }

    .box {
      border-radius: 16px;
      padding: 2.5rem;
      box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.08);
      animation: fadeInUp 0.9s ease forwards;
      opacity: 0;
      transform: translateY(30px);
      background: #fff;
      position: relative;
      z-index: 1;
      max-width: 400px;
      width: 100%;
    }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .button.is-primary {
      background-color: #00AA13;
      border: none;
      transition: 0.3s ease;
    }
    .button.is-primary:hover {
      background-color: #009110;
      transform: scale(1.03);
      box-shadow: 0 0 10px rgba(0, 170, 19, 0.3);
    }

    input.input {
      transition: 0.3s ease;
    }
    input.input:focus {
      border-color: #00AA13;
      box-shadow: 0 0 10px rgba(0, 170, 19, 0.2);
      transform: scale(1.02);
    }

    .footer {
      padding: 20px 0 !important;
      background: #f8f9fa;
      font-size: 0.8rem;
      color: #00AA13;
      width: 100%;
      text-align: center;
    }

    .message {
      width: 100%;
      max-width: 400px;
      margin-bottom: 1rem;
      animation: fadeInUp 0.6s ease forwards;
      opacity: 0;
    }

    .logo-anim {
      animation: pulse 3s infinite ease-in-out;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.05); opacity: 0.9; }
    }
  </style>
</head>

<body>
  <!-- NAVBAR -->
  <nav class="navbar" role="navigation" aria-label="main navigation">
    <div class="navbar-brand">
      <a class="navbar-item" href="{{ url('/') }}">
        <img src="{{ asset('image/gojek.jpeg') }}" width="32" height="32" alt="GoPinjam Logo">
        <strong style="margin-left:8px;">GoPinjam</strong>
      </a>
    </div>
  </nav>

  <!-- Background Animasi -->
  <div class="bg-circle one"></div>
  <div class="bg-circle two"></div>

  <!-- REGISTER FORM -->
  <div class="login-container">
    @if(session('success'))
    <article class="message is-success">
      <div class="message-header">
        <p>Success</p>
        <button class="delete" aria-label="delete"></button>
      </div>
      <div class="message-body">
        {{ session('success') }}
      </div>
    </article>
    @endif

    @if(session('error'))
    <article class="message is-danger">
      <div class="message-header">
        <p>Error</p>
        <button class="delete" aria-label="delete"></button>
      </div>
      <div class="message-body">
        {{ session('error') }}
      </div>
    </article>
    @endif

    <div class="box">
      <div class="has-text-centered" style="margin-bottom:1rem;">
        <img src="{{ asset('image/gojek.jpeg') }}" width="48" height="48" alt="GoPinjam Logo" class="logo-anim">
        <h1 class="title is-4" style="color:#111; margin-top:0.5rem;">Register</h1>
      </div>
      <p class="subtitle is-6 has-text-centered" style="color:#555;">Buat akun baru untuk menggunakan <b>GoPinjam</b></p>

      <form method="POST" action="{{ route('register.process') }}">
        @csrf
        <div class="field">
          <label class="label">Nama</label>
          <div class="control has-icons-left">
            <input class="input is-rounded @error('name') is-danger @enderror" type="text" name="name" placeholder="Nama lengkap" value="{{ old('name') }}" required>
            <span class="icon is-small is-left"><i class="fas fa-user"></i></span>
          </div>
          @error('name') <p class="help is-danger">{{ $message }}</p> @enderror
        </div>

        <div class="field">
          <label class="label">Email</label>
          <div class="control has-icons-left">
            <input class="input is-rounded @error('email') is-danger @enderror" type="email" name="email" placeholder="contoh@email.com" value="{{ old('email') }}" required>
            <span class="icon is-small is-left"><i class="fas fa-envelope"></i></span>
          </div>
          @error('email') <p class="help is-danger">{{ $message }}</p> @enderror
        </div>

        <div class="field">
          <label class="label">Password</label>
          <div class="control has-icons-left">
            <input class="input is-rounded @error('password') is-danger @enderror" type="password" name="password" placeholder="********" required>
            <span class="icon is-small is-left"><i class="fas fa-lock"></i></span>
          </div>
          @error('password') <p class="help is-danger">{{ $message }}</p> @enderror
        </div>

        <div class="field">
          <label class="label">Konfirmasi Password</label>
          <div class="control has-icons-left">
            <input class="input is-rounded" type="password" name="password_confirmation" placeholder="********" required>
            <span class="icon is-small is-left"><i class="fas fa-lock"></i></span>
          </div>
        </div>

        <div class="field">
          <button class="button is-primary is-fullwidth is-rounded">Register</button>
        </div>
      </form>

      <p class="has-text-centered" style="font-size:0.9rem; margin-top:1rem;">
        Sudah punya akun? <a href="{{ route('login') }}" style="color:#00AA13;">Login di sini</a>
      </p>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="content has-text-centered">
      <p style="font-size: 0.8rem; margin-bottom: 4px;">
        <strong>GoPinjam</strong> — Aplikasi Inventaris Barang untuk <em>Pemrograman Web</em><br>
        <a href="mailto:224443066@mhs.polman-bandung.ac.id">224443066@mhs.polman-bandung.ac.id</a>
      </p>
      <p style="font-size: 0.7rem; color: #777; margin-top: 2px;">
        &copy; 2025 Polman Bandung. All rights reserved.
      </p>
    </div>
  </footer>

  <!-- JS CLOSE ALERT -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      (document.querySelectorAll('.message .delete') || []).forEach(($delete) => {
        const $message = $delete.parentNode.parentNode;
        $delete.addEventListener('click', () => {
          $message.style.transition = 'opacity 0.4s ease';
          $message.style.opacity = '0';
          setTimeout(() => $message.remove(), 400);
        });
      });
    });
  </script>
</body>
</html>
