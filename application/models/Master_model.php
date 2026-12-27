<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_model extends CI_Model
{
    // --- Tipologi ---
    public function get_tipologi($jenis = NULL)
    {
        $this->db->select('t.*, (SELECT COUNT(*) FROM rumah_ibadah r WHERE r.tipologi_id = t.id) AS total_digunakan');
        $this->db->from('tipologi t');
        if (!empty($jenis)) {
            $this->db->where('t.jenis', $jenis);
        }
        $this->db->order_by('t.jenis', 'ASC');
        $this->db->order_by('t.urutan', 'ASC');
        return $this->db->get()->result();
    }

    public function get_tipologi_by_id($id)
    {
        return $this->db->get_where('tipologi', array('id' => (int)$id))->row();
    }

    public function find_or_create_tipologi($jenis, $nama)
    {
        $jenis = ($jenis === 'Mushalla') ? 'Mushalla' : 'Masjid';
        $nama  = trim(preg_replace('/\s+/', ' ', (string)$nama));
        if ($nama === '') {
            return NULL;
        }
        $existing = $this->db->where('jenis', $jenis)
            ->where('LOWER(nama)', mb_strtolower($nama))
            ->get('tipologi')->row();
        if ($existing) {
            return (int)$existing->id;
        }
        $max_ur  = $this->db->select_max('urutan')->where('jenis', $jenis)->get('tipologi')->row();
        $next_ur = ($max_ur && $max_ur->urutan) ? ((int)$max_ur->urutan + 1) : 1;
        $kode    = str_pad((string)$next_ur, 2, '0', STR_PAD_LEFT);
        $this->db->insert('tipologi', array(
            'jenis'       => $jenis,
            'kode_dmi'    => $kode,
            'nama'        => mb_substr($nama, 0, 100),
            'deskripsi'   => 'Tipologi ' . $jenis . ' ditambahkan manual',
            'warna'       => ($jenis === 'Mushalla') ? '#E8A820' : '#00897B',
            'badge_color' => ($jenis === 'Mushalla') ? 'gold' : 'emerald',
            'urutan'      => $next_ur
        ));
        return (int)$this->db->insert_id();
    }

    public function save_tipologi($data, $id = NULL)
    {
        if (!empty($id)) {
            return $this->db->where('id', (int)$id)->update('tipologi', $data);
        }
        return $this->db->insert('tipologi', $data);
    }

    public function delete_tipologi($id)
    {
        $used = $this->db->where('tipologi_id', (int)$id)->count_all_results('rumah_ibadah');
        if ($used > 0) {
            return array('ok' => FALSE, 'message' => 'Tipologi tidak dapat dihapus karena masih digunakan oleh data Masjid/Mushalla.');
        }
        $this->db->where('id', (int)$id)->delete('tipologi');
        return array('ok' => TRUE, 'message' => 'Data Tipologi berhasil dihapus.');
    }

    // --- Fasilitas ---
    public function get_fasilitas()
    {
        $this->db->select('f.*, (SELECT COUNT(*) FROM rumah_ibadah_fasilitas rif WHERE rif.fasilitas_id = f.id) AS total_digunakan');
        $this->db->from('fasilitas f');
        $this->db->order_by('f.urutan', 'ASC');
        $this->db->order_by('f.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function save_fasilitas($data, $id = NULL)
    {
        if (!empty($id)) {
            return $this->db->where('id', (int)$id)->update('fasilitas', $data);
        }
        return $this->db->insert('fasilitas', $data);
    }

    public function delete_fasilitas($id)
    {
        $this->db->where('id', (int)$id)->delete('fasilitas');
        return array('ok' => TRUE, 'message' => 'Data Fasilitas berhasil dihapus.');
    }

    // --- Status Tanah ---
    public function get_status_tanah()
    {
        $this->db->select('st.*, (SELECT COUNT(*) FROM rumah_ibadah r WHERE r.status_tanah_id = st.id) AS total_digunakan');
        $this->db->from('status_tanah st');
        $this->db->order_by('st.id', 'ASC');
        return $this->db->get()->result();
    }

    public function save_status_tanah($data, $id = NULL)
    {
        if (!empty($id)) {
            return $this->db->where('id', (int)$id)->update('status_tanah', $data);
        }
        return $this->db->insert('status_tanah', $data);
    }

    public function delete_status_tanah($id)
    {
        $used = $this->db->where('status_tanah_id', (int)$id)->count_all_results('rumah_ibadah');
        if ($used > 0) {
            return array('ok' => FALSE, 'message' => 'Status Tanah tidak dapat dihapus karena masih digunakan oleh data Masjid/Mushalla.');
        }
        $this->db->where('id', (int)$id)->delete('status_tanah');
        return array('ok' => TRUE, 'message' => 'Data Status Tanah berhasil dihapus.');
    }

    // --- Roles ---
    public function get_roles()
    {
        return $this->db->order_by('id', 'ASC')->get('roles')->result();
    }
}
