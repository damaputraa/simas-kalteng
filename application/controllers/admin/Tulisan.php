<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Manajemen Artikel Editorial & Wawasan Kemasjidan
 * Akses: Admin Prov. (PW DMI) / Dewaman & Admin Kab/Kota (PD DMI) dengan filter per Masjid/Mushalla
 */
class Tulisan extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_kabkota'));
        $this->require_feature('tulisan');
        $this->load->model('Konten_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $scope = $this->get_scope();
        $raw_mid = trim((string)$this->input->get('rumah_ibadah_id', TRUE));
        $filters = array(
            'rumah_ibadah_id' => ($raw_mid === 'umum') ? 'umum' : ((int)$raw_mid > 0 ? (int)$raw_mid : ''),
            'jenis'           => trim((string)$this->input->get('jenis', TRUE)),
            'status'          => trim((string)$this->input->get('status', TRUE))
        );

        $this->render_admin('admin/tulisan/index', array(
            'active_menu' => 'tulisan',
            'page_title'  => 'Kelola Artikel Kemasjidan',
            'items'       => $this->Konten_model->artikel_admin_list($filters, $scope, (int)$this->current_user->id),
            'masjids'     => $this->Rumah_ibadah_model->get_dropdown_list($scope),
            'filters'     => $filters
        ));
    }

    public function form($id = NULL)
    {
        $scope = $this->get_scope();
        $role  = $this->current_user->role_slug;
        $item  = $id ? $this->Konten_model->artikel_get((int)$id) : NULL;
        if ($id && !$item) {
            show_404();
            return;
        }
        if ($item && $role === 'admin_kabkota') {
            $in_kab = ((int)$item->masjid_kab_id === (int)$this->current_user->kabupaten_kota_id);
            $is_own = ((int)$item->created_by === (int)$this->current_user->id);
            if (!$in_kab && !$is_own) {
                show_error('Akses Ditolak (403). Artikel ini berada di luar wilayah Kabupaten/Kota Anda.', 403);
                return;
            }
        }
        $errors = array();

        if ($this->input->method(TRUE) === 'POST') {
            $judul      = trim((string)$this->input->post('judul'));
            $kategori   = trim((string)$this->input->post('kategori')) ?: 'Kemasjidan';
            $penulis    = trim((string)$this->input->post('penulis')) ?: $this->current_user->nama_lengkap;
            $ringkasan  = trim((string)$this->input->post('ringkasan'));
            $isi        = trim((string)$this->input->post('isi'));
            $masjid_id  = (int)$this->input->post('rumah_ibadah_id');
            $waktu_baca = max(1, min(60, (int)$this->input->post('waktu_baca') ?: max(1, (int)ceil(str_word_count(strip_tags($isi)) / 180))));
            $is_feat    = $this->input->post('is_featured') ? 1 : 0;
            $is_pub     = $this->input->post('is_published') ? 1 : 0;

            if (mb_strlen($judul) < 5 || mb_strlen($judul) > 200) {
                $errors[] = 'Judul artikel wajib diisi (5-200 karakter).';
            }
            if (mb_strlen($isi) < 20) {
                $errors[] = 'Isi artikel minimal 20 karakter.';
            }
            if ($masjid_id > 0) {
                $msj = $this->Rumah_ibadah_model->get_detail($masjid_id, FALSE);
                if (!$msj) {
                    $errors[] = 'Masjid/Mushalla yang dipilih tidak ditemukan.';
                } elseif ($role === 'admin_kabkota' && (int)$msj->kabupaten_kota_id !== (int)$this->current_user->kabupaten_kota_id) {
                    $errors[] = 'Masjid/Mushalla yang dipilih berada di luar wilayah Kabupaten/Kota Anda.';
                }
            }

            $gambar = $item ? $item->gambar : NULL;
            if (empty($errors) && !empty($_FILES['gambar']['name']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
                $this->load->library('Safe_upload');
                $err = '';
                $saved = $this->safe_upload->save_image($_FILES['gambar'], 'assets/uploads/berita', 'artikel', $err, 1400);
                if ($saved === FALSE) {
                    $errors[] = $err;
                } else {
                    $gambar = $saved;
                }
            }

            if (empty($errors)) {
                $base_slug = slugify($judul);
                $slug = $base_slug;
                $n = 2;
                while ($this->Konten_model->artikel_slug_exists($slug, $item ? $item->id : NULL)) {
                    $slug = $base_slug . '-' . $n++;
                }

                $payload = array(
                    'rumah_ibadah_id' => $masjid_id > 0 ? $masjid_id : NULL,
                    'judul'           => $judul,
                    'slug'            => $slug,
                    'kategori'        => mb_substr($kategori, 0, 60),
                    'penulis'         => mb_substr($penulis, 0, 120),
                    'waktu_baca'      => $waktu_baca,
                    'ringkasan'       => mb_substr($ringkasan !== '' ? $ringkasan : strip_tags($isi), 0, 360),
                    'isi'             => $isi,
                    'gambar'          => $gambar,
                    'is_featured'     => $is_feat,
                    'is_published'    => $is_pub,
                    'published_at'    => $is_pub ? ($item && $item->published_at ? $item->published_at : date('Y-m-d H:i:s')) : NULL
                );
                if (!$item) {
                    $payload['created_by'] = (int)$this->current_user->id;
                }
                $this->Konten_model->artikel_save($payload, $item ? (int)$item->id : NULL);
                $this->audit($item ? 'artikel_edit' : 'artikel_tambah', $judul);
                $this->session->set_flashdata('success', 'Artikel berhasil disimpan.');
                redirect('admin/tulisan');
                return;
            }
        }

        $this->render_admin('admin/tulisan/form', array(
            'active_menu' => 'tulisan',
            'page_title'  => ($item ? 'Edit' : 'Tulis') . ' Artikel Kemasjidan',
            'item'        => $item,
            'masjids'     => $this->Rumah_ibadah_model->get_dropdown_list($scope),
            'errors'      => $errors
        ));
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) === 'POST') {
            $item = $this->Konten_model->artikel_get((int)$id);
            if ($item) {
                if ($this->current_user->role_slug === 'admin_kabkota') {
                    $in_kab = ((int)$item->masjid_kab_id === (int)$this->current_user->kabupaten_kota_id);
                    $is_own = ((int)$item->created_by === (int)$this->current_user->id);
                    if (!$in_kab && !$is_own) {
                        show_error('Akses Ditolak (403).', 403);
                        return;
                    }
                }
                $this->Konten_model->artikel_delete((int)$id);
                $this->audit('artikel_hapus', $item->judul);
                $this->session->set_flashdata('success', 'Artikel "' . $item->judul . '" berhasil dihapus.');
            }
        }
        redirect('admin/tulisan');
    }
}
