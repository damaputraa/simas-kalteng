<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Verifikasi Final Profil Masjid & Mushalla — Admin Prov. (PW DMI) & Dewaman
 * Aturan Kunci Final:
 * - Jika sudah DISETUJUI -> terkunci permanen, tidak dapat diubah menjadi DITOLAK.
 * - Jika sudah DITOLAK   -> terkunci permanen, tidak dapat diubah menjadi DISETUJUI.
 */
class Verifikasi extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles('super_admin');
        $this->require_feature('verifikasi');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $status = $this->input->get('status', TRUE);
        if (!in_array($status, array('menunggu', 'disetujui', 'ditolak'), TRUE)) {
            $status = 'menunggu';
        }
        $scope = $this->get_scope();

        $this->render_admin('admin/verifikasi/index', array(
            'active_menu' => 'verifikasi',
            'page_title'  => 'Verifikasi Profil Masjid',
            'status_tab'  => $status,
            'stats'       => $this->Rumah_ibadah_model->get_summary_stats($scope, FALSE),
            'items'       => $this->Rumah_ibadah_model->get_verification_queue($scope, $status)
        ));
    }

    public function review($id)
    {
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        if (!$record) { show_404(); return; }

        $this->render_admin('admin/verifikasi/review', array(
            'active_menu' => 'verifikasi',
            'page_title'  => 'Tinjau Verifikasi: ' . $record->nama,
            'record'      => $record
        ));
    }

    public function process($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { show_error('Metode tidak diizinkan.', 405); return; }
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        if (!$record) { show_404(); return; }

        // KUNCI FINAL VERIFIKASI: Jika sudah disetujui atau ditolak, tidak bisa diubah lagi!
        if ($record->status_verifikasi === 'disetujui') {
            $this->session->set_flashdata('error', 'Data profil "' . $record->nama . '" sudah TERVERIFIKASI dan terkunci. Status tidak dapat diubah menjadi Ditolak.');
            redirect('admin/verifikasi/tinjau/' . (int)$record->id);
            return;
        }
        if ($record->status_verifikasi === 'ditolak') {
            $this->session->set_flashdata('error', 'Data profil "' . $record->nama . '" sudah DITOLAK dan terkunci. Status tidak dapat diubah menjadi Terverifikasi.');
            redirect('admin/verifikasi/tinjau/' . (int)$record->id);
            return;
        }

        $decision = $this->input->post('decision', TRUE);
        $catatan  = trim((string)$this->input->post('catatan', TRUE));

        if (!in_array($decision, array('setujui', 'tolak'), TRUE)) {
            $this->session->set_flashdata('error', 'Keputusan verifikasi tidak valid.');
            redirect('admin/verifikasi/tinjau/' . (int)$record->id);
            return;
        }
        if ($decision === 'tolak' && $catatan === '') {
            $this->session->set_flashdata('error', 'Catatan alasan penolakan wajib diisi.');
            redirect('admin/verifikasi/tinjau/' . (int)$record->id);
            return;
        }

        $objek_verif = 'Verifikasi Profil & Legalitas (Identitas, Wilayah, Koordinat, Fisik & Fasilitas)';
        $full_note = ($catatan !== '')
            ? ($objek_verif . ' — ' . $catatan)
            : ($objek_verif . ' — Disetujui oleh Admin Prov. (PW DMI).');

        $this->Rumah_ibadah_model->verify((int)$record->id, $decision, $full_note, (int)$this->current_user->id);
        $this->audit('verifikasi_' . $decision, 'Masjid #' . (int)$record->id . ' (' . $record->nama . '): ' . $full_note);

        $label = ($decision === 'setujui') ? 'TERVERIFIKASI, dipublikasikan, dan dikunci' : 'DITOLAK dan dikunci';
        $this->session->set_flashdata('success', 'Profil "' . $record->nama . '" berhasil ' . $label . '.');
        redirect('admin/rumah-ibadah#secVerifikasi');
    }
}
