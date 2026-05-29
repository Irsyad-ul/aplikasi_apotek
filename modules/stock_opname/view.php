<section class="content-header">
  <h1>
    <i class="fa fa-refresh icon-title"></i> Stock Opname (Penyesuaian)
  </h1>
</section>

<section class="content">
  <div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-body">
          <table id="dataTables1" class="table table-bordered table-striped table-hover">
            <thead>
              <tr>
                <th class="center">No.</th>
                <th class="center">Kode Obat</th>
                <th class="center">Nama Obat</th>
                <th class="center">Stok Sistem</th>
                <th class="center">Satuan</th>
                <th class="center">Aksi</th>
              </tr>
            </thead>
            <tbody>
            <?php  
            $no = 1;
            // Ambil data stok obat
            $query = mysqli_query($koneksi, "SELECT kode_obat, nama_obat, stok, satuan FROM is_obat ORDER BY nama_obat ASC") 
                                            or die('Ada kesalahan pada query: '.mysqli_error($koneksi));

            while ($data = mysqli_fetch_assoc($query)) {
              echo "<tr>
                      <td width='40' class='center'>$no</td>
                      <td width='100' class='center'>$data[kode_obat]</td>
                      <td>$data[nama_obat]</td>
                      <td width='100' class='center'>$data[stok]</td>
                      <td width='80' class='center'>$data[satuan]</td>
                      <td class='center' width='100'>
                        <a data-toggle='tooltip' data-placement='top' title='Sesuaikan Stok' class='btn btn-warning btn-sm' href='?module=form_obat&form=opname&id=$data[kode_obat]'>
                          <i style='color:#fff' class='fa fa-edit'></i> Sesuaikan
                        </a>
                      </td>
                    </tr>";
              $no++;
            }
            ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>