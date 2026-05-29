<?php
session_start();
ob_start();

require_once "../../config/database.php";
include "../../config/fungsi_tanggal.php";
include "../../config/fungsi_rupiah.php";

$hari_ini = date("Y-m-d");

$tgl1 = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('d-m-Y');
$tgl2 = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('d-m-Y');

$tgl_awal  = date('Y-m-d', strtotime($tgl1));
$tgl_akhir = date('Y-m-d', strtotime($tgl2));

$count = 0;
$no = 1;

if (isset($_GET['tgl_awal'])) {
    $query = mysqli_query($koneksi, "SELECT a.kode_transaksi, a.tanggal_masuk, a.kode_obat, a.jumlah_masuk, b.nama_obat, b.satuan
                                    FROM is_obat_masuk as a 
                                    INNER JOIN is_obat as b ON a.kode_obat = b.kode_obat
                                    WHERE a.tanggal_masuk BETWEEN '$tgl_awal' AND '$tgl_akhir'
                                    ORDER BY a.kode_transaksi ASC") 
                                    or die('Ada kesalahan pada query : '.mysqli_error($koneksi));
    $count = mysqli_num_rows($query);
}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <title>LAPORAN DATA OBAT MASUK</title>
    <style type="text/css">
        #title { text-align: center; font-size: 18px; font-weight: bold; }
        #title-tanggal { text-align: center; font-size: 13px; margin-top: 5px; }
        table { border-collapse: collapse; margin-top: 10px; }
        th { background: #e8ecee; padding: 5px; }
        td { padding: 3px; }
        .footer { margin-top: 20px; text-align: right; }
    </style>
</head>
<body>
    <div id="title">LAPORAN DATA OBAT MASUK</div>
    <div id="title-tanggal">
        Tanggal <?php echo tgl_eng_to_ind($tgl_awal); ?> 
        <?php if($tgl_awal != $tgl_akhir) echo " s.d. ".tgl_eng_to_ind($tgl_akhir); ?>
    </div>
    
    <hr />

    <table width="100%" border="0.3">
        <thead>
            <tr>
                <th style="width: 30px; text-align: center;">NO.</th>
                <th style="width: 120px; text-align: center;">KODE TRANSAKSI</th>
                <th style="width: 80px; text-align: center;">TANGGAL</th>
                <th style="width: 80px; text-align: center;">KODE OBAT</th>
                <th style="width: 180px; text-align: center;">NAMA OBAT</th>
                <th style="width: 80px; text-align: center;">JUMLAH</th>
                <th style="width: 70px; text-align: center;">SATUAN</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if($count == 0) {
            echo "<tr><td colspan='7' style='text-align:center;'>Data Tidak Tersedia</td></tr>";
        } else {
            while ($data = mysqli_fetch_assoc($query)) {
                $tgl_m = date('d-m-Y', strtotime($data['tanggal_masuk']));
                echo "<tr>
                        <td style='text-align:center;'>$no</td>
                        <td style='text-align:center;'>$data[kode_transaksi]</td>
                        <td style='text-align:center;'>$tgl_m</td>
                        <td style='text-align:center;'>$data[kode_obat]</td>
                        <td> $data[nama_obat]</td>
                        <td style='text-align:right;'>$data[jumlah_masuk] </td>
                        <td style='text-align:center;'>$data[satuan]</td>
                      </tr>";
                $no++;
            }
        }
        ?>
        </tbody>
    </table>

    <div class="footer">
        Karawang, <?php echo tgl_eng_to_ind($hari_ini); ?><br />
        Pimpinan<br /><br /><br /><br />
        <strong>Irsyadul I'bad</strong>
    </div>
</body>
</html>
<?php
$content = ob_get_clean();
require_once('../../assets/plugins/html2pdf_v4.03/html2pdf.class.php');
try {
    $html2pdf = new HTML2PDF('P', 'F4', 'en', true, 'UTF-8', array(10, 10, 10, 10));
    $html2pdf->setDefaultFont('Arial');
    $html2pdf->writeHTML('<page>' . $content . '</page>');
    $html2pdf->Output('Laporan_Obat_Masuk.pdf');
} catch (HTML2PDF_exception $e) {
    echo $e;
    exit;
}
?>