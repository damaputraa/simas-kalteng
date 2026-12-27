<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Manajemen Data SDM & Pengurus / Kaum / Marbot Masjid (Lengkap + Foto + Export/Import + Template)
 * Akses STRICT: Super Admin PW DMI Prov Kalteng & Admin Masjid (DKM) saja.
 * PD DMI Kab/Kota DILARANG mengakses PII SDM (403 Forbidden).
 */
class Sdm extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_masjid'));
        $this->require_feature('sdm');
        $this->load->model('Sdm_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $scope   = $this->get_scope();
        $filters = array(
            'rumah_ibadah_id' => ($this->current_user->role_slug === 'admin_masjid')
                ? (int)$this->current_user->rumah_ibadah_id
                : (int)$this->input->get('rumah_ibadah_id'),
            'jabatan'         => trim((string)$this->input->get('jabatan', TRUE)),
            'q'               => trim((string)$this->input->get('q', TRUE))
        );

        $this->render_admin('admin/sdm/index', array(
            'active_menu'     => 'sdm',
            'page_title'      => 'Pengurus dan Marbot Masjid',
            'items'           => $this->Sdm_model->get_list($filters, $scope),
            'masjids'         => $this->Rumah_ibadah_model->get_dropdown_list($scope),
            'jabatan_options' => $this->Sdm_model->get_distinct_jabatan($scope),
            'filters'         => $filters
        ));
    }

    public function form($id = NULL)
    {
        $scope = $this->get_scope();
        $item  = $id ? $this->Sdm_model->get_by_id((int)$id) : NULL;
        if ($id) {
            $this->assert_record_in_scope($item, TRUE);
        }
        $errors = array();

        if ($this->input->method(TRUE) === 'POST') {
            $masjid_id = ($this->current_user->role_slug === 'admin_masjid')
                ? (int)$this->current_user->rumah_ibadah_id
                : (int)$this->input->post('rumah_ibadah_id');

            $nama    = trim((string)$this->input->post('nama_lengkap', TRUE));
            $jb_sel  = trim((string)$this->input->post('jabatan', TRUE));
            $jb_cus  = trim((string)$this->input->post('jabatan_custom', TRUE));
            $jabatan = ($jb_sel === '__lainnya__') ? $jb_cus : $jb_sel;
            $nik     = preg_replace('/\D+/', '', (string)$this->input->post('nik'));
            $jk      = ($this->input->post('jenis_kelamin') === 'P') ? 'P' : 'L';
            $tgl     = trim((string)$this->input->post('tanggal_lahir', TRUE));

            if ($masjid_id <= 0) $errors[] = 'Masjid/Mushalla wajib dipilih.';
            if (mb_strlen($nama) < 3 || mb_strlen($nama) > 140) $errors[] = 'Nama lengkap wajib diisi (3-140 karakter).';
            if (mb_strlen($jabatan) < 2 || mb_strlen($jabatan) > 100) $errors[] = 'Jabatan / peran wajib diisi (2-100 karakter).';
            if ($nik !== '' && (strlen($nik) < 8 || strlen($nik) > 20)) $errors[] = 'NIK harus 8-20 digit angka.';
            if ($tgl !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl)) $errors[] = 'Format tanggal lahir tidak valid (YYYY-MM-DD).';

            $foto_path = $item ? $item->foto_path : NULL;
            if (empty($errors) && !empty($_FILES['foto']['name']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
                $this->load->library('Safe_upload');
                $err = '';
                $saved_img = $this->safe_upload->save_avatar($_FILES['foto'], 'assets/uploads/sdm', 'sdm_' . $masjid_id, $err);
                if ($saved_img === FALSE) {
                    $errors[] = $err;
                } else {
                    if ($foto_path && is_file(FCPATH . ltrim($foto_path, '/'))) {
                        @unlink(FCPATH . ltrim($foto_path, '/'));
                    }
                    $foto_path = $saved_img;
                }
            }

            if (empty($errors)) {
                $payload = array(
                    'rumah_ibadah_id' => $masjid_id,
                    'nama_lengkap'    => $nama,
                    'jabatan'         => $jabatan,
                    'nik'             => $nik !== '' ? $nik : NULL,
                    'jenis_kelamin'   => $jk,
                    'tempat_lahir'    => trim((string)$this->input->post('tempat_lahir', TRUE)) ?: NULL,
                    'tanggal_lahir'   => $tgl !== '' ? $tgl : NULL,
                    'no_hp'           => trim((string)$this->input->post('no_hp', TRUE)) ?: NULL,
                    'pendidikan'      => trim((string)$this->input->post('pendidikan', TRUE)) ?: NULL,
                    'sertifikasi'     => trim((string)$this->input->post('sertifikasi', TRUE)) ?: NULL,
                    'masa_bakti'      => trim((string)$this->input->post('masa_bakti', TRUE)) ?: NULL,
                    'alamat'          => trim((string)$this->input->post('alamat', TRUE)) ?: NULL,
                    'foto_path'       => $foto_path,
                    'is_active'       => $this->input->post('is_active') ? 1 : 0
                );
                if (!$item) {
                    $payload['created_by'] = (int)$this->current_user->id;
                }

                $this->Sdm_model->save($payload, $item ? (int)$item->id : NULL);
                $this->audit($item ? 'sdm_edit' : 'sdm_tambah', $nama . ' (' . $jabatan . ') - Masjid #' . $masjid_id);
                $this->session->set_flashdata('success', 'Data SDM "' . $nama . '" berhasil disimpan.');
                redirect('admin/sdm');
                return;
            }
        }

        $this->render_admin('admin/sdm/form', array(
            'active_menu'     => 'sdm',
            'page_title'      => ($item ? 'Edit ' : 'Tambah ') . 'Data SDM & Pengurus',
            'item'            => $item,
            'errors'          => $errors,
            'masjids'         => $this->Rumah_ibadah_model->get_dropdown_list($scope),
            'jabatan_options' => Sdm_model::jabatan_options()
        ));
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/sdm'); return; }
        $item = $this->Sdm_model->get_by_id((int)$id);
        $this->assert_record_in_scope($item, TRUE);

        $this->Sdm_model->delete((int)$id);
        $this->audit('sdm_hapus', 'Hapus SDM #' . (int)$id . ' (' . $item->nama_lengkap . ')');
        $this->session->set_flashdata('success', 'Data SDM "' . $item->nama_lengkap . '" berhasil dihapus.');
        redirect('admin/sdm');
    }

    public function export_excel()
    {
        $this->require_feature('sdm_export_excel');
        $scope = $this->get_scope();
        $filters = array(
            'rumah_ibadah_id' => ($this->current_user->role_slug === 'admin_masjid')
                ? (int)$this->current_user->rumah_ibadah_id
                : (int)$this->input->get('rumah_ibadah_id'),
            'jabatan' => trim((string)$this->input->get('jabatan', TRUE))
        );
        $rows = $this->Sdm_model->get_list($filters, $scope);
        $this->audit('sdm_export_excel', 'Export Excel SDM (' . count($rows) . ' baris)');

        $this->load->library('Xlsx_exporter');
        $headers = array('No', 'Masjid / Mushalla', 'nama_lengkap', 'jabatan', 'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'no_hp', 'pendidikan', 'sertifikasi', 'masa_bakti', 'alamat');
        $data = array();
        foreach ($rows as $i => $r) {
            $data[] = array(
                $i + 1, $r->masjid_nama, $r->nama_lengkap, $r->jabatan,
                $r->nik ?: '', $r->jenis_kelamin, $r->tempat_lahir ?: '', $r->tanggal_lahir ?: '',
                $r->no_hp ?: '', $r->pendidikan ?: '', $r->sertifikasi ?: '', $r->masa_bakti ?: '', $r->alamat ?: ''
            );
        }
        $this->xlsx_exporter->download(
            'Data-SDM-Pengurus-Marbot-DMI-Kalteng-' . date('Ymd') . '.xlsx',
            'DATA SDM, PENGURUS & MARBOT MASJID - PW DMI PROV KALTENG',
            'Diekspor ' . format_tanggal_indo(date('Y-m-d H:i:s'), TRUE) . ' oleh ' . $this->current_user->nama_lengkap,
            $headers, $data
        );
    }

    public function export_csv()
    {
        $this->require_feature('sdm_export_excel');
        $scope = $this->get_scope();
        $filters = array(
            'rumah_ibadah_id' => ($this->current_user->role_slug === 'admin_masjid')
                ? (int)$this->current_user->rumah_ibadah_id
                : (int)$this->input->get('rumah_ibadah_id'),
            'jabatan' => trim((string)$this->input->get('jabatan', TRUE))
        );
        $rows = $this->Sdm_model->get_list($filters, $scope);
        $this->audit('sdm_export_csv', 'Export CSV SDM (' . count($rows) . ' baris)');

        if (ob_get_length()) @ob_end_clean();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="Data-SDM-Pengurus-Marbot-DMI-Kalteng-' . date('Ymd') . '.csv"');
        header('X-Content-Type-Options: nosniff');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, array('nama_lengkap', 'jabatan', 'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'no_hp', 'pendidikan', 'sertifikasi', 'masa_bakti', 'alamat', 'masjid'));
        $safe = function ($v) {
            $v = (string)$v;
            return (strlen($v) && in_array($v[0], array('=', '+', '-', '@', "\t", "\r"), TRUE)) ? "'" . $v : $v;
        };
        foreach ($rows as $r) {
            fputcsv($out, array(
                $safe($r->nama_lengkap), $r->jabatan, $safe($r->nik), $r->jenis_kelamin,
                $safe($r->tempat_lahir), $r->tanggal_lahir, $safe($r->no_hp),
                $safe($r->pendidikan), $safe($r->sertifikasi), $safe($r->masa_bakti),
                $safe($r->alamat), $safe($r->masjid_nama)
            ));
        }
        fclose($out);
        exit;
    }

    public function template_excel()
    {
        $this->require_feature('sdm_import_excel');
        $this->load->library('Xlsx_exporter');
        $headers = array('nama_lengkap', 'jabatan', 'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'no_hp', 'pendidikan', 'sertifikasi', 'masa_bakti', 'alamat');
        $sample = array(
            array('H. Ahmad Syarifuddin', 'Ketua Takmir', '6271031205750001', 'L', 'Palangka Raya', '1975-05-12', '081251001122', 'S1 Pendidikan Islam', 'Pelatihan Manajemen Masjid DMI', '2025-2030', 'Jl. G. Obos No. 10, Palangka Raya'),
            array('Ust. Muhammad Hakim', 'Imam Tetap', '6271032008840002', 'L', 'Kuala Kapuas', '1984-08-20', '081349003344', 'S1 Ilmu Al-Quran', 'Hafidz & Imam Rawatib', '2025-2030', 'Jl. Menteng VII, Palangka Raya'),
            array('Ust. Ahmad Fauzi', 'Imam Pengganti', '6271031507880009', 'L', 'Palangka Raya', '1988-07-15', '081349009911', 'S1 Pendidikan Islam', 'Imam Badal Masjid', '2025-2030', 'Jl. Rajawali IV, Palangka Raya'),
            array('Bpk. Supriadi', 'Marbot / Kaum', '6271030403800003', 'L', 'Pulang Pisau', '1980-03-04', '085249005566', 'SMA', 'Pelatihan Marbot PW DMI Kalteng', '2025-2030', 'Rumah Dinas Marbot Masjid')
        );
        $this->xlsx_exporter->download(
            'Template-Import-Pengurus-Marbot-PW-DMI-Kalteng.xlsx',
            'TEMPLATE IMPOR DATA PENGURUS & MARBOT MASJID - PW DMI PROV KALTENG',
            'Jabatan valid: Ketua Takmir | Sekretaris | Bendahara | Pengurus | Imam Tetap | Imam Pengganti | Khatib | Muadzin | Marbot / Kaum | Guru Mengaji / TPQ | Remaja Masjid (Tanggal: YYYY-MM-DD)',
            $headers, $sample
        );
    }

    public function template_csv()
    {
        $this->require_feature('sdm_import_excel');
        if (ob_get_length()) @ob_end_clean();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="Template-Import-SDM-PW-DMI-Kalteng.csv"');
        header('X-Content-Type-Options: nosniff');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, array('nama_lengkap', 'jabatan', 'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'no_hp', 'pendidikan', 'sertifikasi', 'masa_bakti', 'alamat'));
        fputcsv($out, array('H. Ahmad Syarifuddin', 'Ketua Takmir', '6271031205750001', 'L', 'Palangka Raya', '1975-05-12', '081251001122', 'S1 Pendidikan Islam', 'Manajemen Masjid DMI', '2025-2030', 'Jl. G. Obos No. 10, Palangka Raya'));
        fputcsv($out, array('Ust. Muhammad Hakim', 'Imam Tetap', '6271032008840002', 'L', 'Kuala Kapuas', '1984-08-20', '081349003344', 'S1 Ilmu Al-Quran', 'Imam Rawatib', '2025-2030', 'Jl. Menteng VII, Palangka Raya'));
        fputcsv($out, array('Ust. Ahmad Fauzi', 'Imam Pengganti', '6271031507880009', 'L', 'Palangka Raya', '1988-07-15', '081349009911', 'S1 Pendidikan Islam', 'Imam Badal', '2025-2030', 'Jl. Rajawali IV, Palangka Raya'));
        fputcsv($out, array('Bpk. Supriadi', 'Marbot / Kaum', '6271030403800003', 'L', 'Pulang Pisau', '1980-03-04', '085249005566', 'SMA', 'Pelatihan Marbot PW DMI Kalteng', '2025-2030', 'Rumah Dinas Marbot Masjid'));
        fclose($out);
        exit;
    }

    public function import()
    {
        $this->require_feature('sdm_import_excel');
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/sdm'); return; }

        $masjid_id = ($this->current_user->role_slug === 'admin_masjid')
            ? (int)$this->current_user->rumah_ibadah_id
            : (int)$this->input->post('rumah_ibadah_id');

        if ($masjid_id <= 0) {
            $this->session->set_flashdata('error', 'Pilih Masjid/Mushalla tujuan impor terlebih dahulu.');
            redirect('admin/sdm');
            return;
        }
        if (empty($_FILES['file_import']['name']) || $_FILES['file_import']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata('error', 'Pilih berkas Excel (.xlsx) atau CSV (.csv) untuk diimpor.');
            redirect('admin/sdm');
            return;
        }
        if ((int)$_FILES['file_import']['size'] > 512000) {
            $this->session->set_flashdata('error', 'Ukuran file impor melebihi batas maksimal 500 KB.');
            redirect('admin/sdm');
            return;
        }

        $ext = strtolower(pathinfo($_FILES['file_import']['name'], PATHINFO_EXTENSION));
        $this->load->library('Xlsx_reader');
        $err = '';
        $rows = $this->xlsx_reader->read_rows($_FILES['file_import']['tmp_name'], $ext, $err);
        if ($rows === FALSE) {
            $this->session->set_flashdata('error', $err);
            redirect('admin/sdm');
            return;
        }

        $res = $this->Sdm_model->bulk_import($masjid_id, $rows, (int)$this->current_user->id);
        if (!empty($res['errors'])) {
            $this->session->set_flashdata('error', implode(' ', $res['errors']));
        } else {
            $this->audit('sdm_import', 'Import SDM Masjid #' . $masjid_id . ': +' . $res['inserted'] . ' baru, ~' . $res['updated'] . ' diperbarui');
            $this->session->set_flashdata('success', 'Impor SDM selesai! ' . $res['inserted'] . ' data baru ditambahkan, ' . $res['updated'] . ' data diperbarui, ' . $res['skipped'] . ' baris dilewati.');
        }
        redirect('admin/sdm');
    }
}
