<?php
session_start();
include "koneksi.php";

$id = $_POST['id'];

$sql = "DELETE FROM tb_kategorimenu WHERE id_kat_menu = '$id' ";
$query = mysqli_query($conn, $sql);


if ($query) {
    $_SESSION['alert'] = "success|Kategori menu berhasil dihapus!";
} else {
    $_SESSION['alert'] = "danger|Gagal menghapus kategori menu!";
}
header('location:../katmenu');
