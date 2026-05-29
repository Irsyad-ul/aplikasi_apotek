<?php
session_start();
include "../../config/database.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);
// ============================================================
// PROSES SIMPAN PENJUALAN BARU
// ============================================================
if (isset($_POST['simpan'])) {
    $kode_obat = isset($_POST['kode_obat']) ? trim($_POST['kode_obat']) : '';
    $jumlah    = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;

    $created_user = isset($_SESSION['id_user']) ? (int)$_SESSION['id_user'] : 0;
    $created_name = isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : '';
    $now = date('Y-m-d H:i:s');

    if ($kode_obat === '' || $jumlah <= 0) {
        echo "<script>alert('Kode obat dan jumlah harus diisi dengan benar!'); window.history.back();</script>";
        exit;
    }

    // ambil data obat
    $q = mysqli_query($koneksi, "SELECT kode_obat, nama_obat, harga_jual, stok 
                                 FROM is_obat 
                                 WHERE kode_obat = '".mysqli_real_escape_string($koneksi, $kode_obat)."'");
    if (!$q) die("Query error: " . mysqli_error($koneksi));
    $obat = mysqli_fetch_assoc($q);
    if (!$obat) {
        echo "<script>alert('Obat tidak ditemukan!'); window.history.back();</script>";
        exit;
    }

    if ($obat['stok'] < $jumlah) {
        echo "<script>alert('Stok tidak mencukupi!'); window.history.back();</script>";
        exit;
    }

    $harga_jual = (int)$obat['harga_jual'];
    $subtotal = $harga_jual * $jumlah;
    $total_harga = $subtotal;

    // buat kode_penjualan otomatis
    $r = mysqli_query($koneksi, "SELECT MAX(kode_penjualan) AS kode_terbesar FROM is_penjualan");
    $d = mysqli_fetch_assoc($r);
    $last = $d['kode_terbesar'] ?? 'PJ0000';
    $num = (int) substr($last, 2);
    $num++;
    $kode_penjualan = 'PJ' . str_pad($num, 4, '0', STR_PAD_LEFT);

    // simpan ke tabel is_penjualan
    $sql_penjualan = "INSERT INTO is_penjualan 
        (kode_penjualan, tanggal_penjualan, total_harga, bayar, kembalian, created_user, created_date)
        VALUES (
            '".mysqli_real_escape_string($koneksi, $kode_penjualan)."',
            '".mysqli_real_escape_string($koneksi, $now)."',
            '".mysqli_real_escape_string($koneksi, $total_harga)."',
            '".mysqli_real_escape_string($koneksi, $total_harga)."',
            '0',
            '".mysqli_real_escape_string($koneksi, $created_user)."',
            '".mysqli_real_escape_string($koneksi, $now)."'
        )";

    $ins1 = mysqli_query($koneksi, $sql_penjualan);
    if (!$ins1) die("❌ Gagal menyimpan data penjualan: " . mysqli_error($koneksi));

    $id_penjualan = mysqli_insert_id($koneksi);

    // simpan detail penjualan
    $sql_detail = "INSERT INTO is_penjualan_detail (id_penjualan, kode_obat, harga_jual, jumlah, subtotal)
                   VALUES (
                       '".(int)$id_penjualan."',
                       '".mysqli_real_escape_string($koneksi, $kode_obat)."',
                       '".(int)$harga_jual."',
                       '".(int)$jumlah."',
                       '".(int)$subtotal."'
                   )";
    $ins2 = mysqli_query($koneksi, $sql_detail);
    if (!$ins2) {
        mysqli_query($koneksi, "DELETE FROM is_penjualan WHERE id_penjualan = '".(int)$id_penjualan."'");
        die("❌ Gagal menyimpan detail penjualan: " . mysqli_error($koneksi));
    }

    // update stok obat
    $stok_baru = $obat['stok'] - $jumlah;
    mysqli_query($koneksi, "UPDATE is_obat SET stok = '".(int)$stok_baru."' WHERE kode_obat = '".mysqli_real_escape_string($koneksi, $kode_obat)."'");

    // redirect ke halaman cetak
    echo "<script>
        alert('✅ Transaksi berhasil disimpan!');
        window.open('../../modules/penjualan/print_nota.php?id=$id_penjualan', '_blank'); 
        window.location='../../main.php?module=penjualan';
    </script>";
    exit;
}
// ============================================================
// PROSES UPDATE PENJUALAN
// ============================================================
if (isset($_GET['act']) && $_GET['act'] == 'update') {
    $id_penjualan = $_POST['id_penjualan'];
    $jumlah       = $_POST['jumlah'];
    $harga_jual   = $_POST['harga_jual'];
    $subtotal     = $jumlah * $harga_jual;

    // update tabel detail penjualan (karena data item disimpan di sini)
    $query = mysqli_query($koneksi, "
        UPDATE is_penjualan_detail 
        SET jumlah = '$jumlah',
            harga_jual = '$harga_jual',
            subtotal = '$subtotal'
        WHERE id_penjualan = '$id_penjualan'
    ") or die('Ada kesalahan pada query update : '.mysqli_error($koneksi));

    if ($query) {
        echo "<script>
            alert('✅ Data penjualan berhasil diperbarui!');
            window.location='../../main.php?module=penjualan';
        </script>";
        exit;
    }
}



// ============================================================
// PROSES HAPUS PENJUALAN
// ============================================================
if (isset($_GET['act']) && $_GET['act'] == 'delete') {
    $id_penjualan = $_GET['id'];

    // hapus detail penjualan dahulu
    mysqli_query($koneksi, "DELETE FROM is_penjualan_detail WHERE id_penjualan='$id_penjualan'");

    // hapus data utama
    $hapus = mysqli_query($koneksi, "DELETE FROM is_penjualan WHERE id_penjualan='$id_penjualan'");

    if ($hapus) {
        echo "<script>alert('✅ Data penjualan berhasil dihapus!'); window.location='../../main.php?module=penjualan';</script>";
    } else {
        echo "<script>alert('❌ Gagal menghapus data: " . mysqli_error($koneksi) . "'); window.location='../../main.php?module=penjualan';</script>";
    }
    exit;
}


// ============================================================
// DEFAULT REDIRECT
// ============================================================
header("Location: ../../main.php?module=penjualan");
exit;
?>
