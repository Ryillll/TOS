<?php
session_start();
include "koneksi.php";

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM tbdaftar_menu WHERE id = '$id'";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        $_SESSION['alert'] = "success|Menu berhasil dihapus!";
    } else {
        $_SESSION['alert'] = "danger|Gagal menghapus menu!";
    }
    header('location:../menu'); // Redirect ke halaman menu
} else {
    $_SESSION['alert'] = "warning|ID menu tidak ditemukan!";
    header('location:../menu');
}
