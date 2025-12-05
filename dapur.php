<?php
include "proses/koneksi.php";


$query = "SELECT * FROM tblist_order
    LEFT JOIN tborder ON tborder.id_order = tblist_order.kode_order
    LEFT JOIN tbdaftar_menu ON tbdaftar_menu.id = tblist_order.menu
    LEFT JOIN tb_bayar ON tb_bayar.id_bayar = tborder.id_order ORDER BY waktu_order DESC
    ";


$result_query = mysqli_query($conn, $query);

if (!$result_query) {
    die("Query gagal: " . mysqli_error($conn));
}

$result = [];
while ($record = mysqli_fetch_assoc($result_query)) {
    $result[] = $record;
}

$select_menu = mysqli_query($conn, "SELECT id, nama_menu FROM tbdaftar_menu");

$total = 0;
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
            Dapur
        </div>
        <?php foreach ($result as $row): ?>
            <!-- Awal terima dapur -->
            <div class="modal fade" id="terima<?php echo $row['idlist_order']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Terima Dapur</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="proses/proses_dapur.php" method="POST">
                                <input type="hidden" name="id" value="<?php echo $row['idlist_order'] ?>">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <div class="form-floating mb-3">
                                            <select disabled class="form-select" name="menu" id="">
                                                <option selected hidden value="">Pilih menu
                                                    <?php
                                                    foreach ($select_menu as $value) {
                                                        if ($row['menu'] == $value['id']) {
                                                            echo "<option selected value='{$value['id']}'>{$value['nama_menu']}</option>";
                                                        } else {
                                                            echo "<option value='{$value['id']}'>{$value['nama_menu']}</option>";
                                                        }
                                                    }
                                                    ?>


                                                </option>
                                            </select>
                                            <label for="menu"> Makanan/Minuman</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-floating mb-3">
                                            <input disabled type="number" name="jumlah" class="form-control" value="<?php echo $row['jumlah']; ?>" required>
                                            <label>Jumlah Porsi</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" placeholder="Catatan" name="catatan" value="<?php echo $row['catatan']; ?>">
                                            <label>Catatan</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="terima_order_validate">Terima</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Akhir Modal terima dapur -->
            <!-- awal modal siap saji -->
            <div class="modal fade" id="siapsaji<?php echo $row['idlist_order']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Siap Saji</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="proses/proses_siapsaji.php" method="POST">
                                <input type="hidden" name="id" value="<?php echo $row['idlist_order'] ?>">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <div class="form-floating mb-3">
                                            <select disabled class="form-select" name="menu" id="">
                                                <option selected hidden value="">Pilih menu
                                                    <?php
                                                    foreach ($select_menu as $value) {
                                                        if ($row['menu'] == $value['id']) {
                                                            echo "<option selected value='{$value['id']}'>{$value['nama_menu']}</option>";
                                                        } else {
                                                            echo "<option value='{$value['id']}'>{$value['nama_menu']}</option>";
                                                        }
                                                    }
                                                    ?>


                                                </option>
                                            </select>
                                            <label for="menu"> Makanan/Minuman</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-floating mb-3">
                                            <input disabled type="number" name="jumlah" class="form-control" value="<?php echo $row['jumlah']; ?>" required>
                                            <label>Jumlah Porsi</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" placeholder="Catatan" name="catatan" value="<?php echo $row['catatan']; ?>">
                                            <label>Catatan</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="siapsaji_validate">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- modal siap saji -->
        <?php endforeach; ?>


        <?php if (empty($result)):

        ?>
            <p>Data tidak ditemukan.</p>

        <?php else: ?>
            <div class="table-responsive mt-2">
                <table class="table table-hover">
                    <thead>
                        <tr class="text-nowrap">
                            <th scope="col">No</th>
                            <th scope="col">Kode Order</th>
                            <th scope="col">Waktu Order</th>
                            <th scope="col">Menu</th>
                            <th scope="col">Qty</th>
                            <th scope="col">Catatan</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($result as $row) {
                            if ($row['status'] != 2) {

                        ?>
                                <tr>
                                    <td><?php echo $no++ ?> </td>
                                    <td><?php echo $row['kode_order'] ?></td>
                                    <td><?php echo $row['waktu_order'] ?></td>
                                    <td><?php echo $row['nama_menu'] ?></td>
                                    <td><?php echo $row['jumlah'] ?></td>
                                    <td><?php echo $row['catatan']; ?></td>
                                    <td><?php if ($row['status'] == 1) {
                                            echo "<span class='badge text-bg-warning'>Order Masuk</span> ";
                                        } elseif ($row['status'] == 2) {
                                            echo "<span class='badge text-bg-primary'>Siap Saji</span> ";
                                        }


                                        ?></td>
                                    <td class="d-flex">
                                        <button class="<?php echo (!empty($row['status'])) ? "btn btn-secondary disabled mb-2 me-2" : "btn btn-primary mb-2 me-2" ; ?>" data-bs-toggle="modal" data-bs-target="#terima<?php echo $row['idlist_order']; ?>">Terima</i></button>
                                        <button class="<?php echo (empty($row['status']) || $row['status']!=1) ? "btn btn-secondary disabled mb-2 me-2 text-nowrap" : "btn btn-success mb-2 me-2 text-nowrap" ; ?>" data-bs-toggle="modal" data-bs-target="#siapsaji<?php echo $row['idlist_order']; ?>">Siap saji</i></button>
                                    </td>
                                </tr>
                                       
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                <?php endif; ?>
                </div>
        </div>
    </div>
</div>
</div>