<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Kalkulator & Distribusi Zakat / Kurban + Cetak Kupon Antrean QR Code
 */
class Zakat_kurban extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $this->require_feature('zakat_kurban');
        $this->load->model('Takmir_ops_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $scope  = $this->get_scope();
        $is_msj = ($this->current_user->role_slug === 'admin_masjid');
        $tipe   = trim((string)$this->input->get('tipe', TRUE));
        $items  = $this->Takmir_ops_model->list_kampanye($scope, $tipe);

        $this->render_admin('admin/zakat_kurban/index', array(
            'active_menu' => 'zakat_kurban',
            'page_title'  => 'Kalkulator & Distribusi Zakat / Kurban + QR Kupon',
            'items'       => $items,
            'filter_tipe' => $tipe,
            'masjids'     => !$is_msj ? $this->Rumah_ibadah_model->get_dropdown_list($scope) : array()
        ));
    }

    public function kampanye_simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/zakat-kurban'); return; }
        $is_msj = ($this->current_user->role_slug === 'admin_masjid');
        $mid    = $is_msj ? (int)$this->current_user->rumah_ibadah_id : (int)$this->input->post('rumah_ibadah_id');
        $masjid = $this->Rumah_ibadah_model->get_detail($mid, FALSE);
        if (!$masjid) {
            $this->session->set_flashdata('error', 'Masjid / Mushalla wajib dipilih.');
            redirect('admin/zakat-kurban');
            return;
        }
        $this->assert_record_in_scope($masjid, FALSE);

        $tipe  = trim((string)$this->input->post('tipe', TRUE));
        if (!in_array($tipe, array('zakat_fitrah', 'zakat_mal', 'kurban'), TRUE)) $tipe = 'zakat_fitrah';
        $judul = trim((string)$this->input->post('judul', TRUE));
        if ($judul === '') {
            $this->session->set_flashdata('error', 'Judul kegiatan / kampanye wajib diisi.');
            redirect('admin/zakat-kurban');
            return;
        }
        $tgl = trim((string)$this->input->post('tanggal_pelaksanaan', TRUE));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl)) $tgl = date('Y-m-d');

        $new_id = $this->Takmir_ops_model->save_kampanye(array(
            'rumah_ibadah_id'     => $mid,
            'tipe'                => $tipe,
            'judul'               => mb_substr($judul, 0, 180),
            'tahun_hijriah'       => trim((string)$this->input->post('tahun_hijriah', TRUE)) ?: '1448 H',
            'tanggal_pelaksanaan' => $tgl,
            'harga_beras_per_kg'  => max(1000, (float)$this->input->post('harga_beras_per_kg') ?: 15000),
            'berat_fitrah_kg'     => max(2.0, (float)$this->input->post('berat_fitrah_kg') ?: 2.5),
            'jumlah_rt'           => max(1, (int)$this->input->post('jumlah_rt') ?: 4),
            'tampil_publik'       => $this->input->post('tampil_publik') ? 1 : 0,
            'catatan'             => trim((string)$this->input->post('catatan', TRUE)) ?: NULL,
            'created_by'          => (int)$this->current_user->id
        ));

        $this->audit('zakat_kurban_kampanye', 'Buat kampanye #' . $new_id . ' (' . $tipe . '): ' . $judul);
        $this->session->set_flashdata('success', 'Program "' . $judul . '" berhasil dibuat. Silakan catat muzakki/mudhohi & cetak kupon QR.');
        redirect('admin/zakat-kurban/detail/' . $new_id);
    }

    public function kampanye_hapus($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/zakat-kurban'); return; }
        $row = $this->Takmir_ops_model->get_kampanye((int)$id);
        $this->assert_record_in_scope($row, TRUE);
        $this->Takmir_ops_model->delete_kampanye((int)$id);
        $this->session->set_flashdata('success', 'Program zakat/kurban berhasil dihapus.');
        redirect('admin/zakat-kurban');
    }

    public function detail($id)
    {
        $kamp = $this->Takmir_ops_model->get_kampanye((int)$id);
        $this->assert_record_in_scope($kamp, TRUE);

        $donaturs   = $this->Takmir_ops_model->list_donatur((int)$id);
        $distribusi = $this->Takmir_ops_model->list_distribusi((int)$id);

        $tot_jiwa = 0; $tot_kg = 0.0; $tot_rp = 0.0; $tot_sapi = 0; $tot_kambing = 0;
        foreach ($donaturs as $d) {
            $tot_jiwa += (int)$d->jumlah_jiwa;
            $tot_kg   += (float)$d->berat_kg;
            $tot_rp   += (float)$d->nominal_rp;
            if ($d->jenis_hewan === 'Sapi') $tot_sapi++;
            if ($d->jenis_hewan === 'Kambing' || $d->jenis_hewan === 'Domba') $tot_kambing++;
        }
        $rt_count = max(1, (int)$kamp->jumlah_rt);
        $jatah_per_rt_kg = round($tot_kg / $rt_count, 2);
        $jatah_per_rt_rp = round($tot_rp / $rt_count, 0);

        $this->render_admin('admin/zakat_kurban/detail', array(
            'active_menu' => 'zakat_kurban',
            'page_title'  => $kamp->judul,
            'kamp'        => $kamp,
            'donaturs'    => $donaturs,
            'distribusi'  => $distribusi,
            'rekap'       => array(
                'tot_jiwa'        => $tot_jiwa,
                'tot_kg'          => $tot_kg,
                'tot_rp'          => $tot_rp,
                'tot_sapi'        => $tot_sapi,
                'tot_kambing'     => $tot_kambing,
                'jatah_per_rt_kg' => $jatah_per_rt_kg,
                'jatah_per_rt_rp' => $jatah_per_rt_rp
            )
        ));
    }

    public function donatur_simpan($kampanye_id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/zakat-kurban'); return; }
        $kamp = $this->Takmir_ops_model->get_kampanye((int)$kampanye_id);
        $this->assert_record_in_scope($kamp, TRUE);

        $nama  = trim((string)$this->input->post('nama', TRUE));
        if ($nama === '') {
            $this->session->set_flashdata('error', 'Nama muzakki / mudhohi wajib diisi.');
            redirect('admin/zakat-kurban/detail/' . (int)$kampanye_id);
            return;
        }
        $jiwa  = max(1, (int)$this->input->post('jumlah_jiwa'));
        $jenis = trim((string)$this->input->post('jenis_hewan', TRUE)) ?: 'Beras';
        $kg    = (float)$this->input->post('berat_kg');
        $rp    = (float)preg_replace('/[^\d.]/', '', (string)$this->input->post('nominal_rp'));

        // Hitung otomatis bila dikosongkan
        if ($kamp->tipe === 'zakat_fitrah') {
            if ($jenis === 'Beras' && $kg <= 0) $kg = $jiwa * (float)$kamp->berat_fitrah_kg;
            if ($jenis === 'Uang' && $rp <= 0)  $rp = $jiwa * (float)$kamp->berat_fitrah_kg * (float)$kamp->harga_beras_per_kg;
        } elseif ($kamp->tipe === 'kurban' && $kg <= 0) {
            if ($jenis === 'Sapi') $kg = 75.0; // estimasi daging bersih 1 ekor sapi / kolektif 7 orang
            elseif ($jenis === 'Kambing' || $jenis === 'Domba') $kg = 12.0;
        }

        $this->Takmir_ops_model->save_donatur(array(
            'kampanye_id'     => (int)$kampanye_id,
            'rumah_ibadah_id' => (int)$kamp->rumah_ibadah_id,
            'nama'            => mb_substr($nama, 0, 150),
            'no_hp'           => trim((string)$this->input->post('no_hp', TRUE)) ?: NULL,
            'rt_rw'           => trim((string)$this->input->post('rt_rw', TRUE)) ?: NULL,
            'jumlah_jiwa'     => $jiwa,
            'jenis_hewan'     => mb_substr($jenis, 0, 40),
            'berat_kg'        => $kg,
            'nominal_rp'      => $rp,
            'keterangan'      => trim((string)$this->input->post('keterangan', TRUE)) ?: NULL
        ));

        $this->session->set_flashdata('success', 'Data muzakki/mudhohi "' . $nama . '" berhasil dicatat.');
        redirect('admin/zakat-kurban/detail/' . (int)$kampanye_id);
    }

    public function donatur_hapus($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/zakat-kurban'); return; }
        $row = $this->Takmir_ops_model->get_donatur((int)$id);
        $this->assert_record_in_scope($row, TRUE);
        $kid = (int)$row->kampanye_id;
        $this->Takmir_ops_model->delete_donatur((int)$id);
        $this->session->set_flashdata('success', 'Data muzakki/mudhohi dihapus.');
        redirect('admin/zakat-kurban/detail/' . $kid);
    }

    public function distribusi_simpan($kampanye_id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/zakat-kurban'); return; }
        $kamp = $this->Takmir_ops_model->get_kampanye((int)$kampanye_id);
        $this->assert_record_in_scope($kamp, TRUE);

        $nama = trim((string)$this->input->post('nama_penerima', TRUE));
        $jml_batch = max(1, min(50, (int)$this->input->post('jumlah_kupon_batch')));
        $rt   = trim((string)$this->input->post('rt_rw', TRUE)) ?: 'RT 01';
        $kat  = trim((string)$this->input->post('kategori_mustahik', TRUE)) ?: 'Warga Umum';
        $pkt  = trim((string)$this->input->post('jatah_paket', TRUE)) ?: ($kamp->tipe === 'kurban' ? '1 Paket Daging' : '1 Paket Zakat');

        for ($i = 1; $i <= $jml_batch; $i++) {
            $lbl_nama = ($nama !== '') ? ($jml_batch > 1 ? ($nama . ' #' . $i) : $nama) : ('Penerima ' . $rt . ' #' . $i);
            $kode = 'KPN-' . (int)$kampanye_id . '-' . strtoupper(bin2hex(random_bytes(3)));
            $this->Takmir_ops_model->save_distribusi(array(
                'kampanye_id'       => (int)$kampanye_id,
                'rumah_ibadah_id'   => (int)$kamp->rumah_ibadah_id,
                'kode_kupon'        => $kode,
                'nama_penerima'     => mb_substr($lbl_nama, 0, 150),
                'rt_rw'             => mb_substr($rt, 0, 40),
                'kategori_mustahik' => mb_substr($kat, 0, 50),
                'jatah_paket'       => mb_substr($pkt, 0, 80),
                'status_ambil'      => 'belum'
            ));
        }

        $this->session->set_flashdata('success', $jml_batch . ' kupon antrean QR berhasil dibuat.');
        redirect('admin/zakat-kurban/detail/' . (int)$kampanye_id . '#secDistribusi');
    }

    public function distribusi_ambil($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/zakat-kurban'); return; }
        $row = $this->Takmir_ops_model->get_distribusi((int)$id);
        $this->assert_record_in_scope($row, TRUE);
        $this->Takmir_ops_model->toggle_ambil_distribusi((int)$id);
        redirect('admin/zakat-kurban/detail/' . (int)$row->kampanye_id . '#secDistribusi');
    }

    public function distribusi_hapus($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/zakat-kurban'); return; }
        $row = $this->Takmir_ops_model->get_distribusi((int)$id);
        $this->assert_record_in_scope($row, TRUE);
        $kid = (int)$row->kampanye_id;
        $this->Takmir_ops_model->delete_distribusi((int)$id);
        redirect('admin/zakat-kurban/detail/' . $kid . '#secDistribusi');
    }

    public function kupon($kampanye_id)
    {
        $kamp = $this->Takmir_ops_model->get_kampanye((int)$kampanye_id);
        $this->assert_record_in_scope($kamp, TRUE);
        $distribusi = $this->Takmir_ops_model->list_distribusi((int)$kampanye_id);

        $this->load->view('admin/zakat_kurban/kupon_print', array(
            'kamp'       => $kamp,
            'distribusi' => $distribusi,
            'logo_dmi'   => logo_dmi_url()
        ));
    }
}
