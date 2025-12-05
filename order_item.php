<?php
include "proses/koneksi.php";

// Debugging untuk memastikan parameter "order" ada
if (!isset($_GET['order']) || empty($_GET['order'])) {
    die("Parameter 'order' tidak ditemukan. Pastikan URL berisi parameter order.");
}

// Filter parameter untuk menghindari SQL Injection
$id_order = mysqli_real_escape_string($conn, $_GET['order']);

$query = "SELECT *, SUM(harga * jumlah) AS harganya
    FROM tblist_order
    LEFT JOIN tborder ON tborder.id_order = tblist_order.kode_order
    LEFT JOIN tbuser ON tbuser.id = tborder.pelayan
    LEFT JOIN tbdaftar_menu ON tbdaftar_menu.id = tblist_order.menu
    LEFT JOIN tb_bayar ON tb_bayar.id_bayar = tborder.id_order
    WHERE tblist_order.kode_order = '$id_order'
    GROUP BY idlist_order;";

$kode = $_GET['order'];
$meja = $_GET['meja'];
$pelanggan = $_GET['pelanggan'];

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
            // Pisahkan tipe alert dan pesan
            list($alertType, $message) = explode('|', $_SESSION['alert']);
            echo "
    <div class='alert alert-$alertType alert-dismissible fade show' role='alert' style='margin-top: 20px;'>
        $message
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
    </div>";
            unset($_SESSION['alert']); // Hapus alert setelah ditampilkan
        }
        ?>
        <div class="card-header">
            Halaman Order
        </div>
        <div class="card-body">
            <a href="order" class="btn btn-info mb-2">Back <i class="bi bi-arrow-left-circle"></i></a>
            <div class="row">
                <div class="col d-flex justify-content-end">
                    <div class="col-lg-4">
                        <div class="form-floating mb-3 me-2">
                            <input type="text" name="kode_order" class="form-control" value="<?php echo htmlspecialchars($kode) ?>" readonly>
                            <label>Id Order</label>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-floating mb-3 me-2">
                            <input readonly type="text" name="meja" class="form-control" value="<?php echo htmlspecialchars($meja) ?>">
                            <label> Meja </label>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-floating mb-3 me-2">
                            <input readonly type="text" name="pelanggan" class="form-control" value="<?php echo htmlspecialchars($pelanggan) ?>">
                            <label> Pelanggan </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Awal Modal Tambah Item -->
            <div class="modal fade" id="modalItem" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Item</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="proses/proses_input_order_item.php" method="POST">
                                <input type="hidden" name="kode_order" value="<?php echo $kode ?>">
                                <input type="hidden" name="meja" value="<?php echo $meja ?>">
                                <input type="hidden" name="pelanggan" value="<?php echo $pelanggan ?>">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" name="menu" required>
                                                <option selected hidden value="">Pilih menu</option>
                                                <?php
                                                while ($value = mysqli_fetch_assoc($select_menu)) {
                                                    echo "<option value='{$value['id']}'>{$value['nama_menu']}</option>";
                                                }
                                                ?>
                                            </select>
                                            <label for="menu">Menu makanan/Minuman</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-floating mb-3">
                                            <input type="number" name="jumlah" class="form-control" placeholder="Jumlah Porsi" required>
                                            <label>Jumlah Porsi</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" placeholder="Catatan" name="catatan">
                                            <label>Catatan</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="input_orderitem">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Akhir Modal Tambah Item -->

            <?php foreach ($result as $row): ?>
                <!-- Awal Modal Edit Item -->
                <div class="modal fade" id="modalEdit<?php echo $row['idlist_order']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Item</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="proses/proses_edit_order_item .php" method="POST">
                                    <input type="hidden" name="kode_order" value="<?php echo $kode ?>">
                                    <input type="hidden" name="id" value="<?php echo $row['idlist_order'] ?>">
                                    <input type="hidden" name="meja" value="<?php echo $meja ?>">
                                    <input type="hidden" name="pelanggan" value="<?php echo $pelanggan ?>">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="form-floating mb-3">
                                                <select class="form-select" name="menu" id="">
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
                                                <input type="number" name="jumlah" class="form-control" value="<?php echo $row['jumlah']; ?>" required>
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
                                        <button type="submit" class="btn btn-primary" name="edit_orderitem">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Akhir Modal Edit Item -->

                <!-- Awal Modal Delete -->
                <div class="modal fade" id="modalDelete<?php echo $row['idlist_order']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Item</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="proses/proses_delete_orderitem.php" method="POST">
                                    <input type="hidden" name="kode_order" value="<?php echo $kode ?>">
                                    <input type="hidden" name="id" value="<?php echo $row['idlist_order'] ?>">
                                    <input type="hidden" name="meja" value="<?php echo $meja ?>">
                                    <input type="hidden" name="pelanggan" value="<?php echo $pelanggan ?>">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            apakah anda ingin menghapus menu <b> <?php echo $row['nama_menu'] ?> </b>
                                            <div class="form-floating mb-3">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary" name="delete_orderitem">Hapus Item</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Akhir Modal Delete -->

                <!-- Awal Modal Antar -->
                <div class="modal fade" id="modalAntar<?php echo $row['idlist_order']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Antar Item</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="proses/proses_antar.php" method="POST">
                                    <input type="hidden" name="kode_order" value="<?php echo $kode ?>">
                                    <input type="hidden" name="id" value="<?php echo $row['idlist_order'] ?>">
                                    <input type="hidden" name="meja" value="<?php echo $meja ?>">
                                    <input type="hidden" name="pelanggan" value="<?php echo $pelanggan ?>">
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
                                                <input disabled type="text" class="form-control" placeholder="Catatan" name="catatan" value="<?php echo $row['catatan']; ?>">
                                                <label>Catatan</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary" name="antar_item">Antar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Akhir Modal antar -->

            <?php endforeach; ?>

            <!-- awal modal pembayaran -->
            <div class="modal fade" id="modalBayar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Pembayaran</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr class="text-nowrap">
                                            <th scope="col">Menu</th>
                                            <th scope="col">Harga</th>
                                            <th scope="col">Qty</th>
                                            <th scope="col">Catatan</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($result as $row): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['nama_menu']); ?></td>
                                                <td><?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                                <td><?php echo htmlspecialchars($row['jumlah']); ?></td>
                                                <td><?php echo $row['catatan']; ?></td>
                                                <td><?php echo $row['status']; ?></td>
                                                <td><?php echo number_format($row['harganya'], 0, ',', '.'); ?></td>
                                            </tr>
                                            <?php
                                            $total += $row['harganya'];
                                            ?>
                                        <?php endforeach; ?>

                                        <tr>
                                            <td colspan="5" class="fw-bold">Total</td>
                                            <td><?php echo number_format(array_sum(array_column($result, 'harganya')), 0, ',', '.'); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <form action="proses/proses_bayar.php" method="POST">
                                <input type="hidden" name="kode_order" value="<?php echo $kode ?>">
                                <input type="hidden" name="meja" value="<?php echo $meja ?>">
                                <input type="hidden" name="pelanggan" value="<?php echo $pelanggan ?>">
                                <input type="hidden" name="total" value="<?php echo $total ?>">
                                <div class="row">

                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3">
                                            <input type="number" class="form-control" id="floatinginput" name="uang" placeholder="Nominal Uang" required>
                                            <label for="floatinginput">Nominal Uang</label>
                                            <div class="invalid-feedback">
                                                Masukkan Nominal Uang
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="bayar_validate">Bayar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- akhir modal pembayaran -->

            <?php if (empty($result)): ?>
                <p>Data tidak ditemukan.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr class="text-nowrap">
                                <th scope="col">Menu</th>
                                <th scope="col">Harga</th>
                                <th scope="col">Qty</th>
                                <th scope="col">Catatan</th>
                                <th scope="col">Status</th>
                                <th scope="col">Antar</th>
                                <th scope="col">Total</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($result as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['nama_menu']); ?></td>
                                    <td><?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                    <td><?php echo htmlspecialchars($row['jumlah']); ?></td>
                                    <td><?php echo $row['catatan']; ?></td>

                                    <td>
                                        <?php if ($row['status'] == 1) {
                                            echo "<span class='badge text-bg-warning'>Order Masuk</span> ";
                                        } elseif ($row['status'] == 2) {
                                            echo "<span class='badge text-bg-primary'>Siap Saji</span> ";
                                        } elseif ($row['status'] == 3) {
                                            echo "<span class='badge text-bg-success'>Diantar</span>";
                                        } elseif ($row['status'] == 4) {
                                            echo "<span class='badge text-bg-success'>Dibayar</span>";
                                        }


                                        ?></td>
                                    <td><?php echo $row['nama']; ?></td>
                                    <td><?php echo number_format($row['harganya'], 0, ',', '.'); ?></td>
                                    <td class="d-flex">
                                        <button class="btn btn-warning mb-2 me-2" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $row['idlist_order']; ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button class="btn btn-danger mb-2 me-2" data-bs-toggle="modal" data-bs-target="#modalDelete<?php echo $row['idlist_order']; ?>">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>

                                        <?php if ($row['status'] == 3) { ?>
                                            <button class="btn btn-secondary mb-2 me-2" disabled><i class=""> Diantar</i></button>
                                        <?php } elseif ($row['status'] == 1 || $row['status'] == null ) { ?>
                                            <button disabled class="btn btn-success mb-2 me-2" data-bs-toggle="modal" data-bs-target="#modalAntar<?php echo $row['idlist_order']; ?>">
                                                <i class="">Antar</i>
                                            </button>
                                        <?php } elseif ($row['status'] == 2) { ?>
                                            <button class="btn btn-success mb-2 me-2" data-bs-toggle="modal" data-bs-target="#modalAntar<?php echo $row['idlist_order']; ?>">
                                                <i class="">Antar</i>
                                            </button>

                                       <?php } ?>
                                        
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td colspan="6" class="fw-bold">Total</td>
                                <td><?php echo number_format(array_sum(array_column($result, 'harganya')), 0, ',', '.'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                <?php endif; ?>
                <div class="d-flex">
                    <div class="<?php echo (!empty($row['id_bayar'] || $row['status'] == 4)) ? "btn btn-secondary disabled mb-2 me-2" : "btn btn-success mb-2 me-2"; ?>" data-bs-toggle="modal" data-bs-target="#modalItem">Tambah Item <i class="bi bi-plus-circle"></i></div>
                    <div class="<?php echo (!empty($row['id_bayar'] || $row['status'] != 3 || $_SESSION['level_cafe'] == 2 || $_SESSION['level_cafe'] == 3)) ? "btn btn-secondary disabled mb-2 me-2" : "btn btn-primary mb-2 me-2"; ?>" data-bs-toggle="modal" data-bs-target="#modalBayar">Pembayaran <i class="bi bi-cash-coin"></i></div>
                </div>
                </div>

        </div>
    </div>
</div>