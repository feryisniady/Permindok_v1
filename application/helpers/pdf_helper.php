<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

function pdf_garis_bawah_ganda($pdf, $offsetY = 2, $jarakAntarGaris = 1.2, $spasiSetelah = 5)
{
    $pageWidth   = $pdf->getPageWidth();
    $marginLeft  = $pdf->getMargins()['left'];
    $marginRight = $pdf->getMargins()['right'];
    $usableWidth = $pageWidth - $marginLeft - $marginRight;

    $x1 = $marginLeft;
    $x2 = $marginLeft + $usableWidth;
    $y  = $pdf->GetY() + $offsetY;

    $pdf->Line($x1, $y, $x2, $y);
    $pdf->Line($x1, $y + $jarakAntarGaris, $x2, $y + $jarakAntarGaris);
    $pdf->Ln($spasiSetelah);
}
