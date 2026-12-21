<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Unggah gambar aman: validasi MIME sebenarnya (finfo), batas dimensi,
 * koreksi orientasi EXIF, lalu RE-ENCODE via GD (menghapus payload/metadata
 * tersembunyi) dan simpan dengan nama acak sebagai JPEG.
 */
class Safe_upload
{
    const MAX_BYTES = 4194304; // 4 MB
    const MAX_DIM   = 8000;
    const OUT_WIDTH = 1920;

    /**
     * @param array  $file     satu entri $_FILES (name,tmp_name,error,size)
     * @param string $dest_rel folder relatif dari FCPATH, mis. assets/uploads/rumah_ibadah
     * @param string $prefix   awalan nama file
     * @param string $error    (out) pesan error
     * @return string|FALSE path relatif file tersimpan
     */
    public function save_image($file, $dest_rel, $prefix, &$error)
    {
        $error = '';
        $label = isset($file['name']) ? basename((string)$file['name']) : 'file';

        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            $error = $label . ': unggahan gagal.';
            return FALSE;
        }
        if ((int)$file['size'] > self::MAX_BYTES) {
            $error = $label . ': ukuran melebihi 4 MB.';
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
        if (!$info || $info[0] < 50 || $info[1] < 50 || $info[0] > self::MAX_DIM || $info[1] > self::MAX_DIM) {
            $error = $label . ': dimensi gambar tidak valid (50-8000 px).';
            return FALSE;
        }

        $raw = @file_get_contents($file['tmp_name']);
        $img = $raw ? @imagecreatefromstring($raw) : FALSE;
        if (!$img) {
            $error = $label . ': gambar rusak / tidak dapat diproses.';
            return FALSE;
        }

        // Orientasi EXIF (foto dari ponsel)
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
        $nw = min($w, self::OUT_WIDTH);
        $nh = (int)round($h * ($nw / $w));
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
}
