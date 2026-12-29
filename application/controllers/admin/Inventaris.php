<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Inventaris & Pengingat Perawatan Aset Masjid (AC, Karpet, Sound System, Sanitasi, dll.)
 */
class Inventaris extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $this->require_feature('inventaris');
        $this->load->model('Takmir_ops_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $scope  = $this->get_scope();
        $is_msj = ($this->current_user->role_slug === 'admin_masjid');
        $filters = array(
            'rumah_ibadah_id' => $is_msj ? (int)$this->current_user->rumah_ibadah_id : (int)$this->input->get('rumah_ibadah_id'),
            'kategori'        => trim((string)$this->input->get('kategori', TRUE)),
            'kondisi'         => trim((string)$this->input->get('kondisi', TRUE))
        );
        $items = $this->Takmir_ops_model->list_inventaris($scope, $filters);
        $today = date('Y-m-d');
        $soon  = date('Y-m-d', strtotime('+7 days'));

        $counts = array('total' => 0, 'baik' => 0, 'due_soon' => 0, 'overdue' => 0);
        foreach ($items as $it) {
            $counts['total']++;
            if ($it->kondisi === 'Baik') $counts['baik']++;
            if (!empty($it->jadwal_servis_berikutnya) && $it->jadwal_servis_berikutnya < $today) $counts['overdue']++;
            elseif (!empty($it->jadwal_servis_berikutnya) && $it->jadwal_servis_berikutnya <= $soon) $counts['due_soon']++;
        }

        $this->render_admin('admin/inventaris/index', array(
            'active_menu' => 'inventaris',
            'page_title'  => 'Inventaris & Pengingat Perawatan Aset Masjid',
            'items'       => $items,
            'counts'      => $counts,
            'categories'  => Takmir_ops_model::inventaris_kategori(),
            'masjids'     => !$is_msj ? $this->Rumah_ibadah_model->get_dropdown_list($scope) : array(),
            'filters'     => $filters
        ));
    }

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/inventaris'); return; }
        $is_msj = ($this->current_user->role_slug === 'admin_masjid');
        $id     = (int)$this->input->post('id');
        $mid    = $is_msj ? (int)$this->current_user->rumah_ibadah_id : (int)$this->input->post('rumah_ibadah_id');
        $masjid = $this->Rumah_ibadah_model->get_detail($mid, FALSE);
        if (!$masjid) {
            $this->session->set_flashdata('error', 'Masjid / Mushalla wajib dipilih.');
            redirect('admin/inventaris');
            return;
        }
        $this->assert_record_in_scope($masjid, FALSE);

        $nama = trim((string)$this->input->post('nama_aset', TRUE));
        if ($nama === '') {
            $this->session->set_flashdata('error', 'Nama aset / inventaris wajib diisi.');
            redirect('admin/inventaris');
            return;
        }

        $interval = max(7, (int)$this->input->post('interval_hari'));
        $terakhir = trim((string)$this->input->post('terakhir_servis', TRUE));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $terakhir)) $terakhir = date('Y-m-d');
        $berikutnya = trim((string)$this->input->post('jadwal_servis_berikutnya', TRUE));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $berikutnya)) {
            $berikutnya = date('Y-m-d', strtotime($terakhir . ' +' . $interval . ' days'));
        }
        $kondisi = trim((string)$this->input->post('kondisi', TRUE));
        if (!in_array($kondisi, array('Baik', 'Perlu Servis', 'Rusak'), TRUE)) $kondisi = 'Baik';

        $payload = array(
            'rumah_ibadah_id'          => $mid,
            'kode_aset'                => trim((string)$this->input->post('kode_aset', TRUE)) ?: ('AST-' . strtoupper(substr(md5($nama . time()), 0, 5))),
            'nama_aset'                => mb_substr($nama, 0, 160),
            'kategori'                 => mb_substr(trim((string)$this->input->post('kategori', TRUE)) ?: 'Elektronik & AC', 0, 60),
            'jumlah'                   => max(1, (int)$this->input->post('jumlah')),
            'kondisi'                  => $kondisi,
            'lokasi_ruang'             => trim((string)$this->input->post('lokasi_ruang', TRUE)) ?: NULL,
            'interval_hari'            => $interval,
            'terakhir_servis'          => $terakhir,
            'jadwal_servis_berikutnya' => $berikutnya,
            'catatan'                  => trim((string)$this->input->post('catatan', TRUE)) ?: NULL
        );
        if ($id <= 0) $payload['created_by'] = (int)$this->current_user->id;
        else {
            $ex = $this->Takmir_ops_model->get_inventaris($id);
            $this->assert_record_in_scope($ex, TRUE);
        }

        $this->Takmir_ops_model->save_inventaris($payload, $id > 0 ? $id : NULL);
        $this->audit('inventaris_simpan', 'Simpan aset ' . $nama . ' (' . $masjid->nama . ')');
        $this->session->set_flashdata('success', 'Data aset "' . $nama . '" & jadwal perawatannya berhasil disimpan.');
        redirect('admin/inventaris');
    }

    public function servis($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/inventaris'); return; }
        $row = $this->Takmir_ops_model->get_inventaris((int)$id);
        $this->assert_record_in_scope($row, TRUE);

        $today = date('Y-m-d');
        $next  = date('Y-m-d', strtotime($today . ' +' . max(7, (int)$row->interval_hari) . ' days'));
        $this->Takmir_ops_model->save_inventaris(array(
            'kondisi'                  => 'Baik',
            'terakhir_servis'          => $today,
            'jadwal_servis_berikutnya' => $next
        ), (int)$id);

        $this->audit('inventaris_servis', 'Selesai servis aset #' . (int)$id . ' (' . $row->nama_aset . '), jadwal berikut: ' . $next);
        $this->session->set_flashdata('success', 'Perawatan "' . $row->nama_aset . '" dicatat selesai hari ini! Jadwal servis berikutnya otomatis diatur ke ' . format_tanggal_indo($next) . '.');
        redirect('admin/inventaris');
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/inventaris'); return; }
        $row = $this->Takmir_ops_model->get_inventaris((int)$id);
        $this->assert_record_in_scope($row, TRUE);
        $this->Takmir_ops_model->delete_inventaris((int)$id);
        $this->session->set_flashdata('success', 'Aset "' . $row->nama_aset . '" berhasil dihapus.');
        redirect('admin/inventaris');
    }
}
