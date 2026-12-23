<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Manajemen Pengajuan & Berkas — Alur Berjenjang Kab/Kota -> Provinsi:
 * - admin_masjid  : Ajukan pengajuan + multi-berkas (masuk ke PD DMI Kab/Kota dulu), pantau progres, unggah LPJ.
 * - admin_kabkota : Verifikasi berkas wilayah Kab/Kota-nya lalu teruskan ke PW DMI Provinsi (atau kirim langsung dari Kab/Kota ke Provinsi). Terkunci ketat pada 1 Kab/Kota!
 * - super_admin   : Menerima berkas yang sudah diteruskan dari Kab/Kota ke Provinsi, tetapkan persetujuan, pencairan, bukti transfer, tenggat & verifikasi LPJ.
 */
class Pengajuan extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pengajuan_model');
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Wilayah_model');
    }

    public function index()
    {
        $role     = $this->current_user->role_slug;
        $status   = trim((string)$this->input->get('status', TRUE));
        $kategori = trim((string)$this->input->get('kategori', TRUE));
        $scope    = $this->get_scope();

        // Default stage untuk Super Admin: berkas yang sudah masuk/diteruskan dari Kab/Kota ke Provinsi
        $stage = trim((string)$this->input->get('tahap', TRUE));
        if ($role === 'super_admin') {
            if (!in_array($stage, array('provinsi', 'kabkota', 'semua'), TRUE)) {
                $stage = ($status !== '') ? 'semua' : 'provinsi';
            }
        } elseif ($role === 'admin_kabkota') {
            if (!in_array($stage, array('kabkota', 'provinsi', 'semua'), TRUE)) {
                $stage = ($status !== '') ? 'semua' : 'semua';
            }
        } else {
            $stage = 'semua';
        }

        $overdue_lpj = ($role === 'admin_masjid')
            ? $this->Pengajuan_model->has_overdue_lpj((int)$this->current_user->rumah_ibadah_id)
            : FALSE;

        $stage_counts = $this->Pengajuan_model->get_stage_counts($scope);
        $page_title = ($role === 'admin_masjid')
            ? 'Pengajuan & LPJ Masjid Saya'
            : (($role === 'admin_kabkota')
                ? 'Pengajuan & Berkas Wilayah (Teruskan ke Provinsi)'
                : 'Pengajuan & Berkas Masuk Provinsi');

        $this->render_admin('admin/pengajuan/index', array(
            'active_menu'  => 'pengajuan',
            'page_title'   => $page_title,
            'items'        => $this->Pengajuan_model->list_admin($scope, $status, $kategori, ($stage === 'semua') ? '' : $stage),
            'categories'   => Pengajuan_model::kategori_options(),
            'status_map'   => Pengajuan_model::all_statuses(),
            'status'       => $status,
            'kategori'     => $kategori,
            'stage'        => $stage,
            'stage_counts' => $stage_counts,
            'overdue_lpj'  => $overdue_lpj
        ));
    }

    public function tambah()
    {
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $role  = $this->current_user->role_slug;
        $scope = $this->get_scope();

        if ($role === 'admin_masjid' && $this->Pengajuan_model->has_overdue_lpj((int)$this->current_user->rumah_ibadah_id)) {
            $this->session->set_flashdata('error', 'Pengajuan baru diblokir sementara karena terdapat bantuan dicairkan yang melewati tenggat LPJ. Harap unggah LPJ terlebih dahulu.');
            redirect('admin/pengajuan');
            return;
        }

        $my_masjid = ($role === 'admin_masjid' && $this->current_user->rumah_ibadah_id)
            ? $this->Rumah_ibadah_model->get_detail((int)$this->current_user->rumah_ibadah_id, FALSE)
            : NULL;

        $errors = array();
        if ($this->input->method(TRUE) === 'POST') {
            $kategori = trim((string)$this->input->post('kategori', TRUE));
            $judul    = trim((string)$this->input->post('judul', TRUE));
            $uraian   = trim((string)$this->input->post('uraian', TRUE));
            $nominal  = (float)preg_replace('/[^\d.]/', '', (string)$this->input->post('nominal_diajukan'));
            $hp       = trim((string)$this->input->post('pemohon_hp', TRUE));

            if ($kategori === '') $errors[] = 'Kategori pengajuan wajib dipilih.';
            if (mb_strlen($judul) < 5) $errors[] = 'Judul pengajuan minimal 5 karakter.';
            if (mb_strlen($uraian) < 15) $errors[] = 'Uraian pengajuan minimal 15 karakter.';

            $masjid_id = ($role === 'admin_masjid') ? (int)$this->current_user->rumah_ibadah_id : (int)$this->input->post('rumah_ibadah_id');
            $ref = $masjid_id > 0 ? $this->Rumah_ibadah_model->get_detail($masjid_id, FALSE) : NULL;
            if (!$ref) {
                $errors[] = 'Data masjid/mushalla acuan wajib dipilih.';
            } elseif ($role === 'admin_kabkota' && (int)$ref->kabupaten_kota_id !== (int)$this->current_user->kabupaten_kota_id) {
                $errors[] = 'Masjid yang dipilih berada di luar wilayah Kabupaten/Kota Anda.';
            }

            $uploaded = array();
            if (empty($errors) && !empty($_FILES['berkas']['name'][0])) {
                $this->load->library('Safe_upload');
                $cnt = min(5, count($_FILES['berkas']['name']));
                for ($i = 0; $i < $cnt; $i++) {
                    if (empty($_FILES['berkas']['name'][$i])) continue;
                    $fe = array(
                        'name'     => $_FILES['berkas']['name'][$i],
                        'type'     => $_FILES['berkas']['type'][$i],
                        'tmp_name' => $_FILES['berkas']['tmp_name'][$i],
                        'error'    => $_FILES['berkas']['error'][$i],
                        'size'     => $_FILES['berkas']['size'][$i]
                    );
                    $uerr = '';
                    $sv = $this->safe_upload->save_document($fe, 'assets/uploads/berkas', 'pj_' . $masjid_id, $uerr);
                    if ($sv === FALSE) $errors[] = $uerr;
                    else $uploaded[] = array('nama_berkas' => basename($fe['name']), 'file_path' => $sv, 'ukuran_bytes' => (int)$fe['size']);
                }
            }

            if (empty($errors)) {
                $kode = generate_tiket();
                // Bila diajukan oleh PD DMI Kab/Kota atau Super Admin -> langsung masuk tahapan Provinsi ('diteruskan_provinsi')
                // Bila diajukan oleh Admin Masjid -> masuk verifikasi PD DMI Kab/Kota dulu ('diajukan')
                $initial_status = ($role === 'admin_masjid') ? 'diajukan' : 'diteruskan_provinsi';

                $payload = array(
                    'kode_tiket'         => $kode,
                    'rumah_ibadah_id'    => (int)$ref->id,
                    'kabupaten_kota_id'  => (int)$ref->kabupaten_kota_id,
                    'kecamatan_id'       => (int)$ref->kecamatan_id,
                    'kelurahan_id'       => (int)$ref->kelurahan_id,
                    'kategori'           => mb_substr($kategori, 0, 80),
                    'judul'              => mb_substr($judul, 0, 200),
                    'nama_masjid'        => $ref->nama,
                    'jenis_rumah_ibadah' => $ref->jenis,
                    'alamat'             => $ref->alamat,
                    'uraian'             => $uraian,
                    'nominal_diajukan'   => $nominal,
                    'pemohon_nama'       => $this->current_user->nama_lengkap,
                    'pemohon_hp'         => $hp !== '' ? $hp : ($this->current_user->no_hp ?: '-'),
                    'pemohon_email'      => $this->current_user->email,
                    'status'             => $initial_status,
                    'created_by'         => (int)$this->current_user->id,
                    'ip'                 => client_ip()
                );

                if ($role === 'admin_kabkota') {
                    $payload['catatan_kabkota']    = 'Diajukan & diverifikasi langsung oleh PD DMI ' . $this->current_user->kabupaten_nama . ' untuk diteruskan ke PW DMI Prov Kalteng.';
                    $payload['kabkota_handled_by'] = (int)$this->current_user->id;
                    $payload['kabkota_handled_at'] = date('Y-m-d H:i:s');
                }

                $pid = $this->Pengajuan_model->create($payload, $uploaded);
                $this->audit('pengajuan_buat', 'Tiket ' . $kode . ' (' . $judul . ') status=' . $initial_status);

                $msg = ($role === 'admin_masjid')
                    ? 'Pengajuan terkirim (' . $kode . '). Berkas masuk ke PD DMI Kabupaten/Kota untuk verifikasi sebelum diteruskan ke PW DMI Provinsi.'
                    : 'Pengajuan & berkas berhasil diteruskan ke PW DMI Prov Kalteng dengan kode tiket ' . $kode . '.';
                $this->session->set_flashdata('success', $msg);
                redirect('admin/pengajuan/tinjau/' . $pid);
                return;
            }
        }

        $this->render_admin('admin/pengajuan/form', array(
            'active_menu' => 'pengajuan',
            'page_title'  => ($role === 'admin_kabkota') ? 'Ajukan & Kirim Berkas ke Provinsi' : 'Buat Pengajuan & Kirim Berkas',
            'categories'  => Pengajuan_model::kategori_options(),
            'my_masjid'   => $my_masjid,
            'masjids'     => ($role !== 'admin_masjid') ? $this->Rumah_ibadah_model->get_dropdown_list($scope) : array(),
            'errors'      => $errors
        ));
    }

    public function tinjau($id)
    {
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $item = $this->Pengajuan_model->get_by_id((int)$id);
        $this->assert_record_in_scope($item, TRUE);

        // Data rekening sensitif HANYA untuk Super Admin Provinsi & Admin Masjid pemilik (tidak untuk Kab/Kota)
        $sensitif = ($this->current_user->role_slug !== 'admin_kabkota' && $item->rumah_ibadah_id)
            ? $this->Rumah_ibadah_model->get_sensitif((int)$item->rumah_ibadah_id)
            : NULL;

        $this->render_admin('admin/pengajuan/tinjau', array(
            'active_menu' => 'pengajuan',
            'page_title'  => 'Detail Pengajuan ' . $item->kode_tiket,
            'item'        => $item,
            'sensitif'    => $sensitif
        ));
    }

    /**
     * Tahap 1: Verifikasi & Penerusan Berkas oleh PD DMI Kabupaten/Kota ke PW DMI Provinsi
     */
    public function verifikasi_kabkota($id)
    {
        $this->require_roles(array('admin_kabkota', 'super_admin'));
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/pengajuan'); return; }

        $item = $this->Pengajuan_model->get_by_id((int)$id);
        $this->assert_record_in_scope($item, TRUE);

        $aksi    = trim((string)$this->input->post('aksi_kabkota', TRUE));
        $catatan = trim((string)$this->input->post('catatan_kabkota', TRUE));

        if (!in_array($aksi, array('verifikasi_kabkota', 'diteruskan_provinsi', 'ditolak_kabkota'), TRUE)) {
            $this->session->set_flashdata('error', 'Pilihan tindakan verifikasi Kabupaten/Kota tidak valid.');
            redirect('admin/pengajuan/tinjau/' . (int)$id);
            return;
        }
        if ($aksi === 'ditolak_kabkota' && mb_strlen($catatan) < 5) {
            $this->session->set_flashdata('error', 'Catatan alasan penolakan/perbaikan wajib diisi saat mengembalikan berkas.');
            redirect('admin/pengajuan/tinjau/' . (int)$id);
            return;
        }

        // PD DMI Kab/Kota tidak bisa memundurkan berkas yang sudah disetujui/dicairkan/selesai di Provinsi
        if ($this->current_user->role_slug === 'admin_kabkota' && in_array($item->status, array('verifikasi', 'disetujui', 'dicairkan', 'selesai', 'ditolak'), TRUE)) {
            $this->session->set_flashdata('error', 'Berkas ini sudah diproses di tingkat PW DMI Provinsi dan tidak dapat diubah lagi oleh PD DMI Kab/Kota.');
            redirect('admin/pengajuan/tinjau/' . (int)$id);
            return;
        }

        $upd = array(
            'status'             => $aksi,
            'catatan_kabkota'    => $catatan !== '' ? $catatan : ($aksi === 'diteruskan_provinsi' ? 'Berkas telah diverifikasi PD DMI Kab/Kota dan diteruskan ke PW DMI Prov Kalteng.' : NULL),
            'kabkota_handled_by' => (int)$this->current_user->id,
            'kabkota_handled_at' => date('Y-m-d H:i:s')
        );

        $this->Pengajuan_model->update_status((int)$id, $upd);
        $this->audit('pengajuan_verifikasi_kabkota', 'Tiket ' . $item->kode_tiket . ' => ' . $aksi);

        $msg_map = array(
            'verifikasi_kabkota'  => 'Status tiket ' . $item->kode_tiket . ' ditandai sedang diperiksa PD DMI Kabupaten/Kota.',
            'diteruskan_provinsi' => 'Berkas ' . $item->kode_tiket . ' berhasil diverifikasi dan DITERUSKAN ke PW DMI Prov Kalteng!',
            'ditolak_kabkota'     => 'Berkas ' . $item->kode_tiket . ' dikembalikan kepada pemohon/masjid dengan catatan perbaikan.'
        );
        $this->session->set_flashdata('success', $msg_map[$aksi]);
        redirect('admin/pengajuan/tinjau/' . (int)$id);
    }

    /**
     * Tahap 2: Keputusan Akhir & Pencairan oleh Super Admin PW DMI Prov Kalteng
     */
    public function proses($id)
    {
        $this->require_roles('super_admin');
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/pengajuan'); return; }

        $item = $this->Pengajuan_model->get_by_id((int)$id);
        if (!$item) { show_404(); return; }

        $status = $this->input->post('status', TRUE);
        $allowed = array('diteruskan_provinsi', 'verifikasi', 'disetujui', 'dicairkan', 'selesai', 'ditolak');
        if (!in_array($status, $allowed, TRUE)) {
            $this->session->set_flashdata('error', 'Status pengajuan provinsi tidak valid.');
            redirect('admin/pengajuan/tinjau/' . (int)$id);
            return;
        }

        $upd = array(
            'status'            => $status,
            'nominal_disetujui' => (float)preg_replace('/[^\d.]/', '', (string)$this->input->post('nominal_disetujui')),
            'catatan_admin'     => trim((string)$this->input->post('catatan_admin', TRUE)) ?: NULL,
            'tanggal_cair'      => trim((string)$this->input->post('tanggal_cair', TRUE)) ?: NULL,
            'tenggat_lpj'       => trim((string)$this->input->post('tenggat_lpj', TRUE)) ?: NULL,
            'handled_by'        => (int)$this->current_user->id,
            'handled_at'        => date('Y-m-d H:i:s')
        );

        if (!empty($_FILES['bukti_transfer']['name']) && $_FILES['bukti_transfer']['error'] !== UPLOAD_ERR_NO_FILE) {
            $this->load->library('Safe_upload');
            $err = '';
            $sv = $this->safe_upload->save_document($_FILES['bukti_transfer'], 'assets/uploads/berkas', 'cair_' . (int)$id, $err);
            if ($sv === FALSE) {
                $this->session->set_flashdata('error', $err);
                redirect('admin/pengajuan/tinjau/' . (int)$id);
                return;
            }
            $upd['bukti_transfer_path'] = $sv;
        }

        $this->Pengajuan_model->update_status((int)$id, $upd);
        $this->audit('pengajuan_proses', 'Tiket ' . $item->kode_tiket . ' => ' . $status);
        $this->session->set_flashdata('success', 'Status pengajuan ' . $item->kode_tiket . ' berhasil diperbarui menjadi ' . strtoupper(str_replace('_', ' ', $status)) . '.');
        redirect('admin/pengajuan/tinjau/' . (int)$id);
    }

    public function lpj($id)
    {
        $this->require_roles(array('super_admin', 'admin_masjid'));
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/pengajuan/tinjau/' . (int)$id); return; }

        $item = $this->Pengajuan_model->get_by_id((int)$id);
        $this->assert_record_in_scope($item, TRUE);

        if (empty($_FILES['file_lpj']['name']) || $_FILES['file_lpj']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata('error', 'Berkas LPJ (PDF/DOCX/Foto Nota) wajib diunggah.');
            redirect('admin/pengajuan/tinjau/' . (int)$id);
            return;
        }

        $this->load->library('Safe_upload');
        $err = '';
        $sv = $this->safe_upload->save_document($_FILES['file_lpj'], 'assets/uploads/berkas', 'lpj_' . (int)$id, $err);
        if ($sv === FALSE) {
            $this->session->set_flashdata('error', $err);
            redirect('admin/pengajuan/tinjau/' . (int)$id);
            return;
        }

        $catatan = trim((string)$this->input->post('lpj_catatan', TRUE));
        $this->Pengajuan_model->submit_lpj((int)$id, $sv, $catatan ?: NULL);
        $this->audit('pengajuan_lpj', 'Unggah LPJ tiket ' . $item->kode_tiket);
        $this->session->set_flashdata('success', 'LPJ berhasil diunggah untuk verifikasi PW DMI Prov Kalteng.');
        redirect('admin/pengajuan/tinjau/' . (int)$id);
    }

    /**
     * Unduh berkas lampiran pengajuan — STRICT RBAC per scope (Admin Masjid sendiri, PD DMI Kab/Kota wilayah sendiri, Super Admin)
     */
    public function download_berkas($berkas_id)
    {
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $b = $this->Pengajuan_model->get_berkas_by_id((int)$berkas_id);
        $this->assert_record_in_scope($b, TRUE);

        $full = FCPATH . ltrim(str_replace('\\', '/', $b->file_path), '/');
        if (!is_file($full)) { show_404(); return; }

        $this->audit('unduh_berkas_pengajuan', 'Unduh berkas #' . (int)$berkas_id . ' tiket ' . $b->kode_tiket);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', basename($b->nama_berkas)) . '"');
        header('Content-Length: ' . filesize($full));
        header('X-Content-Type-Options: nosniff');
        readfile($full);
        exit;
    }

    public function download_file($id, $type)
    {
        $this->require_roles(array('super_admin', 'admin_masjid'));
        $item = $this->Pengajuan_model->get_by_id((int)$id);
        $this->assert_record_in_scope($item, TRUE);

        $path = ($type === 'bukti') ? $item->bukti_transfer_path : (($type === 'lpj') ? $item->lpj_file_path : '');
        if (empty($path)) { show_404(); return; }
        $full = FCPATH . ltrim(str_replace('\\', '/', $path), '/');
        if (!is_file($full)) { show_404(); return; }

        $this->audit('unduh_file_pengajuan', 'Unduh ' . $type . ' tiket ' . $item->kode_tiket);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($full) . '"');
        header('Content-Length: ' . filesize($full));
        header('X-Content-Type-Options: nosniff');
        readfile($full);
        exit;
    }
}
