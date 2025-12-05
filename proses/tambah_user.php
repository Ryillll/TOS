    <?php
    include "koneksi.php";
    session_start();
    $name = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nohp = $_POST['nohp'];
    $level = $_POST['level'];
    $alamat = $_POST['alamat'];

    $select = mysqli_query($conn, "SELECT * FROM tbuser WHERE username='$username'");
    if (mysqli_num_rows($select) > 0) {
        $_SESSION['alert'] = "danger| Username sudah terdaftar!";
    } else {

        $sql = "INSERT INTO tbuser(nama, username, password, nohp, level, alamat) values('$name', '$username', '$password', '$nohp', '$level', '$alamat')";
        $query = mysqli_query($conn, $sql);
        if ($query) {
            $_SESSION['alert'] = "success|Data berhasil ditambahkan!";
            header('location: ../user');
        } else {
            $_SESSION['alert'] = "danger|Gagal menambahkan data!";
            
        }
    }

    ?>