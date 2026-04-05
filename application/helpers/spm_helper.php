<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

function spm_status_badge($status) 
{
    $status_map = [
        'draft'         => ['Draft', 'warning'],
        'pending'       => ['Pending', 'danger'],
        'ditolak'       => ['Ditolak', 'danger'],
        'diajukan_ulang'=> ['Perbaikan', 'info'],
        'valid'         => ['Valid', 'success']
    ];

    $label = $status_map[$status][0] ?? 'Tidak Diketahui';
    $badge = $status_map[$status][1] ?? 'secondary';

    return '<span class="badge badge-' . $badge . '">' . $label . '</span>';
}

function spm_aksi_button($row, $id_role) 
{

    $id         = $row->id_spm;
    $status     = $row->status;
    $catatan    = $row->catatan_verifikasi;

    $json_spm   = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');

    // tombol aksi
    if (in_array($id_role, [1, 2])) {
        if ($status == 'valid' || $status == 'ditolak') {
            return '<button class="btn btn-info btn-sm lihat-log" data-id="' . $id . '">
            <i class="fas fa-clock"></i> Log
            </button>';
        } else {
            return '<button class="btn btn-success btn-sm verifikasi-spm"
            data-id="' . $id . '"
            data-spm=\'' . $json_spm . '\' title="Verifikasi SPM">
            <i class="fa fa-check"></i> Verifikasi
            </button>';
        }
    } elseif ($id_role == 5 && $status == 'valid') {
        return '<a href="' . base_url('spm/cetak_validasi/' . $id) . '" 
        target="_blank" 
        class="btn btn-outline-primary btn-sm" 
        title="Cetak Form Validasi">
        <i class="fa fa-print"></i> Cetak
        </a>';
    } else {
        return $catatan ?: '-';
    }
}


function spm_tombol_perbaikan($row, $id_role) {

    $json_spm   = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
    
    if ($id_role == 5 && $row->status == 'ditolak') {
        return '<button class="btn btn-warning btn-sm btn-perbaiki"
        data-id="' . $row->id_spm . '"
        data-spm=\'' . $json_spm . '\'
        title="Perbaiki sesuai catatan BPPKAD">
        <i class="fa fa-edit"></i> Perbaiki
        </button>';
    }
    return '-';
}
