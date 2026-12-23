<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Halaman Publik Program PW DMI Prov Kalteng (Link & Thumbnail YouTube)
 */
class Program extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Program_model');
    }

    public function index()
    {
        $kategori = trim((string)$this->input->get('kategori', TRUE));
        $this->render('public/program', array(
            'active_menu' => 'program',
            'page_title'  => 'Tayangan DMI - PW DMI Prov Kalteng',
            'programs'    => $this->Program_model->list_public($kategori),
            'categories'  => $this->Program_model->categories(),
            'kategori'    => $kategori
        ));
    }
}
