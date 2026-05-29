<section class="content-header">
  <h1>
    <i class="fa fa-file-text-o icon-title"></i> Rekap Barang Masuk
  </h1>
  <ol class="breadcrumb">
    <li><a href="?module=beranda"><i class="fa fa-home"></i> Beranda</a></li>
    <li class="active">Laporan</li>
    <li class="active">Data Obat Masuk</li>
  </ol>
</section>

<section class="content">
  <div class="row">
    <div class="col-md-12">

      <div class="box box-primary">
        <div class="box-body">
          <form role="form" class="form-horizontal" method="POST" action="">
            <div class="form-group" style="margin-bottom: 0;">
              <label class="col-sm-1 control-label">Tanggal</label>
              <div class="col-sm-2">
                <input type="text" class="form-control date-picker" data-date-format="dd-mm-yyyy" name="tanggal_awal" placeholder="Mulai" autocomplete="off" required>
              </div>

              <label class="col-sm-1 control-label text-center" style="width: 40px;">s.d.</label>
              
              <div class="col-sm-2">
                <input type="text" class="form-control date-picker" data-date-format="dd-mm-yyyy" name="tanggal_akhir" placeholder="Selesai" autocomplete="off" required>
              </div>

              <div class="col-sm-2">
                <button type="submit" name="tampil" class="btn btn-primary">
                  <i class="fa fa-eye"></i> Tampilkan
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <?php
      if (isset($_POST['tampil'])) {
          $tanggal_awal  = $_POST['tanggal_awal'];
          $tanggal_akhir = $_POST['tanggal_akhir'];
          
          // Konversi format tanggal ke database (Y-m-d)
          $tanggal_awal_db  = date('Y-m-d', strtotime($tanggal_awal));
          $tanggal_akhir_db = date('Y-m-d', strtotime($tanggal_akhir));
      ?>

      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">
            Data Barang Masuk: <strong><?php echo $tanggal_awal; ?></strong> s.d <strong><?php echo $tanggal_akhir; ?></strong>
          </h3>
          <div class="pull-right">
            <a href="modules/lap-obat-masuk/cetak.php?tanggal_awal=<?php echo $tanggal_awal_db; ?>tanggal_akhir=<?php echo $tanggal_akhir_db; ?>" 
               target="_blank" class="btn btn-success">
              <i class="fa fa-print"></i> Print
            </a>
          </div>
        </div>
        
        <div class="box-body">
          <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr style="background-color: #f4f4f4;">
                  <th class="text-center" width="50">No.</th>
                  <th class="text-center" width="150">ID Transaksi</th>
                  <th class="text-center" width="120">Tanggal</th>
                  <th>Nama Obat</th>
                  <th class="text-center" width="150">Jumlah Masuk</th>
                </tr>
              </thead>
              <tbody>
              <?php
$no = 1;

$query = mysqli_query($koneksi, "SELECT a.kode_transaksi, a.tanggal_masuk, a.jumlah_masuk, b.nama_obat 
                                  FROM is_obat_masuk as a 
                                  JOIN is_obat as b ON a.kode_obat = b.kode_obat 
                                  WHERE a.tanggal_masuk BETWEEN '$tanggal_awal_db' AND '$tanggal_akhir_db' 
                                ORDER BY kode_transaksi DESC") or die(mysqli_error($koneksi));

if (mysqli_num_rows($query) > 0) {
    while ($data = mysqli_fetch_assoc($query)) {
        echo "<tr>
                <td class='text-center'>$no</td>
                <td class='text-center'>$data[kode_transaksi]</td>
                <td class='text-center'>".date('d-m-Y', strtotime($data['tanggal_masuk']))."</td>
                <td>$data[nama_obat]</td>
                <td class='text-center'>$data[jumlah_masuk]</td>
              </tr>";
        $no++;
    }
} else {
    echo "<tr><td colspan='5' class='text-center text-red'>Data tidak ditemukan pada periode ini.</td></tr>";
}
?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <?php } ?>

    </div>
  </div>
</section>