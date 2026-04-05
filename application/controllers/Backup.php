<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');
// application/controllers/Backup.php
class Backup extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        cek_login();
    }


    public function index() 
    {
        $data = [
            'title' => "Backup db"
        ];

        $this->template->load('tmpl/layout', 'laporan/backup', $data);
    }

    public function backup_all() {
        $this->load->dbutil();

        // Backup database
        $prefs = array('format' => 'zip', 'filename' => 'backup_db.sql');
        $backup = $this->dbutil->backup($prefs);
        write_file(FCPATH . 'backup/backup_db_' . date('Ymd_His') . '.zip', $backup);

        // Backup source code
        /*$zip = new ZipArchive();
        $zipname = 'backup_source_' . date('Ymd_His') . '.zip';
        $zip->open(FCPATH . 'backup/' . $zipname, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $this->_zip_folder($zip, FCPATH . 'application', 'application');
        $this->_zip_folder($zip, FCPATH . 'assets', 'assets');
        $this->_zip_folder($zip, FCPATH . 'dist', 'dist');

        $zip->close();
*/
        echo '✅ Backup selesai!';
    }

    private function _zip_folder($zip, $folder, $base) {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($folder),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = $base . '/' . substr($filePath, strlen($folder) + 1);
                $zip->addFile($filePath, $relativePath);
            }
        }
    }
}


/* End of file Backup.php */
/* Location: ./application/controllers/Backup.php */