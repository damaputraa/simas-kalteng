<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Konten_model extends CI_Model
{
    // ---------- Berita ----------
    public function berita_list($limit = 9, $offset = 0, $kategori = '', $q = '')
    {
        $this->db->from('berita');
        $this->db->where('is_published', 1);
        $this->db->where('published_at <=', date('Y-m-d H:i:s'));
        if ($kategori !== '') {
            $this->db->where('kategori', $kategori);
        }
        if ($q !== '') {
            $this->db->group_start()->like('judul', $q)->or_like('ringkasan', $q)->group_end();
        }
        $this->db->order_by('published_at', 'DESC');
        $this->db->limit((int)$limit, (int)$offset);
        return $this->db->get()->result();
    }

    public function berita_count($kategori = '', $q = '')
    {
        $this->db->from('berita');
        $this->db->where('is_published', 1);
        $this->db->where('published_at <=', date('Y-m-d H:i:s'));
        if ($kategori !== '') {
            $this->db->where('kategori', $kategori);
        }
        if ($q !== '') {
            $this->db->group_start()->like('judul', $q)->or_like('ringkasan', $q)->group_end();
        }
        return (int)$this->db->count_all_results();
    }

    public function berita_kategori()
    {
        return $this->db->select('kategori, COUNT(*) AS jml')->where('is_published', 1)->group_by('kategori')->get('berita')->result();
    }

    public function berita_by_slug($slug)
    {
        return $this->db->get_where('berita', array('slug' => $slug, 'is_published' => 1))->row();
    }

    public function berita_get($id)
    {
        return $this->db->get_where('berita', array('id' => (int)$id))->row();
    }

    public function berita_admin_list($filters = array())
    {
        $this->db->from('berita');
        if (isset($filters['status']) && $filters['status'] === 'published') {
            $this->db->where('is_published', 1);
        } elseif (isset($filters['status']) && $filters['status'] === 'draft') {
            $this->db->where('is_published', 0);
        }
        if (!empty($filters['kategori'])) {
            $this->db->where('kategori', $filters['kategori']);
        }
        if (!empty($filters['q'])) {
            $q = trim((string)$filters['q']);
            $this->db->group_start()->like('judul', $q)->or_like('ringkasan', $q)->or_like('kategori', $q)->group_end();
        }
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function berita_admin_counts()
    {
        $out = array('semua' => 0, 'published' => 0, 'draft' => 0);
        $rows = $this->db->select('is_published, COUNT(*) AS jml')->from('berita')->group_by('is_published')->get()->result();
        foreach ($rows as $r) {
            $c = (int)$r->jml;
            $out['semua'] += $c;
            if ((int)$r->is_published === 1) $out['published'] += $c;
            else $out['draft'] += $c;
        }
        return $out;
    }

    public function berita_all_categories()
    {
        $rows = $this->db->distinct()->select('kategori')->from('berita')->order_by('kategori', 'ASC')->get()->result();
        $out = array();
        foreach ($rows as $r) {
            if (!empty($r->kategori)) $out[] = $r->kategori;
        }
        return $out;
    }

    public function berita_save($data, $id = NULL)
    {
        if ($id) {
            return $this->db->where('id', (int)$id)->update('berita', $data);
        }
        return $this->db->insert('berita', $data);
    }

    public function berita_delete($id)
    {
        return $this->db->where('id', (int)$id)->delete('berita');
    }

    public function slug_exists($slug, $exclude_id = NULL)
    {
        $this->db->where('slug', $slug);
        if ($exclude_id) {
            $this->db->where('id !=', (int)$exclude_id);
        }
        return $this->db->count_all_results('berita') > 0;
    }

    // ---------- Artikel Editorial Kemasjidan ----------
    public function artikel_list($limit = 9, $offset = 0, $kategori = '', $q = '')
    {
        $this->db->select('a.*, ri.nama AS masjid_nama, ri.jenis AS jenis_ri, k_ri.nama AS masjid_kab_nama, k_u.nama AS author_kab_nama, r.slug AS author_role_slug');
        $this->db->from('artikel a');
        $this->db->join('rumah_ibadah ri', 'ri.id = a.rumah_ibadah_id', 'left');
        $this->db->join('kabupaten_kota k_ri', 'k_ri.id = ri.kabupaten_kota_id', 'left');
        $this->db->join('users u', 'u.id = a.created_by', 'left');
        $this->db->join('roles r', 'r.id = u.role_id', 'left');
        $this->db->join('kabupaten_kota k_u', 'k_u.id = u.kabupaten_kota_id', 'left');
        $this->db->where('a.is_published', 1);
        $this->db->where('a.published_at <=', date('Y-m-d H:i:s'));
        if ($kategori !== '') {
            $this->db->where('a.kategori', $kategori);
        }
        if ($q !== '') {
            $this->db->group_start()
                ->like('a.judul', $q)
                ->or_like('a.ringkasan', $q)
                ->or_like('a.penulis', $q)
                ->or_like('a.kategori', $q)
                ->or_like('ri.nama', $q)
                ->or_like('k_u.nama', $q)
                ->group_end();
        }
        $this->db->order_by('a.is_featured', 'DESC');
        $this->db->order_by('a.published_at', 'DESC');
        $this->db->limit((int)$limit, (int)$offset);
        return $this->db->get()->result();
    }

    public function artikel_count($kategori = '', $q = '')
    {
        $this->db->from('artikel');
        $this->db->where('is_published', 1);
        $this->db->where('published_at <=', date('Y-m-d H:i:s'));
        if ($kategori !== '') {
            $this->db->where('kategori', $kategori);
        }
        if ($q !== '') {
            $this->db->group_start()
                ->like('judul', $q)
                ->or_like('ringkasan', $q)
                ->or_like('penulis', $q)
                ->or_like('kategori', $q)
                ->group_end();
        }
        return (int)$this->db->count_all_results();
    }

    public function artikel_kategori()
    {
        return $this->db->select('kategori, COUNT(*) AS jml')
            ->where('is_published', 1)
            ->group_by('kategori')
            ->order_by('jml', 'DESC')
            ->get('artikel')->result();
    }

    public function artikel_by_slug($slug)
    {
        $this->db->select('a.*, ri.nama AS masjid_nama, ri.jenis AS jenis_ri, k_ri.nama AS masjid_kab_nama, k_u.nama AS author_kab_nama, r.slug AS author_role_slug');
        $this->db->from('artikel a');
        $this->db->join('rumah_ibadah ri', 'ri.id = a.rumah_ibadah_id', 'left');
        $this->db->join('kabupaten_kota k_ri', 'k_ri.id = ri.kabupaten_kota_id', 'left');
        $this->db->join('users u', 'u.id = a.created_by', 'left');
        $this->db->join('roles r', 'r.id = u.role_id', 'left');
        $this->db->join('kabupaten_kota k_u', 'k_u.id = u.kabupaten_kota_id', 'left');
        $this->db->where('a.slug', $slug);
        $this->db->where('a.is_published', 1);
        return $this->db->get()->row();
    }

    public function artikel_increment_views($id)
    {
        $this->db->set('views', 'views + 1', FALSE)->where('id', (int)$id)->update('artikel');
    }

    public function artikel_get($id)
    {
        $this->db->select('a.*, ri.nama AS masjid_nama, ri.jenis AS jenis_ri, ri.kabupaten_kota_id AS masjid_kab_id');
        $this->db->from('artikel a');
        $this->db->join('rumah_ibadah ri', 'ri.id = a.rumah_ibadah_id', 'left');
        $this->db->where('a.id', (int)$id);
        return $this->db->get()->row();
    }

    public function artikel_admin_list($filters = array(), $scope = NULL, $user_id = NULL)
    {
        $this->db->select('a.*, ri.nama AS masjid_nama, ri.jenis AS jenis_ri, k.nama AS kabupaten_nama, k.nama AS masjid_kab_nama, k_u.nama AS author_kab_nama, r.slug AS author_role_slug');
        $this->db->from('artikel a');
        $this->db->join('rumah_ibadah ri', 'ri.id = a.rumah_ibadah_id', 'left');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'left');
        $this->db->join('users u', 'u.id = a.created_by', 'left');
        $this->db->join('roles r', 'r.id = u.role_id', 'left');
        $this->db->join('kabupaten_kota k_u', 'k_u.id = u.kabupaten_kota_id', 'left');

        if (is_array($scope) && !empty($scope['rumah_ibadah_id'])) {
            $this->db->where('a.rumah_ibadah_id', (int)$scope['rumah_ibadah_id']);
        } elseif (is_array($scope) && !empty($scope['kabupaten_kota_id'])) {
            $kab_id = (int)$scope['kabupaten_kota_id'];
            $this->db->group_start();
            $this->db->where('ri.kabupaten_kota_id', $kab_id);
            if (!empty($user_id)) {
                $this->db->or_where('a.created_by', (int)$user_id);
            }
            $this->db->group_end();
        }

        if (isset($filters['rumah_ibadah_id'])) {
            if ($filters['rumah_ibadah_id'] === 'umum') {
                $this->db->where('a.rumah_ibadah_id IS NULL', NULL, FALSE);
            } elseif ((int)$filters['rumah_ibadah_id'] > 0) {
                $this->db->where('a.rumah_ibadah_id', (int)$filters['rumah_ibadah_id']);
            }
        }
        if (!empty($filters['jenis'])) {
            if ($filters['jenis'] === 'umum') {
                $this->db->where('a.rumah_ibadah_id IS NULL', NULL, FALSE);
            } elseif (in_array($filters['jenis'], array('Masjid', 'Mushalla'), TRUE)) {
                $this->db->where('ri.jenis', $filters['jenis']);
            }
        }
        if (isset($filters['status']) && $filters['status'] === 'published') {
            $this->db->where('a.is_published', 1);
        } elseif (isset($filters['status']) && $filters['status'] === 'draft') {
            $this->db->where('a.is_published', 0);
        }

        $this->db->order_by('a.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function artikel_save($data, $id = NULL)
    {
        if ($id) {
            return $this->db->where('id', (int)$id)->update('artikel', $data);
        }
        return $this->db->insert('artikel', $data);
    }

    public function artikel_delete($id)
    {
        return $this->db->where('id', (int)$id)->delete('artikel');
    }

    public function artikel_slug_exists($slug, $exclude_id = NULL)
    {
        $this->db->where('slug', $slug);
        if ($exclude_id) {
            $this->db->where('id !=', (int)$exclude_id);
        }
        return $this->db->count_all_results('artikel') > 0;
    }

    // ---------- FAQ ----------
    public function faq_active()
    {
        return $this->db->where('is_active', 1)->order_by('urutan', 'ASC')->order_by('id', 'ASC')->get('faq')->result();
    }

    public function faq_all()
    {
        return $this->db->order_by('urutan', 'ASC')->order_by('id', 'ASC')->get('faq')->result();
    }

    public function faq_save($data, $id = NULL)
    {
        if ($id) {
            return $this->db->where('id', (int)$id)->update('faq', $data);
        }
        return $this->db->insert('faq', $data);
    }

    public function faq_delete($id)
    {
        return $this->db->where('id', (int)$id)->delete('faq');
    }

    // ---------- Pesan Kontak ----------
    public function pesan_create($data)
    {
        return $this->db->insert('pesan_kontak', $data);
    }

    public function pesan_recent_by_ip($ip, $minutes = 60)
    {
        $this->db->where('ip', $ip);
        $this->db->where('created_at >=', date('Y-m-d H:i:s', time() - $minutes * 60));
        return (int)$this->db->count_all_results('pesan_kontak');
    }

    public function pesan_list()
    {
        return $this->db->order_by('is_read', 'ASC')->order_by('created_at', 'DESC')->limit(300)->get('pesan_kontak')->result();
    }

    public function pesan_unread()
    {
        return (int)$this->db->where('is_read', 0)->count_all_results('pesan_kontak');
    }

    public function pesan_mark_read($id)
    {
        return $this->db->where('id', (int)$id)->update('pesan_kontak', array('is_read' => 1));
    }

    public function pesan_delete($id)
    {
        return $this->db->where('id', (int)$id)->delete('pesan_kontak');
    }

    // ---------- Audit ----------
    public function audit_list($limit = 200)
    {
        return $this->db->order_by('created_at', 'DESC')->order_by('id', 'DESC')->limit((int)$limit)->get('audit_log')->result();
    }
}
