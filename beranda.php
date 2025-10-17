<?php
session_start();  // Pindahkan ke sini, di awal file
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SimAnGa</title>

  <!-- 🌈 Font modern dan estetik -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">  <!-- Untuk ikon hati -->

  <style>
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #e6f0ff, #ffffff);
      color: #2c3e50;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      scroll-behavior: smooth;
    }


    /* 🌟 Navbar */
    header {
      position: sticky;
      top: 0;
      z-index: 999;
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(12px);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);  /* Shadow lebih halus dan cantik */
      border-radius: 0 0 10px 10px;  /* Sudut melengkung di bagian bawah */
    }
    .navbar {
      width: 95%;
      margin: 0 auto;
      padding: 15px 0;  /* Padding lebih nyaman */
      transition: all 0.3s ease;  /* Transisi halus saat scroll */
    }
    .navbar-brand img {
      height: 70px;  /* Ukuran logo sedikit lebih besar */
      border-radius: 8px;  /* Sudut logo melengkung */
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }
    .navbar-brand img:hover {
      transform: scale(1.1) rotate(-5deg);  /* Efek hover lebih menarik */
      box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);  /* Shadow saat hover */
    }

    .navbar-nav .nav-link {
      color: #34495e;
      font-weight: 500;
      font-size: 1.1rem;  /* Ukuran font sedikit lebih besar */
      padding: 10px 25px;  /* Padding lebih lega */
      position: relative;
      transition: color 0.3s ease, transform 0.3s ease;  /* Transisi halus */
    }

    .navbar-nav .nav-item {
      margin: 0 10px;  /* Tambahan untuk jarak ekstra, jika dibutuhkan */
    }

    .navbar-nav .nav-link:hover {
      color: #4a90e2;  /* Warna hover lebih cerah */
      transform: translateY(-2px);  /* Efek lift sedikit */
    }
    .navbar-nav .nav-link::after {
      content: "";
      position: absolute;
      width: 0;
      height: 2px;
      left: 50%;
      bottom: 8px;
      background: linear-gradient(90deg, #4a90e2, #6f5de7);
      transition: width 0.4s ease, left 0.4s ease;
    }
    .navbar-nav .nav-link:hover::after {
      width: 100%;
      left: 0;
    }

    /* 🌈 Hero Section */
    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 95%;
      margin: 50px auto;
      padding: 50px;
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.05);
      overflow: hidden;
      animation: fadeIn 1s ease-out;
    }

    .herotext {
      flex: 1;
      animation: slideInLeft 1.2s ease forwards;
    }

    .herotext h1 {
      font-family: 'Montserrat', sans-serif;
      font-size: 2.8rem;
      color: #4a90e2;
      margin-bottom: 20px;
      line-height: 1.2;
    }

    .herotext p {
      font-size: 1.2rem;
      color: #555;
      line-height: 1.8;
    }

    .hero-image {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      animation: slideInRight 1.2s ease forwards;
    }

    .hero-image img {
      max-height: 360px;
      width: auto;
      border-radius: 15px;
      animation: float 4s ease-in-out infinite;
    }

    /* ✨ Section Aduan */
    .aduan-preview {
      width: 95%;
      margin: 40px auto;
      background: #ffffff;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.05);
      text-align: center;
      animation: fadeIn 1.5s ease-out;
    }

    .aduan-preview h2 {
      font-size: 1.9rem;
      color: #6f5de7;
      margin-bottom: 30px;
      font-family: 'Montserrat', sans-serif;
    }

    .aduan-list {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
      gap: 25px;
    }

    .aduan-card h3 {
      color: #4a90e2;
      font-weight: 600;
      margin-bottom: 10px;
      font-size: 1.1rem;
    }

    .aduan-card p {
      color: #333;
      font-size: 0.95rem;
      line-height: 1.6;
    }

    /* Pastikan aduan-card tetap responsif */
    .aduan-card {
      background-color: #e0e7ff;
      border-radius: 10px;
      padding: 15px;
      width: 300px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s;
      position: relative;  /* Tambahkan ini agar positioning absolute relatif ke card */
    }
    .aduan-card:hover {
      transform: translateY(-5px);
    }

    .aduan-card .like-icon {
      position: absolute;
      bottom: 10px;
      right: 10px;
      font-size: 1.5em;  /* Ukuran kecil */
      color: #8c01ff;
      text-decoration: none;
      cursor: pointer;
      transition: color 0.3s, transform 0.3s;
    }
    .aduan-card .like-icon:hover {
      color: #55b3df;
      transform: scale(1.1);
    }

    /* 🌈 Footer */
    footer {
      background: rgba(74, 144, 226, 0.1);
      padding: 20px 0;
      text-align: center;
      margin-top: auto;  /* Menempel di bawah */
      color: #4a90e2;
      font-size: 0.9rem;
    }
    footer p {
      margin: 0;
    }
    footer a {
      color: #6f5de7;
      text-decoration: none;
      transition: color 0.3s;
    }
    footer a:hover {
      color: #4a90e2;
    }

    /* 🌐 Responsif */
    @media (max-width: 768px) {

      .navbar-nav {
        background: rgba(255, 255, 255, 0.95);  /* Latar belakang menu mobile */
        padding: 15px;
        border-radius: 10px;
      }
      .navbar-nav .nav-link {
        padding: 12px;
        text-align: center;
      }

      .aduan-card .like-button {
        bottom: 5px;
        right: 5px;
        padding: 8px 15px;
        font-size: 0.9rem;
      }
      .hero {
        flex-direction: column;
        padding: 30px;
      }
      .herotext h1 {
        font-size: 2rem;
      }
      .hero-image img {
        max-height: 280px;
      }
    }

    /* 🔥 Animations */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-50px); }
      to { opacity: 1; transform: translateX(0); }
    }

    @keyframes slideInRight {
      from { opacity: 0; transform: translateX(50px); }
      to { opacity: 1; transform: translateX(0); }
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-12px); }
    }
  </style>
