<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Indikator extends Template_crud {
    public function __construct() {
        parent::__construct();

        $this->table = 'mcsp_indikator';
        $this->pk    = 'id_indikator';
        $this->title = 'Data Indikator MCSP';

        $this->columns = [
            'id_area' => [
                'label'    => 'Area',
                'type'     => 'relasi',
                'table'    => 'mcsp_area',
                'key'      => 'id_area',
                'value'    => 'nama_area',
                'required' => true
            ],
            'kode_indikator' => [
                'label'    => 'Kode',
                'type'     => 'text',
                'required' => true
            ],
            'nama_indikator' => [
                'label'    => 'Nama Indikator',
                'type'     => 'textarea',
                'required' => true
            ],
            'bobot' => [
                'label'    => 'Bobot (%)',
                'type'     => 'number',
                'required' => true
            ],
            'dokumen' => [
                'label'    => 'File Pendukung',
                'type'     => 'file',
                'accept'   => 'pdf,doc,docx,png,jpg'
            ],
            'status' => [
                'label'    => 'Status',
                'type'     => 'select',
                'options'  => ['Aktif','Nonaktif'],
                'required' => true
            ]
        ];
    }
}
