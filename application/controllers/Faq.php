<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Faq extends Public_Controller
{
    public function index()
    {
        $this->load->model('Konten_model');
        $this->render('public/faq', array(
            'active_menu' => 'tentang',
            'page_title'  => 'FAQ - SIMAS Kalimantan Tengah',
            'faqs'        => $this->Konten_model->faq_active()
        ));
    }
}
