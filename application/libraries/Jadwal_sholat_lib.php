<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Perhitungan Jadwal Sholat Standar Kementerian Agama RI (Kemenag RI) — Zona Waktu WIB (UTC+7)
 * Parameter Kemenag RI:
 * - Sudut Subuh (Fajr)   : 20° di bawah ufuk + 2 menit ihtiyat
 * - Imsak                : 10 menit sebelum Subuh
 * - Dzuhur               : Waktu transit matahari + 2 menit ihtiyat
 * - Ashar                : Mazhab Syafi'i (panjang bayangan = 1x benda + bayangan saat transit) + 2 menit ihtiyat
 * - Maghrib              : Terbenam matahari (0.8333° refraksi & semi-diameter) + 2 menit ihtiyat
 * - Isya                 : 18° di bawah ufuk + 2 menit ihtiyat
 */
class Jadwal_sholat_lib
{
    const TIMEZONE_WIB   = 7.0;
    const FAJR_ANGLE     = 20.0;
    const ISHA_ANGLE     = 18.0;
    const SUNSET_ANGLE   = 0.8333;
    const IHTIYAT_MIN    = 2;
    const IHTIYAT_DZUHUR = 3;
    const IMSAK_DIFF_MIN = 10;

    private static $hari_indo = array(
        0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
        4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'
    );

    private static $bulan_indo = array(
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    );

    /**
     * Hitung jadwal sholat 1 hari penuh untuk koordinat (latitude, longitude) tertentu.
     */
    public function hitung_harian($lat, $lng, $year, $month, $day, $tz = self::TIMEZONE_WIB)
    {
        $lat   = (float)$lat;
        $lng   = (float)$lng;
        $year  = (int)$year;
        $month = (int)$month;
        $day   = (int)$day;

        $jd = $this->_julian_day($year, $month, $day) - ($lng / (15.0 * 24.0));
        list($decl, $eqt) = $this->_sun_position($jd + 0.5);

        // Waktu transit (Dzuhur) dalam jam desimal lokal
        $transit = 12.0 + $tz - ($lng / 15.0) - $eqt;

        // Sudut waktu untuk masing-masing sholat (dengan iterasi posisi matahari agar presisi)
        $subuh_h   = $this->_compute_time($jd, $lat, $lng, $tz, self::FAJR_ANGLE, TRUE, 5.0 / 24.0);
        $maghrib_h = $this->_compute_time($jd, $lat, $lng, $tz, self::SUNSET_ANGLE, FALSE, 18.0 / 24.0);
        $isya_h    = $this->_compute_time($jd, $lat, $lng, $tz, self::ISHA_ANGLE, FALSE, 19.0 / 24.0);
        $ashar_h   = $this->_compute_asr($jd, $lat, $lng, $tz, 1.0, 15.0 / 24.0);

        // Pembulatan ke menit + ihtiyat standar Kemenag RI (+2 menit)
        $subuh_min   = (int)ceil($subuh_h * 60.0) + self::IHTIYAT_MIN;
        $imsak_min   = $subuh_min - self::IMSAK_DIFF_MIN;
        $dzuhur_min  = (int)ceil($transit * 60.0) + self::IHTIYAT_DZUHUR;
        $ashar_min   = (int)ceil($ashar_h * 60.0) + self::IHTIYAT_MIN;
        $maghrib_min = (int)ceil($maghrib_h * 60.0) + self::IHTIYAT_MIN;
        $isya_min    = (int)ceil($isya_h * 60.0) + self::IHTIYAT_MIN;

        $ts = mktime(12, 0, 0, $month, $day, $year);
        $dow = (int)date('w', $ts);

        return array(
            'tanggal'      => sprintf('%04d-%02d-%02d', $year, $month, $day),
            'hari'         => self::$hari_indo[$dow],
            'tanggal_indo' => self::$hari_indo[$dow] . ', ' . $day . ' ' . self::$bulan_indo[$month] . ' ' . $year,
            'tanggal_pendek' => $day . ' ' . substr(self::$bulan_indo[$month], 0, 3),
            'imsak'        => $this->_fmt_dot($imsak_min),
            'subuh'        => $this->_fmt_dot($subuh_min),
            'dzuhur'       => $this->_fmt_dot($dzuhur_min),
            'ashar'        => $this->_fmt_dot($ashar_min),
            'maghrib'      => $this->_fmt_dot($maghrib_min),
            'isya'         => $this->_fmt_dot($isya_min),
            'minutes'      => array(
                'imsak'   => $imsak_min,
                'subuh'   => $subuh_min,
                'dzuhur'  => $dzuhur_min,
                'ashar'   => $ashar_min,
                'maghrib' => $maghrib_min,
                'isya'    => $isya_min
            )
        );
    }

