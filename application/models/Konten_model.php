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

    public function berita_admin_list()
    {
        return $this->db->order_by('created_at', 'DESC')->get('berita')->result();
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
        $this->db->order_by('is_featured', 'DESC');
        $this->db->order_by('published_at', 'DESC');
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
        return $this->db->get_where('artikel', array('slug' => $slug, 'is_published' => 1))->row();
    }

    public function artikel_increment_views($id)
    {
        $this->db->set('views', 'views + 1', FALSE)->where('id', (int)$id)->update('artikel');
    }

    public function artikel_get($id)
    {
        return $this->db->get_where('artikel', array('id' => (int)$id))->row();
    }

    public function artikel_admin_list()
    {
        return $this->db->order_by('created_at', 'DESC')->get('artikel')->result();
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
