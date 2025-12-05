    <?php
    session_start();
    include "koneksi.php";

    $jenismenu = $_POST['jenismenu'];
    $katmenu = $_POST['katmenu'];


    $select = mysqli_query($conn, "SELECT kategori_menu FROM tb_kategorimenu WHERE kategori_menu='$katmenu'");
    if (mysqli_num_rows($select) > 0) {
        $_SESSION['alert'] = "danger|Kategori menu sudah terdaftar!";
    } else {
        $sql = "INSERT INTO tb_kategorimenu(jenis_menu, kategori_menu) values('$jenismenu', '$katmenu')";
        $query = mysqli_query($conn, $sql);
        if ($query) {
            $_SESSION['alert'] = "success|Kategori menu berhasil ditambahkan!";
            header('location: ../katmenu');
        } else {
            $_SESSION['alert'] = "danger|Gagal menambahkan kategori menu!";
        }
    }

    ?>