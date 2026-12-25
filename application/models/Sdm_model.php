<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Data SDM & Pengurus / Kaum / Marbot Masjid (Lengkap + Foto + Import/Export)
 */
class Sdm_model extends CI_Model
{
    public static function jabatan_options()
    {
        return array(
            'Ketua Takmir',
            'Sekretaris',
            'Bendahara',
            'Pengurus',
            'Imam Tetap',
            'Imam Pengganti',
            'Khatib',
            'Muadzin',
            'Marbot / Kaum',
            'Guru Mengaji / TPQ',
            'Remaja Masjid'
        );
    }

    private function _apply_scope($scope)
    {
        if (!is_array($scope)) return;
        if (!empty($scope['rumah_ibadah_id'])) {
            $this->db->where('s.rumah_ibadah_id', (int)$scope['rumah_ibadah_id']);
        } elseif (!empty($scope['kabupaten_kota_id'])) {
            $this->db->where('ri.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
        }
    }

    public function get_distinct_jabatan($scope = NULL)
    {
        $opts = self::jabatan_options();
        $this->db->distinct()->select('s.jabatan')->from('sdm_masjid s');
        $this->db->join('rumah_ibadah ri', 'ri.id = s.rumah_ibadah_id', 'inner');
        $this->_apply_scope($scope);
        foreach ($this->db->get()->result() as $r) {
            if (!empty($r->jabatan) && !in_array($r->jabatan, $opts, TRUE)) {
                $opts[] = $r->jabatan;
            }
        }
        return $opts;
    }

    public function get_list($filters = array(), $scope = NULL)
    {
        $this->db->select('s.*, ri.nama AS masjid_nama, ri.jenis AS jenis_ri, ri.kode_registrasi, k.nama AS kabupaten_nama');
        $this->db->from('sdm_masjid s');
        $this->db->join('rumah_ibadah ri', 'ri.id = s.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->_apply_scope($scope);

        if (!empty($filters['rumah_ibadah_id'])) {
            $this->db->where('s.rumah_ibadah_id', (int)$filters['rumah_ibadah_id']);
        }
        if (!empty($filters['jabatan'])) {
            $this->db->like('s.jabatan', trim((string)$filters['jabatan']));
        }
        if (!empty($filters['q'])) {
            $q = trim($filters['q']);
            $this->db->group_start()
                ->like('s.nama_lengkap', $q)
                ->or_like('s.jabatan', $q)
                ->or_like('s.no_hp', $q)
                ->or_like('s.nik', $q)
                ->or_like('ri.nama', $q)
                ->group_end();
        }
        $this->db->order_by('ri.nama', 'ASC');
        $this->db->order_by("FIELD(s.jabatan,'Ketua Takmir','Sekretaris','Bendahara','Pengurus','Imam Tetap','Imam Pengganti','Khatib','Muadzin','Marbot / Kaum','Guru Mengaji / TPQ','Remaja Masjid')", '', FALSE);
        $this->db->order_by('s.nama_lengkap', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_masjid($rumah_ibadah_id, $only_active = TRUE)
    {
        $this->db->from('sdm_masjid');
        $this->db->where('rumah_ibadah_id', (int)$rumah_ibadah_id);
        if ($only_active) {
            $this->db->where('is_active', 1);
        }
        $this->db->order_by("FIELD(jabatan,'Ketua Takmir','Sekretaris','Bendahara','Pengurus','Imam Tetap','Imam Pengganti','Khatib','Muadzin','Marbot / Kaum','Guru Mengaji / TPQ','Remaja Masjid')", '', FALSE);
        $this->db->order_by('nama_lengkap', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        $this->db->select('s.*, ri.nama AS masjid_nama, ri.kabupaten_kota_id');
        $this->db->from('sdm_masjid s');
        $this->db->join('rumah_ibadah ri', 'ri.id = s.rumah_ibadah_id', 'inner');
        $this->db->where('s.id', (int)$id);
        return $this->db->get()->row();
    }

    public function count_by_scope($scope = NULL)
    {
        $this->db->from('sdm_masjid s');
        $this->db->join('rumah_ibadah ri', 'ri.id = s.rumah_ibadah_id', 'inner');
        $this->_apply_scope($scope);
        return (int)$this->db->count_all_results();
    }

    public function save($data, $id = NULL)
    {
        if (!empty($id)) {
            $this->db->where('id', (int)$id)->update('sdm_masjid', $data);
            $this->sync_masjid_counts((int)$data['rumah_ibadah_id']);
            return (int)$id;
        }
        $this->db->insert('sdm_masjid', $data);
        $new_id = (int)$this->db->insert_id();
        $this->sync_masjid_counts((int)$data['rumah_ibadah_id']);
        return $new_id;
    }

    public function delete($id)
    {
        $row = $this->db->get_where('sdm_masjid', array('id' => (int)$id))->row();
        if (!$row) return FALSE;
        $this->db->where('id', (int)$id)->delete('sdm_masjid');
        if (!empty($row->foto_path)) {
            $full = FCPATH . ltrim($row->foto_path, '/');
            if (is_file($full)) @unlink($full);
        }
        $this->sync_masjid_counts((int)$row->rumah_ibadah_id);
        return TRUE;
    }

    /**
     * Sinkronisasi ringkasan jumlah SDM pada tabel rumah_ibadah bila sudah ada entri rinci
     */
    public function sync_masjid_counts($rumah_ibadah_id)
    {
        $id = (int)$rumah_ibadah_id;
        if ($id <= 0) return;

        $rows = $this->db->select('jabatan, COUNT(*) AS jml')
            ->from('sdm_masjid')
            ->where('rumah_ibadah_id', $id)
            ->where('is_active', 1)
            ->group_by('jabatan')
            ->get()->result();

        if (empty($rows)) return;

        $map = array();
        foreach ($rows as $r) {
            $map[$r->jabatan] = (int)$r->jml;
        }

        $special_roles = array('Imam Tetap', 'Imam Pengganti', 'Khatib', 'Muadzin', 'Marbot / Kaum', 'Remaja Masjid', 'Guru Mengaji / TPQ');
        $pengurus = 0;
        foreach ($map as $jb => $cnt) {
            if (!in_array($jb, $special_roles, TRUE)) {
                $pengurus += $cnt;
            }
        }

        $upd = array(
            'jumlah_pengurus'       => $pengurus,
            'jumlah_imam'           => isset($map['Imam Tetap']) ? $map['Imam Tetap'] : 0,
            'jumlah_imam_pengganti' => isset($map['Imam Pengganti']) ? $map['Imam Pengganti'] : 0,
            'jumlah_khatib'         => isset($map['Khatib']) ? $map['Khatib'] : 0,
            'jumlah_muadzin'        => isset($map['Muadzin']) ? $map['Muadzin'] : 0,
            'jumlah_marbot'         => isset($map['Marbot / Kaum']) ? $map['Marbot / Kaum'] : 0,
            'jumlah_remaja_masjid'  => isset($map['Remaja Masjid']) ? $map['Remaja Masjid'] : 0
        );
        $this->db->where('id', $id)->update('rumah_ibadah', $upd);
    }

    /**
     * Normalisasi label jabatan dari CSV/XLSX impor
     */
    public static function normalize_jabatan($raw)
    {
        $v = strtolower(trim((string)$raw));
        if ($v === '') return 'Pengurus';
        foreach (self::jabatan_options() as $opt) {
            if (strtolower($opt) === $v) return $opt;
        }
        if (strpos($v, 'pengganti') !== FALSE || strpos($v, 'badal') !== FALSE || strpos($v, 'cadangan') !== FALSE) {
            return 'Imam Pengganti';
        }
        $map = array(
            'ketua'       => 'Ketua Takmir',
            'takmir'      => 'Ketua Takmir',
            'sekretaris'  => 'Sekretaris',
            'bendahara'   => 'Bendahara',
            'imam'        => 'Imam Tetap',
            'khatib'      => 'Khatib',
            'khotib'      => 'Khatib',
            'muadzin'     => 'Muadzin',
            'muazin'      => 'Muadzin',
            'marbot'      => 'Marbot / Kaum',
            'kaum'        => 'Marbot / Kaum',
            'guru'        => 'Guru Mengaji / TPQ',
            'tpq'         => 'Guru Mengaji / TPQ',
            'tpa'         => 'Guru Mengaji / TPQ',
            'remaja'      => 'Remaja Masjid',
            'irmas'       => 'Remaja Masjid'
        );
        foreach ($map as $needle => $target) {
            if (strpos($v, $needle) !== FALSE) return $target;
        }
        // Pertahankan jabatan/peran kustom yang diketik manual
        return mb_substr(trim((string)$raw), 0, 100);
    }

    /**
     * Bulk import baris dari CSV/XLSX untuk 1 masjid.
     * Mendukung header di baris ke-1 maupun baris ke-4 (hasil export XLSX PW DMI).
     */
    public function bulk_import($rumah_ibadah_id, $raw_rows, $user_id = NULL)
    {
        $res = array('inserted' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => array());
        if (empty($raw_rows)) {
            $res['errors'][] = 'Berkas tidak berisi baris data.';
            return $res;
        }

        // Cari baris header (mengandung "nama")
        $header_idx = -1;
        $col_map = array();
        foreach ($raw_rows as $idx => $row) {
            $joined = strtolower(implode('|', $row));
            if (strpos($joined, 'nama_lengkap') !== FALSE || strpos($joined, 'nama lengkap') !== FALSE || (strpos($joined, 'nama') !== FALSE && strpos($joined, 'jabatan') !== FALSE)) {
                $header_idx = $idx;
                foreach ($row as $c => $h) {
                    $key = strtolower(preg_replace('/[^a-z0-9]+/', '_', trim((string)$h)));
                    $col_map[$key] = $c;
                }
                break;
            }
        }

        if ($header_idx < 0) {
            $res['errors'][] = 'Header kolom tidak dikenali. Gunakan template resmi (kolom minimal: nama_lengkap, jabatan).';
            return $res;
        }

        $get_col = function ($row, $candidates) use ($col_map) {
            foreach ($candidates as $cand) {
                if (isset($col_map[$cand]) && isset($row[$col_map[$cand]])) {
                    return trim((string)$row[$col_map[$cand]]);
                }
            }
            return '';
        };

        $data_rows = array_slice($raw_rows, $header_idx + 1);
        $line_no = $header_idx + 1;
        foreach ($data_rows as $row) {
            $line_no++;
            $nama = $get_col($row, array('nama_lengkap', 'nama', 'nama_sdm', 'nama_pengurus'));
            if ($nama === '' || stripos($nama, 'contoh:') === 0) {
                $res['skipped']++;
                continue;
            }

            $jabatan_raw = $get_col($row, array('jabatan', 'peran', 'posisi'));
            $jabatan = self::normalize_jabatan($jabatan_raw);
            $nik = preg_replace('/\D+/', '', $get_col($row, array('nik', 'no_ktp', 'ktp')));
            if ($nik !== '' && strlen($nik) > 20) $nik = substr($nik, 0, 20);

            $jk_raw = strtoupper(substr($get_col($row, array('jenis_kelamin', 'jk', 'gender')), 0, 1));
            $jk = ($jk_raw === 'P' || $jk_raw === 'W') ? 'P' : 'L';

            $tgl_raw = $get_col($row, array('tanggal_lahir', 'tgl_lahir'));
            $tgl_lahir = NULL;
            if ($tgl_raw !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_raw)) {
                $tgl_lahir = $tgl_raw;
            } elseif ($tgl_raw !== '' && preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $tgl_raw, $m)) {
                $tgl_lahir = $m[3] . '-' . $m[2] . '-' . $m[1];
            }

            $payload = array(
                'rumah_ibadah_id' => (int)$rumah_ibadah_id,
                'nama_lengkap'    => mb_substr($nama, 0, 140),
                'jabatan'         => $jabatan,
                'nik'             => $nik !== '' ? $nik : NULL,
                'jenis_kelamin'   => $jk,
                'tempat_lahir'    => mb_substr($get_col($row, array('tempat_lahir')), 0, 80) ?: NULL,
                'tanggal_lahir'   => $tgl_lahir,
                'no_hp'           => mb_substr($get_col($row, array('no_hp', 'hp', 'telepon', 'no_telp', 'wa')), 0, 30) ?: NULL,
                'pendidikan'      => mb_substr($get_col($row, array('pendidikan', 'pendidikan_terakhir')), 0, 80) ?: NULL,
                'sertifikasi'     => mb_substr($get_col($row, array('sertifikasi', 'kompetensi', 'keahlian')), 0, 140) ?: NULL,
                'masa_bakti'      => mb_substr($get_col($row, array('masa_bakti', 'periode')), 0, 50) ?: NULL,
                'alamat'          => mb_substr($get_col($row, array('alamat', 'alamat_lengkap')), 0, 255) ?: NULL,
                'is_active'       => 1,
                'created_by'      => $user_id
            );

            // Jika NIK ada dan cocok di masjid yang sama -> update; selain itu insert
            $existing = NULL;
            if ($nik !== '') {
                $existing = $this->db->get_where('sdm_masjid', array(
                    'rumah_ibadah_id' => (int)$rumah_ibadah_id,
                    'nik'             => $nik
                ))->row();
            }

            if ($existing) {
                unset($payload['created_by']);
                $this->db->where('id', (int)$existing->id)->update('sdm_masjid', $payload);
                $res['updated']++;
            } else {
                $this->db->insert('sdm_masjid', $payload);
                $res['inserted']++;
            }
        }

        if ($res['inserted'] > 0 || $res['updated'] > 0) {
            $this->sync_masjid_counts((int)$rumah_ibadah_id);
        }
        return $res;
    }
}
