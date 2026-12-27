<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pembuatan Link & Instruksi Khusus Akun Pengurus Masjid
 * Akses: Admin Kab/Kota (PD DMI — khusus wilayahnya) & Admin Prov. (PW DMI) / Dewaman.
 * Syarat wajib: Masjid/Mushalla harus sudah terdaftar terlebih dahulu di database aplikasi.
 */
class Undangan_akun extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('admin_kabkota', 'super_admin'));
        $this->require_feature('undangan_akun');
        $this->load->model('Undangan_akun_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $scope = $this->get_scope();
        $pre_mid = (int)$this->input->get('rumah_ibadah_id');
        $unverified_notice = NULL;
        if ($pre_mid > 0) {
            $pre_row = $this->Rumah_ibadah_model->get_detail($pre_mid, FALSE);
            if ($pre_row && $pre_row->status_verifikasi !== 'disetujui') {
                $unverified_notice = 'Masjid/Mushalla "' . $pre_row->nama . '" masih berstatus '
                    . ($pre_row->status_verifikasi === 'ditolak' ? 'Ditolak' : 'Menunggu Verifikasi Admin Provinsi')
                    . ', sehingga belum dapat dibuatkan link akun pengurus.';
                $pre_mid = 0;
            }
        }

        $new_invite_id = (int)$this->session->flashdata('new_invite_id');
        $new_invite = NULL;
        if ($new_invite_id > 0) {
            $tmp = $this->Undangan_akun_model->get_by_id($new_invite_id);
            if ($tmp) {
                $new_invite = $this->Undangan_akun_model->get_by_token($tmp->token);
            }
        }

        // Hitung jumlah akun Admin Masjid yang sudah ada per Masjid (batas maksimal 2 akun per Masjid/Mushalla)
        $taken_map = array();
        $rows_taken = $this->db->select('rumah_ibadah_id, username')->from('users')->where('role_id', 3)->where('rumah_ibadah_id IS NOT NULL', NULL, FALSE)->get()->result();
        foreach ($rows_taken as $tr) {
            $mid_k = (int)$tr->rumah_ibadah_id;
            if (!isset($taken_map[$mid_k])) $taken_map[$mid_k] = array();
            $taken_map[$mid_k][] = $tr->username;
        }

        // Hanya Masjid/Mushalla yang SUDAH TERVERIFIKASI Admin Prov. yang boleh dibuatkan link akun pengurus
        $verified_masjids = $this->Rumah_ibadah_model->get_verified_dropdown_list($scope);
        $pending_masjid_count = $this->Rumah_ibadah_model->count_pending($scope);

        $this->render_admin('admin/undangan_akun/index', array(
            'active_menu'          => 'undangan_akun',
            'page_title'           => 'Buat Link & Instruksi Akun Pengurus Masjid',
            'items'                => $this->Undangan_akun_model->list_by_scope($scope),
            'masjids'              => $verified_masjids,
            'pending_masjid_count' => $pending_masjid_count,
            'unverified_notice'    => $unverified_notice,
            'taken_masjids'        => $taken_map,
            'pre_mid'              => $pre_mid,
            'new_invite'           => $new_invite
        ));
    }

    public function buat()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/undangan-akun');
            return;
        }

        $masjid_id = (int)$this->input->post('rumah_ibadah_id');
        $nama_pen  = trim((string)$this->input->post('nama_penerima', TRUE));
        $hp_pen    = trim((string)$this->input->post('no_hp_penerima', TRUE));
        $hari      = max(1, min(30, (int)$this->input->post('masa_berlaku_hari') ?: 7));
        $instruksi = trim((string)$this->input->post('instruksi', TRUE));

        if ($masjid_id <= 0) {
            $this->session->set_flashdata('error', 'Pilih Masjid/Mushalla yang sudah terdaftar terlebih dahulu.');
            redirect('admin/undangan-akun');
            return;
        }

        $msj = $this->Rumah_ibadah_model->get_detail($masjid_id, FALSE);
        if (!$msj) {
            $this->session->set_flashdata('error', 'Masjid/Mushalla tidak ditemukan di database. Daftarkan data masjid terlebih dahulu di menu Masjid & Mushalla.');
            redirect('admin/undangan-akun');
            return;
        }
        $this->assert_record_in_scope($msj, FALSE);

        // Syarat wajib: Masjid/Mushalla harus SUDAH TERVERIFIKASI oleh Admin Prov. (PW DMI) terlebih dahulu
        if ($msj->status_verifikasi !== 'disetujui') {
            $st_lbl = ($msj->status_verifikasi === 'ditolak') ? 'Ditolak' : 'Menunggu Verifikasi';
            $this->session->set_flashdata(
                'error',
                'Masjid/Mushalla "' . $msj->nama . '" masih berstatus ' . $st_lbl . ' oleh Admin Prov. (PW DMI). Link akun pengurus baru dapat dibuat setelah data masjid diverifikasi (Terverifikasi) oleh Admin Provinsi.'
            );
            redirect('admin/undangan-akun');
            return;
        }

        // Batas ketat: 1 Masjid/Mushalla maksimal 2 akun Admin Pengurus Masjid
        $existing_cnt = (int)$this->db->where('rumah_ibadah_id', (int)$msj->id)->where('role_id', 3)->count_all_results('users');
        if ($existing_cnt >= 2) {
            $this->session->set_flashdata('error', 'Masjid/Mushalla "' . $msj->nama . '" sudah mencapai batas maksimal 2 akun Admin Masjid. Tidak dapat membuat link tambahan.');
            redirect('admin/undangan-akun');
            return;
        }

        if ($instruksi === '') {
            $instruksi = "Assalamu'alaikum Warahmatullahi Wabarakatuh.\n\n"
                . "Berikut tautan resmi pembuatan akun Pengurus (Admin Masjid) untuk " . $msj->nama . " (" . $msj->kode_registrasi . ").\n"
                . "Langkah aktivasi:\n"
                . "1. Pastikan nama Masjid/Mushalla yang tampil sudah sesuai.\n"
                . "2. Isi Nama Lengkap, Username, Email, Nomor HP, dan buat Password yang kuat (min. 8 karakter dengan huruf besar, huruf kecil, dan angka).\n"
                . "3. Setelah selesai, masuk ke Panel Admin Masjid untuk melengkapi data bangunan masjid/mushalla, pengurus/marbot, buku kas, jadwal kegiatan, dan data lainnya.";
        }

        $token = bin2hex(random_bytes(20));
        $expires_at = date('Y-m-d H:i:s', time() + ($hari * 86400));

        $id = $this->Undangan_akun_model->create(array(
            'token'             => $token,
            'rumah_ibadah_id'   => (int)$msj->id,
            'kabupaten_kota_id' => (int)$msj->kabupaten_kota_id,
            'nama_penerima'     => $nama_pen !== '' ? mb_substr($nama_pen, 0, 120) : ($msj->nama_ketua_takmir ?: NULL),
            'no_hp_penerima'    => $hp_pen !== '' ? mb_substr($hp_pen, 0, 30) : ($msj->no_telp ?: NULL),
            'instruksi'         => $instruksi,
            'status'            => 'aktif',
            'expires_at'        => $expires_at,
            'created_by'        => (int)$this->current_user->id
        ));

        $this->audit('undangan_akun_buat', 'Buat link akun pengurus untuk ' . $msj->nama . ' (#' . (int)$msj->id . ')');
        $this->session->set_flashdata('new_invite_id', $id);
        $this->session->set_flashdata('success', 'Link & instruksi pembuatan akun Pengurus Masjid berhasil dibuat! Silakan salin atau kirim via WhatsApp.');
        redirect('admin/undangan-akun');
    }

    public function cabut($id)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/undangan-akun');
            return;
        }
        $inv = $this->Undangan_akun_model->get_by_id((int)$id);
        if (!$inv) {
            show_404();
            return;
        }
        $this->assert_record_in_scope($inv, TRUE);

        $this->Undangan_akun_model->revoke((int)$inv->id);
        $this->audit('undangan_akun_cabut', 'Cabut link undangan #' . (int)$inv->id);
        $this->session->set_flashdata('success', 'Tautan undangan berhasil dicabut dan tidak dapat digunakan lagi.');
        redirect('admin/undangan-akun');
    }
}
