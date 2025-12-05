<?php
include "koneksi.php";
session_start();

// Ambil data dari form
$kode_order = $_POST['kode_order'];
$meja = $_POST['meja'];
$pelanggan = $_POST['pelanggan'];
$catatan = $_POST['catatan'];
$jumlah = $_POST['jumlah'];
$menu = $_POST['menu'];

if (isset($_POST['input_orderitem'])) {
    // Cek apakah item sudah ada di order
    $select = mysqli_query($conn, "SELECT * FROM tblist_order WHERE menu ='$menu' AND kode_order ='$kode_order'");
    if (mysqli_num_rows($select) > 0) {
        echo "<script>
                alert('Item yang dimasukan sudah ada');
                window.location='../index.php?x=orderitem&order=$kode_order&meja=$meja&pelanggan=$pelanggan&catatan=$catatan';
              </script>";
    } else {
        // Cek stok dari menu
        $query_stok = mysqli_query($conn, "SELECT stok FROM tbdaftar_menu WHERE id = '$menu'");
        $data_stok = mysqli_fetch_assoc($query_stok);
        $stok_sekarang = $data_stok['stok'];

        // Validasi stok mencukupi
        if ($stok_sekarang < $jumlah) {
                    $_SESSION['alert'] = "warning | Stok tidak mencukupi. Stok saat ini: $stok_sekarang";
                    header("Location: ../index.php?x=orderitem&order=$kode_order&meja=$meja&pelanggan=$pelanggan&catatan=$catatan");
                    exit;
        } else {
            // Kurangi stok
            $stok_baru = $stok_sekarang - $jumlah;
            $update_stok = mysqli_query($conn, "UPDATE tbdaftar_menu SET stok = '$stok_baru' WHERE id = '$menu'");

            if ($update_stok) {
                // Tambahkan item ke tblist_order
                $query = mysqli_query($conn, "INSERT INTO tblist_order (menu, kode_order, jumlah, catatan) 
                    VALUES ('$menu', '$kode_order', '$jumlah', '$catatan')");

                if ($query) {
                    $_SESSION['alert'] = "success|Berhasil menambahkan item pesanan!";
                    header("Location: ../index.php?x=orderitem&order=$kode_order&meja=$meja&pelanggan=$pelanggan&catatan=$catatan");
                    exit;
                } else {
                    $_SESSION['alert'] = "danger|Data gagal ditambahkan: " . mysqli_error($conn);
                    header("Location: ../index.php?x=orderitem&order=$kode_order&meja=$meja&pelanggan=$pelanggan&catatan=$catatan");
                    exit;
                }
            } else {
                $_SESSION['alert'] = "danger|Gagal mengurangi stok: " . mysqli_error($conn);
                header("Location: ../index.php?x=orderitem&order=$kode_order&meja=$meja&pelanggan=$pelanggan&catatan=$catatan");
                exit;
            }
        }
    }
} else {
    // Jika tombol tidak ditekan
    echo "<script>
            alert('Aksi tidak valid');
            window.location='../order';
          </script>";
}
?>
