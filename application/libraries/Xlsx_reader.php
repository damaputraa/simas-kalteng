<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pure-PHP Reader untuk file Excel (.xlsx) & CSV (.csv) — PHP 7.2+ compatible.
 * Digunakan untuk fitur Impor Data SDM & Pengurus Masjid dari template resmi.
 */
class Xlsx_reader
{
    /**
     * Membaca file CSV atau XLSX menjadi array baris (indexed array of strings).
     *
     * @param string $filepath Path file sementara/tersimpan
     * @param string $ext      Ekstensi ('csv' atau 'xlsx')
     * @param string $error    (out) Pesan error
     * @return array|FALSE
     */
    public function read_rows($filepath, $ext, &$error)
    {
        $error = '';
        $ext = strtolower(trim((string)$ext));
        if (!is_file($filepath) || !is_readable($filepath)) {
            $error = 'Berkas impor tidak dapat dibaca.';
            return FALSE;
        }
        if ($ext === 'csv') {
            return $this->_read_csv($filepath, $error);
        }
        if ($ext === 'xlsx') {
            return $this->_read_xlsx($filepath, $error);
        }
        $error = 'Format berkas impor harus .xlsx atau .csv.';
        return FALSE;
    }

    private function _read_csv($filepath, &$error)
    {
        $raw = @file_get_contents($filepath);
        if ($raw === FALSE || trim($raw) === '') {
            $error = 'Berkas CSV kosong.';
            return FALSE;
        }
        // Strip UTF-8 BOM jika ada
        if (substr($raw, 0, 3) === "\xEF\xBB\xBF") {
            $raw = substr($raw, 3);
        }
        $lines = preg_split("/\r\n|\n|\r/", $raw);
        // Deteksi delimiter (; atau ,)
        $first_non_empty = '';
        foreach ($lines as $ln) {
            if (trim($ln) !== '') { $first_non_empty = $ln; break; }
        }
        $delim = (substr_count($first_non_empty, ';') > substr_count($first_non_empty, ',')) ? ';' : ',';

        $rows = array();
        $fp = fopen('php://temp', 'r+');
        fwrite($fp, $raw);
        rewind($fp);
        while (($row = fgetcsv($fp, 0, $delim)) !== FALSE) {
            if (count($row) === 1 && trim((string)$row[0]) === '') continue;
            $rows[] = array_map(function ($v) {
                return trim((string)$v);
            }, $row);
        }
        fclose($fp);
        return $rows;
    }

    private function _read_xlsx($filepath, &$error)
    {
        if (!class_exists('ZipArchive')) {
            $error = 'Ekstensi PHP ZipArchive diperlukan untuk membaca file .xlsx.';
            return FALSE;
        }
        $zip = new ZipArchive();
        if ($zip->open($filepath) !== TRUE) {
            $error = 'Berkas Excel (.xlsx) tidak valid atau rusak.';
            return FALSE;
        }

        // 1. Baca sharedStrings.xml bila ada
        $shared = array();
        $ss_xml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ss_xml !== FALSE) {
            $prev = libxml_use_internal_errors(TRUE);
            $sx = @simplexml_load_string($ss_xml);
            libxml_clear_errors();
            libxml_use_internal_errors($prev);
            if ($sx && isset($sx->si)) {
                foreach ($sx->si as $si) {
                    if (isset($si->t)) {
                        $shared[] = (string)$si->t;
                    } elseif (isset($si->r)) {
                        $txt = '';
                        foreach ($si->r as $r) {
                            $txt .= (string)$r->t;
                        }
                        $shared[] = $txt;
                    } else {
                        $shared[] = '';
                    }
                }
            }
        }

        // 2. Baca sheet pertama (xl/worksheets/sheet1.xml)
        $sheet_xml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($sheet_xml === FALSE) {
            $error = 'Worksheet pertama pada berkas .xlsx tidak ditemukan.';
            return FALSE;
        }

        $prev = libxml_use_internal_errors(TRUE);
        $sheet = @simplexml_load_string($sheet_xml);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        if (!$sheet || !isset($sheet->sheetData)) {
            $error = 'Struktur data Excel (.xlsx) tidak valid.';
            return FALSE;
        }

        $rows = array();
        foreach ($sheet->sheetData->row as $row_el) {
            $cells = array();
            $max_col = -1;
            foreach ($row_el->c as $c) {
                $ref = (string)$c['r'];
                $col_idx = $this->_ref_to_col_index($ref);
                if ($col_idx < 0) {
                    $col_idx = $max_col + 1;
                }
                $type = (string)$c['t'];
                $val  = '';
                if ($type === 's') {
                    $idx = (int)$c->v;
                    $val = isset($shared[$idx]) ? $shared[$idx] : '';
                } elseif ($type === 'inlineStr') {
                    if (isset($c->is->t)) {
                        $val = (string)$c->is->t;
                    } elseif (isset($c->is->r)) {
                        foreach ($c->is->r as $r) { $val .= (string)$r->t; }
                    }
                } else {
                    $val = isset($c->v) ? (string)$c->v : '';
                }
                $cells[$col_idx] = trim($val);
                if ($col_idx > $max_col) $max_col = $col_idx;
            }
            if ($max_col < 0) continue;
            $line = array();
            $non_empty = FALSE;
            for ($i = 0; $i <= $max_col; $i++) {
                $v = isset($cells[$i]) ? $cells[$i] : '';
                if ($v !== '') $non_empty = TRUE;
                $line[] = $v;
            }
            if ($non_empty) {
                $rows[] = $line;
            }
        }
        return $rows;
    }

    private function _ref_to_col_index($ref)
    {
        if (!preg_match('/^([A-Z]+)/i', (string)$ref, $m)) {
            return -1;
        }
        $letters = strtoupper($m[1]);
        $num = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $num = $num * 26 + (ord($letters[$i]) - 64);
        }
        return $num - 1;
    }
}
