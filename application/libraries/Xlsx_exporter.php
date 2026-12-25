<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Lightweight Native Office Open XML (.xlsx) Exporter for PHP 7.2+
 * Uses built-in ZipArchive to generate genuine styled Microsoft Excel workbooks.
 */
class Xlsx_exporter
{
    public function build_to_file($filepath, $title, $subtitle, $headers, $rows)
    {
        if (!class_exists('ZipArchive')) {
            show_error('Ekstensi PHP ZipArchive diperlukan untuk export Excel (.xlsx).', 500);
            return FALSE;
        }

        $zip = new ZipArchive();
        if ($zip->open($filepath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            return FALSE;
        }

        $zip->addFromString('[Content_Types].xml', $this->_content_types_xml());
        $zip->addFromString('_rels/.rels', $this->_rels_xml());
        $zip->addFromString('xl/workbook.xml', $this->_workbook_xml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->_workbook_rels_xml());
        $zip->addFromString('xl/styles.xml', $this->_styles_xml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->_sheet_xml($title, $subtitle, $headers, $rows));
        $zip->close();

        return TRUE;
    }

    public function download($filename, $title, $subtitle, $headers, $rows)
    {
        $tmp = tempnam(sys_get_temp_dir(), 'dmi_xlsx_');
        $ok = $this->build_to_file($tmp, $title, $subtitle, $headers, $rows);
        if (!$ok || !is_file($tmp)) {
            show_error('Gagal membuat file Excel (.xlsx).', 500);
            return;
        }

        if (ob_get_length()) {
            @ob_end_clean();
        }
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $filename) . '"');
        header('Content-Length: ' . filesize($tmp));
        header('Cache-Control: max-age=0');
        readfile($tmp);
        @unlink($tmp);
        exit;
    }

    /**
     * Build an .xlsx file with a second "Referensi" worksheet and genuine Excel
     * Data Validation dropdown lists (<dataValidations>) on Sheet 1.
     *
     * @param string $filepath
     * @param string $title
     * @param string $subtitle
     * @param array  $headers
     * @param array  $rows
     * @param array  $ref_columns  Map of [ 'Header Label' => array('Val 1', 'Val 2', ...) ]
     * @param array  $validations  List of [ 'sqref' => 'A5:A500', 'formula' => "'Referensi'!\$A\$2:\$A\$3", 'promptTitle' => '...', 'prompt' => '...' ]
     * @param string $sheet_name
     * @param int    $blank_rows   Number of pre-styled empty input rows appended after sample rows
     * @return bool
     */
    public function build_with_dropdowns_to_file($filepath, $title, $subtitle, $headers, $rows, $ref_columns = array(), $validations = array(), $sheet_name = 'Template Data', $blank_rows = 25)
    {
        if (!class_exists('ZipArchive')) {
            show_error('Ekstensi PHP ZipArchive diperlukan untuk export Excel (.xlsx).', 500);
            return FALSE;
        }

        $zip = new ZipArchive();
        if ($zip->open($filepath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            return FALSE;
        }

        $has_ref = !empty($ref_columns);
        $zip->addFromString('[Content_Types].xml', $this->_content_types_xml($has_ref));
        $zip->addFromString('_rels/.rels', $this->_rels_xml());
        $zip->addFromString('xl/workbook.xml', $this->_workbook_xml($sheet_name, $has_ref));
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->_workbook_rels_xml($has_ref));
        $zip->addFromString('xl/styles.xml', $this->_styles_xml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->_sheet_xml($title, $subtitle, $headers, $rows, $validations, $blank_rows));
        if ($has_ref) {
            $zip->addFromString('xl/worksheets/sheet2.xml', $this->_ref_sheet_xml($ref_columns));
        }
        $zip->close();

        return TRUE;
    }

    public function download_with_dropdowns($filename, $title, $subtitle, $headers, $rows, $ref_columns = array(), $validations = array(), $sheet_name = 'Template Data', $blank_rows = 25)
    {
        $tmp = tempnam(sys_get_temp_dir(), 'dmi_xlsx_tpl_');
        $ok = $this->build_with_dropdowns_to_file($tmp, $title, $subtitle, $headers, $rows, $ref_columns, $validations, $sheet_name, $blank_rows);
        if (!$ok || !is_file($tmp)) {
            show_error('Gagal membuat template Excel (.xlsx).', 500);
            return;
        }

        if (ob_get_length()) {
            @ob_end_clean();
        }
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $filename) . '"');
        header('Content-Length: ' . filesize($tmp));
        header('Cache-Control: max-age=0');
        readfile($tmp);
        @unlink($tmp);
        exit;
    }

    private function _col_letter($index)
    {
        $letter = '';
        $num = (int)$index + 1;
        while ($num > 0) {
            $mod = ($num - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $num = (int)(($num - $mod) / 26);
        }
        return $letter;
    }

    private function _safe_cell_text($val)
    {
        $s = (string)$val;
        if ($s !== '' && in_array($s[0], array('=', '+', '-', '@', "\t", "\r"), TRUE)) {
            $s = "'" . $s;
        }
        return $this->_xml_escape($s);
    }

    private function _xml_escape($val)
    {
        return htmlspecialchars((string)$val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function _sheet_xml($title, $subtitle, $headers, $rows, $validations = array(), $blank_rows = 0)
    {
        $col_count = max(1, count($headers));
        $last_col  = $this->_col_letter($col_count - 1);

        // Compute reasonable column widths
        $widths = array();
        foreach ($headers as $c => $h) {
            $widths[$c] = max(14, min(38, strlen((string)$h) + 6));
        }
        foreach ($rows as $row) {
            foreach ($row as $c => $val) {
                $len = strlen((string)$val) + 4;
                if (!isset($widths[$c]) || $len > $widths[$c]) {
                    $widths[$c] = min(44, $len);
                }
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $xml .= '<cols>';
        for ($c = 0; $c < $col_count; $c++) {
            $w = isset($widths[$c]) ? $widths[$c] : 16;
            $xml .= '<col min="' . ($c + 1) . '" max="' . ($c + 1) . '" width="' . $w . '" customWidth="1"/>';
        }
        $xml .= '</cols>';
        $xml .= '<sheetData>';

        // Row 1: Title
        $xml .= '<row r="1" ht="26" customHeight="1">'
             . '<c r="A1" t="inlineStr" s="1"><is><t>' . $this->_xml_escape($title) . '</t></is></c>'
             . '</row>';

        // Row 2: Subtitle
        $xml .= '<row r="2" ht="20" customHeight="1">'
             . '<c r="A2" t="inlineStr" s="2"><is><t>' . $this->_xml_escape($subtitle) . '</t></is></c>'
             . '</row>';

        // Row 4: Table Headers
        $xml .= '<row r="4" ht="22" customHeight="1">';
        foreach ($headers as $c => $h) {
            $ref = $this->_col_letter($c) . '4';
            $xml .= '<c r="' . $ref . '" t="inlineStr" s="3"><is><t>' . $this->_xml_escape($h) . '</t></is></c>';
        }
        $xml .= '</row>';

        // Data rows starting at Row 5
        $r_num = 5;
        foreach ($rows as $row) {
            $xml .= '<row r="' . $r_num . '">';
            foreach ($row as $c => $val) {
                $ref = $this->_col_letter($c) . $r_num;
                if (is_int($val) || is_float($val)) {
                    $xml .= '<c r="' . $ref . '" s="4"><v>' . $val . '</v></c>';
                } else {
                    $xml .= '<c r="' . $ref . '" t="inlineStr" s="4"><is><t>' . $this->_safe_cell_text($val) . '</t></is></c>';
                }
            }
            $xml .= '</row>';
            $r_num++;
        }

        // Pre-styled blank input rows for templates
        $blank_rows = max(0, (int)$blank_rows);
        for ($b = 0; $b < $blank_rows; $b++) {
            $xml .= '<row r="' . $r_num . '">';
            for ($c = 0; $c < $col_count; $c++) {
                $ref = $this->_col_letter($c) . $r_num;
                $xml .= '<c r="' . $ref . '" s="4"/>';
            }
            $xml .= '</row>';
            $r_num++;
        }

        $xml .= '</sheetData>';
        $xml .= '<mergeCells count="2">';
        $xml .= '<mergeCell ref="A1:' . $last_col . '1"/>';
        $xml .= '<mergeCell ref="A2:' . $last_col . '2"/>';
        $xml .= '</mergeCells>';

        // OOXML schema order: <dataValidations> MUST come after <mergeCells>
        if (!empty($validations)) {
            $xml .= '<dataValidations count="' . count($validations) . '">';
            foreach ($validations as $dv) {
                $sqref = $this->_xml_escape($dv['sqref']);
                $pTitle = isset($dv['promptTitle']) ? ' promptTitle="' . $this->_xml_escape($dv['promptTitle']) . '"' : '';
                $prompt = isset($dv['prompt']) ? ' prompt="' . $this->_xml_escape($dv['prompt']) . '"' : '';
                $xml .= '<dataValidation type="list" allowBlank="1" showInputMessage="1" showErrorMessage="1" errorStyle="warning"'
                     . $pTitle . $prompt . ' sqref="' . $sqref . '">'
                     . '<formula1>' . $this->_xml_escape($dv['formula']) . '</formula1>'
                     . '</dataValidation>';
            }
            $xml .= '</dataValidations>';
        }

        $xml .= '</worksheet>';

        return $xml;
    }

    private function _ref_sheet_xml($ref_columns)
    {
        $headers = array_keys($ref_columns);
        $col_lists = array_values($ref_columns);
        $col_count = count($headers);
        $max_rows = 0;
        foreach ($col_lists as $list) {
            if (count($list) > $max_rows) $max_rows = count($list);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $xml .= '<cols>';
        for ($c = 0; $c < $col_count; $c++) {
            $xml .= '<col min="' . ($c + 1) . '" max="' . ($c + 1) . '" width="34" customWidth="1"/>';
        }
        $xml .= '</cols>';
        $xml .= '<sheetData>';

        // Header row 1
        $xml .= '<row r="1" ht="22" customHeight="1">';
        foreach ($headers as $c => $h) {
            $ref = $this->_col_letter($c) . '1';
            $xml .= '<c r="' . $ref . '" t="inlineStr" s="3"><is><t>' . $this->_xml_escape($h) . '</t></is></c>';
        }
        $xml .= '</row>';

        // Reference list values starting at row 2
        for ($r = 0; $r < $max_rows; $r++) {
            $r_num = $r + 2;
            $xml .= '<row r="' . $r_num . '">';
            for ($c = 0; $c < $col_count; $c++) {
                if (isset($col_lists[$c][$r])) {
                    $ref = $this->_col_letter($c) . $r_num;
                    $xml .= '<c r="' . $ref . '" t="inlineStr" s="4"><is><t>' . $this->_safe_cell_text($col_lists[$c][$r]) . '</t></is></c>';
                }
            }
            $xml .= '</row>';
        }

        $xml .= '</sheetData>';
        $xml .= '</worksheet>';
        return $xml;
    }

    private function _styles_xml()
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts count="4">
    <font><sz val="10"/><name val="Calibri"/></font>
    <font><b/><sz val="13"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
    <font><i/><sz val="9"/><color rgb="FF374151"/><name val="Calibri"/></font>
    <font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
  </fonts>
  <fills count="4">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF0F5132"/><bgColor indexed="64"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF198754"/><bgColor indexed="64"/></patternFill></fill>
  </fills>
  <borders count="2">
    <border><left/><right/><top/><bottom/><diagonal/></border>
    <border>
      <left style="thin"><color rgb="FFD1D5DB"/></left>
      <right style="thin"><color rgb="FFD1D5DB"/></right>
      <top style="thin"><color rgb="FFD1D5DB"/></top>
      <bottom style="thin"><color rgb="FFD1D5DB"/></bottom>
      <diagonal/>
    </border>
  </borders>
  <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
  <cellXfs count="5">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>
    <xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>
    <xf numFmtId="0" fontId="3" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>
  </cellXfs>
</styleSheet>';
    }

    private function _content_types_xml($has_ref = FALSE)
    {
        $sheet2 = $has_ref
            ? "\n  <Override PartName=\"/xl/worksheets/sheet2.xml\" ContentType=\"application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml\"/>"
            : '';
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>' . $sheet2 . '
  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>';
    }

    private function _rels_xml()
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>';
    }

    private function _workbook_xml($sheet_name = 'Data PW DMI Kalteng', $has_ref = FALSE)
    {
        $clean_name = mb_substr(preg_replace('/[:\\\\\/?*\[\]]/', '', (string)$sheet_name), 0, 31) ?: 'Data PW DMI Kalteng';
        $ref_tag = $has_ref ? "\n    <sheet name=\"Referensi\" sheetId=\"2\" r:id=\"rId2\"/>" : '';
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="' . $this->_xml_escape($clean_name) . '" sheetId="1" r:id="rId1"/>' . $ref_tag . '
  </sheets>
</workbook>';
    }

    private function _workbook_rels_xml($has_ref = FALSE)
    {
        if ($has_ref) {
            return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>
  <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>';
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>';
    }
}
