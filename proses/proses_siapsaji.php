<?php
include "koneksi.php";
if (isset($_POST['siapsaji_validate'])) {
  $id = intval($_POST['id']); // Gunakan intval untuk menghindari SQL injection
  $catatan = mysqli_real_escape_string($conn, $_POST['catatan']); 

  $query = mysqli_query($conn, "UPDATE tblist_order SET catatan='$catatan', status=2 WHERE idlist_order='$id'");

  if ($query) {
    $_SESSION['alert'] = "Succes! Berhasil mengubah status pesanan!";
    header('location:../order');
  } else {
    $error_message = addslashes(mysqli_error($conn));
    echo "<script>
                alert('Menu gagal di berikan: $error_message');
                window.location='../dapur';
              </script>";
  }
}
