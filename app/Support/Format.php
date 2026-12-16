<?php

namespace App\Support;

/** Logika murni (tanpa Laravel): baca format reservasi WA, uang, tanggal, jarak. */
class Format
{
    private const FIELDS = [
        'nama' => '/^nama\s*lengkap\b/i',
        'instagram' => '/^nama\s*[\/&]\s*\w+|^(?:instagram|intagram|ig)\b/i',
        'gender' => '/^\(?\s*wanita\s*\/\s*pria\s*\)?|^(?:gender|jenis\s*kelamin)\b/i',
        'usia' => '/^(?:usia|umur)\b/i',
        'tgl' => '/^(?:tgl|tanggal)\b/i',
        'alamat' => '/^(?:alamat|lokasi|domisili)\b/i',
        'jumlah' => '/^jumlah\s*(?:orang|pax)\b/i',
        'treatment' => '/^(?:jenis\s*)?treatment\b/i',
        'keluhan' => '/^keluhan\b/i',
        'tekanan' => '/^pre\w*\s*tekanan\b|^tekanan\b/i',
        'pref' => '/^pre\w*\s*&?\s*jumlah\s*terapis/i',
        'request' => '/^request\b/i',
        'transport' => '/^(?:fee\s*)?trans\w*|^ongkos\b/i',
        'total' => '/^total\b/i',
    ];

    public const TEMPLATE = "Nama Lengkap: \nNama/Intagram: \nWanita/Pria): wanita\nUsia: \nTgl & jam treatment: \nAlamat  : \nJumlah Orang: 1\nJenis Treatment Pilihan: \nKeluhan: \nPreverensi tekanan : soft ke medium (soft,medium,strong)\nPreferensi &jumlah Terapis (Wanita/Pria): wanita\nRequest Nama Terapis: \nFee transport: \nTotal harga: ";

    private static function clean(string $line): string
    {
        return trim(preg_replace('/^\s*(?:[-•▪●>]|\d+\s*[.)])\s*/u', '', str_replace(['*', '_', '~'], '', $line)));
    }

    /** Pecah tempelan jadi beberapa format (satu format = satu tamu). */
    public static function split(string $raw): array
    {
        $blocks = [];
        $cur = [];
        $hasNama = false;
        $hasField = false;
        $flush = function () use (&$blocks, &$cur, &$hasNama, &$hasField) {
            if ($hasField) {
                $blocks[] = trim(implode("\n", $cur));
            }
            $cur = [];
            $hasNama = $hasField = false;
        };
        foreach (preg_split('/\r?\n/', $raw) as $line) {
            $c = self::clean($line);
            if (preg_match('/^boleh\s+di\s*bantu/i', $c)) {
                $flush();
                $cur[] = $line;
                continue;
            }
            if (preg_match(self::FIELDS['nama'], $c)) {
                if ($hasNama) {
                    $flush();
                }
                $hasNama = true;
            }
            foreach (self::FIELDS as $re) {
                if (preg_match($re, $c)) {
                    $hasField = true;
                    break;
                }
            }
            $cur[] = $line;
        }
        $flush();

        return $blocks;
    }

    public static function parse(string $raw): array
    {
        $out = array_fill_keys(array_keys(self::FIELDS), '');
        $last = null;
        foreach (preg_split('/\r?\n/', $raw) as $line) {
            $c = self::clean($line);
            $found = null;
            foreach (self::FIELDS as $key => $re) {
                if (preg_match($re, $c)) {
                    $found = $key;
                    break;
                }
            }
            if ($found) {
                $pos = strpos($c, ':');
                $out[$found] = $pos === false ? '' : trim(substr($c, $pos + 1));
                $last = $found;
            } elseif ($c !== '' && in_array($last, ['alamat', 'treatment', 'keluhan'], true)) {
                $out[$last] = trim($out[$last].' '.$c);
            }
        }

        return $out;
    }

