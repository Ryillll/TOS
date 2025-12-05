<?php
session_start();
include "koneksi.php";
$id = isset($_POST['id']) ? $_POST['id'] : '';
$nama_menu = isset($_POST['nama_menu']) ? $_POST['nama_menu'] : '';
$keterangan = isset($_POST['keterangan']) ? $_POST['keterangan'] : '';
$kat_menu = isset($_POST['kategori']) && is_numeric($_POST['kategori']) ? $_POST['kategori'] : 0;
$harga = isset($_POST['harga']) ? $_POST['harga'] : '';
$stok = isset($_POST['stok']) ? $_POST['stok'] : '';

$kode_rand = rand(10000, 99999) . "-";
$target_dir = "../aset/img/";
$target_file = "";
$statusUpload = 1;
$message = "";

if (isset($_FILES['foto']) && !empty($_FILES['foto']['name'])) {
    $target_file = $target_dir . $kode_rand . basename($_FILES['foto']['name']);
    $imagetype = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $cek = getimagesize($_FILES['foto']['tmp_name']);
    if ($cek === false) {
        $message = "Ini bukan file gambar.";
        $statusUpload = 0;
    } elseif ($_FILES['foto']['size'] > 5000000) {
        $message = "Ukuran file terlalu besar.";
        $statusUpload = 0;
    } elseif (!in_array($imagetype, ["jpg", "png", "jpeg"])) {
        $message = "Format file tidak valid.";
        $statusUpload = 0;
    } else {

        if (!move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/' . $target_file)) {
            $message = "File gagal diupload.";
            $statusUpload = 0;
        }
    }
}

if ($statusUpload == 0 && isset($_FILES['foto']['name'])) {
    echo '<script>alert("' . $message . ' Gambar gagal diupdate."); </script>';
    exit;
} else {
    $select = mysqli_query($conn, "SELECT * FROM tbdaftar_menu WHERE nama_menu = '$nama_menu' AND id != '$id'");
    if (mysqli_num_rows($select) > 0) {
        $_SESSION['alert'] = "danger|Menu sudah ada!";
    } else {
        $sql = "UPDATE tbdaftar_menu 
                SET 
                    nama_menu = '$nama_menu', 
                    keterangan = '$keterangan', 
                    kategori = $kat_menu, 
                    harga = '$harga', 
                    stok = '$stok'";

        if (!empty($target_file)) {
            $sql .= ", foto = '" . basename($target_file) . "'"; // Hanya simpan nama file di database
        }

        $sql .= " WHERE id = '$id'";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            $_SESSION['alert'] = "success|Berhasil mengubah status pesanan!";
        } else {
            $_SESSION['alert'] = "danger|Gagal mengubah status pesanan!";
        }
        header('location:../menu');
        exit;
    }
}
