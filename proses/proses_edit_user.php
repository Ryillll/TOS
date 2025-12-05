<?php
include "koneksi.php";
session_start();
$id = $_POST['id'];
$name = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$nohp = $_POST['nohp'];
$level = $_POST['level'];
$alamat = $_POST['alamat'];

$select = mysqli_query($conn, "SELECT * FROM tbuser WHERE id='$id'");
if (mysqli_num_rows($select) > 1) {
    $_SESSION['alert'] = "danger| Username sudah terdaftar!";
} else {
    $sql = "UPDATE tbuser SET nama='$name', username='$username', password='$password', nohp='$nohp', level='$level', alamat='$alamat' WHERE id='$id'";
    $query = mysqli_query($conn, $sql);
    if ($query) {
        $_SESSION['alert'] = "success|Data berhasil diubah!";
        header('location: ../user');
    } else {
        $_SESSION['alert'] = "danger|Gagal mengubah data!";
    }
}
