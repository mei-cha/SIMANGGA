<?php
session_start();  // Pastikan session diaktifkan
include 'koneksi.php';  // File koneksi database Anda

if (!isset($_SESSION['users_NIK'])) {
    // Jika tidak login (users_NIK tidak set), redirect ke halaman login
    header("Location: login.php");  // Ganti dengan halaman login Anda
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_aduan = intval($_GET['id']);
    $nik = $_SESSION['users_NIK'];  // Gunakan users_NIK dari session Anda
    
    // Periksa apakah like sudah ada
    $check_sql = "SELECT * FROM likes WHERE id_aduan = ? AND nik = ?";
    $stmt_check = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($stmt_check, "is", $id_aduan, $nik);
    mysqli_stmt_execute($stmt_check);
    mysqli_stmt_store_result($stmt_check);  // Ini sudah benar
    
    if (mysqli_stmt_num_rows($stmt_check) > 0) {  // Ganti mysqli_num_rows dengan mysqli_stmt_num_rows
        // Sudah like, jadi batal (delete like)
        $delete_sql = "DELETE FROM likes WHERE id_aduan = ? AND nik = ?";
        $stmt_delete = mysqli_prepare($conn, $delete_sql);
        mysqli_stmt_bind_param($stmt_delete, "is", $id_aduan, $nik);
        mysqli_stmt_execute($stmt_delete);
        
        // Decrement likes di tabel aduan
        $update_sql = "UPDATE aduan SET likes = likes - 1 WHERE id_aduan = ? AND likes > 0";
        $stmt_update = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($stmt_update, "i", $id_aduan);
        mysqli_stmt_execute($stmt_update);
        mysqli_stmt_close($stmt_update);
    } else {
        // Belum like, jadi tambahkan
        $insert_sql = "INSERT INTO likes (id_aduan, nik) VALUES (?, ?)";
        $stmt_insert = mysqli_prepare($conn, $insert_sql);
        mysqli_stmt_bind_param($stmt_insert, "is", $id_aduan, $nik);
        mysqli_stmt_execute($stmt_insert);
        
        // Increment likes di tabel aduan
        $update_sql = "UPDATE aduan SET likes = likes + 1 WHERE id_aduan = ?";
        $stmt_update = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($stmt_update, "i", $id_aduan);
        mysqli_stmt_execute($stmt_update);
        mysqli_stmt_close($stmt_update);
    }
    
    mysqli_stmt_close($stmt_check);
    mysqli_close($conn);
    
    header("Location: beranda.php");
    exit();
} else {
    echo "ID aduan tidak valid.";
    header("Location: beranda.php");
    exit();
}
?>
