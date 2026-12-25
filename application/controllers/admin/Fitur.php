<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Kontrol Menu & Fitur Sistem — KHUSUS DEWAMAN (Master Admin di atas Admin Prov.)
 * Mengaktifkan / menonaktifkan menu dan fitur pada akun Admin Prov. (PW DMI),
 * Admin Kab/Kota (PD DMI), Admin Masjid (DKM), serta fitur opsional Portal Publik.
 */
class Fitur extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_dewaman();
        $this->load->model('Feature_model');
    }

    public function index()
    {
        $registry = Feature_model::registry();
        $active_tab = trim((string)$this->input->get('role', TRUE));
        if (!isset($registry[$active_tab])) {
            $active_tab = 'super_admin';
        }

        $maps = array();
        foreach (array_keys($registry) as $rk) {
            $maps[$rk] = $this->Feature_model->get_role_map($rk);
        }

        $this->render_admin('admin/fitur/index', array(
            'active_menu' => 'fitur_akses',
            'page_title'  => 'Kontrol Menu & Fitur (Dewaman)',
            'registry'    => $registry,
            'maps'        => $maps,
            'active_tab'  => $active_tab
        ));
    }

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/fitur-akses');
            return;
        }

        $role_slug = trim((string)$this->input->post('role_slug', TRUE));
        $registry  = Feature_model::registry();
        if (!isset($registry[$role_slug])) {
            $this->session->set_flashdata('error', 'Target peran tidak valid.');
            redirect('admin/fitur-akses');
            return;
        }

        $enabled = $this->input->post('features');
        if (!is_array($enabled)) {
            $enabled = array();
        }

        $this->Feature_model->save_role_features($role_slug, $enabled, (int)$this->current_user->id);
        $this->audit('dewaman_fitur_update', 'Dewaman mengubah akses fitur untuk role ' . $role_slug . ' (' . count($enabled) . ' aktif)');
        $this->session->set_flashdata('success', 'Pengaturan menu & fitur untuk ' . $registry[$role_slug]['label'] . ' berhasil disimpan.');
        redirect('admin/fitur-akses?role=' . urlencode($role_slug));
    }

    /**
     * Kosongkan seluruh data operasional dummy (tetap menjaga Master Data, Akun Dewaman, Admin Prov. & Admin Kab/Kota)
     */
    public function reset_data()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/fitur-akses');
            return;
        }

        $konfirmasi = strtoupper(trim((string)$this->input->post('konfirmasi', TRUE)));
        if ($konfirmasi !== 'KOSONGKAN') {
            $this->session->set_flashdata('error', 'Ketik kata KOSONGKAN dengan benar untuk mengonfirmasi pengosongan data operasional.');
            redirect('admin/fitur-akses');
            return;
        }

        $tables = array(
            'undangan_akun_masjid',
            'pengajuan_template',
            'pengajuan_berkas',
            'pengajuan',
            'pengumuman_baca',
            'pengumuman',
            'kegiatan_masjid',
            'kas_transaksi',
            'sdm_masjid',
            'masjid_sensitif',
            'log_verifikasi',
            'rumah_ibadah_foto',
            'rumah_ibadah_fasilitas',
            'rumah_ibadah',
            'program_dmi',
            'artikel',
            'berita',
            'pesan_kontak'
        );

        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        foreach ($tables as $tbl) {
            if ($this->db->table_exists($tbl)) {
                $this->db->truncate($tbl);
            }
        }
        // Hapus akun admin_masjid yang sebelumnya terhubung ke data dummy
        $this->db->where('role_id', 3)->delete('users');
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

        $this->audit('dewaman_reset_data', 'Dewaman mengosongkan seluruh data operasional (Master Data & Akun Prov/KabKota dipertahankan)');
        $this->session->set_flashdata('success', 'Seluruh data operasional berhasil dikosongkan. Master Data serta akun Dewaman, Admin Prov., dan Admin Kab/Kota tetap utuh.');
        redirect('admin/fitur-akses');
    }
}
