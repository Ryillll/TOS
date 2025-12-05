<?php
include "koneksi.php";
session_start();

$kode_order = isset($_POST['kode_order']) ? $_POST['kode_order'] : null;
$meja = isset($_POST['meja']) ? $_POST['meja'] : null;
$pelanggan = isset($_POST['pelanggan']) ? $_POST['pelanggan'] : null;
$total = isset($_POST['total']) ? $_POST['total'] : 0;
$uang = isset($_POST['uang']) ? $_POST['uang'] : 0;

$kembalian = $uang - $total;


if (isset($_POST['bayar_validate'])) {
    if ($kembalian < 0) {
       $_SESSION['alert'] = "warning | Nominal Tidak Cukup";
        header('location : ../?x=orderitem&order=' . $kode_order . '&meja=' . $meja . '&pelanggan=' . $pelanggan . '');
                    
    } else {

        $query = mysqli_query($conn, "INSERT INTO tb_bayar (id_bayar, nominal_uang, total_bayar) 
                    VALUES ('$kode_order', '$uang', '$total')");

        if ($query) {
            $_SESSION['alert'] = "success | Pembayaran atas nama  $pelanggan  Berhasil";
            header('location:../order');
        } else {
            echo "<script>
                            alert('Pembayaran Gagal: " . mysqli_error($conn) . "');
                            window.history.back();
                        </script>";
        }
    }
}
