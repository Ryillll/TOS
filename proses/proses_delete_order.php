<?php
session_start();
include "koneksi.php";

// Validasi input untuk menghindari masalah
$kode_order = isset($_POST['kode_order']) ? mysqli_real_escape_string($conn, $_POST['kode_order']) : '';

if (!empty($kode_order)) {
    // Periksa apakah data ada di tblist_order
    $select = mysqli_query($conn, "SELECT kode_order FROM tblist_order WHERE kode_order = '$kode_order'");

    if (mysqli_num_rows($select) > 0) {
        // Jika ada item terkait
        $_SESSION['alert'] = "danger|Gagal menghapus pesanan, pesanan memiliki item terkait!";
        header('location:../order'); // Arahkan kembali ke halaman order
        exit;
    } else {
        // Jika tidak ada item terkait, hapus dari tborder
        $sql = "DELETE FROM tborder WHERE id_order = '$kode_order'";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            $_SESSION['alert'] = "success|Berhasil menghapus pesanan!";
        } else {
            $_SESSION['alert'] = "danger|Data gagal dihapus: " . mysqli_error($conn);
        }
        header('location:../order'); // Arahkan kembali ke halaman order
        exit;
    }
} else {
    $_SESSION['alert'] = "warning|Kode order tidak valid!";
    header('location:../order'); // Arahkan kembali ke halaman order
    exit;
}
