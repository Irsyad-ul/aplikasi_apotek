<?php
    // Konversi yyyy-mm-dd -> dd Nama-Bulan yyyy
    function tgl_eng_to_ind($tgl) {
        // Cek jika tanggal kosong
        if ($tgl == '' || $tgl == '0000-00-00') return '-';

        $tanggal    = explode('-', $tgl);
        $thn        = $tanggal[0]; // yyyy
        $bln        = $tanggal[1]; // mm
        $tgl_baru   = $tanggal[2]; // dd

        if ($bln == '01')  {
            $nbln = 'Januari';
        }
        else if ($bln == '02') {
            $nbln = 'Februari';
        }
        else if ($bln == '03') {
            $nbln = 'Maret';
        }
        else if ($bln == '04') {
            $nbln = 'April';
        }
        else if ($bln == '05') {
            $nbln = 'Mei';
        }   
        else if ($bln == '06') {
            $nbln = 'Juni';
        }
        else if ($bln == '07') {
            $nbln = 'Juli';
        }
        else if ($bln == '08') {
            $nbln = 'Agustus';
        }
        else if ($bln == '09') {
            $nbln = 'September';
        }
        else if ($bln == '10') {
            $nbln = 'Oktober';
        }
        else if ($bln == '11') {
            $nbln = 'November';
        }
        else if ($bln == '12') {
            $nbln = 'Desember';
        }
        else {
            $nbln = '';
        }
        
        // Perbaikan: Urutan yang benar adalah Tanggal - Bulan - Tahun
        $tgl_ind = $tgl_baru." ".$nbln." ".$thn;
        return $tgl_ind;
    }
?>