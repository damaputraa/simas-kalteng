<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles('super_admin');
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
    }

    // ==================== MASTER WILAYAH ====================
    public function wilayah()
    {
        $this->require_feature('master_wilayah');
        $tab = $this->input->get('tab', TRUE);
        if (!in_array($tab, array('kabupaten', 'kecamatan', 'kelurahan'), TRUE)) {
            $tab = 'kabupaten';
        }
        $filter_kab = (int)$this->input->get('kab_id');
        $filter_kec = (int)$this->input->get('kec_id');

        $data = array(
            'active_menu' => 'master_wilayah',
            'page_title'  => 'Master Data Wilayah Kalteng',
            'active_tab'  => $tab,
            'filter_kab'  => $filter_kab,
            'filter_kec'  => $filter_kec,
            'provinsi'    => $this->Wilayah_model->get_provinsi(),
            'kabupatens'  => $this->Wilayah_model->get_all_kabupaten(),
            'kecamatans'  => $this->Wilayah_model->get_all_kecamatan($filter_kab ?: NULL),
            'kelurahans'  => $this->Wilayah_model->get_all_kelurahan($filter_kab ?: NULL, $filter_kec ?: NULL)
        );
        $this->render_admin('admin/master/wilayah', $data);
    }

    public function save_kabupaten()
    {
        $this->require_feature('master_wilayah');
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/master/wilayah'); return; }
        $id = (int)$this->input->post('id');
        $data = array(
            'kode'       => trim((string)$this->input->post('kode', TRUE)),
            'kode_dmi'   => str_pad(trim((string)$this->input->post('kode_dmi', TRUE)), 2, '0', STR_PAD_LEFT),
            'nama'       => trim((string)$this->input->post('nama', TRUE)),
            'tipe'       => ($this->input->post('tipe', TRUE) === 'Kota') ? 'Kota' : 'Kabupaten',
            'latitude'   => $this->input->post('latitude') !== '' ? (float)$this->input->post('latitude') : NULL,
            'longitude'  => $this->input->post('longitude') !== '' ? (float)$this->input->post('longitude') : NULL
        );
        if ($data['kode'] === '' || $data['nama'] === '') {
            $this->session->set_flashdata('error', 'Kode dan Nama Kabupaten/Kota wajib diisi.');
        } else {
            $this->Wilayah_model->save_kabupaten($data, $id ?: NULL);
            $this->session->set_flashdata('success', 'Data Kabupaten/Kota berhasil disimpan.');
        }
        redirect('admin/master/wilayah?tab=kabupaten');
    }

    public function delete_kabupaten($id)
    {
        $this->require_feature('master_wilayah');
        if ($this->input->method(TRUE) === 'POST') {
            $res = $this->Wilayah_model->delete_kabupaten((int)$id);
            $this->session->set_flashdata($res['ok'] ? 'success' : 'error', $res['message']);
        }
        redirect('admin/master/wilayah?tab=kabupaten');
    }

    public function save_kecamatan()
    {
        $this->require_feature('master_wilayah');
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/master/wilayah?tab=kecamatan'); return; }
        $id = (int)$this->input->post('id');
        $data = array(
            'kabupaten_kota_id' => (int)$this->input->post('kabupaten_kota_id'),
            'kode'              => trim((string)$this->input->post('kode', TRUE)),
            'kode_dmi'          => str_pad(trim((string)$this->input->post('kode_dmi', TRUE)), 2, '0', STR_PAD_LEFT),
            'nama'              => trim((string)$this->input->post('nama', TRUE)),
            'latitude'          => $this->input->post('latitude') !== '' ? (float)$this->input->post('latitude') : NULL,
            'longitude'         => $this->input->post('longitude') !== '' ? (float)$this->input->post('longitude') : NULL
        );
        if ($data['kabupaten_kota_id'] <= 0 || $data['kode'] === '' || $data['nama'] === '') {
            $this->session->set_flashdata('error', 'Kabupaten/Kota, Kode, dan Nama Kecamatan wajib diisi.');
        } else {
            $this->Wilayah_model->save_kecamatan($data, $id ?: NULL);
            $this->session->set_flashdata('success', 'Data Kecamatan berhasil disimpan.');
        }
        redirect('admin/master/wilayah?tab=kecamatan&kab_id=' . $data['kabupaten_kota_id']);
    }

    public function delete_kecamatan($id)
    {
        $this->require_feature('master_wilayah');
        if ($this->input->method(TRUE) === 'POST') {
            $res = $this->Wilayah_model->delete_kecamatan((int)$id);
            $this->session->set_flashdata($res['ok'] ? 'success' : 'error', $res['message']);
        }
        redirect('admin/master/wilayah?tab=kecamatan');
    }

    public function save_kelurahan()
    {
        $this->require_feature('master_wilayah');
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/master/wilayah?tab=kelurahan'); return; }
        $id = (int)$this->input->post('id');
        $data = array(
            'kecamatan_id' => (int)$this->input->post('kecamatan_id'),
            'kode'         => trim((string)$this->input->post('kode', TRUE)),
            'nama'         => trim((string)$this->input->post('nama', TRUE)),
            'jenis'        => ($this->input->post('jenis', TRUE) === 'Desa') ? 'Desa' : 'Kelurahan'
        );
        if ($data['kecamatan_id'] <= 0 || $data['kode'] === '' || $data['nama'] === '') {
            $this->session->set_flashdata('error', 'Kecamatan, Kode, dan Nama Kelurahan/Desa wajib diisi.');
        } else {
            $this->Wilayah_model->save_kelurahan($data, $id ?: NULL);
            $this->session->set_flashdata('success', 'Data Kelurahan/Desa berhasil disimpan.');
        }
        redirect('admin/master/wilayah?tab=kelurahan&kec_id=' . $data['kecamatan_id']);
    }

    public function delete_kelurahan($id)
    {
        $this->require_feature('master_wilayah');
        if ($this->input->method(TRUE) === 'POST') {
            $res = $this->Wilayah_model->delete_kelurahan((int)$id);
            $this->session->set_flashdata($res['ok'] ? 'success' : 'error', $res['message']);
        }
        redirect('admin/master/wilayah?tab=kelurahan');
    }

    // ==================== MASTER TIPOLOGI ====================
    public function tipologi()
    {
        $this->require_feature('master_tipologi');
        $data = array(
            'active_menu' => 'master_tipologi',
            'page_title'  => 'Master Tipologi',
            'items'       => $this->Master_model->get_tipologi()
        );
        $this->render_admin('admin/master/tipologi', $data);
    }

    public function save_tipologi()
    {
        $this->require_feature('master_tipologi');
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/master/tipologi'); return; }
        $id = (int)$this->input->post('id');
        $data = array(
            'jenis'       => ($this->input->post('jenis', TRUE) === 'Mushalla') ? 'Mushalla' : 'Masjid',
            'kode_dmi'    => trim((string)$this->input->post('kode_dmi', TRUE)),
            'nama'        => trim((string)$this->input->post('nama', TRUE)),
            'deskripsi'   => trim((string)$this->input->post('deskripsi', TRUE)),
            'badge_color' => trim((string)$this->input->post('badge_color', TRUE)) ?: 'success',
            'warna'       => preg_match('/^#[0-9a-fA-F]{6}$/', (string)$this->input->post('warna')) ? $this->input->post('warna') : '#00897B',
            'urutan'      => max(1, (int)$this->input->post('urutan'))
        );
        if ($data['nama'] === '' || $data['kode_dmi'] === '') {
            $this->session->set_flashdata('error', 'Nama dan Kode Tipologi wajib diisi.');
        } else {
            $this->Master_model->save_tipologi($data, $id ?: NULL);
            $this->session->set_flashdata('success', 'Data Tipologi berhasil disimpan.');
        }
        redirect('admin/master/tipologi');
    }

    public function delete_tipologi($id)
    {
        $this->require_feature('master_tipologi');
        if ($this->input->method(TRUE) === 'POST') {
            $res = $this->Master_model->delete_tipologi((int)$id);
            $this->session->set_flashdata($res['ok'] ? 'success' : 'error', $res['message']);
        }
        redirect('admin/master/tipologi');
    }

    // ==================== MASTER FASILITAS ====================
    public function fasilitas()
    {
        $this->require_feature('master_fasilitas');
        $data = array(
            'active_menu' => 'master_fasilitas',
            'page_title'  => 'Master Fasilitas',
            'items'       => $this->Master_model->get_fasilitas()
        );
        $this->render_admin('admin/master/fasilitas', $data);
    }

    public function save_fasilitas()
    {
        $this->require_feature('master_fasilitas');
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/master/fasilitas'); return; }
        $id = (int)$this->input->post('id');
        $data = array(
            'nama'     => trim((string)$this->input->post('nama', TRUE)),
            'ikon'     => trim((string)$this->input->post('ikon', TRUE)) ?: 'fa-solid fa-check-circle',
            'kategori' => trim((string)$this->input->post('kategori', TRUE)) ?: 'Umum',
            'urutan'   => max(1, (int)$this->input->post('urutan'))
        );
        if ($data['nama'] === '') {
            $this->session->set_flashdata('error', 'Nama fasilitas wajib diisi.');
        } else {
            $this->Master_model->save_fasilitas($data, $id ?: NULL);
            $this->session->set_flashdata('success', 'Data Fasilitas berhasil disimpan.');
        }
        redirect('admin/master/fasilitas');
    }

    public function delete_fasilitas($id)
    {
        $this->require_feature('master_fasilitas');
        if ($this->input->method(TRUE) === 'POST') {
            $res = $this->Master_model->delete_fasilitas((int)$id);
            $this->session->set_flashdata($res['ok'] ? 'success' : 'error', $res['message']);
        }
        redirect('admin/master/fasilitas');
    }

    // ==================== MASTER STATUS TANAH ====================
    public function status_tanah()
    {
        $this->require_feature('master_status_tanah');
        $data = array(
            'active_menu' => 'master_status_tanah',
            'page_title'  => 'Master Status Tanah',
            'items'       => $this->Master_model->get_status_tanah()
        );
        $this->render_admin('admin/master/status_tanah', $data);
    }

    public function save_status_tanah()
    {
        $this->require_feature('master_status_tanah');
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/master/status-tanah'); return; }
        $id = (int)$this->input->post('id');
        $data = array(
            'nama'       => trim((string)$this->input->post('nama', TRUE)),
            'keterangan' => trim((string)$this->input->post('keterangan', TRUE))
        );
        if ($data['nama'] === '') {
            $this->session->set_flashdata('error', 'Nama status tanah wajib diisi.');
        } else {
            $this->Master_model->save_status_tanah($data, $id ?: NULL);
            $this->session->set_flashdata('success', 'Data Status Tanah berhasil disimpan.');
        }
        redirect('admin/master/status-tanah');
    }

    public function delete_status_tanah($id)
    {
        $this->require_feature('master_status_tanah');
        if ($this->input->method(TRUE) === 'POST') {
            $res = $this->Master_model->delete_status_tanah((int)$id);
            $this->session->set_flashdata($res['ok'] ? 'success' : 'error', $res['message']);
        }
        redirect('admin/master/status-tanah');
    }
}
