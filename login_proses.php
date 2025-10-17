<?php
session_start();  // Mulai session di awal

// Koneksi ke database
$host = "localhost";
$user = "root"; // ganti sesuai user database kamu
$password = ""; // ganti sesuai password database kamu
$dbname = "simangga"; // ganti sesuai nama database kamu

$conn = new mysqli($host, $user, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari form, dengan pengecekan
if (isset($_POST['nama']) && isset($_POST['NIK'])) {
    $nama = trim(htmlspecialchars($_POST['nama']));  // Bersihkan input
    $NIK = trim(htmlspecialchars($_POST['NIK']));    // Bersihkan input

    // Query untuk cek data user
    $sql = "SELECT * FROM users WHERE nama = ? AND NIK = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nama, $NIK);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // Login berhasil
        $user = $result->fetch_assoc();  // Gunakan $user, bukan $users

        // Simpan data user ke session
        $_SESSION['users_id'] = $user['id'];  // Perbaiki typo dari $users menjadi $user
        $_SESSION['users_nama'] = $user['nama'];
        $_SESSION['users_NIK'] = $user['NIK'];

        // Redirect ke halaman beranda
        header("Location: beranda.php");
        exit();
    } else {
        // Login gagal
        echo "Nama dan NIK tidak cocok. Silakan coba lagi.";
    }

    $stmt->close();
} else {
    // Jika field tidak disetel
    echo "Error: Nama atau NIK tidak ditemukan dalam form. Silakan coba lagi.";
}

$conn->close();
?>