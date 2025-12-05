<?php
include "koneksi.php";
session_start();

$pelanggan = isset($_POST['pelanggan']) ? $_POST['pelanggan'] : null;

if (isset($_POST['antar_item'])) {
    $id = intval($_POST['id']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']); 

    $query = mysqli_query($conn, "UPDATE tblist_order SET catatan='$catatan', status=3 WHERE idlist_order='$id'");

    if ($query) {
        $_SESSION['alert']="success | Pesanan a.n $pelanggan Berhasil Diantar";
        header('location:../order');
    } else {
        $error_message = addslashes(mysqli_error($conn));
        echo "<script>
                alert('Order gagal di berikan: $error_message');
                window.location='../index.php?x=orderitem&order=$kode_order&meja=$meja&pelanggan=$pelanggan&catatan=$catatan';
              </script>";
    }
}
?>
