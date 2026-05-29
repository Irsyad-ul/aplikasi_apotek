<?php
// Pastikan file ini diakses dari routing penjualan.php
if (!isset($_GET['id'])) {
    echo "<script>alert('ID Penjualan tidak ditemukan!'); window.location='../../main.php?module=penjualan';</script>";
    exit;
}

$id_penjualan = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM is_penjualan WHERE id_penjualan='$id_penjualan'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data penjualan tidak ditemukan!'); window.location='../../main.php?module=penjualan';</script>";
    exit;
}
?>

<h3>Edit Data Penjualan</h3>

<form method="POST" action="modules/penjualan/aksi_penjualan.php?act=update">
    <input type="hidden" name="id_penjualan" value="<?php echo $data['id_penjualan']; ?>">

    <div class="form-group">
        <label>jumlah</label>
        <input type="number" name="jumlah" class="form-control" value="<?php echo $data['jumlah']; ?>" required>
    </div>

    <div class="form-group">
        <label>Harga jual</label>
        <input type="number" name="harga_jual" class="form-control" value="<?php echo $data['harga_jual']; ?>" required>
    </div>
    <button type="submit" name="update" class="btn btn-success">
        <i class="fa fa-save"></i> Update
    </button>
    <a href="main.php?module=penjualan" class="btn btn-secondary">Kembali</a>
</form>
