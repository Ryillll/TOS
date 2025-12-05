 <?php
    include "proses/koneksi.php";
    date_default_timezone_set('Asia/Makassar');
    $result = [];
    $querry = mysqli_query($conn, " SELECT tborder.*, tb_bayar.*, tbuser.nama, tblist_order.jumlah, tblist_order.catatan, 
    SUM(tbdaftar_menu.harga * tblist_order.jumlah) AS harganya
    FROM tborder
    LEFT JOIN tbuser ON tbuser.id = tborder.pelayan
    LEFT JOIN tblist_order ON tblist_order.kode_order = tborder.id_order
    LEFT JOIN tbdaftar_menu ON tbdaftar_menu.id = tblist_order.menu
    JOIN tb_bayar ON tb_bayar.id_bayar = tborder.id_order
    GROUP BY tborder.id_order, tblist_order.catatan, tblist_order.jumlah
    ORDER BY tborder.waktu_order DESC
");



    while ($record = mysqli_fetch_assoc($querry)) {
        $result[] = $record;
    }
    ?>

 <div class="col-lg-9 mt-2">
     <div class="card">
         <div class="card-header">
             Halaman Report
         </div>
         <div class="card-body">
             <?php
                foreach ($result as $row) {
                ?>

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
                                 <th scope="col">Waktu Order</th>
                                 <th scope="col">Waktu Bayar</th>
                                 <th scope="col">Pelanggan</th>
                                 <th scope="col">Meja</th>
                                 <th scope="col">Total Harga</th>
                                 <th scope="col">Pelayan</th>
                                 <th scope="col">Qty</th>
                                 <th scope="col">Aksi</th>
                             </tr>
                         </thead>
                         <tbody>
                             <?php
                                $no = 1;
                                foreach ($result as $row) {

                                ?>
                                 <tr class="text-nowrap">
                                     <th scope="row"><?php echo $no+=2 ?></th>
                                     <td><?php echo $row['id_order'] ?></td>
                                     <td><?php echo $row['waktu_order'] ?></td>
                                     <td><?php echo $row['waktu_bayar'] ?></td>
                                     <td><?php echo $row['pelanggan'] ?></td>
                                     <td><?php echo $row['meja'] ?></td>
                                     <td><?php echo $row['harganya'] ?></td>
                                     <td><?php echo $row['nama'] ?></td>
                                     <td><?php echo $row['jumlah'] ?></td>
                                     <td>
                                         <div class="d-flex">
                                             <a class="btn btn-primary mb-2 me-2"
                                                 href="http://localhost/cafe/index.php?x=viewitem&order=<?php echo $row['id_order'] . '&meja=' . $row['meja'] . '&pelanggan=' . $row['pelanggan']; ?>">
                                                 <i class="bi bi-eye-fill"></i> </a>
                                         </div>
                                     </td>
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