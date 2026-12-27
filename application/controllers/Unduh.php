<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Fitur Unduh Data Terbuka pada portal publik telah dinonaktifkan sesuai kebijakan PW DMI Prov Kalteng.
 */
class Unduh extends Public_Controller
{
    public function index()
    {
        show_404();
    }

    public function excel()
    {
        show_404();
    }

    public function csv()
    {
        show_404();
    }
}
