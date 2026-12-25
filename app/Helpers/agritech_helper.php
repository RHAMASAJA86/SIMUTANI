<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah($angka): string
    {
        return 'Rp. ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('format_angka')) {
    /** number_format gaya Indonesia (1.234,56). */
    function format_angka($angka, int $desimal = 2): string
    {
        return number_format((float) $angka, $desimal, ',', '.');
    }
}

if (! function_exists('format_tanggal_indo')) {
    function format_tanggal_indo($tanggal, string $format = 'd F Y'): string
    {
        if (empty($tanggal)) {
            return '-';
        }

        $bulanIndo = [
            'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
            'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
            'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
            'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember',
        ];

        return strtr(date($format, strtotime((string) $tanggal)), $bulanIndo);
    }
}

if (! function_exists('format_kg')) {
    /** Berat/jumlah kg gaya Indonesia, tanpa ",00" di belakang: 6000.00 -> 6.000 | 12.5 -> 12,5 */
    function format_kg($angka): string
    {
        return rtrim(rtrim(number_format((float) $angka, 2, ',', '.'), '0'), ',');
    }
}
if (! function_exists('parse_angka')) {
    /**
     * Mengubah input angka menjadi float.
     *
     * Input <input type="number"> selalu dikirim browser dengan titik sebagai desimal
     * ("1.25"), jadi titik TIDAK boleh dibuang. Format Indonesia ("Rp 1.250,50")
     * tetap dikenali: kalau ada koma, titik dianggap pemisah ribuan.
     */
    function parse_angka($val): float
    {
        $val = trim(str_replace(['Rp', 'rp', ' '], '', (string) $val));
        if ($val === '') {
            return 0.0;
        }
        if (str_contains($val, ',')) {
            $val = str_replace(['.', ','], ['', '.'], $val);
        }

        return is_numeric($val) ? (float) $val : 0.0;
    }
}