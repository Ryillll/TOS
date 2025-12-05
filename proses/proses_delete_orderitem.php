<?php
session_start();
include "koneksi.php";

$id = $_POST['id'];
$kode_order =  $_POST['kode_order'];
$meja = $_POST['meja'];
$meja = $_POST['menu'];
$pelanggan = $_POST['pelanggan'];

$query =  mysqli_query($conn, "DELETE FROM tblist_order WHERE idlist_order = '$id'");
if ($query) {
    $_SESSION['alert'] = "success|Menu berhasil dihapus!";
    header('location:../index.php?x=orderitem&order=' . $kode_order . '&meja=' . $meja . '&pelanggan=' . $pelanggan);
} else {
    echo '<script>
        alert("Data gagal dihapus: ' . mysqli_error($conn) . '");
    </script>';
}
