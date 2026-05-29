<?php
// modules/penjualan/penjualan.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. PASTIKAN KONEKSI DB ADA DI PALING ATAS
if (!isset($koneksi) || !$koneksi) {
    $db_path = realpath(__DIR__ . "/../../config/database.php");
    if (file_exists($db_path)) {
        include $db_path;
    } else {
        die("❌ File database.php tidak ditemukan!");
    }
}

// 2. LOGIKA KODE OTOMATIS (Setelah include database)
$query_id = mysqli_query($koneksi, "SELECT RIGHT(kode_penjualan, 5) as kode FROM is_penjualan ORDER BY kode_penjualan DESC LIMIT 1") 
            or die(mysqli_error($koneksi));
$count = mysqli_num_rows($query_id);
if ($count <> 0) {
    $data_id = mysqli_fetch_assoc($query_id);
    $kode    = (int)$data_id['kode'] + 1; // Pastikan integer
} else {
    $kode = 1;
}
$buat_id = str_pad($kode, 5, "0", STR_PAD_LEFT);
$kode_penjualan = "PJ$buat_id";

// 3. CEK AKSES
if (!isset($_SESSION['hak_akses'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='../../index.php';</script>";
    exit;
}

// 4. LOGIKA EDIT
if (isset($_GET['act']) && $_GET['act'] === 'edit') {
    include __DIR__ . '/form_edit_penjualan.php';
    exit;
}
?>

<form method="POST" action="modules/penjualan/aksi_penjualan.php" class="form-inline" style="margin-bottom: 15px;">
  <input type="hidden" name="kode_penjualan" value="<?php echo $kode_penjualan; ?>">
  
  <div class="form-group">
  <input list="obat_list" name="kode_obat" class="form-control" placeholder="Ketik Nama Obat..." style="width:300px" required autocomplete="off">
  <datalist id="obat_list">
    <?php
    $query_obat = mysqli_query($koneksi, "SELECT kode_obat, nama_obat, stok FROM is_obat WHERE stok > 0");
    while ($row = mysqli_fetch_assoc($query_obat)) {
        // User melihat "Nama Obat", tapi saat diklik yang masuk ke box adalah "Kode Obat"
        echo "<option value='$row[kode_obat]'>$row[nama_obat] (Sisa Stok: $row[stok])</option>";
    }
    ?>
  </datalist>
</div>
  &nbsp;
  <div class="form-group">
    <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" min="1" required />
  </div>
  &nbsp;
  <button type="submit" name="simpan" class="btn btn-primary btn-sm">
      <i class="fa fa-save"></i> Simpan
  </button>
</form>

<div style="float: right; margin-top: -50px;">
    <button type="button" class="btn btn-success btn-sm" onclick="window.print()">
        <i class="fa fa-print"></i> Print
    </button>
</div>
<div style="clear: both;"></div>
<hr>

<h3 style="text-align: center;">📊 Laporan Obat Keluar</h3>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kode Penjualan</th>
            <th>Kode Obat</th>
            <th>Nama Obat</th>
            <th>Jumlah</th>
            <th>Harga Jual</th>
            <th>Subtotal</th>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
<?php
$no = 1;
$sql = "SELECT p.id_penjualan, p.kode_penjualan, d.kode_obat, o.nama_obat, d.jumlah, d.harga_jual, d.subtotal, p.tanggal_penjualan, p.created_user, u.nama_user AS nama_kasir
        FROM is_penjualan_detail AS d
        INNER JOIN is_penjualan AS p ON d.id_penjualan = p.id_penjualan
        INNER JOIN is_obat AS o ON d.kode_obat = o.kode_obat
        LEFT JOIN is_users AS u ON p.created_user = u.id_user
        ORDER BY p.tanggal_penjualan DESC, d.id_detail DESC";
$query = mysqli_query($koneksi, $sql) or die('Query error: ' . mysqli_error($koneksi));

while ($row = mysqli_fetch_assoc($query)) {
    // Tambahkan (int) untuk memastikan tidak ada error non-numeric saat rendering
    $harga = (int)$row['harga_jual'];
    $sub   = (int)$row['subtotal'];
    
    echo "<tr>
            <td>$no</td>
            <td>".htmlspecialchars($row['kode_penjualan'])."</td>
            <td>".htmlspecialchars($row['kode_obat'])."</td>
            <td>".htmlspecialchars($row['nama_obat'])."</td>
            <td>".$row['jumlah']."</td>
            <td>Rp " . number_format($harga, 0, ',', '.') . "</td>
            <td>Rp " . number_format($sub, 0, ',', '.') . "</td>
            <td>".htmlspecialchars($row['tanggal_penjualan'])."</td>
            <td>".htmlspecialchars($row['nama_kasir'] ?? $row['created_user'])."</td>
            <td>
                <a href='main.php?module=form_edit_penjualan&act=edit&id=".$row['id_penjualan']."' class='btn btn-warning btn-sm'>
                    <i class='fa fa-edit'></i> Edit
                </a>
                <a href='modules/penjualan/aksi_penjualan.php?act=delete&id=".$row['id_penjualan']."' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus?\")'>
                    <i class='fa fa-trash'></i> Hapus
                </a>
            </td>
          </tr>";
    $no++;
}
?>
    </tbody>
</table>