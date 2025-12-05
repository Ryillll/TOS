<?php
session_start();
include "koneksi.php";

$id = $_POST['id'];
$jenismenu = $_POST['jenismenu'];
$katmenu = $_POST['katmenu'];

$select = mysqli_query($conn, "SELECT kategori_menu FROM tb_kategorimenu WHERE kategori_menu='$katmenu'");
if (mysqli_num_rows($select) > 1) {
  $_SESSION['alert'] = "danger|Kategori menu sudah terdaftar!";
} else {
    $sql = "UPDATE tb_kategorimenu SET jenis_menu='$jenismenu', kategori_menu='$katmenu' WHERE id_kat_menu='$id'";
    $query = mysqli_query($conn, $sql);
    if ($query) {
       $_SESSION['alert'] = "success|Kategori menu berhasil diubah!";
        header('location: ../katmenu');
    } else {
       $_SESSION['alert'] = "danger|Gagal mengubah kategori menu!";
    }
}
