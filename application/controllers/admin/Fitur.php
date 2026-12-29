<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Kontrol Menu, Fitur, Susunan Sidebar, Nama Menu & Teks UI — KHUSUS DEWAMAN
 * Mengaktifkan / menonaktifkan menu & fitur, mengatur urutan & nama menu sidebar per role,
 * serta mengubah kalimat / label / teks tombol di berbagai halaman secara real-time.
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
        $registry         = Feature_model::registry();
        $card_registry    = Feature_model::card_registry();
        $sidebar_registry = Feature_model::sidebar_registry();
        $ui_text_registry = Feature_model::ui_text_registry();

        $section = trim((string)$this->input->get('section', TRUE));
        if (!in_array($section, array('fitur', 'cards', 'sidebar', 'teks', 'portal_layout'), TRUE)) {
            $section = 'fitur';
        }

        $active_tab = trim((string)$this->input->get('role', TRUE));
        if (!isset($registry[$active_tab])) {
            $active_tab = 'super_admin';
        }

        $card_role = trim((string)$this->input->get('crole', TRUE));
        if (!isset($card_registry[$card_role])) {
            $card_role = 'super_admin';
        }

        $sidebar_role = trim((string)$this->input->get('srole', TRUE));
        if (!isset($sidebar_registry[$sidebar_role])) {
            $sidebar_role = 'super_admin';
        }

        $maps = array();
        foreach (array_keys($registry) as $rk) {
            $maps[$rk] = $this->Feature_model->get_role_map($rk);
        }

        $card_maps = array();
        foreach (array_keys($card_registry) as $crk) {
            $card_maps[$crk] = $this->Feature_model->get_role_cards_map($crk);
        }

        $sidebar_items_edit = $this->Feature_model->get_sidebar_items($sidebar_role);
        $key_overrides      = $this->Feature_model->get_all_key_overrides();
        $phrase_overrides   = $this->Feature_model->get_phrase_overrides();
        $portal_layout      = $this->Feature_model->get_portal_layout();

        $this->render_admin('admin/fitur/index', array(
            'active_menu'         => 'fitur_akses',
            'page_title'          => 'Kontrol Menu, Kartu, Sidebar, Teks & Susunan Portal (Dewaman)',
            'section'             => $section,
            'registry'            => $registry,
            'maps'                => $maps,
            'active_tab'          => $active_tab,
            'card_registry'       => $card_registry,
            'card_maps'           => $card_maps,
            'card_role'           => $card_role,
            'sidebar_registry'    => $sidebar_registry,
            'sidebar_role'        => $sidebar_role,
            'sidebar_items_edit'  => $sidebar_items_edit,
            'ui_text_registry'    => $ui_text_registry,
            'key_overrides'       => $key_overrides,
            'phrase_overrides'    => $phrase_overrides,
            'portal_layout'       => $portal_layout,
            'portal_beranda_defs' => Feature_model::portal_beranda_defaults(),
            'portal_navbar_defs'  => Feature_model::portal_navbar_defaults()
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
        redirect('admin/fitur-akses?section=fitur&role=' . urlencode($role_slug));
    }

    public function kartu_simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/fitur-akses?section=cards');
            return;
        }

        $role_slug     = trim((string)$this->input->post('role_slug', TRUE));
        $card_registry = Feature_model::card_registry();
        if (!isset($card_registry[$role_slug])) {
            $this->session->set_flashdata('error', 'Target peran kartu tidak valid.');
            redirect('admin/fitur-akses?section=cards');
            return;
        }

        $enabled = $this->input->post('cards');
        if (!is_array($enabled)) {
            $enabled = array();
        }

        $this->Feature_model->save_role_cards($role_slug, $enabled, (int)$this->current_user->id);
        $this->audit('dewaman_kartu_update', 'Dewaman mengubah visibilitas kartu untuk role ' . $role_slug . ' (' . count($enabled) . ' tampil)');
        $this->session->set_flashdata('success', 'Pengaturan tampil/sembunyi kartu (card) untuk ' . $card_registry[$role_slug]['label'] . ' berhasil disimpan.');
        redirect('admin/fitur-akses?section=cards&crole=' . urlencode($role_slug));
    }

    public function kartu_reset()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/fitur-akses?section=cards');
            return;
        }
        $role_slug     = trim((string)$this->input->post('role_slug', TRUE));
        $card_registry = Feature_model::card_registry();
        if (isset($card_registry[$role_slug])) {
            $this->Feature_model->reset_role_cards($role_slug);
            $this->audit('dewaman_kartu_reset', 'Dewaman mereset visibilitas seluruh kartu untuk role ' . $role_slug);
            $this->session->set_flashdata('success', 'Seluruh kartu pada ' . $card_registry[$role_slug]['label'] . ' dikembalikan tampil aktif (default).');
        }
        redirect('admin/fitur-akses?section=cards&crole=' . urlencode($role_slug));
    }

    public function sidebar_simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/fitur-akses?section=sidebar');
            return;
        }

        $role_slug = trim((string)$this->input->post('role_slug', TRUE));
        $all = Feature_model::sidebar_registry();
        if (!isset($all[$role_slug])) {
            $this->session->set_flashdata('error', 'Role sidebar tidak valid.');
            redirect('admin/fitur-akses?section=sidebar');
            return;
        }

        $ordered_keys = $this->input->post('menu_order');
        $labels_map   = $this->input->post('menu_label');
        if (!is_array($ordered_keys)) $ordered_keys = array();
        if (!is_array($labels_map))   $labels_map   = array();

        $this->Feature_model->save_sidebar_config($role_slug, $ordered_keys, $labels_map, (int)$this->current_user->id);
        $this->audit('dewaman_sidebar_update', 'Dewaman memperbarui susunan & nama menu sidebar untuk role ' . $role_slug);
        $this->session->set_flashdata('success', 'Susunan & nama menu sidebar untuk ' . $all[$role_slug]['label'] . ' berhasil disimpan dan langsung aktif.');
        redirect('admin/fitur-akses?section=sidebar&srole=' . urlencode($role_slug));
    }

    public function sidebar_reset()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/fitur-akses?section=sidebar');
            return;
        }
        $role_slug = trim((string)$this->input->post('role_slug', TRUE));
        $all = Feature_model::sidebar_registry();
        if (isset($all[$role_slug])) {
            $this->Feature_model->reset_sidebar_config($role_slug);
            $this->audit('dewaman_sidebar_reset', 'Dewaman mereset susunan & nama menu sidebar role ' . $role_slug);
            $this->session->set_flashdata('success', 'Susunan & nama menu sidebar untuk ' . $all[$role_slug]['label'] . ' dikembalikan ke bawaan.');
        }
        redirect('admin/fitur-akses?section=sidebar&srole=' . urlencode($role_slug));
    }

    public function teks_simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/fitur-akses?section=teks');
            return;
        }
        $pairs = $this->input->post('ui_texts');
        if (!is_array($pairs)) $pairs = array();
        $this->Feature_model->save_key_overrides($pairs, (int)$this->current_user->id);
        $this->audit('dewaman_teks_update', 'Dewaman memperbarui teks menu & tombol sistem');
        $this->session->set_flashdata('success', 'Perubahan kalimat/teks menu dan tombol berhasil disimpan.');
        redirect('admin/fitur-akses?section=teks');
    }

    public function teks_frasa_tambah()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/fitur-akses?section=teks');
            return;
        }
        $scope_area = trim((string)$this->input->post('scope_area', TRUE));
        $orig       = trim((string)$this->input->post('original_text'));
        $cust       = trim((string)$this->input->post('custom_text'));

        if (mb_strlen($orig) < 2 || mb_strlen($cust) < 1) {
            $this->session->set_flashdata('error', 'Teks asli (minimal 2 karakter) dan teks pengganti wajib diisi.');
            redirect('admin/fitur-akses?section=teks#secFrasa');
            return;
        }

        $this->Feature_model->add_phrase_override($scope_area, $orig, $cust, (int)$this->current_user->id);
        $this->audit('dewaman_frasa_tambah', 'Ganti teks [' . $scope_area . ']: "' . $orig . '" -> "' . $cust . '"');
        $this->session->set_flashdata('success', 'Aturan penggantian teks berhasil ditambahkan dan langsung berlaku.');
        redirect('admin/fitur-akses?section=teks#secFrasa');
    }

    public function teks_frasa_hapus($id)
    {
        if ($this->input->method(TRUE) === 'POST') {
            $this->Feature_model->delete_phrase_override((int)$id);
            $this->audit('dewaman_frasa_hapus', 'Hapus aturan penggantian teks #' . (int)$id);
            $this->session->set_flashdata('success', 'Aturan penggantian teks berhasil dihapus.');
        }
        redirect('admin/fitur-akses?section=teks#secFrasa');
    }

    public function teks_reset()
    {
        if ($this->input->method(TRUE) === 'POST') {
            $this->Feature_model->reset_all_text_overrides();
            $this->audit('dewaman_teks_reset', 'Dewaman mereset seluruh penyesuaian teks ke default');
            $this->session->set_flashdata('success', 'Seluruh teks menu dan tombol dikembalikan ke bawaan awal.');
        }
        redirect('admin/fitur-akses?section=teks');
    }

    public function portal_layout_simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/fitur-akses?section=portal_layout');
            return;
        }
        $sections_order = $this->input->post('section_order');
        $layouts_map    = $this->input->post('section_layout');
        $cols_map       = $this->input->post('section_cols');
        $items_map      = $this->input->post('section_items');
        $navbar_order   = $this->input->post('navbar_order');

        if (!is_array($sections_order)) $sections_order = array();
        if (!is_array($layouts_map))    $layouts_map    = array();
        if (!is_array($cols_map))       $cols_map       = array();
        if (!is_array($items_map))      $items_map      = array();
        if (!is_array($navbar_order))   $navbar_order   = array();

        $this->Feature_model->save_portal_layout(
            $sections_order,
            $layouts_map,
            $cols_map,
            $items_map,
            $navbar_order,
            (int)$this->current_user->id
        );
        $this->audit('dewaman_portal_layout_update', 'Dewaman memperbarui susunan vertikal & horizontal tampilan Portal Publik');
        $this->session->set_flashdata('success', 'Susunan tampilan Portal Publik (Vertikal & Horizontal) berhasil disimpan dan langsung aktif.');
        redirect('admin/fitur-akses?section=portal_layout');
    }

    public function portal_layout_reset()
    {
        if ($this->input->method(TRUE) === 'POST') {
            $this->Feature_model->reset_portal_layout();
            $this->audit('dewaman_portal_layout_reset', 'Dewaman mereset susunan Portal Publik ke bawaan');
            $this->session->set_flashdata('success', 'Susunan tampilan Portal Publik (Vertikal & Horizontal) berhasil dikembalikan ke bawaan awal.');
        }
        redirect('admin/fitur-akses?section=portal_layout');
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
        $this->db->where('role_id', 3)->delete('users');
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

        $this->audit('dewaman_reset_data', 'Dewaman mengosongkan seluruh data operasional (Master Data & Akun Prov/KabKota dipertahankan)');
        $this->session->set_flashdata('success', 'Seluruh data operasional berhasil dikosongkan. Master Data serta akun Dewaman, Admin Prov., dan Admin Kab/Kota tetap utuh.');
        redirect('admin/fitur-akses');
    }
}
