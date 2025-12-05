<?php
session_start(); 
include "koneksi.php"; 

if (isset($_POST['submit_menu'])) {
    $nama_menu = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $keterangan = $_POST['keterangan'];
    $foto = $_FILES['foto']['name'];
    $tmp_name = $_FILES['foto']['tmp_name'];
    $folder = "../aset/img/";

    if (move_uploaded_file($tmp_name, $folder . $foto)) {
        $query = "INSERT INTO tbdaftar_menu (nama_menu, kategori, harga, stok, keterangan, foto)
                  VALUES ('$nama_menu', '$kategori', '$harga', '$stok', '$keterangan', '$foto')";

        if (mysqli_query($conn, $query)) {
            $_SESSION['alert'] = "success|Menu berhasil ditambahkan!";
            header('location:../menu');
        } else {
            $_SESSION['alert'] = "danger|Gagal menambahkan menu!";
            header('location:../menu');
        }
    } else {
        $_SESSION['alert'] = "warning|Gagal mengupload foto!";
        header('location:../menu');
    }
}
