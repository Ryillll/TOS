
<?php
session_start();
include "koneksi.php";
$id = $_POST['id'];
$menu = $_POST['menu'];
$jumlah = mysqli_real_escape_string($conn, $_POST['jumlah']);
$catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
$kode_order = mysqli_real_escape_string($conn, $_POST['kode_order']); 
$catatan = mysqli_real_escape_string($conn, $_POST['catatan']);


$query = mysqli_query($conn, "UPDATE tblist_order SET menu='$menu',jumlah='$jumlah',catatan='$catatan' WHERE idlist_order='$id'");
if ($query) {
  $select = mysqli_query($conn, "SELECT * FROM tblist_order WHERE menu ='$menu' && kode_order ='$kode_order' && idlist_order != $id");
  if (mysqli_num_rows($select) > 0) {
      $_SESSION['alert'] = "danger|Item yang dimasukan sudah ada";
      header("Location: ../index.php?x=orderitem&order=$kode_order&meja=$meja&pelanggan=$pelanggan&catatan=$catatan");
  } else {
    $_SESSION['alert'] = "success|Berhasil mengubah item pesanan!";
  }
} else {
  $_SESSION['alert'] = "danger|Data gagal diubah: " . mysqli_error($conn);
}
header("Location: ../index.php?x=orderitem&order=$kode_order&meja=$meja&pelanggan=$pelanggan&catatan=$catatan");
