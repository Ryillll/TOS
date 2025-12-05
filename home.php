<?php
include "proses/koneksi.php";
// Query untuk mendapatkan data menu dan jumlah pesanan
$query_chart = mysqli_query($conn, "
    SELECT nama_menu, tbdaftar_menu.id, SUM(tblist_order.jumlah) AS total_jumlah 
    FROM tbdaftar_menu
    LEFT JOIN tblist_order ON tbdaftar_menu.id = tblist_order.menu
    GROUP BY tbdaftar_menu.id
    ORDER BY tbdaftar_menu.id ASC
");

$result_chart = [];
while ($record = mysqli_fetch_array($query_chart)) {
  $result_chart[] = $record;
}

// Mengolah nama menu
$array_menu = array_column($result_chart, 'nama_menu');
$array_menu_qoute = array_map(function ($menu) {
  return "'" . $menu . "'";
}, $array_menu);
$string_menu = implode(',', $array_menu_qoute);
// echo $string_menu . "\n";

// Mengolah jumlah pesanan
$array_jumlah_pesanan = array_column($result_chart, 'total_jumlah');
$string_jumlah_pesanan = implode(',', $array_jumlah_pesanan);
// echo $string_jumlah_pesanan;
?>

<div class="col-lg-9 mt-2">
  <!-- awal carousel -->
  <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>

    <div class="carousel-inner rounded">
      <div class="carousel-item active">
        <img src="aset/img/1.png" class="img-fluid" style="height: 350px; width: 1000px; object-fit:cover" alt="...">
        <div class="carousel-caption d-none d-md-block">
          <h5>Mie Gacoan</h5>
          <p>Terbuat dari rempah-rempah manado yang banyak di sukai banyak orang</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="aset/img/2.png" class="img-fluid" style="height: 350px; width: 1000px; object-fit:cover" alt="...">
        <div class="carousel-caption d-none d-md-block">
          <h5>Burger Pak Fatur</h5>
          <p>Burger roti yang di olah langsung menggunakan tangan fatur di kostnya</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="aset/img/3.png" class="img-fluid" style="height: 350px; width: 1000px; object-fit:cover" alt="...">
        <div class="carousel-caption d-none d-md-block">
          <h5>Rendang</h5>
          <p>Potongan daging campuran, ikan ada, sapi ada, ayam ada, pokonya samua ada</p>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <!-- akhir carousel -->

  <!-- judul -->
  <div class="card mt-4 border-0 bg-light">
    <div class="card-body text-center">
      <h5 class="card-title">CAFEKU - APLIKASI PEMESANAN MAKANAN DAN MINUMAN CAFE</h5>
      <p class="card-text">Aplikasi pemesanan makanan dan minuman yang mudah dan
        praktis. Nikmati beragam menu makanan dan minuman favorit Anda dengan beberapa
        klik. Pesan, bayar dan lihat pesanan Anda dengan mudah melalui Aplikasi CafeKu ini.
      </p>
      <a href="order" class="btn btn-primary"> Order Sekarang</a>
    </div>
  </div>
  <!-- judul -->


  <!-- chart -->
  <div class="card mt-4 border-0 bg-light">
    <div class="card-body text-center">
      <div>
        <canvas id="myChart"></canvas>
      </div>
      <script>
        const ctx = document.getElementById('myChart');

        new Chart(ctx, {
          type: 'bar',
          data: {
            labels: [<?php echo $string_menu ?>],
            datasets: [{
              label: 'Jumlah Porsi Terjual',
              data: [<?php echo $string_jumlah_pesanan ?>],
              borderWidth: 1
            }]
          },
          options: {
            scales: {
              y: {
                beginAtZero: true
              }
            }
          }
        });
      </script>
    </div>
  </div>
  <!-- chart -->
</div>