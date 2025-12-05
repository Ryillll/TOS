 <?php
    include "proses/koneksi.php";
    date_default_timezone_set('Asia/Makassar');
    $result = [];
    $querry = mysqli_query($conn, "SELECT tborder.*, tb_bayar.*, nama, SUM(harga * jumlah) AS harganya
    FROM tborder
    LEFT JOIN tbuser ON tbuser.id = tborder.pelayan
    LEFT JOIN tblist_order ON tblist_order.kode_order = tborder.id_order
    LEFT JOIN tbdaftar_menu ON tbdaftar_menu.id = tblist_order.menu
    LEFT JOIN tb_bayar ON tb_bayar.id_bayar = tborder.id_order
    GROUP BY id_order ORDER BY waktu_order DESC");
    while ($record = mysqli_fetch_assoc($querry)) {
        $result[] = $record;
    }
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
             <?php if ($_SESSION['level_cafe'] == 3 || $_SESSION['level_cafe'] == 4) { ?>
                 <div class="row">
                     <div class="col d-flex justify-content-end">
                         <button disabled class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modaltambahorder">
                             Tambah Orderan
                         </button>
                     </div>
                 </div>
             <?php } else { ?>
                 <div class="row">
                     <div class="col d-flex justify-content-end">
                         <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modaltambahorder">
                             Tambah Orderan
                         </button>
                     </div>
                 </div>
             <?php } ?>

             <!-- Awal Modal Tambah Order -->
             <div class="modal fade" id="modaltambahorder" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                 <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                     <div class="modal-content">
                         <div class="modal-header">
                             <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Menu Makanan dan Minuman</h1>
                             <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                         </div>
                         <div class="modal-body">
                             <form class="needs-validation" action="proses/proses_input_order.php" method="POST" enctype="multipart/form-data">
                                 <div class="row">
                                     <div class="col-lg-3">
                                         <div class="form-floating mb-3">
                                             <input type="text" name="kode_order" class="form-control" id="kode_order" value="<?php echo date('ymdHi') . rand(100, 999) ?>" readonly>
                                             <label for="kode order"> Kode Order </label>
                                         </div>
                                     </div>
                                     <div class="col-lg-3">
                                         <div class="form-floating mb-3">
                                             <input required type="number" name="meja" class="form-control" placeholder="Nomor Meja " id="meja">
                                             <label for="meja">Meja</label>
                                             </input>
                                         </div>
                                     </div>
                                     <div class="col-lg-6">
                                         <div class="form-floating mb-3">
                                             <input type="text" name="pelanggan" class="form-control" placeholder="Nomor Meja" id="pelanggan" required>
                                             <label for="pelanggan"> Nama Pelanggan </label>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="modal-footer">
                                     <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                     <button type="submit" class="btn btn-primary" name="input_order_validate">Buat Orderan</button>
                                 </div>
                             </form>

                         </div>
                     </div>
                 </div>
             </div>

             <!-- Akhir Modal Tambah Order -->

             <?php
                foreach ($result as $row) {

                ?>
                 <!-- Awal Modal Edit Order -->
                 <div class="modal fade" id="modalEdit<?php echo $row['id_order'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                     <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                         <div class="modal-content">
                             <div class="modal-header">
                                 <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Orderan</h1>
                                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                             </div>
                             <div class="modal-body">
                                 <form class="needs-validation" action="proses/proses_edit_order.php" method="POST">
                                     <input type="hidden" name="id_order" value="<?php echo $row['id_order']; ?>">
                                     <div class="row">
                                         <div class="col-lg-3">
                                             <div class="form-floating mb-3">
                                                 <input type="text" name="kode_order" class="form-control" value="<?php echo $row['id_order']; ?>" readonly>
                                                 <label for="kode_order">Kode Order</label>
                                             </div>
                                         </div>
                                         <div class="col-lg-3">
                                             <div class="form-floating mb-3">
                                                 <input type="number" name="meja" class="form-control" value="<?php echo $row['meja']; ?>" required>
                                                 <label for="meja">Meja</label>
                                             </div>
                                         </div>
                                         <div class="col-lg-6">
                                             <div class="form-floating mb-3">
                                                 <input type="text" name="pelanggan" class="form-control" value="<?php echo $row['pelanggan']; ?>" required>
                                                 <label for="pelanggan">Nama Pelanggan</label>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="modal-footer">
                                         <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                         <button type="submit" class="btn btn-primary">Ubah</button>
                                     </div>
                                 </form>
                             </div>
                         </div>
                     </div>
                 </div>

                 <!-- Akhir Modal Edit Order -->

                 <!-- Awal Modal Delete -->
                 <div class="modal fade" id="modalDelete<?php echo $row['id_order'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                     <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                         <div class="modal-content">
                             <div class="modal-header">
                                 <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Orderan</h1>
                                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                             </div>
                             <div class="modal-body">
                                 <form class="needs-validation" action="proses/proses_delete_order.php" method="POST">
                                     <input type="hidden" name="kode_order" value="<?php echo $row['id_order']; ?>">
                                     <div class="row">
                                         <div class="col-lg-12">
                                             <div class="form-floating mb-3">
                                                 <p> Apakah kamu yakin ingin menghapus orderan a.n <b><?php echo $row['pelanggan'] ?></b>
                                                     dengan kode order <b><?php echo $row['id_order'] ?></b>
                                                 </p>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="modal-footer">
                                         <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                         <button type="submit" class="btn btn-primary" name="delete_order_validate">Hapus orderan</button>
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
                 <div class="table-responsive mt-3">
                     <table class="table table-hover">
                         <thead>
                             <tr class="text-nowrap">
                                 <th scope="col">No</th>
                                 <th scope="col">Kode Order</th>
                                 <th scope="col">Pelanggan</th>
                                 <th scope="col">Meja</th>
                                 <th scope="col">Total Harga</th>
                                 <th scope="col">Pelayan</th>
                                 <th scope="col">Status</th>
                                 <th scope="col">Waktu Order</th>
                                 <th scope="col">Aksi</th>
                             </tr>
                         </thead>
                         <tbody>
                             <?php
                                $no = 1;
                                foreach ($result as $row) {

                                ?>
                                 <tr class="text-nowrap">
                                     <th scope="row"><?php echo $no++ ?></th>
                                     <td><?php echo $row['id_order'] ?></td>
                                     <td><?php echo $row['pelanggan'] ?></td>
                                     <td><?php echo $row['meja'] ?></td>
                                     <td><?php echo $row['harganya'] ?></td>
                                     <td><?php echo $row['nama'] ?></td>
                                     <td><?php echo (!empty($row['id_bayar'])) ? "<span class='badge text-bg-success'>Dibayar</span>" : ""; ?></td>
                                     <td><?php echo $row['waktu_order'] ?></td>
                                     <td class="d-flex">
                                         <?php if ($_SESSION['level_cafe'] == 1 || $_SESSION['level_cafe'] == 2) { ?>
                                             <a class="btn btn-primary mb-2 me-2"
                                                 href="http://localhost/cafe/index.php?x=orderitem&order=<?php echo $row['id_order'] . '&meja=' . $row['meja'] . '&pelanggan=' . $row['pelanggan']; ?>">
                                                 <i class="bi bi-eye-fill"></i>
                                             </a>

                                             <button class="<?php echo (!empty($row['id_bayar'])) ? "btn btn-secondary disabled mb-2 me-2" : "btn btn-warning mb-2 me-2"; ?>" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $row['id_order']; ?>"><i class="bi bi-pencil-square"></i></button>
                                             <button class="btn btn-danger me-2 mb-2" data-bs-toggle="modal" data-bs-target="#modalDelete<?php echo $row['id_order']; ?>"><i class="bi bi-trash-fill"></i></button>


                                         <?php } else { ?>
                                             <a class="btn btn-primary mb-2 me-2"
                                                 href="http://localhost/cafe/index.php?x=orderitem&order=<?php echo $row['id_order'] . '&meja=' . $row['meja'] . '&pelanggan=' . $row['pelanggan']; ?>">
                                                 <i class="bi bi-eye-fill"></i>
                                             </a>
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