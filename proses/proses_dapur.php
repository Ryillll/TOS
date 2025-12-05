<?php
session_start();
include "koneksi.php";
if (isset($_POST['terima_order_validate'])) {
  $id = intval($_POST['id']); // Gunakan intval untuk menghindari injeksi SQL
  $catatan = mysqli_real_escape_string($conn, $_POST['catatan']); // Sanitasi input

  // Update status dan catatan pesanan
  $query = mysqli_query($conn, "UPDATE tblist_order SET catatan='$catatan', status=1 WHERE idlist_order='$id'");

  if ($query) {
    $_SESSION['alert'] = "success|Status berhasil diubah!";
    header('location:../dapur');
  } else {
    $error_message = addslashes(mysqli_error($conn));
  
              $_SESSION['alert'] = "danger | Gagal Terima order";
    header('location:../dapur');
  }
}
?>

