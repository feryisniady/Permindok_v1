<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lhkpn extends MX_Controller {

    private $nextcloud_url;
    private $nextcloud_username;
    private $nextcloud_password;

    public function __construct() {
        parent::__construct();
        $this->load->model('Lhkan_model', 'lhkan');
        $this->load->library('upload');

        // Load konfigurasi Nextcloud
        $this->nextcloud_url = $this->config->item('nextcloud_url') . 'fery/LHKPN/';
        $this->nextcloud_username = $this->config->item('nextcloud_username');
        $this->nextcloud_password = $this->config->item('nextcloud_password');
    }

    public function index() {
        $this->load->view('lhkpn/lhkpn/upload_lhkpn');
    }

    public function upload() {
        $config['upload_path']      = './dist/assets/spt_file/';
        $config['allowed_types']    = 'jpg|jpeg|png|pdf';
        $config['max_size']         = 5000;
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('file')) {
            echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
        } else {
            $fileData = $this->upload->data();
            $filePath = $fileData['full_path']; 
            $fileName = $fileData['file_name'];

            // Upload ke Nextcloud
            $upload_result = $this->upload_to_nextcloud($filePath, $fileName);

            if ($upload_result) {
                // Buat Public Link Otomatis
                $public_link = $this->create_public_link('/LHKPN/'.$fileName);

                // Simpan metadata ke database dengan public link
                $this->lhkan->save_file_metadata($fileName, $this->nextcloud_url . $fileName, $public_link);

                echo json_encode(['status' => 'success', 'message' => 'File berhasil diupload ke Nextcloud', 'public_link' => $public_link]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal upload ke Nextcloud']);
            }
        }
    }

    private function upload_to_nextcloud($filePath, $fileName) {
        $ch = curl_init();
        $url = $this->nextcloud_url . $fileName; // Lokasi tujuan di Nextcloud

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERPWD, $this->nextcloud_username . ":" . $this->nextcloud_password);
        curl_setopt($ch, CURLOPT_PUT, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_INFILE, fopen($filePath, 'r'));
        curl_setopt($ch, CURLOPT_INFILESIZE, filesize($filePath));

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($http_code == 201 || $http_code == 204);
    }

    /**
    * Fungsi untuk membuat public link otomatis setelah file diupload ke Nextcloud
    */
    private function create_public_link($file_path) {
        $api_url = "https://ruangdata.sampangkab.go.id/ocs/v2.php/apps/files_sharing/api/v1/shares";
        $data = [
            'path' => $file_path,
            'shareType' => 3, // Public link
            'permissions' => 1 // Read-only
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_USERPWD, $this->nextcloud_username . ":" . $this->nextcloud_password);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['OCS-APIREQUEST: true']);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Debugging: Simpan response API ke log file
        file_put_contents('./logs/nextcloud_api_log.txt', "Response Code: $http_code\nResponse: $response\n", FILE_APPEND);

        // Parsing response XML untuk mendapatkan public URL
        $xml = simplexml_load_string($response);
        return ($xml->meta->status == 'ok') ? (string) $xml->data->url : false;
    }

    public function list_files() {

        $data = [

            'title' => "Data File Ruangdata",
            'files' => $this->lhkan->get_uploaded_files()
        ];
        
        $this->template->load('tmpl/dashboard','lhkpn/lhkpn_list', $data);
    }

    public function delete($id) {
        $file = $this->db->get_where('lhkpn_files', ['id' => $id])->row();

        if ($file) {
            $delete_result = $this->delete_from_nextcloud($file->file_name);
            if ($delete_result) {
                $this->db->delete('lhkpn_files', ['id' => $id]);
                redirect('lhkpn/list_files');
            } else {
                echo "Gagal menghapus file dari Nextcloud";
            }
        } else {
            echo "File tidak ditemukan";
        }
    }

    private function delete_from_nextcloud($fileName) {
        $ch = curl_init();
        $url = $this->nextcloud_url . $fileName;

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERPWD, $this->nextcloud_username . ":" . $this->nextcloud_password);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($http_code == 204 || $http_code == 200);
    }
}
?>