    /**
     * Hitung jadwal sholat 1 bulan penuh untuk koordinat (latitude, longitude) tertentu.
     */
    public function hitung_bulanan($lat, $lng, $year, $month, $tz = self::TIMEZONE_WIB)
    {
        $year  = max(2000, min(2100, (int)$year));
        $month = max(1, min(12, (int)$month));
        $days  = (int)cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $list  = array();
        for ($d = 1; $d <= $days; $d++) {
            $list[] = $this->hitung_harian($lat, $lng, $year, $month, $d, $tz);
        }
        return array(
            'tahun'      => $year,
            'bulan'      => $month,
            'bulan_nama' => self::$bulan_indo[$month],
            'label'      => self::$bulan_indo[$month] . ' ' . $year,
            'hari_list'  => $list
        );
    }

    /**
     * Label singkat nama wilayah (misal "Kota Palangka Raya" -> "Palangka Raya", "Kabupaten Kapuas" -> "Kab. Kapuas")
     */
    public static function format_kota_label($nama)
    {
        $s = trim((string)$nama);
        if (stripos($s, 'Kota ') === 0) {
            return trim(substr($s, 5));
        }
        if (stripos($s, 'Kabupaten ') === 0) {
            return 'Kab. ' . trim(substr($s, 10));
        }
        return $s !== '' ? $s : 'Palangka Raya';
    }

    private function _julian_day($year, $month, $day)
    {
        if ($month <= 2) {
            $year -= 1;
            $month += 12;
        }
        $A = floor($year / 100);
        $B = 2 - $A + floor($A / 4);
        return floor(365.25 * ($year + 4716)) + floor(30.6001 * ($month + 1)) + $day + $B - 1524.5;
    }

    private function _sun_position($jd)
    {
        $D = $jd - 2451545.0;
        $g = $this->_fix_angle(357.529 + 0.98560028 * $D);
        $q = $this->_fix_angle(280.459 + 0.98564736 * $D);
        $L = $this->_fix_angle($q + 1.915 * $this->_dsin($g) + 0.020 * $this->_dsin(2 * $g));
        $e = 23.439 - 0.00000036 * $D;

        $RA = $this->_datan2($this->_dcos($e) * $this->_dsin($L), $this->_dcos($L)) / 15.0;
        $RA = $this->_fix_hour($RA);
        $decl = $this->_dasin($this->_dsin($e) * $this->_dsin($L));
        $eqt  = ($q / 15.0) - $RA;
        if ($eqt > 12.0) $eqt -= 24.0;
        if ($eqt < -12.0) $eqt += 24.0;

        return array($decl, $eqt);
    }

    private function _compute_time($jd, $lat, $lng, $tz, $angle, $is_morning, $frac_day)
    {
        list($decl, $eqt) = $this->_sun_position($jd + $frac_day);
        $noon = 12.0 + $tz - ($lng / 15.0) - $eqt;
        $num  = -$this->_dsin($angle) - $this->_dsin($lat) * $this->_dsin($decl);
        $den  = $this->_dcos($lat) * $this->_dcos($decl);
        $cos_h = max(-1.0, min(1.0, $num / $den));
        $t = $this->_dacos($cos_h) / 15.0;
        return $is_morning ? ($noon - $t) : ($noon + $t);
    }

    private function _compute_asr($jd, $lat, $lng, $tz, $shadow_factor, $frac_day)
    {
        list($decl, $eqt) = $this->_sun_position($jd + $frac_day);
        $noon = 12.0 + $tz - ($lng / 15.0) - $eqt;
        $angle = -$this->_dacot($shadow_factor + $this->_dtan(abs($lat - $decl)));
        $num   = -$this->_dsin($angle) - $this->_dsin($lat) * $this->_dsin($decl);
        $den   = $this->_dcos($lat) * $this->_dcos($decl);
        $cos_h = max(-1.0, min(1.0, $num / $den));
        $t = $this->_dacos($cos_h) / 15.0;
        return $noon + $t;
    }

    private function _fmt_dot($total_minutes)
    {
        $m = ((int)$total_minutes % 1440 + 1440) % 1440;
        return sprintf('%02d.%02d', (int)floor($m / 60), $m % 60);
    }

    private function _fix_angle($a) { $a = $a - 360.0 * floor($a / 360.0); return ($a < 0) ? $a + 360.0 : $a; }
    private function _fix_hour($h)  { $h = $h - 24.0 * floor($h / 24.0); return ($h < 0) ? $h + 24.0 : $h; }
    private function _dsin($d)      { return sin(deg2rad($d)); }
    private function _dcos($d)      { return cos(deg2rad($d)); }
    private function _dtan($d)      { return tan(deg2rad($d)); }
    private function _dasin($x)     { return rad2deg(asin($x)); }
    private function _dacos($x)     { return rad2deg(acos($x)); }
    private function _datan2($y, $x){ return rad2deg(atan2($y, $x)); }
    private function _dacot($x)     { return rad2deg(atan(1.0 / $x)); }
}
