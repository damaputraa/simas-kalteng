<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Manajemen Pengajuan, Berkas, Template Google Drive & LPJ — Alur Berjenjang:
 * - admin_masjid  : Ajukan pengajuan + multi-berkas (masuk PD DMI Kab/Kota), kirim revisi, unggah LPJ, unduh format Google Drive.
 * - admin_kabkota : Notifikasi pengajuan baru, periksa/minta revisi/teruskan ke Provinsi, unggah LPJ wilayah, unduh format Google Drive setelah Provinsi mengunggah.
 * - super_admin / dewaman (Admin Prov. PW DMI): Kelola link Google Drive format pengajuan & LPJ, tinjau/minta revisi/setujui/cairkan/verifikasi LPJ (TIDAK unggah LPJ).
 */
class Pengajuan extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_feature('pengajuan');
        $this->load->model('Pengajuan_model');
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Wilayah_model');
    }

    public function index()
    {
        $role     = $this->current_user->role_slug;
        $is_prov  = is_prov_admin($role);
        $status   = trim((string)$this->input->get('status', TRUE));
        $kategori = trim((string)$this->input->get('kategori', TRUE));
        $scope    = $this->get_scope();

        $stage = trim((string)$this->input->get('tahap', TRUE));
        if ($is_prov) {
            if (!in_array($stage, array('provinsi', 'kabkota', 'semua'), TRUE)) {
                $stage = ($status !== '') ? 'semua' : 'provinsi';
            }
        } elseif ($role === 'admin_kabkota') {
            if (!in_array($stage, array('kabkota', 'provinsi', 'semua'), TRUE)) {
                $stage = 'semua';
            }
        } else {
            $stage = 'semua';
        }

        $overdue_lpj = ($role === 'admin_masjid')
            ? $this->Pengajuan_model->has_overdue_lpj((int)$this->current_user->rumah_ibadah_id)
            : FALSE;

        $stage_counts = $this->Pengajuan_model->get_stage_counts($scope);
        $templates_all = $this->Pengajuan_model->list_templates('', TRUE);
        $tpl_pengajuan = array();
        $tpl_lpj       = array();
        foreach ($templates_all as $t) {
            if ($t->jenis_dokumen === 'format_lpj') $tpl_lpj[] = $t;
            else $tpl_pengajuan[] = $t;
        }

        $page_title = ($role === 'admin_masjid')
            ? 'Pengajuan & LPJ Masjid Saya'
            : (($role === 'admin_kabkota')
                ? 'Pengajuan & Berkas Wilayah (Teruskan ke Provinsi)'
                : 'Pengajuan & Berkas Masuk Provinsi');

        $this->render_admin('admin/pengajuan/index', array(
            'active_menu'   => 'pengajuan',
            'page_title'    => $page_title,
            'items'         => $this->Pengajuan_model->list_admin($scope, $status, $kategori, ($stage === 'semua') ? '' : $stage),
            'categories'    => $this->Pengajuan_model->get_distinct_categories($scope),
            'status_map'    => Pengajuan_model::all_statuses(),
            'status'        => $status,
            'kategori'      => $kategori,
            'stage'         => $stage,
            'stage_counts'  => $stage_counts,
            'overdue_lpj'   => $overdue_lpj,
            'templates_all' => $templates_all,
            'tpl_pengajuan' => $tpl_pengajuan,
            'tpl_lpj'       => $tpl_lpj
        ));
    }

    /**
     * Halaman Khusus Format Pengajuan & Format LPJ (Google Drive):
     * - Admin Prov. / Dewaman: Upload & kelola link Google Drive sesuai kategori.
     * - Admin Kab/Kota & Admin Masjid: Tampil dan dapat diklik/diunduh setelah Provinsi mengunggah link.
     */
    public function format_dokumen()
    {
        $role    = $this->current_user->role_slug;
        $is_prov = is_prov_admin($role);
        $templates = $this->Pengajuan_model->list_templates('', TRUE);

        if (!$is_prov && empty($templates)) {
            $this->session->set_flashdata('error', 'Format Pengajuan & LPJ belum diunggah oleh Admin Prov. (PW DMI). Menu ini akan aktif setelah Provinsi menambahkan link Google Drive.');
            redirect('admin/pengajuan');
            return;
        }

        $tpl_pengajuan = array();
        $tpl_lpj       = array();
        foreach ($templates as $t) {
            if ($t->jenis_dokumen === 'format_lpj') $tpl_lpj[] = $t;
            else $tpl_pengajuan[] = $t;
        }

        $this->render_admin('admin/pengajuan/format_dokumen', array(
            'active_menu'   => 'format_dokumen',
            'page_title'    => $is_prov ? 'Kelola Link Template Google Drive (Format Pengajuan & LPJ)' : 'Unduh Format Pengajuan & Format LPJ',
            'tpl_pengajuan' => $tpl_pengajuan,
            'tpl_lpj'       => $tpl_lpj,
            'categories'    => Pengajuan_model::kategori_options()
        ));
    }

    /**
     * Unduh Template Standar Pengajuan Berkas (.doc / Word-kompatibel)
     * agar tombol "Unduh Template Pengajuan" pada form selalu siap dipakai.
     */
    public function download_template_default()
    {
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $filename = 'Template-Pengajuan-Berkas-PW-DMI-Kalteng.doc';
        $html = '<!doctype html><html><head><meta charset="utf-8"><style>'
            . 'body{font-family:Calibri,Arial,sans-serif;font-size:11pt;line-height:1.5;color:#111;}'
            . 'h2,h3{margin:0 0 6px 0;text-align:center;}'
            . 'hr{border:0;border-top:2px solid #005f54;margin:10px 0 16px 0;}'
            . 'table{width:100%;border-collapse:collapse;margin:10px 0;}'
            . 'td,th{border:1px solid #cbd5e1;padding:6px 8px;vertical-align:top;}'
            . '.noborder td{border:none;padding:3px 4px;}'
            . '</style></head><body>'
            . '<h2>TEMPLATE SURAT &amp; PROPOSAL PENGAJUAN BERKAS</h2>'
            . '<h3>PW DMI PROVINSI KALIMANTAN TENGAH</h3>'
            . '<p style="text-align:center;font-size:9.5pt;color:#444;margin:0;">Sekretariat: Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng), Palangka Raya 73111 &bull; Telp: 0536 123456</p>'
            . '<hr>'
            . '<table class="noborder">'
            . '<tr><td style="width:26%;">Nomor Surat</td><td>: ..... / DKM-..... / ..... / ' . date('Y') . '</td></tr>'
            . '<tr><td>Lampiran</td><td>: 1 (Satu) Berkas</td></tr>'
            . '<tr><td>Perihal</td><td>: <strong>Permohonan / Pengajuan ..............................</strong></td></tr>'
            . '</table>'
            . '<p>Kepada Yth.<br><strong>Ketua PD DMI Kabupaten/Kota ..............................</strong><br>Cq. <strong>Ketua PW DMI Provinsi Kalimantan Tengah</strong><br>di Tempat</p>'
            . '<p><em>Assalamu\'alaikum Warahmatullahi Wabarakatuh.</em></p>'
            . '<p>Dengan hormat, kami Pengurus Takmir Masjid/Mushalla di bawah ini mengajukan permohonan beserta kelengkapan berkas pendukung sebagai berikut:</p>'
            . '<table>'
            . '<tr><th style="width:35%;text-align:left;background:#f0faf9;">Nama Masjid / Mushalla</th><td>....................................................................</td></tr>'
            . '<tr><th style="text-align:left;background:#f0faf9;">Kode Registrasi DMI</th><td>DMI-62.xx-xxxx</td></tr>'
            . '<tr><th style="text-align:left;background:#f0faf9;">Alamat Lengkap &amp; Wilayah</th><td>Jl. ...................., Kel./Desa ...................., Kec. ...................., Kab./Kota ....................</td></tr>'
            . '<tr><th style="text-align:left;background:#f0faf9;">Kategori Pengajuan</th><td>[Bantuan Dana / Rehabilitasi / Akustik / Operasional / Lainnya]</td></tr>'
            . '<tr><th style="text-align:left;background:#f0faf9;">Estimasi Nominal (Jika Dana)</th><td>Rp ....................................</td></tr>'
            . '<tr><th style="text-align:left;background:#f0faf9;">Nama Ketua Takmir &amp; No. HP</th><td>.................................... / 08....................</td></tr>'
            . '</table>'
            . '<p><strong>I. Latar Belakang &amp; Tujuan Pengajuan</strong><br>(Uraikan latar belakang, kondisi terkini masjid/mushalla, serta manfaat kegiatan/bantuan bagi jamaah.)</p>'
            . '<p><strong>II. Rincian Kebutuhan / RAB Ringkas</strong></p>'
            . '<table><thead><tr style="background:#f0faf9;"><th style="width:8%;">No</th><th>Uraian Kebutuhan / Item</th><th style="width:18%;">Volume</th><th style="width:24%;">Estimasi Biaya (Rp)</th></tr></thead>'
            . '<tbody><tr><td>1</td><td>..............................................</td><td>...</td><td>Rp ...</td></tr>'
            . '<tr><td>2</td><td>..............................................</td><td>...</td><td>Rp ...</td></tr>'
            . '<tr><th colspan="3" style="text-align:right;">Total Estimasi</th><th>Rp ...</th></tr></tbody></table>'
            . '<p><strong>III. Daftar Lampiran Berkas Pendukung:</strong></p>'
            . '<ol><li>Fotokopi / Scan SK Kepengurusan Takmir yang masih berlaku.</li><li>Foto kondisi terkini Masjid / Mushalla (tampak depan &amp; bagian yang diajukan).</li><li>Dokumen pendukung lainnya (RAB lengkap / surat rekomendasi PD DMI).</li></ol>'
            . '<p>Demikian pengajuan ini kami sampaikan. Atas perhatian dan dukungan PW DMI Prov Kalteng serta PD DMI Kabupaten/Kota, kami ucapkan terima kasih.<br><em>Wassalamu\'alaikum Warahmatullahi Wabarakatuh.</em></p>'
            . '<table class="noborder" style="margin-top:24px;"><tr>'
            . '<td style="width:50%;text-align:center;">Mengetahui,<br><strong>Ketua Takmir Masjid / Mushalla</strong><br><br><br><br>( ........................................ )</td>'
            . '<td style="width:50%;text-align:center;">Palangka Raya, ........ ' . date('Y') . '<br><strong>Sekretaris / Pemohon</strong><br><br><br><br>( ........................................ )</td>'
            . '</tr></table></body></html>';

        if (ob_get_length()) { @ob_end_clean(); }
        header('Content-Type: application/msword; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('X-Content-Type-Options: nosniff');
        echo $html;
        exit;
    }

    public function template_simpan()
    {
        $this->require_roles('super_admin');
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/pengajuan/format-dokumen');
            return;
        }

        $id       = (int)$this->input->post('id');
        $jenis    = ($this->input->post('jenis_dokumen') === 'format_lpj') ? 'format_lpj' : 'format_pengajuan';
        $kat_sel  = trim((string)$this->input->post('kategori', TRUE));
        $kat_cus  = trim((string)$this->input->post('kategori_custom', TRUE));
        if ($kat_sel === '__lainnya__' || $kat_sel === 'Pengajuan Lainnya') {
            $kategori = $kat_cus;
        } else {
            $kategori = $kat_sel;
        }
        $judul    = trim((string)$this->input->post('judul', TRUE));
        $url      = trim((string)$this->input->post('gdrive_url', TRUE));
        $ket      = trim((string)$this->input->post('keterangan', TRUE));
        $redirect_to = ($this->input->post('redirect_to', TRUE) === 'pengajuan') ? 'admin/pengajuan' : 'admin/pengajuan/format-dokumen';

        if ($kategori === '' || $kategori === '__lainnya__' || mb_strlen($judul) < 3) {
            $this->session->set_flashdata('error', 'Kategori (atau isian kategori lainnya) dan judul template wajib diisi.');
            redirect($redirect_to);
            return;
        }
        if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('/^https?:\/\//i', $url)) {
            $this->session->set_flashdata('error', 'Tautan Google Drive tidak valid. Pastikan diawali https://drive.google.com/... atau https://docs.google.com/...');
            redirect($redirect_to);
            return;
        }

        $payload = array(
            'jenis_dokumen' => $jenis,
            'kategori'      => mb_substr($kategori, 0, 120),
            'judul'         => mb_substr($judul, 0, 180),
            'gdrive_url'    => mb_substr($url, 0, 500),
            'keterangan'    => $ket !== '' ? mb_substr($ket, 0, 300) : NULL,
            'is_active'     => 1
        );
        if ($id <= 0) {
            $payload['created_by'] = (int)$this->current_user->id;
        }

        $this->Pengajuan_model->save_template($payload, $id ?: NULL);
        $this->audit('template_gdrive_simpan', $jenis . ' [' . $kategori . ']: ' . $judul);
        $this->session->set_flashdata('success', 'Link template Google Drive berhasil disimpan dan kini dapat diunduh oleh Admin Kab/Kota & Admin Masjid.');
        redirect($redirect_to);
    }

    public function template_hapus($id)
    {
        $this->require_roles('super_admin');
        if ($this->input->method(TRUE) === 'POST') {
            $tpl = $this->Pengajuan_model->get_template((int)$id);
            if ($tpl) {
                $this->Pengajuan_model->delete_template((int)$id);
                $this->audit('template_gdrive_hapus', 'Hapus template #' . (int)$id . ' (' . $tpl->judul . ')');
                $this->session->set_flashdata('success', 'Template "' . $tpl->judul . '" berhasil dihapus.');
            }
        }
        $ref = $this->input->post('redirect_to', TRUE);
        redirect($ref === 'pengajuan' ? 'admin/pengajuan' : 'admin/pengajuan/format-dokumen');
    }

    public function tambah()
    {
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $role    = $this->current_user->role_slug;
        $is_prov = is_prov_admin($role);
        $scope   = $this->get_scope();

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
            $kat_sel  = trim((string)$this->input->post('kategori', TRUE));
            $kat_cus  = trim((string)$this->input->post('kategori_custom', TRUE));
            if ($kat_sel === '__lainnya__' || $kat_sel === 'Pengajuan Lainnya') {
                $kategori = $kat_cus;
            } else {
                $kategori = $kat_sel;
            }
            $judul    = trim((string)$this->input->post('judul', TRUE));
            $uraian   = trim((string)$this->input->post('uraian', TRUE));
            $nominal  = (float)preg_replace('/[^\d.]/', '', (string)$this->input->post('nominal_diajukan'));
            if (Pengajuan_model::is_registrasi_kategori($kategori, $judul)) {
                $nominal = 0;
            }
            $hp       = trim((string)$this->input->post('pemohon_hp', TRUE));

            if ($kategori === '' || $kategori === '__lainnya__') $errors[] = 'Kategori pengajuan wajib dipilih atau diketik manual pada kolom Kategori Lainnya.';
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
                // Admin Masjid -> masuk ke PD DMI Kab/Kota ('diajukan'); Admin Kab/Kota & Prov -> langsung masuk Provinsi ('diteruskan_provinsi')
                $initial_status = ($role === 'admin_masjid') ? 'diajukan' : 'diteruskan_provinsi';

                $payload = array(
                    'kode_tiket'         => $kode,
                    'rumah_ibadah_id'    => (int)$ref->id,
                    'kabupaten_kota_id'  => (int)$ref->kabupaten_kota_id,
                    'kecamatan_id'       => (int)$ref->kecamatan_id,
                    'kelurahan_id'       => (int)$ref->kelurahan_id,
                    'kategori'           => mb_substr($kategori, 0, 120),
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
                    $payload['catatan_kabkota']    = 'Diajukan & diverifikasi langsung oleh PD DMI ' . $this->current_user->kabupaten_nama . ' untuk diteruskan ke Admin Prov. (PW DMI).';
                    $payload['kabkota_handled_by'] = (int)$this->current_user->id;
                    $payload['kabkota_handled_at'] = date('Y-m-d H:i:s');
                }

                $pid = $this->Pengajuan_model->create($payload, $uploaded);
                $this->audit('pengajuan_buat', 'Tiket ' . $kode . ' (' . $judul . ') status=' . $initial_status);

                $msg = ($role === 'admin_masjid')
                    ? 'Pengajuan terkirim (' . $kode . '). Berkas masuk ke Admin Kab/Kota (PD DMI) terlebih dahulu untuk diperiksa sebelum diajukan ke Admin Prov. (PW DMI).'
                    : 'Pengajuan & berkas berhasil diteruskan ke Admin Prov. (PW DMI) dengan kode tiket ' . $kode . '.';
                $this->session->set_flashdata('success', $msg);
                redirect('admin/pengajuan/tinjau/' . $pid);
                return;
            }
        }

        $this->render_admin('admin/pengajuan/form', array(
            'active_menu'   => 'pengajuan',
            'page_title'    => ($role === 'admin_kabkota') ? 'Ajukan & Teruskan Berkas ke Provinsi' : 'Buat Pengajuan & Kirim Berkas',
            'categories'    => Pengajuan_model::kategori_options(),
            'my_masjid'     => $my_masjid,
            'masjids'       => ($role !== 'admin_masjid') ? $this->Rumah_ibadah_model->get_dropdown_list($scope) : array(),
            'tpl_pengajuan' => $this->Pengajuan_model->list_templates('format_pengajuan', TRUE),
            'errors'        => $errors
        ));
    }

    public function tinjau($id)
    {
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $item = $this->Pengajuan_model->get_by_id((int)$id);
        $this->assert_record_in_scope($item, TRUE);

        // Data rekening sensitif hanya untuk Admin Prov. / Dewaman & Admin Masjid pemilik
        $sensitif = ($this->current_user->role_slug !== 'admin_kabkota' && $item->rumah_ibadah_id)
            ? $this->Rumah_ibadah_model->get_sensitif((int)$item->rumah_ibadah_id)
            : NULL;

        $this->render_admin('admin/pengajuan/tinjau', array(
            'active_menu' => 'pengajuan',
            'page_title'  => 'Detail Pengajuan ' . $item->kode_tiket,
            'item'        => $item,
            'sensitif'    => $sensitif,
            'tpl_lpj'     => $this->Pengajuan_model->list_templates('format_lpj', TRUE)
        ));
    }

    /**
     * Tahap 1: Verifikasi, Permintaan Revisi & Penerusan Berkas oleh PD DMI Kab/Kota ke Provinsi
     */
    public function verifikasi_kabkota($id)
    {
        $this->require_roles(array('admin_kabkota', 'super_admin'));
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/pengajuan'); return; }

        $item = $this->Pengajuan_model->get_by_id((int)$id);
        $this->assert_record_in_scope($item, TRUE);

        $aksi    = trim((string)$this->input->post('aksi_kabkota', TRUE));
        $catatan = trim((string)$this->input->post('catatan_kabkota', TRUE));

        if (!in_array($aksi, array('verifikasi_kabkota', 'diteruskan_provinsi', 'revisi_kabkota', 'ditolak_kabkota'), TRUE)) {
            $this->session->set_flashdata('error', 'Pilihan tindakan verifikasi Kabupaten/Kota tidak valid.');
            redirect('admin/pengajuan/tinjau/' . (int)$id);
            return;
        }
        if (in_array($aksi, array('revisi_kabkota', 'ditolak_kabkota'), TRUE) && mb_strlen($catatan) < 5) {
            $this->session->set_flashdata('error', 'Catatan alasan revisi atau penolakan wajib diisi agar pengurus masjid dapat menindaklanjuti.');
            redirect('admin/pengajuan/tinjau/' . (int)$id);
            return;
        }

        // PD DMI Kab/Kota tetap boleh meneruskan ulang bila status revisi_provinsi; terkunci bila sudah disetujui/dicairkan/selesai/ditolak Provinsi
        if ($this->current_user->role_slug === 'admin_kabkota' && in_array($item->status, array('verifikasi', 'disetujui', 'dicairkan', 'selesai', 'ditolak'), TRUE)) {
            $this->session->set_flashdata('error', 'Berkas ini sudah diproses di tingkat Admin Prov. (PW DMI) dan tidak dapat diubah lagi oleh PD DMI Kab/Kota.');
            redirect('admin/pengajuan/tinjau/' . (int)$id);
            return;
        }

        $upd = array(
            'status'             => $aksi,
            'catatan_kabkota'    => $catatan !== '' ? $catatan : ($aksi === 'diteruskan_provinsi' ? 'Berkas telah diverifikasi PD DMI Kab/Kota dan diajukan ke Admin Prov. (PW DMI).' : NULL),
            'kabkota_handled_by' => (int)$this->current_user->id,
            'kabkota_handled_at' => date('Y-m-d H:i:s')
        );

        $this->Pengajuan_model->update_status((int)$id, $upd);
        $this->audit('pengajuan_verifikasi_kabkota', 'Tiket ' . $item->kode_tiket . ' => ' . $aksi);

        $msg_map = array(
            'verifikasi_kabkota'  => 'Status tiket ' . $item->kode_tiket . ' ditandai sedang diperiksa PD DMI Kabupaten/Kota.',
            'diteruskan_provinsi' => 'Berkas ' . $item->kode_tiket . ' berhasil diverifikasi dan DIAJUKAN / DITERUSKAN ke Admin Prov. (PW DMI)!',
            'revisi_kabkota'      => 'Permintaan revisi untuk tiket ' . $item->kode_tiket . ' telah dikirim ke Admin Masjid.',
            'ditolak_kabkota'     => 'Berkas ' . $item->kode_tiket . ' ditolak di tingkat Kabupaten/Kota.'
        );
        $this->session->set_flashdata('success', $msg_map[$aksi]);
        redirect('admin/pengajuan/tinjau/' . (int)$id);
    }

    /**
     * Pengiriman Revisi Berkas oleh Admin Masjid (saat revisi_kabkota / revisi_provinsi)
     * atau oleh Admin Kab/Kota (saat revisi_provinsi)
     */
    public function revisi_kirim($id)
    {
        $this->require_roles(array('admin_masjid', 'admin_kabkota'));
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/pengajuan/tinjau/' . (int)$id); return; }

        $item = $this->Pengajuan_model->get_by_id((int)$id);
        $this->assert_record_in_scope($item, TRUE);
        $role = $this->current_user->role_slug;

        $can_revise = ($role === 'admin_masjid' && in_array($item->status, array('revisi_kabkota', 'ditolak_kabkota', 'revisi_provinsi'), TRUE))
                   || ($role === 'admin_kabkota' && $item->status === 'revisi_provinsi');

        if (!$can_revise) {
            $this->session->set_flashdata('error', 'Pengajuan ini tidak sedang dalam status permintaan revisi.');
            redirect('admin/pengajuan/tinjau/' . (int)$id);
            return;
        }

        $uraian  = trim((string)$this->input->post('uraian', TRUE));
        $nominal = Pengajuan_model::is_registrasi_kategori($item->kategori, $item->judul)
            ? 0
            : (float)preg_replace('/[^\d.]/', '', (string)$this->input->post('nominal_diajukan'));
        $cat_rev = trim((string)$this->input->post('catatan_revisi', TRUE));

        if (!empty($_FILES['berkas']['name'][0])) {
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
                $sv = $this->safe_upload->save_document($fe, 'assets/uploads/berkas', 'rev_' . (int)$id, $uerr);
                if ($sv === FALSE) {
                    $this->session->set_flashdata('error', $uerr);
                    redirect('admin/pengajuan/tinjau/' . (int)$id);
                    return;
                }
                $this->Pengajuan_model->add_berkas((int)$id, basename($fe['name']), $sv, (int)$fe['size'], (int)$this->current_user->id);
            }
        }

        // Jika Masjid kirim revisi -> kembali ke antrean PD DMI Kab/Kota ('diajukan') untuk dicek lalu diajukan ke Provinsi
        // Jika Kab/Kota kirim revisi dari Provinsi -> langsung masuk kembali ke Provinsi ('diteruskan_provinsi')
        $next_status = ($role === 'admin_kabkota') ? 'diteruskan_provinsi' : 'diajukan';
        $upd = array('status' => $next_status);
        if ($uraian !== '') {
            $upd['uraian'] = $uraian;
        }
        if ($nominal >= 0) {
            $upd['nominal_diajukan'] = $nominal;
        }
        if ($role === 'admin_kabkota') {
            $upd['catatan_kabkota']    = ($cat_rev !== '' ? ('[Revisi Kab/Kota] ' . $cat_rev) : 'Berkas revisi telah dilengkapi PD DMI Kab/Kota dan diajukan kembali ke Provinsi.');
            $upd['kabkota_handled_by'] = (int)$this->current_user->id;
            $upd['kabkota_handled_at'] = date('Y-m-d H:i:s');
        } elseif ($cat_rev !== '') {
            $upd['uraian'] = ($uraian !== '' ? $uraian : $item->uraian) . "\n\n[Catatan Revisi Pengurus " . date('d/m/Y H:i') . "]: " . $cat_rev;
        }

        $this->Pengajuan_model->update_status((int)$id, $upd);
        $this->audit('pengajuan_revisi_kirim', 'Kirim ulang revisi tiket ' . $item->kode_tiket . ' => ' . $next_status);
        $this->session->set_flashdata('success', $role === 'admin_kabkota'
            ? 'Berkas revisi berhasil diajukan kembali ke Admin Prov. (PW DMI).'
            : 'Berkas revisi berhasil dikirim kembali ke PD DMI Kab/Kota untuk diperiksa dan diteruskan ke Provinsi.');
        redirect('admin/pengajuan/tinjau/' . (int)$id);
    }

    /**
     * Tahap 2: Keputusan Akhir, Permintaan Revisi & Pencairan oleh Admin Prov. (PW DMI)
     */
    public function proses($id)
    {
        $this->require_roles('super_admin');
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/pengajuan'); return; }

        $item = $this->Pengajuan_model->get_by_id((int)$id);
        if (!$item) { show_404(); return; }

        $is_registrasi = Pengajuan_model::is_registrasi_kategori($item->kategori, $item->judul);
        $status  = trim((string)$this->input->post('status', TRUE));
        $catatan = trim((string)$this->input->post('catatan_admin', TRUE));
        $allowed = $is_registrasi
            ? array('diteruskan_provinsi', 'verifikasi', 'revisi_provinsi', 'disetujui', 'selesai', 'ditolak')
            : array('diteruskan_provinsi', 'verifikasi', 'revisi_provinsi', 'disetujui', 'dicairkan', 'selesai', 'ditolak');
        if (!in_array($status, $allowed, TRUE)) {
            $this->session->set_flashdata('error', 'Status pengajuan provinsi tidak valid.');
            redirect('admin/pengajuan/tinjau/' . (int)$id);
            return;
        }
        if ($status === 'revisi_provinsi' && mb_strlen($catatan) < 5) {
            $this->session->set_flashdata('error', 'Catatan revisi wajib diisi saat meminta revisi berkas ke Kab/Kota dan Masjid.');
            redirect('admin/pengajuan/tinjau/' . (int)$id);
            return;
        }

        $upd = array(
            'status'            => $status,
            'nominal_disetujui' => $is_registrasi ? 0 : (float)preg_replace('/[^\d.]/', '', (string)$this->input->post('nominal_disetujui')),
            'catatan_admin'     => $catatan !== '' ? $catatan : NULL,
            'tanggal_cair'      => $is_registrasi ? NULL : (trim((string)$this->input->post('tanggal_cair', TRUE)) ?: NULL),
            'tenggat_lpj'       => $is_registrasi ? NULL : (trim((string)$this->input->post('tenggat_lpj', TRUE)) ?: NULL),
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

    /**
     * Unggah LPJ — HANYA Admin Masjid atau Admin Kab/Kota (BUKAN Admin Prov.!)
     */
    public function lpj($id)
    {
        if (!in_array($this->current_user->role_slug, array('admin_masjid', 'admin_kabkota'), TRUE)) {
            $this->audit('akses_ditolak_lpj', 'Role ' . $this->current_user->role_slug . ' mencoba unggah LPJ #' . (int)$id);
            show_error('Pengunggahan berkas LPJ hanya dilakukan oleh Pengurus atau Admin Kab/Kota (PD DMI). Admin Prov. bertugas memverifikasi berkas LPJ.', 403, 'Khusus Pengurus / Admin Kab/Kota');
            return;
        }
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/pengajuan/tinjau/' . (int)$id); return; }

        $item = $this->Pengajuan_model->get_by_id((int)$id);
        $this->assert_record_in_scope($item, TRUE);

        if (Pengajuan_model::is_registrasi_kategori($item->kategori, $item->judul)) {
            $this->session->set_flashdata('error', 'Pengajuan pendaftaran/registrasi masjid pada direktori portal tidak memerlukan LPJ.');
            redirect('admin/pengajuan/tinjau/' . (int)$id);
            return;
        }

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
        $this->audit('pengajuan_lpj', 'Unggah LPJ tiket ' . $item->kode_tiket . ' oleh ' . $this->current_user->role_slug);
        $this->session->set_flashdata('success', 'LPJ berhasil diunggah untuk verifikasi Admin Prov. (PW DMI).');
        redirect('admin/pengajuan/tinjau/' . (int)$id);
    }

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
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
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
