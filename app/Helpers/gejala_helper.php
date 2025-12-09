<?php

if (!function_exists('getGejalaIcon')) {
    function getGejalaIcon($index) {
        $icons = [
            'fa-tint',           // G001 - Sering Haus
            'fa-restroom',       // G002 - Sering BAK
            'fa-utensils',       // G003 - Sering Lapar
            'fa-weight',         // G004 - Penurunan Berat
            'fa-eye',            // G005 - Penglihatan Kabur
            'fa-bed',            // G006 - Kelelahan
            'fa-band-aid',       // G007 - Luka Sulit Sembuh
            'fa-allergies',      // G008 - Infeksi Kulit
            'fa-hand',           // G009 - Kesemutan
            'fa-syringe',        // G010 - Mual Muntah
            'fa-brain',          // G011 - Sulit Konsentrasi
            'fa-crutch',         // G012 - Kelemahan Otot
            'fa-dizzy',          // G013 - Pusing
            'fa-heartbeat',      // G014 - Jantung Berdebar
            'fa-wind',           // G015 - Sesak Nafas
            'fa-heart',          // G016 - Nyeri Dada
            'fa-tooth',          // G017 - Gigi Berlubang
            'fa-user-injured',   // G018 - Gangguan Ereksi
            'fa-female',         // G019 - Gatal Vagina
            'fa-thermometer',    // G020 - Keringat Dingin
            'fa-procedures',     // G021 - Sakit Kepala
            'fa-lungs',          // G022 - Batuk Kronis
            'fa-stomach',        // G023 - Gangguan Pencernaan
            'fa-head-side-cough',// G024 - Gangguan Tidur
            'fa-virus',          // G025 - Sering Infeksi
            'fa-prescription'    // G026 - Gangguan Ginjal
        ];
        
        return $icons[$index % count($icons)] ?? 'fa-stethoscope';
    }
}

if (!function_exists('getGejalaIconByKode')) {
    function getGejalaIconByKode($kode) {
        $iconMap = [
            'G001' => 'fa-tint',
            'G002' => 'fa-restroom', 
            'G003' => 'fa-utensils',
            'G004' => 'fa-weight',
            'G005' => 'fa-eye',
            'G006' => 'fa-bed',
            'G007' => 'fa-band-aid',
            'G008' => 'fa-allergies',
            'G009' => 'fa-hand',
            'G010' => 'fa-syringe',
            'G011' => 'fa-brain',
            'G012' => 'fa-crutch',
            'G013' => 'fa-dizzy',
            'G014' => 'fa-heartbeat',
            'G015' => 'fa-wind',
            'G016' => 'fa-heart',
            'G017' => 'fa-tooth',
            'G018' => 'fa-user-injured',
            'G019' => 'fa-female',
            'G020' => 'fa-thermometer',
            'G021' => 'fa-procedures',
            'G022' => 'fa-lungs',
            'G023' => 'fa-stomach',
            'G024' => 'fa-head-side-cough',
            'G025' => 'fa-virus',
            'G026' => 'fa-prescription'
        ];
        
        return $iconMap[$kode] ?? 'fa-stethoscope';
    }
}

if (!function_exists('getPenyakitIcon')) {
    function getPenyakitIcon($kode) {
        $iconMap = [
            'P001' => 'fa-bolt',
            'P002' => 'fa-shield-alt'
        ];
        
        return $iconMap[$kode] ?? 'fa-disease';
    }
}

if (!function_exists('esc')) {
    function esc($data) {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('nl2br_special')) {
    function nl2br_special($string) {
        return nl2br(htmlspecialchars($string, ENT_QUOTES, 'UTF-8'));
    }
}

// Fungsi baru untuk warna badge berdasarkan penyakit
if (!function_exists('getPenyakitBadgeColor')) {
    function getPenyakitBadgeColor($kode) {
        $colorMap = [
            'P001' => 'primary',   // Diabetes Tipe 1 - Biru
            'P002' => 'success'    // Diabetes Tipe 2 - Hijau
        ];
        
        return $colorMap[$kode] ?? 'secondary';
    }
}

// Fungsi untuk progress bar color berdasarkan persentase
if (!function_exists('getProgressBarColor')) {
    function getProgressBarColor($percentage) {
        if ($percentage >= 80) return 'danger';
        if ($percentage >= 60) return 'warning';
        if ($percentage >= 40) return 'info';
        return 'success';
    }
}

// Fungsi untuk format tanggal Indonesia
if (!function_exists('formatTanggalIndo')) {
    function formatTanggalIndo($date) {
        $months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        $timestamp = strtotime($date);
        return date('d', $timestamp) . ' ' . $months[date('n', $timestamp) - 1] . ' ' . date('Y', $timestamp);
    }
}