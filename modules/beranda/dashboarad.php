<?php
include "../../config/database.php";

// Hitung jumlah obat yang mendekati kadaluarsa
$q_count = mysqli_query($koneksi, "
    SELECT COUNT(*) AS jml
    FROM is_obat
    WHERE tanggal_expired IS NOT NULL
      AND tanggal_expired <> '0000-00-00'
      AND DATEDIFF(tanggal_expired, CURDATE()) <= reminder_days
      AND DATEDIFF(tanggal_expired, CURDATE()) >= 0
");
$d = mysqli_fetch_assoc($q_count);
$jml_akan_exp = $d['jml'];

// Jika ada obat yang mau kadaluarsa, tampilkan notifikasi
if ($jml_akan_exp > 0) {
    echo "
    <div class='alert alert-warning alert-dismissible'>
        <button type='button' class='close' data-dismiss='alert'>&times;</button>
        <strong>Peringatan!</strong> Ada <b>{$jml_akan_exp}</b> obat yang akan kadaluarsa dalam waktu dekat.
        <a href='?module=obat' class='btn btn-xs btn-danger pull-right'>Lihat Detail</a>
    </div>
    ";
}


$query = mysqli_query($koneksi, "SELECT * FROM obat WHERE stok <= 10");
?>

<div class="alert alert-warning">
    <strong>⚠️ Peringatan:</strong> Terdapat obat dengan stok menipis.
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Kode Obat</th>
            <th>Nama Obat</th>
            <th>Stok</th>
        </tr>
    </thead>
    <tbody>
        <?php
        while ($r = mysqli_fetch_array($query)) {
            echo "<tr>
                    <td>$r[kode_obat]</td>
                    <td>$r[nama_obat]</td>
                    <td><span class='badge bg-danger'>$r[stok]</span></td>
                </tr>";
        }
        ?>
    </tbody>
</table>
