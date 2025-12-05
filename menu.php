<?php
include "proses/koneksi.php";
$querry = mysqli_query($conn, "SELECT * FROM tbdaftar_menu
    LEFT JOIN tb_kategorimenu ON tb_kategorimenu.id_kat_menu = tbdaftar_menu.kategori");
while ($record = mysqli_fetch_array($querry)) {
    $result[] = $record;
}

$select_kat_menu = mysqli_query($conn, "SELECT id_kat_menu,kategori_menu FROM tb_kategorimenu");
?>
<div class="col-lg-9 mt-2">
    <!-- Tampilkan alert jika ada -->
    <?php
    if (isset($_SESSION['alert'])) {
        list($alertType, $message) = explode('|', $_SESSION['alert']);
        echo "
    <div class='alert alert-$alertType alert-dismissible fade show' role='alert'>
        $message
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
    </div>";
        unset($_SESSION['alert']); // Hapus alert setelah ditampilkan
    }
    ?>
    <div class="card">

        <div class="card-header">
            Halaman menu
        </div>
        <div class="card-body">

            <?php if ($_SESSION['level_cafe'] != 1) { ?>
                <div class="row">
                    <div class="col d-flex justify-content-end">
                        <button disabled class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modaltambahmenu">
                            Tambah Menu
                        </button>
                    </div>
                </div>
            <?php } else { ?>
                <div class="row">
                    <div class="col d-flex justify-content-end">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modaltambahmenu">
                            Tambah Menu
                        </button>
                    </div>
                </div>
            <?php  } ?>
            
            <!-- Awal Modal Tambah menu -->
            <div class="modal fade" id="modaltambahmenu" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Menu</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="proses/proses_tambah_menu.php" method="POST" enctype="multipart/form-data">

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="input-group mb-3">
                                            <input type="file" class="form-control py-3" id="uploadFoto" placeholder="name@example.com" name="foto" required>
                                            <label class="input-group-text" for="uploadFoto">Masukkan file foto</label>
                                            <div class="invalid-feedback">
                                                Masukkan file foto menu
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" name="nama_menu" class="form-control" placeholder="Nama Menu" required>
                                            <label class="floatinginput">Nama Menu</label>
                                            <div class="invalid-feedback">
                                                Masukkan Nama Menu
                                            </div>
                                            </input>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating">
                                            <input type="text" name="keterangan" class="form-control" id="floatinginput" placeholder="Keterangan" required>
                                            <label class="floatinginput">Keterangan</label>
                                            </input>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <div class="form-floating">
                                                <select class="form-select" aria-label="Default select example" name="kategori" required>
                                                    <option selected hidden value="">-Pilih Kategori Menu-</option>
                                                    <?php
                                                    foreach ($select_kat_menu as $value) {
                                                        echo "<option value=" . $value['id_kat_menu'] . ">$value[kategori_menu]</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <label for="floatinginput">Menu Makanan atau Minuman</label>
                                                <div class="invalid-feedback">
                                                    Pilih Menu Makanan atau Minuman
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating">
                                            <input type="number" name="harga" class="form-control" id="floatinginput" placeholder="Harga" required>
                                            <label for="floatinginput">Harga</label>
                                            <div class="invalid-feedback">
                                                Masukkan Harga
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating">
                                            <input type="number" name="stok" class="form-control" id="floatinginput" placeholder="Stok" required>
                                            <label for="floatinginput">Stok</label>
                                            <div class="invalid-feedback">
                                                Masukkan Jumlah Stok
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="submit_menu">Ok</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
            <!-- Akhir Modal Tambah User -->
            <?php
            foreach ($result as $row) {

            ?>

                <!-- Awal Modal View -->
                <div class="modal fade" id="modalview<?php echo $row['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">lihat Menu</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validated" novalidate-action="proses/proses_tambah_menu.php" method="POST" enctype="multipart/form-data">

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input disabled type="text" class="form-control" id="floatinginput" value="<?php echo $row['nama_menu'] ?>">
                                                <label class="floatinginput">Nama Menu</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Nama Menu
                                                </div>
                                                </input>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating">
                                                <input disabled type="text" class="form-control" id="floatinginput" value="<?php echo $row['keterangan'] ?>">
                                                <label class="floatinginput">Keterangan</label>
                                                </input>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <div class="form-floating">
                                                    <select disabled class="form-select" aria-label="Default select example">
                                                        <option selected hidden value="">-Pilih Kategori Menu-</option>
                                                        <?php
                                                        foreach ($select_kat_menu as $value) {
                                                            if ($row['kategori'] == $value['id_kat_menu']) {
                                                                echo "<option selected value=" . $value['id_kat_menu'] . ">$value[kategori_menu]</option>";
                                                            } else {
                                                                echo "<option value=" . $value['id_kat_menu'] . ">$value[kategori_menu]</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                    <label for="floatinginput">Menu Makanan atau Minuman</label>
                                                    <div class="invalid-feedback">
                                                        Pilih Menu Makanan atau Minuman
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating">
                                                <input disabled type="number" class="form-control" id="floatinginput" value="<?php echo $row['harga'] ?>">
                                                <label for="floatinginput">Harga</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Harga
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating">
                                                <input disabled type="number" name="stok" class="form-control" id="floatinginput" value="<?php echo $row['stok'] ?>">
                                                <label for="floatinginput">Stok</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Jumlah Stok
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary" name="submit_menu">Ok</button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- Akhir Modal View -->


                <!-- Awal Modal Edit -->
                <div class="modal fade" id="modalEdit<?php echo $row['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Menu</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="proses/proses_edit_menu.php" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" value="<?php echo $row['id'] ?>" name="id">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="input-group mb-3">
                                                <input type="file" class="form-control py-3" id="uploadFoto" placeholder="name@example.com" name="foto" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" name="nama_menu" class="form-control" placeholder="Nama Menu" required value="<?php echo $row['nama_menu'] ?>">
                                                <label class="floatinginput">Nama Menu</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Nama Menu
                                                </div>
                                                </input>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating">
                                                <input type="text" name="keterangan" class="form-control" id="floatinginput" placeholder="Keterangan" required value="<?php echo $row['keterangan'] ?>">
                                                <label class="floatinginput">Keterangan</label>
                                                </input>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <div class="form-floating">
                                                    <select class="form-select" aria-label="Default select example" name="kat_menu">
                                                        <option selected hidden value="">-Pilih Kategori Menu-</option>
                                                        <?php
                                                        foreach ($select_kat_menu as $value) {
                                                            if ($row['kategori'] == $value['id_kat_menu']) {
                                                                echo "<option selected value=" . $value['id_kat_menu'] . ">$value[kategori_menu]</option>";
                                                            } else {
                                                                echo "<option value=" . $value['id_kat_menu'] . ">$value[kategori_menu]</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                    <label for="floatinginput">Menu Makanan atau Minuman</label>
                                                    <div class="invalid-feedback">
                                                        Pilih Menu Makanan atau Minuman
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating">
                                                <input type="number" name="harga" class="form-control" id="floatinginput" placeholder="Harga" required value="<?php echo $row['harga'] ?>">
                                                <label for="floatinginput">Harga</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Harga
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating">
                                                <input type="number" name="stok" class="form-control" id="floatinginput" placeholder="Stok" required value="<?php echo $row['stok'] ?>">
                                                <label for="floatinginput">Stok</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Jumlah Stok
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary" name="submit_menu">Ok</button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- Akhir Modal Edit-->

                <!-- Awal Modal Delete -->
                <div class="modal fade" id="modalDelete<?php echo $row['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Data User</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="proses/proses_delete_menu.php" method="POST">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    </input>
                                    <div class="row">
                                        <div class="col-lg-6">
                                        </div>
                                        Apakah anda ingin menghspus menu <b><?php echo $row['nama_menu'] ?></b>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary" name="submit_user" value="1234">Delete</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Akhir Modal Delete-->

            <?php
            }

            if (empty($result)) {
                echo "Data user tidak ditemukan";
            } else {



            ?>
                <div class="table-responsive">
                    <table class="table table-hover" id="example">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Foto</th>
                                <th scope="col">Nama Menu</th>
                                <th scope="col">Keterangan</th>
                                <th scope="col">Jenis</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">Harga</th>
                                <th scope="col">Stok</th>
                                <th scope="col">Aksi</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($result as $row) {

                            ?>
                                <tr>
                                    <th scope="row"><?php echo $no++ ?></th>
                                    <td>
                                        <div style="width: 90px;">
                                            <img src="aset/img/<?php echo $row['foto'] ?>" class="img-thumbnail" alt="...">
                                        </div>

                                    </td>
                                    <td><?php echo $row['nama_menu'] ?></td>
                                    <td><?php echo $row['keterangan'] ?></td>
                                    <td><?php echo ($row['jenis_menu'] == 1) ? "Makanan" : "Minuman" ?></td>
                                    <td><?php echo $row['kategori_menu'] ?></td>
                                    <td><?php echo $row['harga'] ?></td>
                                    <td><?php echo $row['stok'] ?></td>
                                    <td>
                                        <?php if ($_SESSION['level_cafe'] != 1) { ?>
                                            <div class="d-flex">
                                                <button class="btn btn-info me-1" data-bs-toggle="modal" data-bs-target="#modalview<?php echo $row['id'] ?>">
                                                    <i class=" bi bi-eye"></i></button>
                                            <?php  } else { ?>
                                                <div class="d-flex">
                                                    <button class="btn btn-info me-1" data-bs-toggle="modal" data-bs-target="#modalview<?php echo $row['id'] ?>">
                                                        <i class=" bi bi-eye"></i></button>
                                                    <button class="btn btn-warning me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $row['id'] ?>">
                                                        <i class="bi bi-pencil-square"></i></button>
                                                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalDelete<?php echo $row['id'] ?>">
                                                        <i class=" bi bi-trash-fill"></i></button>
                                                </div>

                                            <?php } ?>

                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php
            }
            ?>
        </div>
    </div>

</div>