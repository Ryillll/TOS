<?php
include "koneksi.php";
session_start();
$id = $_POST['id'];
$sql = "DELETE FROM tbuser WHERE id = '$id' ";
$query = mysqli_query($conn, $sql);

if ($query) {
    $_SESSION['alert'] = "success|User berhasil dihapus!";
    header('location:../user');
} else {
    $_SESSION['alert'] = "danger|Gagal menghapus user!";
}
