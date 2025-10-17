<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SimAnGa</title>
    
    <!-- 🌈 Font modern seperti di beranda.php -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;  /* Gunakan font yang sama untuk keseragaman */
        }

        body {
            background: linear-gradient(135deg, #e6f0ff, #ffffff);  /* Match dengan tema beranda */
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background-color: white;
            padding: 40px;
            border-radius: 15px;  /* Lebih rounded untuk estetik */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 400px;
            width: 90%;
            position: relative;
            overflow: hidden;
        }

        .error-message {
            color: #e74c3c;  /* Warna merah untuk error, mudah dilihat */
            margin-bottom: 15px;
            font-weight: 500;
        }

        h1 {
            color: #4a90e2;  /* Warna biru seperti tema */
            margin-bottom: 30px;
            font-size: 28px;
            font-family: 'Montserrat', sans-serif;  /* Font tebal untuk judul */
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #6bd8ff;  /* Warna biru muda */
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 15px;
            border: 2px solid #d1f3ff;
            border-radius: 15px;
            font-size: 16px;
            transition: all 0.3s ease;
            outline: none;
        }

        input:focus {
            border-color: #9ef5ff;
            box-shadow: 0 0 0 3px rgba(107, 220, 255, 0.2);
        }

        button {
            background-color: #6bc4ff;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 15px;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: bold;
            margin-top: 10px;
        }

        button:hover {
            background-color: #4d82ff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(12, 88, 100, 0.3);
        }

        .decorations {
            margin-top: 30px;
        }

        .decoration {
            display: inline-block;
            width: 15px;
            height: 15px;
            background-color: #9effff;
            border-radius: 50%;
            margin: 0 5px;
            animation: bounce 1s infinite;
        }

        .decoration:nth-child(2) {
            animation-delay: 0.2s;
            background-color: #68e0f5;
        }

        .decoration:nth-child(3) {
            animation-delay: 0.4s;
            background-color: #15a3ca;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 30px 20px;
            }
            
            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <?php
        if (isset($_GET['error'])) {
            echo '<div class="error-message">Nama dan NIK tidak cocok. Silakan coba lagi.</div>';
        }
        ?>
        <h1>Selamat Datang!</h1>
        
        <form action="login_proses.php" method="POST">
            <div class="input-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama kamu..." required>
            </div>
            
            <div class="input-group">
                <label for="NIK">NIK</label>
                <input type="text" id="NIK" name="NIK" placeholder="Masukkan NIK kamu..." required>
            </div>
            
            <button type="submit">Masuk</button>
        </form>
        
        <div class="decorations">
            <div class="decoration"></div>
            <div class="decoration"></div>
            <div class="decoration"></div>
        </div>
    </div>
</body>
</html>