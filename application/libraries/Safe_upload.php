<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Unggah gambar & berkas aman:
 * - Gambar: validasi MIME sebenarnya (finfo), batas dimensi, koreksi EXIF, RE-ENCODE via GD.
 * - Dokumen/Berkas: validasi MIME & ekstensi ketat (PDF/DOC/DOCX/XLS/XLSX/JPG/PNG/WEBP), nama acak aman.
 */
class Safe_upload
{
    const MAX_BYTES     = 512000; // 500 KB gambar
    const MAX_DOC_BYTES = 512000; // 500 KB berkas/dokumen
    const MAX_DIM       = 8000;
    const OUT_WIDTH     = 1920;

    public function save_image($file, $dest_rel, $prefix, &$error, $max_width = NULL)
    {
        $error = '';
        $label = isset($file['name']) ? basename((string)$file['name']) : 'file';

        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            $error = $label . ': unggahan gagal.';
            return FALSE;
        }
        if ((int)$file['size'] > self::MAX_BYTES) {
            $kb = round(((int)$file['size']) / 1024, 1);
            $error = $label . ': ukuran file (' . $kb . ' KB) melebihi batas maksimal 500 KB. Silakan kompres file terlebih dahulu (JPG/PNG) menggunakan tautan kompres di bawah kolom unggah.';
            return FALSE;
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            $error = $label . ': berkas tidak valid.';
            return FALSE;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        if (!in_array($mime, array('image/jpeg', 'image/png', 'image/webp'), TRUE)) {
            $error = $label . ': hanya JPG, PNG, atau WEBP yang diizinkan.';
            return FALSE;
        }
        $info = @getimagesize($file['tmp_name']);
        if (!$info || $info[0] < 40 || $info[1] < 40 || $info[0] > self::MAX_DIM || $info[1] > self::MAX_DIM) {
            $error = $label . ': dimensi gambar tidak valid (40-8000 px).';
            return FALSE;
        }

        $raw = @file_get_contents($file['tmp_name']);
        $img = $raw ? @imagecreatefromstring($raw) : FALSE;
        if (!$img) {
            $error = $label . ': gambar rusak / tidak dapat diproses.';
            return FALSE;
        }

        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($file['tmp_name']);
            if (!empty($exif['Orientation'])) {
                $deg = array(3 => 180, 6 => -90, 8 => 90);
                if (isset($deg[$exif['Orientation']])) {
                    $rot = @imagerotate($img, $deg[$exif['Orientation']], 0);
                    if ($rot) { imagedestroy($img); $img = $rot; }
                }
            }
        }

        $w = imagesx($img);
        $h = imagesy($img);
        $target_w = $max_width ? (int)$max_width : self::OUT_WIDTH;
        $nw = min($w, $target_w);
        $nh = max(1, (int)round($h * ($nw / $w)));
        $canvas = imagecreatetruecolor($nw, $nh);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopyresampled($canvas, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($img);

        $dir = rtrim(FCPATH . $dest_rel, '/\\') . DIRECTORY_SEPARATOR;
        if (!is_dir($dir) && !@mkdir($dir, 0755, TRUE)) {
            $error = 'Folder unggahan tidak dapat dibuat.';
            return FALSE;
        }
        $name = preg_replace('/[^a-z0-9_]/i', '', $prefix) . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(5)) . '.jpg';
        $ok = imagejpeg($canvas, $dir . $name, 85);
        imagedestroy($canvas);
        if (!$ok) {
            $error = $label . ': gagal menyimpan gambar.';
            return FALSE;
        }
        return trim(str_replace('\\', '/', $dest_rel), '/') . '/' . $name;
    }

    /**
     * Unggah foto profil SDM / Pengurus (maks 600px)
     */
    public function save_avatar($file, $dest_rel, $prefix, &$error)
    {
        return $this->save_image($file, $dest_rel, $prefix, $error, 600);
    }

    /**
     * Unggah berkas dokumen / lampiran pengajuan / SK / Sertifikat / LPJ.
     * Format diizinkan: PDF, JPG, PNG, WEBP, DOC, DOCX, XLS, XLSX.
     */
    public function save_document($file, $dest_rel, $prefix, &$error)
    {
        $error = '';
        $label = isset($file['name']) ? basename((string)$file['name']) : 'berkas';

        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            $error = $label . ': unggahan gagal.';
            return FALSE;
        }
        if ((int)$file['size'] <= 0 || (int)$file['size'] > self::MAX_DOC_BYTES) {
            $kb = round(((int)$file['size']) / 1024, 1);
            $error = $label . ': ukuran berkas (' . $kb . ' KB) melebihi batas maksimal 500 KB. Silakan kompres file (PDF/JPG/PNG) terlebih dahulu menggunakan tautan kompres di bawah kolom unggah.';
            return FALSE;
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            $error = $label . ': berkas tidak valid.';
            return FALSE;
        }

        $ext = strtolower(pathinfo($label, PATHINFO_EXTENSION));
        $allowed_ext = array('pdf', 'jpg', 'jpeg', 'png', 'webp', 'doc', 'docx', 'xls', 'xlsx');
        if (!in_array($ext, $allowed_ext, TRUE)) {
            $error = $label . ': format tidak diizinkan (gunakan PDF, DOCX, XLSX, JPG, atau PNG).';
            return FALSE;
        }

        // Jika gambar, tetap re-encode via GD agar aman dari payload tersembunyi
        if (in_array($ext, array('jpg', 'jpeg', 'png', 'webp'), TRUE)) {
            return $this->save_image($file, $dest_rel, $prefix, $error);
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        $mime_map = array(
            'pdf'  => array('application/pdf'),
            'doc'  => array('application/msword', 'application/octet-stream', 'application/CDFV2'),
            'docx' => array('application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'),
            'xls'  => array('application/vnd.ms-excel', 'application/octet-stream', 'application/CDFV2'),
            'xlsx' => array('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream')
        );

        if (!isset($mime_map[$ext]) || !in_array($mime, $mime_map[$ext], TRUE)) {
            $error = $label . ': tipe MIME berkas tidak sesuai dengan ekstensinya (' . $mime . ').';
            return FALSE;
        }

        $dir = rtrim(FCPATH . $dest_rel, '/\\') . DIRECTORY_SEPARATOR;
        if (!is_dir($dir) && !@mkdir($dir, 0755, TRUE)) {
            $error = 'Folder penyimpanan berkas tidak dapat dibuat.';
            return FALSE;
        }

        $name = preg_replace('/[^a-z0-9_]/i', '', $prefix) . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
        if (!@move_uploaded_file($file['tmp_name'], $dir . $name)) {
            $error = $label . ': gagal menyimpan berkas.';
            return FALSE;
        }

        return trim(str_replace('\\', '/', $dest_rel), '/') . '/' . $name;
    }
}
