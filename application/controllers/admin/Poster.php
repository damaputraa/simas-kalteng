<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Generator Banner / Poster Otomatis Siap Kirim WhatsApp, Story WA, & TV Masjid
 */
class Poster extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $this->require_feature('poster_generator');
        $this->load->model('Takmir_ops_model');
        $this->load->model('Kegiatan_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $scope  = $this->get_scope();
        $is_msj = ($this->current_user->role_slug === 'admin_masjid');
        $masjid = $is_msj ? $this->Rumah_ibadah_model->get_detail((int)$this->current_user->rumah_ibadah_id, FALSE) : NULL;

        $jumats   = array_slice($this->Takmir_ops_model->list_imam_khatib($scope), 0, 15);
        $kegiatan = array_slice($this->Kegiatan_model->list_by_scope($scope), 0, 15);

        $this->render_admin('admin/poster/index', array(
            'active_menu' => 'poster_generator',
            'page_title'  => 'Generator Banner & Poster Masjid Otomatis',
            'masjid'      => $masjid,
            'jumats'      => $jumats,
            'kegiatan'    => $kegiatan
        ));
    }
}
