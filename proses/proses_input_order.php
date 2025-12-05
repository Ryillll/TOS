<?php
include "koneksi.php";
session_start();


$kode_order = $_POST['kode_order'];
$meja = $_POST['meja'];
$pelanggan = $_POST['pelanggan'];


if (isset($_POST['input_order_validate'])) {
    // Cek apakah kode_order sudah ada
    $select = mysqli_query($conn, "SELECT * FROM tborder WHERE id_order ='$kode_order'");
    if (mysqli_num_rows($select) > 0) {
        echo "<script>
                alert('Kode Order sudah terdaftar');
                window.location='../order';
              </script>";
    } else {
        $query = mysqli_query($conn, "INSERT INTO tborder (id_order, meja, pelanggan, pelayan) 
            VALUES ('$kode_order', '$meja', '$pelanggan', '$_SESSION[id_cafe]')");

        if ($query) {
            $_SESSION['alert'] = "success|Order berhasil ditambahkan: ";
            header("Location: ../index.php?x=orderitem&order=$kode_order&meja=$meja&pelanggan=$pelanggan");
            exit;
        } else {
            $_SESSION['alert'] = "danger|Order gagal ditambahkan: " . mysqli_error($conn);
            header("Location: ../order");
            exit;
        }
    }
} else {
    echo "<script>
            alert('Aksi tidak valid');
            window.location='../order';
          </script>";
}
