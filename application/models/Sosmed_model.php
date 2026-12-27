<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Media Sosial Resmi — Mendukung Semua Role:
 * - Provinsi (PW DMI Prov Kalteng) -> tampil di Footer & Kontak Portal Publik
 * - Kab/Kota (PD DMI Kab/Kota)     -> tampil di halaman Publik Struktur Organisasi per Kab/Kota
 * - Masjid / Mushalla (DKM/Takmir) -> tampil di halaman Publik Detail Profil Masjid/Mushalla
 */
class Sosmed_model extends CI_Model
{
    public static function platform_options()
    {
        return array(
            'Instagram'   => array('icon' => 'fa-brands fa-instagram',  'color' => '#E1306C', 'bg' => '#fdf2f8', 'placeholder' => 'https://instagram.com/namaakun'),
            'Facebook'    => array('icon' => 'fa-brands fa-facebook-f', 'color' => '#1877F2', 'bg' => '#eff6ff', 'placeholder' => 'https://facebook.com/namaakun'),
            'YouTube'     => array('icon' => 'fa-brands fa-youtube',    'color' => '#DC2626', 'bg' => '#fef2f2', 'placeholder' => 'https://youtube.com/@namachannel'),
            'TikTok'      => array('icon' => 'fa-brands fa-tiktok',     'color' => '#0F172A', 'bg' => '#f1f5f9', 'placeholder' => 'https://tiktok.com/@namaakun'),
            'WhatsApp'    => array('icon' => 'fa-brands fa-whatsapp',   'color' => '#16A34A', 'bg' => '#f0fdf4', 'placeholder' => 'https://wa.me/628xxxxxxxxxx atau nomor 08xxx'),
            'X / Twitter' => array('icon' => 'fa-brands fa-x-twitter',  'color' => '#0F172A', 'bg' => '#f1f5f9', 'placeholder' => 'https://x.com/namaakun'),
            'Telegram'    => array('icon' => 'fa-brands fa-telegram',   'color' => '#0284C7', 'bg' => '#f0f9ff', 'placeholder' => 'https://t.me/namachannel'),
            'Website'     => array('icon' => 'fa-solid fa-globe',       'color' => '#005F54', 'bg' => '#ecfdf5', 'placeholder' => 'https://namadomain.id'),
            'Lainnya'     => array('icon' => 'fa-solid fa-link',        'color' => '#475569', 'bg' => '#f8fafc', 'placeholder' => 'https://...')
        );
    }

    public static function platform_meta($platform)
    {
        $all = self::platform_options();
        return isset($all[$platform]) ? $all[$platform] : $all['Lainnya'];
    }

    public function list_admin($scope = NULL, $filters = array())
    {
        if (!$this->db->table_exists('sosial_media')) {
            return array();
        }
        $this->db->select('sm.*, k.nama AS kabupaten_nama, ri.nama AS masjid_nama, ri.jenis AS jenis_ri');
        $this->db->from('sosial_media sm');
        $this->db->join('kabupaten_kota k', 'k.id = sm.kabupaten_kota_id', 'left');
        $this->db->join('rumah_ibadah ri', 'ri.id = sm.rumah_ibadah_id', 'left');

        $role = is_array($scope) && isset($scope['role_slug']) ? $scope['role_slug'] : '';
        if ($role === 'admin_masjid') {
            $this->db->where('sm.scope_type', 'masjid');
            $this->db->where('sm.rumah_ibadah_id', (int)$scope['rumah_ibadah_id']);
        } elseif ($role === 'admin_kabkota') {
            $this->db->where('sm.scope_type', 'kabkota');
            $this->db->where('sm.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
        } else {
            if (!empty($filters['scope_type']) && in_array($filters['scope_type'], array('provinsi', 'kabkota', 'masjid'), TRUE)) {
                $this->db->where('sm.scope_type', $filters['scope_type']);
            }
            if (!empty($filters['kabupaten_kota_id'])) {
                $this->db->where('sm.kabupaten_kota_id', (int)$filters['kabupaten_kota_id']);
            }
            if (!empty($filters['rumah_ibadah_id'])) {
                $this->db->where('sm.rumah_ibadah_id', (int)$filters['rumah_ibadah_id']);
            }
        }

        if (!empty($filters['platform'])) {
            $this->db->where('sm.platform', $filters['platform']);
        }

        $this->db->order_by('sm.scope_type', 'ASC');
        $this->db->order_by('sm.urutan', 'ASC');
        $this->db->order_by('sm.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_public($scope_type, $ref_id = NULL)
    {
        if (!$this->db->table_exists('sosial_media')) {
            return array();
        }
        $this->db->from('sosial_media');
        $this->db->where('scope_type', $scope_type);
        $this->db->where('is_active', 1);
        if ($scope_type === 'kabkota') {
            $this->db->where('kabupaten_kota_id', (int)$ref_id);
        } elseif ($scope_type === 'masjid') {
            $this->db->where('rumah_ibadah_id', (int)$ref_id);
        }
        $this->db->order_by('urutan', 'ASC');
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        if (!$this->db->table_exists('sosial_media')) {
            return NULL;
        }
        return $this->db->get_where('sosial_media', array('id' => (int)$id))->row();
    }

    public function save($data, $id = NULL)
    {
        if (!empty($id)) {
            $this->db->where('id', (int)$id)->update('sosial_media', $data);
            return (int)$id;
        }
        $this->db->insert('sosial_media', $data);
        return (int)$this->db->insert_id();
    }

    public function delete($id)
    {
        return $this->db->where('id', (int)$id)->delete('sosial_media');
    }
}
