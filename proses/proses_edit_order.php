<?php
include "koneksi.php";
session_start(); 
$id_order = $_POST['id_order'];
$meja = $_POST['meja'];
$pelanggan = $_POST['pelanggan'];

$select = mysqli_query($conn, "SELECT * FROM tborder WHERE id_order='$id_order'");

if (mysqli_num_rows($select) > 0) { 
    $sql = "UPDATE tborder SET meja='$meja', pelanggan='$pelanggan' WHERE id_order='$id_order'";
    $query = mysqli_query($conn, $sql);
    if ($query) {
        $_SESSION['alert'] = "success|Data berhasil diubah!";
    } else {
        $_SESSION['alert'] = "danger|Data gagal diubah: " . mysqli_error($conn);
    }
    header('location:../order');
} else {
    $_SESSION['alert'] = "warning|Data tidak ditemukan!";
    header('location:../order');
}
