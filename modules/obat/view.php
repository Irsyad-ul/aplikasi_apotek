<section class="content-header">
  <h1>
    <i class="fa fa-folder-o icon-title"></i> Data Obat
    <a class="btn btn-primary btn-social pull-right" href="?module=form_obat&form=add" title="Tambah Data" data-toggle="tooltip">
      <i class="fa fa-plus"></i> Tambah
    </a>
  </h1>
</section>

<section class="content">
  <div class="row">
    <div class="col-md-12">

    <?php  
    // 1. NOTIFIKASI ALERT (SIMPAN/UBAH/HAPUS)
    if (!empty($_GET['alert'])) {
        if ($_GET['alert'] == 1) {
            echo "<div class='alert alert-success alert-dismissable'>
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                    <h4><i class='icon fa fa-check-circle'></i> Sukses!</h4>
                    Data obat baru berhasil disimpan.
                  </div>";
        } elseif ($_GET['alert'] == 2) {
            echo "<div class='alert alert-success alert-dismissable'>
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                    <h4><i class='icon fa fa-check-circle'></i> Sukses!</h4>
                    Data obat berhasil diubah.
                  </div>";
        } elseif ($_GET['alert'] == 3) {
            echo "<div class='alert alert-success alert-dismissable'>
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                    <h4><i class='icon fa fa-check-circle'></i> Sukses!</h4>
                    Data obat berhasil dihapus.
                  </div>";
        }
    }

    // 2. NOTIFIKASI KADALUARSA (REMINDER)
    $q_expired = mysqli_query($koneksi, "
        SELECT nama_obat, tanggal_expired, DATEDIFF(tanggal_expired, CURDATE()) AS sisa_hari
        FROM is_obat
        WHERE tanggal_expired IS NOT NULL 
          AND tanggal_expired <> '0000-00-00'
          AND DATEDIFF(tanggal_expired, CURDATE()) <= reminder_days
          AND DATEDIFF(tanggal_expired, CURDATE()) >= 0
    ");

    if (mysqli_num_rows($q_expired) > 0) {
        echo "<div class='alert alert-warning alert-dismissable'>
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                <h4><i class='icon fa fa-exclamation-triangle'></i> Perhatian!</h4>
                Ada obat yang mendekati tanggal kadaluarsa:
                <ul style='margin-top:10px'>";
                while($ex = mysqli_fetch_assoc($q_expired)) {
                    echo "<li>".$ex['nama_obat']." (Kadaluarsa dalam ".$ex['sisa_hari']." hari)</li>";
                }
        echo "</ul></div>";
    }
    ?>

      <div class="box box-primary">
        <div class="box-body">
          <table id="dataTables1" class="table table-bordered table-striped table-hover">
            <thead>
              <tr>
                <th class="center">No.</th>
                <th class="center">Kode Obat</th>
                <th class="center">Nama Obat</th>
                <th class="center">Harga Beli</th>
                <th class="center">Harga Jual</th>
                <th class="center">Satuan</th>
                <th class="center">Aksi</th>
              </tr>
            </thead>
            <tbody>
            <?php  
            $no = 1;
            $query = mysqli_query($koneksi, "
                SELECT kode_obat, nama_obat, harga_beli, harga_jual, satuan,
                       tanggal_expired, reminder_days,
                       DATEDIFF(tanggal_expired, CURDATE()) AS sisa_hari
                FROM is_obat
                ORDER BY kode_obat DESC
            ") or die('Ada kesalahan pada query tampil Data Obat: '.mysqli_error($koneksi));
            
            while ($data = mysqli_fetch_assoc($query)) {
              $harga_beli = format_rupiah($data['harga_beli']);
              $harga_jual = format_rupiah($data['harga_jual']);
          
              // Logika pewarnaan baris tabel
              $row_style = "";
              if (!empty($data['tanggal_expired']) && $data['tanggal_expired'] != '0000-00-00') {
                  if ($data['sisa_hari'] < 0) {
                      $row_style = "style='background:#ffb3b3'"; // Merah (Sudah Expired)
                  } elseif ($data['sisa_hari'] <= $data['reminder_days']) {
                      $row_style = "style='background:#fff3cd'"; // Kuning (Hampir Expired)
                  }
              }
              
              echo "<tr $row_style>
                      <td width='30' class='center'>$no</td>
                      <td width='80' class='center'>$data[kode_obat]</td>
                      <td width='180'>$data[nama_obat]</td>
                      <td width='100' align='right'>Rp. $harga_beli</td>
                      <td width='100' align='right'>Rp. $harga_jual</td>
                      <td width='80' class='center'>$data[satuan]</td>
                      <td class='center' width='100'>
                        <div class='btn-group'>";
                        
                        // Tombol Stock Opname (Penyesuaian) - Arahan Dosen
                        echo "<a data-toggle='tooltip' data-placement='top' title='Stock Opname' class='btn btn-warning btn-sm' href='?module=form_obat&form=opname&id=$data[kode_obat]'>
                                <i style='color:#fff' class='fa fa-check-square-o'></i>
                              </a>";

                        // Tombol Ubah
                        echo "<a data-toggle='tooltip' data-placement='top' title='Ubah' class='btn btn-primary btn-sm' href='?module=form_obat&form=edit&id=$data[kode_obat]'>
                                <i style='color:#fff' class='glyphicon glyphicon-edit'></i>
                              </a>";

                        // Tombol Hapus
                        ?>
                          <a data-toggle="tooltip" data-placement="top" title="Hapus" class="btn btn-danger btn-sm" href="modules/obat/proses.php?act=delete&id=<?php echo $data['kode_obat'];?>" onclick="return confirm('Anda yakin ingin menghapus obat <?php echo $data['nama_obat']; ?> ?');">
                              <i style="color:#fff" class="glyphicon glyphicon-trash"></i>
                          </a>
                        <?php
                echo "  </div>
                      </td>
                    </tr>";
              $no++;
            } ?>
            </tbody>
          </table>
        </div></div></div></div>   </section>