<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf_generator
{
    public function stream($html, $filename = 'dokumen-pw-dmi-kalteng.pdf', $paper = 'A4', $orientation = 'portrait', $download = FALSE)
    {
        if (class_exists('\\Dompdf\\Dompdf')) {
            $options = new \Dompdf\Options();
            $options->set('isHtml5ParserEnabled', TRUE);
            $options->set('isRemoteEnabled', FALSE);
            $options->set('defaultFont', 'DejaVu Sans');

            $dompdf = new \Dompdf\Dompdf($options);
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper($paper, $orientation);
            $dompdf->render();

            if (ob_get_length()) {
                @ob_end_clean();
            }
            $dompdf->stream($filename, array('Attachment' => (bool)$download));
            exit;
        }

        // Clean browser print fallback if vendor/dompdf is unavailable
        header('Content-Type: text/html; charset=utf-8');
        echo $html;
        echo '<script>window.onload = function(){ window.print(); };</script>';
        exit;
    }

    public function render_string($html, $paper = 'A4', $orientation = 'portrait')
    {
        if (!class_exists('\\Dompdf\\Dompdf')) {
            return FALSE;
        }
        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', TRUE);
        $options->set('isRemoteEnabled', FALSE);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();
        return $dompdf->output();
    }
}
