<?php
session_start();
require_once "../../config/database.php";

if (isset($_POST['simpan'])) {
    // 1. Ambil data dari form
    $kode_transaksi = mysqli_real_escape_string($koneksi, $_POST['kode_transaksi']); // Misal: PJ0001
    $kode_obat      = mysqli_real_escape_string($koneksi, $_POST['kode_obat']);
    $jumlah_keluar  = mysqli_real_escape_string($koneksi, $_POST['jumlah']);
    $tanggal        = date("Y-m-d");
    $kasir          = $_SESSION['nama_user'];

    // 2. Ambil harga jual dari tabel obat secara otomatis
    $query_harga = mysqli_query($koneksi, "SELECT harga_jual, stok FROM is_obat WHERE kode_obat='$kode_obat'") 
                                          or die(mysqli_error($koneksi));
    $data_obat   = mysqli_fetch_assoc($query_harga);
    $harga_jual  = $data_obat['harga_jual'];
    $stok_sekarang = $data_obat['stok'];
    $subtotal    = $harga_jual * $jumlah_keluar;

    // 3. Validasi: Cek apakah stok cukup?
    if ($stok_sekarang < $jumlah_keluar) {
        header("Location: ../../main.php?module=penjualan&alert=1"); // Alert: Stok tidak cukup
    } else {
        // 4. Lakukan INSERT ke tabel transaksi (is_obat_keluar) agar muncul di REKAP
        $insert = mysqli_query($koneksi, "INSERT INTO is_obat_keluar(kode_obat_keluar, tanggal_keluar, kode_obat, jumlah_keluar, harga_jual, subtotal, kasir) 
                                          VALUES('$kode_transaksi', '$tanggal', '$kode_obat', '$jumlah_keluar', '$harga_jual', '$subtotal', '$kasir')") 
                                          or die(mysqli_error($koneksi));

        if ($insert) {
            // 5. Lakukan UPDATE stok di tabel master obat (Kurangi stok)
            mysqli_query($koneksi, "UPDATE is_obat SET stok = stok - '$jumlah_keluar' WHERE kode_obat = '$kode_obat'") 
                                    or die(mysqli_error($koneksi));

            header("Location: ../../main.php?module=penjualan&alert=2"); // Sukses
        }
    }
}
?>