    /** "189" / "189rb" / "Rp 189.000" => 189000 */
    public static function money(string $text): int
    {
        if (! preg_match('/\d[\d.,]*/', $text, $m)) {
            return 0;
        }
        $n = (int) str_replace(['.', ','], '', preg_replace('/,\d{1,2}$/', '', $m[0]));
        if ($n > 0 && $n < 1000) {
            $n *= 1000;
        }

        return (int) round($n / 1000) * 1000;
    }

    /** Baca "4 des, 7 malam" / "7/12/2026" jadi Y-m-d. Null kalau tidak terbaca. */
    public static function date(string $raw, string $today): ?string
    {
        $s = preg_replace('/(?:jam|pukul)\s*[\d.:]+|\b\d{1,2}[.:]\d{2}\b/', ' ', strtolower($raw));
        $day = $month = $year = null;
        if (preg_match('/\b(\d{1,2})\s*[\/\-]\s*(\d{1,2})(?:\s*[\/\-]\s*(\d{2,4}))?/', $s, $m) && $m[2] >= 1 && $m[2] <= 12) {
            [$day, $month] = [(int) $m[1], (int) $m[2]];
            if (! empty($m[3])) {
                $year = strlen($m[3]) === 2 ? 2000 + (int) $m[3] : (int) $m[3];
            }
        } elseif (preg_match('/\b(\d{1,2})\s*(jan|feb|mar|apr|mei|jun|jul|agu|ags|sep|okt|nov|des)/', $s, $m)) {
            $map = ['jan' => 1, 'feb' => 2, 'mar' => 3, 'apr' => 4, 'mei' => 5, 'jun' => 6, 'jul' => 7, 'agu' => 8, 'ags' => 8, 'sep' => 9, 'okt' => 10, 'nov' => 11, 'des' => 12];
            [$day, $month] = [(int) $m[1], $map[$m[2]]];
            if (preg_match('/\b(20\d{2})\b/', $s, $y)) {
                $year = (int) $y[1];
            }
        }
        if (! $day) {
            return null;
        }
        if (! $year) {
            $year = (int) substr($today, 0, 4);
            $diff = (strtotime(sprintf('%04d-%02d-%02d', $year, $month, min($day, 28))) - strtotime($today)) / 86400;
            $year += $diff > 182 ? -1 : ($diff < -182 ? 1 : 0);
        }

        return checkdate($month, $day, $year) ? sprintf('%04d-%02d-%02d', $year, $month, $day) : null;
    }

    public static function jam(string $tgl): string
    {
        if (preg_match('/(?:jam|pukul)\s*(.+)$/i', $tgl, $m)) {
            return trim($m[1]);
        }
        $parts = explode(',', $tgl);

        return count($parts) > 1 ? trim(end($parts)) : '';
    }

    /** Ubah teks format jadi data siap simpan. */
    public static function toData(string $raw, array $packages, string $today): array
    {
        $p = self::parse($raw);
        $qty = max(1, (int) $p['jumlah']);
        $transport = self::money($p['transport']);
        $total = self::money($p['total']);
        $harga = max(0, $total - $transport);
        if (! $harga && $p['treatment'] !== '') {
            $q = strtolower($p['treatment']);
            $q = str_replace('minutes', '', $q);
            $hits = [];
            foreach ($packages as [$cat, $name, $price]) {
                $full = str_replace('minutes', '', strtolower("$cat - $name"));
                $short = trim(str_replace('minutes', '', strtolower($name)));
                if ($short === trim($q) || $full === trim($q)) {
                    $hits = [$price];
                    break;
                }
                if (str_contains($full, trim($q))) {
                    $hits[] = $price;
                }
            }
            $harga = count($hits) === 1 ? $hits[0] * $qty : 0;
        }

        return [
            'nama' => $p['nama'],
            'treatment' => $p['treatment'],
            'jam' => self::jam($p['tgl']),
            'date' => self::date($p['tgl'], $today) ?? $today,
            'harga' => $harga,
            'transport' => $transport,
            'text' => $raw,
        ];
    }

    /** Jarak dua titik dalam meter (haversine). */
    public static function distance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $a = sin(deg2rad($lat2 - $lat1) / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin(deg2rad($lng2 - $lng1) / 2) ** 2;

        return 6371000 * 2 * asin(min(1, sqrt($a)));
    }
}
