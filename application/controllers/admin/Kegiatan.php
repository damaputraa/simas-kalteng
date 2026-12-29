<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Jadwal Kegiatan, Kajian & Layanan Sosial Masjid
 * Akses: Admin Prov. (PW DMI) / Dewaman (se-Kalteng), Admin Kab/Kota (wilayah Kab/Kota), Admin Masjid (masjid sendiri)
 */
class Kegiatan extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $this->require_feature('kegiatan');
        $this->load->model('Kegiatan_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $scope = $this->get_scope();
        $role  = $this->current_user->role_slug;
        $mid   = ($role === 'admin_masjid')
            ? (int)$this->current_user->rumah_ibadah_id
            : (int)$this->input->get('rumah_ibadah_id');

        $jenis = trim((string)$this->input->get('jenis', TRUE));
        if (!in_array($jenis, array('Masjid', 'Mushalla'), TRUE)) {
            $jenis = '';
        }
        $kategori     = trim((string)$this->input->get('kategori', TRUE));
        $status_waktu = trim((string)$this->input->get('status_waktu', TRUE));
        if (!in_array($status_waktu, array('berlangsung', 'akan_datang', 'selesai'), TRUE)) {
            $status_waktu = '';
        }
        $masjid_q = trim((string)$this->input->get('masjid_q', TRUE));

        $raw_items = $this->Kegiatan_model->list_by_scope($scope, array(
            'rumah_ibadah_id' => $mid,
            'jenis'           => $jenis,
            'kategori'        => $kategori,
            'masjid_q'        => $masjid_q
        ));

        $counts = array('semua' => 0, 'berlangsung' => 0, 'akan_datang' => 0, 'selesai' => 0);
        $items  = array();
        foreach ($raw_items as $kg) {
            $st = kegiatan_status_info($kg->tanggal, $kg->waktu);
            $kg->status_info = $st;
            $counts['semua']++;
            if (isset($counts[$st['code']])) {
                $counts[$st['code']]++;
            }
            if ($status_waktu === '' || $st['code'] === $status_waktu) {
                $items[] = $kg;
            }
        }

        $categories = Kegiatan_model::kategori_options();
        foreach ($raw_items as $rk) {
            if (!empty($rk->kategori) && !in_array($rk->kategori, $categories, TRUE)) {
                $categories[] = $rk->kategori;
            }
        }

        $this->render_admin('admin/kegiatan/index', array(
            'active_menu'  => 'kegiatan',
            'page_title'   => 'Jadwal Kegiatan & Layanan Sosial',
            'items'        => $items,
            'counts'       => $counts,
            'masjids'      => $this->Rumah_ibadah_model->get_dropdown_list($scope),
            'categories'   => $categories,
            'default_cats' => Kegiatan_model::kategori_options(),
            'filter_mid'   => $mid,
            'filter_jenis' => $jenis,
            'filter_kat'   => $kategori,
            'filter_st'    => $status_waktu,
            'filter_mq'    => $masjid_q
        ));
    }

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/kegiatan'); return; }
        $id  = (int)$this->input->post('id');
        $mid = ($this->current_user->role_slug === 'admin_masjid')
            ? (int)$this->current_user->rumah_ibadah_id
            : (int)$this->input->post('rumah_ibadah_id');

        if ($id > 0) {
            $existing = $this->Kegiatan_model->get_by_id($id);
            $this->assert_record_in_scope($existing, TRUE);
            $mid = (int)$existing->rumah_ibadah_id;
        } elseif ($mid > 0 && $this->current_user->role_slug === 'admin_kabkota') {
            $msj = $this->Rumah_ibadah_model->get_detail($mid, FALSE);
            $this->assert_record_in_scope($msj, FALSE);
        }

        $judul    = trim((string)$this->input->post('judul', TRUE));
        $kategori = trim((string)$this->input->post('kategori', TRUE));
        if ($kategori === '__lainnya__' || strcasecmp($kategori, 'Lainnya') === 0) {
            $kategori = trim((string)$this->input->post('kategori_lainnya', TRUE));
        }
        $kategori = mb_substr(preg_replace('/\s+/', ' ', $kategori), 0, 80);
        $tanggal  = trim((string)$this->input->post('tanggal', TRUE));

        if ($mid <= 0 || mb_strlen($judul) < 4 || mb_strlen($kategori) < 2 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $this->session->set_flashdata('error', 'Masjid/Mushalla, judul, kategori, dan tanggal kegiatan wajib diisi dengan benar.');
            redirect('admin/kegiatan');
            return;
        }

        $gambar = NULL;
        if ($id > 0 && isset($existing) && !empty($existing->gambar)) {
            $gambar = $existing->gambar;
        }
        if (!empty($_FILES['gambar']['name']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $this->load->library('Safe_upload');
            $uerr = '';
            $saved_img = $this->safe_upload->save_image($_FILES['gambar'], 'assets/uploads/kegiatan', 'kegiatan_' . $mid, $uerr, 1280);
            if ($saved_img === FALSE) {
                $this->session->set_flashdata('error', 'Gagal mengunggah gambar kegiatan: ' . $uerr);
                redirect('admin/kegiatan');
                return;
            }
            $gambar = $saved_img;
        }

        $payload = array(
            'rumah_ibadah_id' => $mid,
            'judul'           => mb_substr($judul, 0, 180),
            'kategori'        => $kategori,
            'tanggal'         => $tanggal,
            'waktu'           => trim((string)$this->input->post('waktu', TRUE)) ?: NULL,
            'penceramah'      => trim((string)$this->input->post('penceramah', TRUE)) ?: NULL,
            'lokasi'          => trim((string)$this->input->post('lokasi', TRUE)) ?: NULL,
            'keterangan'      => trim((string)$this->input->post('keterangan', TRUE)) ?: NULL,
            'gambar'          => $gambar,
            'is_published'    => $this->input->post('is_published') ? 1 : 0
        );
        if ($id <= 0) $payload['created_by'] = (int)$this->current_user->id;

        $this->Kegiatan_model->save($payload, $id ?: NULL);
        $this->audit($id ? 'kegiatan_edit' : 'kegiatan_tambah', $judul . ' Masjid #' . $mid);
        $this->session->set_flashdata('success', 'Jadwal kegiatan berhasil disimpan.');
        redirect('admin/kegiatan');
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/kegiatan'); return; }
        $row = $this->Kegiatan_model->get_by_id((int)$id);
        $this->assert_record_in_scope($row, TRUE);
        $this->Kegiatan_model->delete((int)$id);
        $this->audit('kegiatan_hapus', 'Hapus kegiatan #' . (int)$id . ' (' . $row->judul . ')');
        $this->session->set_flashdata('success', 'Jadwal kegiatan berhasil dihapus.');
        redirect('admin/kegiatan');
    }
}
