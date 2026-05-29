<?php  
// 1. FORM TAMBAH DATA (ADD)
if ($_GET['form']=='add') { ?> 
  <section class="content-header">
    <h1><i class="fa fa-edit icon-title"></i> Input Obat</h1>
    <ol class="breadcrumb">
      <li><a href="?module=beranda"><i class="fa fa-home"></i> Beranda </a></li>
      <li><a href="?module=obat"> Obat </a></li>
      <li class="active"> Tambah </li>
    </ol>
  </section>

  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="box box-primary">
          <form role="form" class="form-horizontal" action="modules/obat/proses.php?act=insert" method="POST">
            <div class="box-body">
              <?php  
              $query_id = mysqli_query($koneksi, "SELECT RIGHT(kode_obat,6) as kode FROM is_obat ORDER BY kode_obat DESC LIMIT 1") or die(mysqli_error($koneksi));
              $count = mysqli_num_rows($query_id);
              if ($count <> 0) {
                  $data_id = mysqli_fetch_assoc($query_id);
                  $kode    = $data_id['kode']+1;
              } else {
                  $kode = 1;
              }
              $buat_id   = str_pad($kode, 6, "0", STR_PAD_LEFT);
              $kode_obat = "B$buat_id";
              ?>

              <div class="form-group">
                <label class="col-sm-2 control-label">Kode Obat</label>
                <div class="col-sm-5">
                  <input type="text" class="form-control" name="kode_obat" value="<?php echo $kode_obat; ?>" readonly required>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Nama obat</label>
                <div class="col-sm-5">
                  <input type="text" class="form-control" name="nama_obat" autocomplete="off" required>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Harga Beli</label>
                <div class="col-sm-5">
                  <div class="input-group">
                    <span class="input-group-addon">Rp.</span>
                    <input type="text" class="form-control" id="harga_beli" name="harga_beli" onKeyPress="return goodchars(event,'0123456789',this)" required>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Harga Jual</label>
                <div class="col-sm-5">
                  <div class="input-group">
                    <span class="input-group-addon">Rp.</span>
                    <input type="text" class="form-control" id="harga_jual" name="harga_jual" onKeyPress="return goodchars(event,'0123456789',this)" required>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Satuan</label>
                <div class="col-sm-5">
                  <select class="chosen-select" name="satuan" data-placeholder="-- Pilih --" required>
                    <option value=""></option>
                    <option value="Botol">Botol</option>
                    <option value="Box">Box</option>
                    <option value="Kotak">Kotak</option>
                    <option value="Strip">Strip</option>
                    <option value="Tube">Tube</option>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Tanggal Expired</label>
                <div class="col-sm-5">
                  <input type="date" class="form-control" name="tanggal_expired" required>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Reminder (Hari)</label>
                <div class="col-sm-5">
                  <input type="number" class="form-control" name="reminder_days" placeholder="Ingatkan H- berapa hari..." required>
                </div>
              </div>
            </div>

            <div class="box-footer">
              <div class="form-group">
                <div class="col-sm-offset-2 col-sm-10">
                  <input type="submit" class="btn btn-primary btn-submit" name="simpan" value="Simpan">
                  <a href="?module=obat" class="btn btn-default btn-reset">Batal</a>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
<?php
}

