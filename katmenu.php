<?php
include "proses/koneksi.php";
$querry = mysqli_query($conn, "SELECT * FROM tb_kategorimenu");
while ($record = mysqli_fetch_array($querry)) {
    $result[] = $record;
}
?>
<div class="col-lg-9 mt-2">
    <div class="card">
        <?php
        if (isset($_SESSION['alert'])) {
            list($alertType, $message) = explode('|', $_SESSION['alert']);
            echo "
            <div class='alert alert-$alertType alert-dismissible fade show' role='alert'> $message
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
            unset($_SESSION['alert']); // Hapus alert setelah ditampilkan
        }
        ?>
        <div class="card-header">
            Kategori menu
        </div>
        <div class="card-body">

            <?php if ($_SESSION['level_cafe'] != 1) { ?>
                <div class="row">
                    <div class="col d-flex justify-content-end">
                        <button disabled class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalkatmenu">
                            Tambah kategori menu
                        </button>
                    </div>
                </div>
            <?php  } else { ?>
            <div class="row">
                <div class="col d-flex justify-content-end">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalkatmenu">
                        Tambah kategori menu
                    </button>
                </div>
            </div>
            <?php } ?>

            <!-- Awal Modal Tambah Kategori menu -->
            <div class="modal fade" id="modalkatmenu" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Ketogori</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="proses/proses_input_katmenu.php" method="POST">

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" name="jenismenu" id="">
                                                <option value="1">Makanan</option>
                                                <option value="2">Minuman</option>
                                            </select>
                                            <label for="floatinginput">Jenis Menu</label>
                                            <div class="invalid-feedback">Masukkan Jenis menu</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatinginput" placeholder="Kategori menu" name="katmenu" required>
                                            <label for="floatinginput">Kategori menu</label>
                                            <div class="invalid-feedback">Masukkan Kategori menu</div>
                                            </input>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="submit_katmenu">Submit </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
            <!-- Akhir Modal Tambah Kategori menu -->
            <?php
            foreach ($result as $row) {

            ?>

                <!-- Awal Modal Edit -->
                <div class="modal fade" id="modalEdit<?php echo $row['id_kat_menu'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Kategori</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="proses/proses_edit_katmenu.php" method="POST">
                                    <input type="hidden" value="<?php echo $row['id_kat_menu'] ?>" name="id">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <select class="form-select" aria-label="Default select example" name="jenismenu" id="">
                                                    <?php

                                                    $data = array("Makanan", "Minuman");
                                                    foreach ($data as $key => $value) {
                                                        $optionValue = $key + 1; // Sesuaikan value dengan level
                                                        if ($row['jenis_menu'] == $optionValue) {
                                                            echo "<option selected value='$optionValue'>$value</option>";
                                                        } else {
                                                            echo "<option value='$optionValue'>$value</option>";
                                                        }
                                                    }
                                                    ?>

                                                </select>
                                                <label for="floatinginput">Jenis Menu</label>
                                                <div class="invalid-feedback">Masukkan Jenis menu</div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatinginput" placeholder="Kategori menu" name="katmenu" required value="<?php echo $row['kategori_menu'] ?>">
                                                <label for="floatinginput">Kategori menu</label>
                                                <div class="invalid-feedback">Masukkan Kategori menu</div>
                                                </input>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary" name="submit_katmenu">Submit </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Akhir Modal Edit-->

                <!-- Awal Modal Delete -->
                <div class="modal fade" id="modalDelete<?php echo $row['id_kat_menu'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus data kategori menu</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="proses/proses_delete_katmenu.php" method="POST">
                                    <input type="hidden" name="id" value="<?php echo $row['id_kat_menu']; ?>">
                                    </input>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            Apakah anda ingin menghapus data kategori menu? <b><?php echo $row['kategori_menu'] ?></b>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary" name="hapus_kategori_validate">Hapus</button>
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
                <!-- tabel daftar kategori menu -->

                <div class="table-responsive mt-2">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Jenis Menu</th>
                                <th scope="col">Kategori Menu</th>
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
                                    <td><?php echo ($row['jenis_menu'] == 1) ? "Makanan" : "Minuman" ?></td>
                                    <td><?php echo $row['kategori_menu'] ?></td>
                                    <?php if ($_SESSION['level_cafe'] != 1) { ?>


                                    <?php } else { ?>
                                        <td class="d-flex">
                                            <button class="btn btn-warning me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $row['id_kat_menu'] ?>"><i class="bi bi-pencil-square"></i></button>
                                            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalDelete<?php echo $row['id_kat_menu'] ?>"> <i class=" bi bi-trash-fill"></i></button>
                                        </td>
                                    <?php } ?>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <!-- end tabel daftar kategori menu -->
            <?php
            }
            ?>
        </div>
    </div>
</div>