</head>

<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-light">
      <div class="container-fluid">
        <a class="navbar-brand" href="beranda.php">
          <img src="LOGOASLI.png" alt="logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="beranda.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
            <li class="nav-item"><a class="nav-link" href="buataduan.php">Buat Keluhan</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main>
    <section class="hero">
      <div class="herotext">
        <h1>HALO, WARGA!!</h1>
        <p>
          SAMPAIKAN KELUHAN, SARAN, ATAU LAPORAN ANDA DI SINI.<br/>
          MARI WUJUDKAN LINGKUNGAN YANG LEBIH BAIK UNTUK SEMUA 💪
        </p>
      </div>
      <div class="hero-image">
        <img src="Adobe Express - file.png" alt="gambar utama">
      </div>
    </section>

    <section class="aduan-preview">
      <h2>Preview Keluhan Terbaru dari Warga Lain</h2>
      <div class="aduan-list">
      <?php
          include 'koneksi.php';
          $sql = "SELECT id_aduan, nama, isi_aduan, waktu_aduan, lokasi, likes FROM aduan ORDER BY waktu_aduan DESC LIMIT 5";
          $result = mysqli_query($conn, $sql);
          if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
              $isi_aduan_short = substr(htmlspecialchars($row['isi_aduan']), 0, 100) . '...';
              echo '<div class="aduan-card">';
              echo '<h3>' . htmlspecialchars($row['nama']) . ' - ' . htmlspecialchars($row['lokasi']) . '</h3>';
              echo '<p><strong>Keluhan:</strong> ' . $isi_aduan_short . '</p>';
              echo '<p><strong>Waktu:</strong> ' . htmlspecialchars($row['waktu_aduan']) . '</p>';
              // Ikon like dengan jumlah, ganti dengan ikon hati
              echo '<a href="like.php?id=' . htmlspecialchars($row['id_aduan']) . '" class="like-icon">';
              echo '<i class="fas fa-heart"></i> ';  // Ikon hati dari Font Awesome
              echo htmlspecialchars($row['likes']);  // Hanya angka likes
              echo '</a>';
              echo '</div>';
            }
          } else {
            echo '<p>Tidak ada keluhan terbaru untuk ditampilkan.</p>';
          }
          mysqli_close($conn);
      ?>
      </div>
    </section>
  </main>

  <!-- 🌈 Footer Baru -->
  <footer>
    <p>&copy; 2023 SimAnGa. Semua hak cipta dilindungi. <a href="#">Kontak Kami</a> | <a href="#">Kebijakan Privasi</a></p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