// 2. FORM UBAH DATA (EDIT)
elseif ($_GET['form']=='edit') { 
  if (isset($_GET['id'])) {
      $query = mysqli_query($koneksi, "SELECT * FROM is_obat WHERE kode_obat='$_GET[id]'") or die(mysqli_error($koneksi));
      $data  = mysqli_fetch_assoc($query);
  }
?>
  <section class="content-header">
    <h1><i class="fa fa-edit icon-title"></i> Ubah Obat</h1>
  </section>

  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="box box-primary">
          <form role="form" class="form-horizontal" action="modules/obat/proses.php?act=update" method="POST">
            <div class="box-body">
              <div class="form-group">
                <label class="col-sm-2 control-label">Kode Obat</label>
                <div class="col-sm-5">
                  <input type="text" class="form-control" name="kode_obat" value="<?php echo $data['kode_obat']; ?>" readonly required>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Nama obat</label>
                <div class="col-sm-5">
                  <input type="text" class="form-control" name="nama_obat" value="<?php echo $data['nama_obat']; ?>" required>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Harga Beli</label>
                <div class="col-sm-5">
                  <div class="input-group">
                    <span class="input-group-addon">Rp.</span>
                    <input type="text" class="form-control" id="harga_beli" name="harga_beli" onKeyPress="return goodchars(event,'0123456789',this)" value="<?php echo format_rupiah($data['harga_beli']); ?>" required>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Harga Jual</label>
                <div class="col-sm-5">
                  <div class="input-group">
                    <span class="input-group-addon">Rp.</span>
                    <input type="text" class="form-control" id="harga_jual" name="harga_jual" onKeyPress="return goodchars(event,'0123456789',this)" value="<?php echo format_rupiah($data['harga_jual']); ?>" required>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Satuan</label>
                <div class="col-sm-5">
                  <select class="chosen-select" name="satuan" required>
                    <option value="<?php echo $data['satuan']; ?>"><?php echo $data['satuan']; ?></option>
                    <option value="Botol">Botol</option>
                    <option value="Box">Box</option>
                    <option value="Kotak">Kotak</option>
                    <option value="Strip">Strip</option>
                    <option value="Tube">Tube</option>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Tanggal Expired</label>
                <div class="col-sm-5">
                  <input type="date" class="form-control" name="tanggal_expired" value="<?php echo $data['tanggal_expired']; ?>" required>
                </div>
              </div>

              <div class="form-group">
                <label class="col-sm-2 control-label">Reminder (Hari)</label>
                <div class="col-sm-5">
                  <input type="number" class="form-control" name="reminder_days" value="<?php echo $data['reminder_days']; ?>" required>
                </div>
              </div>
            </div>

            <div class="box-footer">
              <div class="form-group">
                <div class="col-sm-offset-2 col-sm-10">
                  <input type="submit" class="btn btn-primary btn-submit" name="simpan" value="Simpan">
                  <a href="?module=obat" class="btn btn-default btn-reset">Batal</a>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
<?php
}

// 3. FORM STOCK OPNAME (FITUR BARU DOSEN)
elseif ($_GET['form']=='opname') { 
  if (isset($_GET['id'])) {
      $query = mysqli_query($koneksi, "SELECT kode_obat, nama_obat, stok FROM is_obat WHERE kode_obat='$_GET[id]'") or die(mysqli_error($koneksi));
      $data  = mysqli_fetch_assoc($query);
  }
?>
  <section class="content-header">
    <h1><i class="fa fa-refresh icon-title"></i> Stock Opname</h1>
  </section>

  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="box box-warning">
          <form role="form" class="form-horizontal" action="modules/obat/proses.php?act=opname" method="POST">
            <div class="box-body">
              <div class="form-group">
                <label class="col-sm-2 control-label">Obat</label>
                <div class="col-sm-5">
                  <input type="text" class="form-control" value="<?php echo $data['kode_obat']; ?> - <?php echo $data['nama_obat']; ?>" readonly>
                  <input type="hidden" name="kode_obat" value="<?php echo $data['kode_obat']; ?>">
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-2 control-label">Stok Sistem</label>
                <div class="col-sm-5">
                  <input type="text" class="form-control" name="stok_sistem" value="<?php echo $data['stok']; ?>" readonly>
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-2 control-label">Stok Fisik</label>
                <div class="col-sm-5">
                  <input type="number" class="form-control" name="stok_fisik" placeholder="Hitung jumlah di rak..." required>
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-2 control-label">Keterangan</label>
                <div class="col-sm-5">
                  <textarea class="form-control" name="keterangan" rows="3" placeholder="Alasan jika ada selisih (contoh: barang rusak)"></textarea>
                </div>
              </div>
            </div>
            <div class="box-footer">
              <div class="col-sm-offset-2">
                <input type="submit" class="btn btn-warning" name="simpan" value="Sesuaikan Stok">
                <a href="?module=obat" class="btn btn-default">Batal</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
<?php } ?>