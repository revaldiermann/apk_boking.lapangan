<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('indonesian_date')) {
    function indonesian_date($date)
    {
        // Cek jika kosong atau kurang dari format YYYY-MM-DD
        if (empty($date) || strlen($date) < 10) return '-';

        // Daftar bulan dalam Bahasa Indonesia
        $indonesian_month = array(
            'Januari', 'Februari', 'Maret',
            'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember',
        );

        $year        = substr($date, 0, 4);
        $month       = substr($date, 5, 2);
        $currentdate = substr($date, 8, 2);

        // Ubah bulan ke index array (0–11)
        $month_index = (int)$month - 1;

        // Jika bulan tidak valid, kembalikan '-'
        if (!isset($indonesian_month[$month_index])) return '-';

        // Gabungkan hasil akhir
        return $currentdate . ' ' . $indonesian_month[$month_index] . ' ' . $year;
    }
}

if (!function_exists('indonesian_date_time')) {
    function indonesian_date_time($date)
    {
        // Cek jika kosong atau kurang dari format YYYY-MM-DD HH:MM:SS
        if (empty($date) || strlen($date) < 10) return '-';

        $indonesian_month = array(
            'Januari', 'Februari', 'Maret',
            'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember',
        );

        $year        = substr($date, 0, 4);
        $month       = substr($date, 5, 2);
        $currentdate = substr($date, 8, 2);
        $time        = substr($date, 11); // ambil jam jika ada

        $month_index = (int)$month - 1;

        if (!isset($indonesian_month[$month_index])) return '-';

        return $currentdate . ' ' . $indonesian_month[$month_index] . ' ' . $year . ', Pukul : ' . $time;
    }
}
