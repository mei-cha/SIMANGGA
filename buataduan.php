<?php
include 'koneksi.php'; // koneksi ke database

// Ambil data kategori
$kategori_result = mysqli_query($conn, "SELECT * FROM kategori");

// Debug: kalau query gagal, langsung kasih pesan
if (!$kategori_result) {
    die("Query kategori gagal: " . mysqli_error($conn));
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Aduan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', 'Times New Roman', serif;
            background-color: #cff3f9;
        }

         /* NAVBAR */
      .navbar {
        margin: 10px auto; /* kasih jarak atas-bawah, dan auto kiri-kanan biar center */
        width: 95%; /* jangan full 100% biar ada space */
        background: linear-gradient(90deg, #8c01ff, #55b3df); 
        color: #fff;
        display: flex;
        justify-content: space-between; /* logo kiri, menu kanan */
        align-items: center;
        padding: 10px 40px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2); /* lebih tebal biar melayang */
        border-radius: 45px; /* sudut bundar */
        position: sticky; /* biar nempel di atas saat scroll */
        top: 10px; /* biar ada jarak saat sticky */
        z-index: 999;
      }

        .navbar .logo img {
            height: 70px; /* atur tinggi */
            width: auto;
            /* KOREKSI: Pastikan logo responsif */
            max-width: 100%;
        }

        /* list menu */
        .nav-links {
            list-style: none;
            display: flex;
            gap: 30px;
            margin: 0;
            padding: 0;
        }

        /* item menu */
        .nav-links a {
            text-decoration: none;
            color: white;
            font-size: 20px;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-family: 'Georgia', 'Times New Roman', serif;
        }

        /* hover effect */
        .nav-links a:hover {
            background-color: rgba(255,255,255,0.15);
            transform: translateY(-2px);
        }

        /* Main Content */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Hero Section */
        .hero {
            background-color: rgb(141, 206, 234);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            text-align: center;
        }

        .hero h1 {
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .hero p {
            color: #666;
            font-size: 18px;
        }

        /* Form Section */
        .form-section {
            background-color: rgb(141, 206, 234);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-section h2 {
            margin-bottom: 30px;
            color: #111314;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #000000;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #5ae7f1;
            border-radius: 5px;
            font-size: 16px;
            /* KOREKSI: Pastikan input responsif dan tidak overflow */
            max-width: 100%;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn {
            background-color: #4b68e9;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
            /* KOREKSI: Buat button full-width di mobile */
            width: 100%;
            max-width: 300px; /* Batasi di desktop */
        }

        .submit-btn:hover {
            background-color: #10316e;
        }

        /* KOREKSI: Media Queries untuk Responsif */
        /* Tablet (max-width: 768px) */
        @media (max-width: 768px) {
            .navbar {
                padding: 10px 20px; /* Kurangi padding */
                gap: 10px; /* Tambah gap jika perlu stack */
            }

            .nav-links {
                gap: 15px; /* Kurangi gap menu */
            }

            .nav-links a {
                font-size: 16px; /* Kurangi font menu */
                padding: 6px 12px;
            }

            .container {
                padding: 16px; /* Kurangi padding container */
            }

            .hero {
                padding: 30px 20px; /* Kurangi padding hero */
            }

            .hero h1 {
                font-size: 2rem; /* Kurangi ukuran h1 */
            }

            .hero p {
                font-size: 16px; /* Kurangi ukuran p */
            }

            .form-section {
                padding: 30px 20px; /* Kurangi padding form */
            }

            .form-section h2 {
                font-size: 1.5rem; /* Kurangi ukuran h2 */
            }

            .form-group input,
            .form-group textarea,
            .form-group select {
                padding: 12px; /* Sedikit lebih besar untuk touch */
                font-size: 16px; /* Minimal untuk mobile accessibility */
            }

            .submit-btn {
                padding: 14px 20px; /* Sesuaikan button */
                max-width: 100%; /* Full-width di tablet */
            }

            .navbar .logo img {
                height: 50px; /* Kurangi logo */
            }
        }

        /* Mobile (max-width: 600px) */
        @media (max-width: 600px) {
            .navbar {
                flex-direction: column; /* Stack logo dan menu vertikal */
                padding: 8px 16px;
                gap: 10px;
                text-align: center;
            }

            .nav-links {
                flex-wrap: wrap; /* Izinkan wrap menu */
                justify-content: center;
                gap: 10px;
            }

            .nav-links a {
                font-size: 14px; /* Font lebih kecil */
                padding: 6px 10px;
            }

            .container {
                padding: 12px; /* Padding minimal */
            }

            .hero {
                padding: 20px 16px;
                margin-bottom: 20px;
            }

            .hero h1 {
                font-size: 1.8rem;
            }

            .hero p {
                font-size: 14px;
                line-height: 1.5;
            }

            .form-section {
                padding: 20px 16px;
            }

            .form-section h2 {
                font-size: 1.3rem;
                text-align: center;
            }

            .form-group {
                margin-bottom: 16px; /* Kurangi margin antar field */
            }

            .form-group label {
                font-size: 14px; /* Label lebih kecil */
            }

            .form-group input,
            .form-group textarea,
            .form-group select {
                padding: 12px;
                font-size: 16px; /* Tetap 16px untuk kemudahan input mobile */
            }

            .form-group textarea {
                min-height: 100px; /* Kurangi tinggi textarea */
            }

            .submit-btn {
                padding: 16px;
                font-size: 16px;
                width: 100%; /* Full-width */
            }

            .navbar .logo img {
                height: 40px; /* Logo lebih kecil */
            }
        }

        /* Layar sangat kecil (max-width: 480px) */
        @media (max-width: 480px) {
            .hero h1 {
                font-size: 1.5rem;
            }

            .hero p {
                font-size: 13px;
            }

            .form-section h2 {
                font-size: 1.2rem;
            }

            .nav-links {
                gap: 5px;
            }

            .nav-links a {
                font-size: 12px;
                padding: 4px 8px;
            }

            .form-group label {
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo">
              <img src="LOGOASLI.png">
        </div>
        <ul class="nav-links">
          <li><a href="beranda.html">Home</a></li>
          <li><a href="#">Contact</a></li>
          <li><a href="buataduan.html">Buat Keluhan</a></li>
        </ul>
      </nav>

    <!-- Main Content -->
    <div class="container">
        <!-- Hero Section -->
        <div class="hero">
            <h1>Aduan Warga</h1>
            <p>Sampaikan aduan dan aspirasi Anda untuk membangun lingkungan yang lebih baik</p>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <h2>Formulir Aduan</h2>
            <form action="proses.php" method="POST" id="aduanForm">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" required>
                </div>

                <div class="form-group">
                    <label for="NIK">NIK</label>
                    <input type="text" id="NIK" name="NIK" required>
                </div>

                <div class="form-group">
                    <label for="kontak_user">Nomor Telepon</label>
                    <input type="text" id="kontak_user" name="kontak_user" required>
                </div>

                <div class="form-group">
                    <label>Kategori Aduan:</label><br>
                        <select name="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php
                            if (mysqli_num_rows($kategori_result) > 0) {
                                while ($row = mysqli_fetch_assoc($kategori_result)) {
                                    $id = htmlspecialchars($row['id_kategori']);
                                    $nama = htmlspecialchars($row['jenis_kategori']);
                                    echo "<option value=\"{$id}\">{$nama}</option>";
                                }
                            } else {
                                echo "<option value=\"\">(Belum ada kategori)</option>";
                            }
                        ?>
                        </select>
                </div>

                <div class="form-group">
                    <label for="isi">Isi Aduan</label>
                    <textarea id="isi_aduan" name="isi_aduan" placeholder="Jelaskan aduan Anda secara detail..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="lokasi">Lokasi Kejadian</label>
                    <input type="text" id="lokasi" name="lokasi" placeholder="Contoh: Jl. Merdeka No. 10, Kelurahan X" required>
                </div>

                

                <button type="submit" class="submit-btn">Kirim Aduan</button>
            </form>
        </div>
    </div>

</body>
</html>