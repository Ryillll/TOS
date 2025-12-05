<?php
include "proses/koneksi.php";

// Debugging untuk memastikan parameter "order" ada
if (!isset($_GET['order']) || empty($_GET['order'])) {
    die("Parameter 'order' tidak ditemukan. Pastikan URL berisi parameter order.");
}

// Filter parameter untuk menghindari SQL Injection
$id_order = mysqli_real_escape_string($conn, $_GET['order']);

$query = "SELECT *, tblist_order.catatan, SUM(harga * jumlah) AS harganya
    FROM tblist_order
    LEFT JOIN tborder ON tborder.id_order = tblist_order.kode_order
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
        <div class="card-header">
            Halaman View Item
        </div>
        <div class="card-body">
            <a href="report" class="btn btn-info mb-2">Back <i class="bi bi-arrow-left-circle"></i></a>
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

            <?php foreach ($result as $row): ?>
            <?php endforeach; ?>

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
                                    <td><?php if ($row['status'] == 3) {
                                            echo "<span class='badge text-bg-success'>Dibayar</span> ";
                                        }

                                        ?></td>
                                    <td><?php echo number_format($row['harganya'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td colspan="5" class="fw-bold">Total</td>
                                <td><?php echo number_format(array_sum(array_column($result, 'harganya')), 0, ',', '.'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                <?php endif; ?>
                </div>
        </div>
    </div>
</div>