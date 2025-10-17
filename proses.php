<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $NIK = mysqli_real_escape_string($conn, $_POST['NIK']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak_user']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $isi_aduan = mysqli_real_escape_string($conn, $_POST['isi_aduan']);

    // default status awal = 1 (misal “Menunggu”)
    $id_status = 1;
    $id_admin = NULL; // belum ada admin yang menangani

    $sql = "INSERT INTO aduan (NIK, nama, isi_aduan, id_kategori, id_status, id_admin, kontak_user, lokasi)
            VALUES ('$NIK', '$nama', '$isi_aduan', '$id_kategori', '$id_status', NULL, '$kontak', '$lokasi')";

    if (mysqli_query($conn, $sql)) {
        echo "Aduan berhasil dikirim! Terima kasih atas partisipasimu.";
    } else {
        echo "Terjadi kesalahan: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
