<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'third_party/tcpdf/tcpdf.php';

class Tcpdf_lib extends TCPDF
{
    public function __construct()
    {
        parent::__construct();
    }

    /*Header*/
    /*public function Header()
    {
        // Path logo
        $logo = FCPATH . 'dist/assets/img/logo/trunojoyo.png';

        // Logo (kiri)
        if (file_exists($logo)) {
        $this->Image($logo, 14, 6, 20); // x, y, width
    }

        // Judul (tengah)
    $this->SetFont('helvetica', '', 12);
    $this->SetXY(25, 10);
    $this->Cell(0, 6, 'PEMERINTAH KABUPATEN SAMPANG', 0, 1, 'C');

    $this->SetFont('helvetica', 'B', 13);
    $this->SetXY(35, 15);
    $this->Cell(0, 7, 'BADAN PENDAPATAN, PENGELOLAAN KEUANGAN DAN ASET DAERAH ', 0, 1, 'C');

    $this->SetFont('helvetica', '', 10);
    $this->SetXY(25, 21);
    $this->Cell(0, 5, 'Jalan Rajawali, No. 36 Telp/Fax (0323) 321053', 0, 1, 'C');

        // Email dan Website
    $this->SetFont('helvetica', '', 9);
    $this->SetXY(25, 26);
    $html = '<span>Email: <a href="mailto:bppkad@sampangkab.go.id">bppkad@sampangkab.go.id</a> Website: <a href="https://sampangkab.go.id/bppkad">https://sampangkab.go.id/bppkad</a></span>';
    $this->writeHTMLCell(0, 0, '', '', $html, 0, 1, false, true, 'C');

        // === Garis bawah ganda dinamis ===
    $marginLeft  = $this->getMargins()['left'];
    $marginRight = $this->getMargins()['right'];
    $pageWidth   = $this->getPageWidth();
    $x1 = $marginLeft;
    $x2 = $pageWidth - $marginRight;
    $y  = $this->GetY() + 2;

        // Garis pertama (tipis)
    $this->SetLineStyle(['width' => 0.2, 'color' => [0, 0, 0]]);
    $this->Line($x1, $y, $x2, $y);

        // Garis kedua (tebal, bawahnya)
    $this->SetLineStyle(['width' => 0.8, 'color' => [0, 0, 0]]);
    $this->Line($x1, $y + 1.2, $x2, $y + 1.2);

        $this->Ln(6); // jarak ke konten berikutnya
    }*/


    //Footer
    public function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Inspektorat Daerah Kabupaten Sampang', 0, 0, 'L');
        $this->Cell(0, 10, 'Halaman ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, 0, 'R');
    }
}
