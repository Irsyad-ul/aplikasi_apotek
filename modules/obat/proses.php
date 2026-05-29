<?php
session_start();
require_once "../../config/database.php";

if (empty($_SESSION['username']) && empty($_SESSION['password'])){
    echo "<meta http-equiv='refresh' content='0; url=index.php?alert=1'>";
}
else {
    if ($_GET['act']=='insert') {
        if (isset($_POST['simpan'])) {
            $kode_obat  = mysqli_real_escape_string($koneksi, trim($_POST['kode_obat']));
            $nama_obat  = mysqli_real_escape_string($koneksi, trim($_POST['nama_obat']));
            $harga_beli = str_replace('.', '', mysqli_real_escape_string($koneksi, trim($_POST['harga_beli'])));
            $harga_jual = str_replace('.', '', mysqli_real_escape_string($koneksi, trim($_POST['harga_jual'])));
            $satuan     = mysqli_real_escape_string($koneksi, trim($_POST['satuan']));
            $tanggal_expired = $_POST['tanggal_expired'];
            $reminder_days = $_POST['reminder_days'];
            $created_user = $_SESSION['id_user'];

            $query = mysqli_query($koneksi, "INSERT INTO is_obat(kode_obat,nama_obat,harga_beli,harga_jual,satuan,created_user,updated_user,tanggal_expired,reminder_days) 
                                            VALUES('$kode_obat','$nama_obat','$harga_beli','$harga_jual','$satuan','$created_user','$created_user',
                                            " . ($tanggal_expired ? "'$tanggal_expired'" : "NULL") . ",
                                            " . ($reminder_days ? "'$reminder_days'" : "NULL") . ")") 
                                            or die('Ada kesalahan pada query insert : '.mysqli_error($koneksi));
            
            if ($query) {
                header("location: ../../main.php?module=obat&alert=1");
            }   
        }   
    }
    
    elseif ($_GET['act']=='update') {
        if (isset($_POST['simpan'])) {
            if (isset($_POST['kode_obat'])) {
                $kode_obat  = mysqli_real_escape_string($koneksi, trim($_POST['kode_obat']));
                $nama_obat  = mysqli_real_escape_string($koneksi, trim($_POST['nama_obat']));
                $harga_beli = str_replace('.', '', mysqli_real_escape_string($koneksi, trim($_POST['harga_beli'])));
                $harga_jual = str_replace('.', '', mysqli_real_escape_string($koneksi, trim($_POST['harga_jual'])));
                $satuan     = mysqli_real_escape_string($koneksi, trim($_POST['satuan']));
                $updated_user = $_SESSION['id_user'];
                $tanggal_expired = $_POST['tanggal_expired'];
                $reminder_days   = $_POST['reminder_days'];

                $query = mysqli_query($koneksi, "UPDATE is_obat SET nama_obat      = '$nama_obat',
                                                                    harga_beli     = '$harga_beli',
                                                                    harga_jual     = '$harga_jual',
                                                                    satuan         = '$satuan',
                                                                    tanggal_expired = '$tanggal_expired',
                                                                    reminder_days   = '$reminder_days',
                                                                    updated_user   = '$updated_user'
                                                              WHERE kode_obat      = '$kode_obat'")
                                                or die('Ada kesalahan pada query update : '.mysqli_error($koneksi));

                if ($query) {
                    header("location: ../../main.php?module=obat&alert=2");
                }          
            }
        }
    }

    elseif ($_GET['act']=='delete') {
        if (isset($_GET['id'])) {
            $kode_obat = $_GET['id'];
            $query = mysqli_query($koneksi, "DELETE FROM is_obat WHERE kode_obat='$kode_obat'")
                                            or die('Ada kesalahan pada query delete : '.mysqli_error($koneksi));

            if ($query) {
                header("location: ../../main.php?module=obat&alert=3");
            }
        }
    }
    elseif ($_GET['act']=='opname') {
        if (isset($_POST['simpan'])) {
            $kode_obat    = mysqli_real_escape_string($koneksi, $_POST['kode_obat']);
            $stok_fisik   = mysqli_real_escape_string($koneksi, $_POST['stok_fisik']);
            $updated_user = $_SESSION['id_user'];

            $query = mysqli_query($koneksi, "UPDATE is_obat 
                                             SET stok = '$stok_fisik', 
                                                 updated_user = '$updated_user' 
                                             WHERE kode_obat = '$kode_obat'")
                                             or die('Error Opname: '.mysqli_error($koneksi));

            if ($query) {
                header("location: ../../main.php?module=obat&alert=2");
            }
        }
    }
}
?>