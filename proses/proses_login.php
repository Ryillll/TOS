<?php
session_start();
include "koneksi.php";
$username = (isset($_POST['username'])) ? htmlentities($_POST['username']) : "";
$password = (isset($_POST['password'])) ? (htmlentities($_POST['password']))  : "";
if (!empty($_POST['Submit'])) {
    $querry = mysqli_query($conn, "SELECT * FROM tbuser where username = '$username' && password = '$password'");
    $hasil = mysqli_fetch_array($querry);
    if ($hasil) {
        header('location:../home');
        $_SESSION['username_cafe'] = $username;
        $_SESSION['level_cafe'] = $hasil['level'];
        $_SESSION['id_cafe'] = $hasil['id'];
    } else { ?>
        <script>
            alert('Username atau Password yang anda masukan salah');
            window.location = '../login'
        </script>
<?php
    }
}
?>