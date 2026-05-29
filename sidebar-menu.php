<?php 
$module = isset($_GET['module']) ? $_GET['module'] : '';
$hak_akses = $_SESSION['hak_akses'];

// Fungsi untuk handle class Active
function checkActive($mod, $targets) {
    if (is_array($targets)) {
        return in_array($mod, $targets) ? 'active' : '';
    }
    return ($mod == $targets) ? 'active' : '';
}
?>

<ul class="sidebar-menu" data-widget="tree">
    <li class="header" style="color: #b8c7ce; background: #1a2226; padding: 15px 25px;">
        <i class="fa fa-th-large"></i> &nbsp; NAVIGASI UTAMA
    </li>

    <li class="<?= ($module == 'beranda') ? 'active' : '' ?>">
        <a href="?module=beranda">
            <i class="fa fa-dashboard text-aqua"></i> <span>Dashboard</span>
            <span class="pull-right-container">
              <small class="label pull-right bg-blue">Home</small>
            </span>
        </a>
    </li>

    <li class="header">INVENTORI</li>
    
    <li class="<?= checkActive($module, ['obat', 'form_obat']) ?>">
        <a href="?module=obat">
            <i class="fa fa-medkit text-yellow"></i> <span>Katalog Master Obat</span>
        </a>
    </li>

    <li class="header">TRANSAKSI</li>
    
    <li class="<?= checkActive($module, ['obat_masuk', 'form_obat_masuk']) ?>">
        <a href="?module=obat_masuk">
            <i class="fa fa-arrow-circle-down text-green"></i> 
            <span>Barang Masuk (Stock In)</span>
        </a>
    </li>

    <li class="<?= ($module == 'penjualan') ? 'active' : '' ?>">
        <a href="?module=penjualan">
            <i class="fa fa-arrow-circle-up text-red"></i> 
            <span>Barang Keluar (Stock Out)</span>
        </a>
    </li>

    <li class="header">MONITORING & VALIDASI</li>

    <li class="<?= ($module == 'lap_stok') ? 'active' : '' ?>">
        <a href="?module=lap_stok">
            <i class="fa fa-database text-purple"></i> <span>Info Stok Real-Time</span>
        </a>
    </li>

    <li class="<?= checkActive($module, ['stock_opname', 'form_stock_opname']) ?>">
        <a href="?module=stock_opname">
            <i class="fa fa-check-square-o text-orange"></i> <span>Stock Opname</span>
            <span class="pull-right-container">
              <small class="label pull-right bg-orange">Audit</small>
            </span>
        </a>
    </li>

    <li class="header">LAPORAN</li>

    <?php $report_mods = ['lap_obat_masuk', 'lap_obat_keluar']; ?>
    <li class="treeview <?= in_array($module, $report_mods) ? 'active menu-open' : '' ?>">
        <a href="#">
            <i class="fa fa-print text-teal"></i> <span>Cetak Laporan</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
        </a>
        <ul class="treeview-menu">
            <li class="<?= ($module == 'lap_obat_masuk') ? 'active' : '' ?>">
                <a href="?module=lap_obat_masuk"><i class="fa fa-circle-o text-green"></i> Rekap Barang Masuk</a>
            </li>
            <li class="<?= ($module == 'lap_obat_keluar') ? 'active' : '' ?>">
                <a href="?module=lap_obat_keluar"><i class="fa fa-circle-o text-red"></i> Rekap Barang Keluar</a>
            </li>
        </ul>
    </li>

    <?php if ($hak_akses == 'Admin') { ?>
    <li class="header">ADMINISTRATOR</li>
    <li class="<?= checkActive($module, ['user', 'form_user']) ?>">
        <a href="?module=user">
            <i class="fa fa-user-secret text-orange"></i> <span>User Management</span>
        </a>
    </li>
    <?php } ?>

    <li class="<?= ($module == 'password') ? 'active' : '' ?>">
        <a href="?module=password">
            <i class="fa fa-key text-silver"></i> <span>Security Setting</span>
        </a>
    </li>
</ul>