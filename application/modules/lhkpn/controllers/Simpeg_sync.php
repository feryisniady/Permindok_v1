<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Simpeg_sync extends MX_Controller {

    private $api_url = 'http://114.5.33.244/simpegv2/api/public/get_data_pegawai?offset=0&token=c233dbd13aaf83ae29b29339c4086279';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /*public function index()
    {
        $json = file_get_contents($this->api_url);
        $response = json_decode($json, true);

        if ($response && isset($response['status']) && $response['status'] == 1 && isset($response['data'])) {
            $data       = $response['data'];
            $inserted   = 0;
            $updated    = 0;
            $timestamp  = date('Y-m-d H:i:s');

            foreach ($data as $pegawai) {
                $nip = $pegawai['nip'];

                // Data yang akan disimpan
                // Bersihkan semua isian array jika ada tipe array
                $pegawaiData = [
                    'nip'            => isset($pegawai['nip']) ? (is_array($pegawai['nip']) ? '' : $pegawai['nip']) : '',
                    'nm_pegawai'     => isset($pegawai['nama']) ? (is_array($pegawai['nama']) ? '' : $pegawai['nama']) : '',
                    'gelar_depan'    => isset($pegawai['gelar_depan']) ? (is_array($pegawai['gelar_depan']) ? '' : $pegawai['gelar_depan']) : '',
                    'gelar_belakang' => isset($pegawai['gelar_belakang']) ? (is_array($pegawai['gelar_belakang']) ? '' : $pegawai['gelar_belakang']) : '',
                    'jenis_kelamin'  => isset($pegawai['jenis_kelamin']) ? (is_array($pegawai['jenis_kelamin']) ? '' : $pegawai['jenis_kelamin']) : '',
                    'jabatan'        => isset($pegawai['jabatan']) ? (is_array($pegawai['jabatan']) ? '' : $pegawai['jabatan']) : '',
                    'email'          => isset($pegawai['email']) ? (is_array($pegawai['email']) ? '' : $pegawai['email']) : '',
                    'unit_kerja'     => isset($pegawai['unit_kerja']) ? (is_array($pegawai['unit_kerja']) ? '' : $pegawai['unit_kerja']) : '',
                    'mst_satker'     => isset($pegawai['satuan_kerja']) ? (is_array($pegawai['satuan_kerja']) ? '' : $pegawai['satuan_kerja']) : '',
                    'pangkat'        => isset($pegawai['pangkat']) ? (is_array($pegawai['pangkat']) ? '' : $pegawai['pangkat']) : '',
                    'id_esl'         => isset($pegawai['id_esl']) ? $pegawai['id_esl'] : 0,
                    'created_at'     => $timestamp,
                    'updated_at'     => $timestamp,
                ];


                // Cek apakah sudah ada
                $this->db->where('nip', $nip);
                $exists = $this->db->get('tbl_simpeg_sync')->row();

                if ($exists) {
                    // Update data lama (jangan ubah created_at)
                    unset($pegawaiData['created_at']);
                    $this->db->where('nip', $nip);
                    $this->db->update('tbl_simpeg_sync', $pegawaiData);
                    $updated++;
                } else {
                    // Insert data baru
                    $this->db->insert('tbl_simpeg_sync', $pegawaiData);
                    $inserted++;
                }
            }

            echo "✅ Sinkronisasi selesai. Inserted: $inserted, Updated: $updated";
        } else {
            echo "❌ Gagal mengambil data dari API SIMPEG.";
        }
    }*/

    /*public function index()
    {
        $json = file_get_contents($this->api_url);
        $response = json_decode($json, true);

        if ($response && isset($response['status']) && $response['status'] == 1 && isset($response['data'])) {
            $data       = $response['data'];
            $inserted   = 0;
            $updated    = 0;
            $timestamp  = date('Y-m-d H:i:s');
            $logList    = [];

            foreach ($data as $pegawai) {
                $nip = $pegawai['nip'];

                $pegawaiData = [
                    'nip'            => isset($pegawai['nip']) ? (is_array($pegawai['nip']) ? '' : $pegawai['nip']) : '',
                    'nm_pegawai'     => isset($pegawai['nama']) ? (is_array($pegawai['nama']) ? '' : $pegawai['nama']) : '',
                    'gelar_depan'    => isset($pegawai['gelar_depan']) ? (is_array($pegawai['gelar_depan']) ? '' : $pegawai['gelar_depan']) : '',
                    'gelar_belakang' => isset($pegawai['gelar_belakang']) ? (is_array($pegawai['gelar_belakang']) ? '' : $pegawai['gelar_belakang']) : '',
                    'jenis_kelamin'  => isset($pegawai['jenis_kelamin']) ? (is_array($pegawai['jenis_kelamin']) ? '' : $pegawai['jenis_kelamin']) : '',
                    'jabatan'        => isset($pegawai['jabatan']) ? (is_array($pegawai['jabatan']) ? '' : $pegawai['jabatan']) : '',
                    'email'          => isset($pegawai['email']) ? (is_array($pegawai['email']) ? '' : $pegawai['email']) : '',
                    'unit_kerja'     => isset($pegawai['unit_kerja']) ? (is_array($pegawai['unit_kerja']) ? '' : $pegawai['unit_kerja']) : '',
                    'mst_satker'     => isset($pegawai['satuan_kerja']) ? (is_array($pegawai['satuan_kerja']) ? '' : $pegawai['satuan_kerja']) : '',
                    'pangkat'        => isset($pegawai['pangkat']) ? (is_array($pegawai['pangkat']) ? '' : $pegawai['pangkat']) : '',
                    'id_esl'         => isset($pegawai['id_esl']) ? $pegawai['id_esl'] : 0,
                    'created_at'     => $timestamp,
                    'updated_at'     => $timestamp,
                ];

                // Cek apakah NIP sudah ada
                $this->db->where('nip', $nip);
                $exists = $this->db->get('tbl_simpeg_sync')->row();

                $logData = [
                    'nip'               => isset($pegawai['nip']) ? (is_array($pegawai['nip']) ? '' : $pegawai['nip']) : '',
                    'nama'              => isset($pegawai['nama']) ? (is_array($pegawai['nama']) ? '' : $pegawai['nama']) : '',
                    'unit_kerja'        => isset($pegawai['unit_kerja']) ? (is_array($pegawai['unit_kerja']) ? '' : $pegawai['unit_kerja']) : '',
                    'synced_by'         => 'system',
                    'timestamp'         => $timestamp
                ];

                if ($exists) {
                    // Update data lama (jangan ubah created_at)
                    unset($pegawaiData['created_at']);
                    $this->db->where('nip', $nip);
                    $this->db->update('tbl_simpeg_sync', $pegawaiData);
                    $updated++;
                    $logData['aksi'] = 'update';
                } else {
                    // Insert data baru
                    $this->db->insert('tbl_simpeg_sync', $pegawaiData);
                    $inserted++;
                    $logData['aksi'] = 'insert';
                }

                $logList[] = $logData;
            }

            if (!empty($logList) && is_array($logList)) {
                $validLog = [];
                foreach ($logList as $log) {
                    if (isset($log['nip']) && is_string($log['nip'])) {
                        $validLog[] = $log;
                    }
                }

                if (!empty($validLog)) {
                    $this->db->insert_batch('tbl_simpeg_sync_log', $validLog);
                }
            }

            echo "✅ Sinkronisasi selesai... Inserted: $inserted, Updated: $updated";
        } else {
            echo "❌ Gagal mengambil data dari API SIMPEG.";
        }
    }*/


    /*Sinkronisasi By NIP, Riwayat Sinkronisasi*/
    public function index()
    {
        $json = file_get_contents($this->api_url);
        $response = json_decode($json, true);

        if ($response && isset($response['status']) && $response['status'] == 1 && isset($response['data'])) {
            $data       = $response['data'];
            $inserted   = 0;
            $updated    = 0;
            $timestamp  = date('Y-m-d H:i:s');
            $logList    = [];

            foreach ($data as $pegawai) {
                $nip = isset($pegawai['nip']) ? (is_array($pegawai['nip']) ? '' : $pegawai['nip']) : '';

                if ($nip == '') continue; // Skip data yang tidak valid

                // Format data pegawai
                $pegawaiData = [
                    'nip'            => $nip,
                    'nm_pegawai'     => isset($pegawai['nama']) ? (is_array($pegawai['nama']) ? '' : $pegawai['nama']) : '',
                    'gelar_depan'    => isset($pegawai['gelar_depan']) ? (is_array($pegawai['gelar_depan']) ? '' : $pegawai['gelar_depan']) : '',
                    'gelar_belakang' => isset($pegawai['gelar_belakang']) ? (is_array($pegawai['gelar_belakang']) ? '' : $pegawai['gelar_belakang']) : '',
                    'jenis_kelamin'  => isset($pegawai['jenis_kelamin']) ? (is_array($pegawai['jenis_kelamin']) ? '' : $pegawai['jenis_kelamin']) : '',
                    'jabatan'        => isset($pegawai['jabatan']) ? (is_array($pegawai['jabatan']) ? '' : $pegawai['jabatan']) : '',
                    'email'          => isset($pegawai['email']) ? (is_array($pegawai['email']) ? '' : $pegawai['email']) : '',
                    'unit_kerja'     => isset($pegawai['unit_kerja']) ? (is_array($pegawai['unit_kerja']) ? '' : $pegawai['unit_kerja']) : '',
                    'mst_satker'     => isset($pegawai['satuan_kerja']) ? (is_array($pegawai['satuan_kerja']) ? '' : $pegawai['satuan_kerja']) : '',
                    'pangkat'        => isset($pegawai['pangkat']) ? (is_array($pegawai['pangkat']) ? '' : $pegawai['pangkat']) : '',
                    'id_esl'         => isset($pegawai['id_esl']) ? $pegawai['id_esl'] : 0,
                    'updated_at'     => $timestamp
                ];

                $this->db->where('nip', $nip);
                $exists = $this->db->get('tbl_simpeg_sync')->row();

                if ($exists) {
                    // Hanya update jika ada perbedaan data
                    $changed = false;
                    foreach ($pegawaiData as $key => $value) {
                        if (isset($exists->$key) && $exists->$key != $value) {
                            $changed = true;
                            break;
                        }
                    }

                    if ($changed) {
                        $this->db->where('nip', $nip);
                        $this->db->update('tbl_simpeg_sync', $pegawaiData);
                        $updated++;

                        $logList[] = [
                            'nip'        => $nip,
                            'nama'       => $pegawaiData['nm_pegawai'],
                            'unit_kerja' => $pegawaiData['unit_kerja'],
                            'aksi'       => 'update',
                            'synced_by'  => 'system',
                            'timestamp'  => $timestamp
                        ];
                    }
                } else {
                    // Tambahkan created_at untuk insert baru
                    $pegawaiData['created_at'] = $timestamp;
                    $this->db->insert('tbl_simpeg_sync', $pegawaiData);
                    $inserted++;

                    $logList[] = [
                        'nip'        => $nip,
                        'nama'       => $pegawaiData['nm_pegawai'],
                        'unit_kerja' => $pegawaiData['unit_kerja'],
                        'aksi'       => 'insert',
                        'synced_by'  => 'system',
                        'timestamp'  => $timestamp
                    ];
                }
            }

            if (!empty($logList)) {
                $this->db->insert_batch('tbl_simpeg_sync_log', $logList);
            }

            echo json_encode([
                'status'   => true,
                'message'  => "Sinkronisasi selesai",
                'inserted' => $inserted,
                'updated'  => $updated
            ]);
        } else {
            echo json_encode([
                'status'  => false,
                'message' => "Gagal mengambil data dari API SIMPEG"
            ]);
        }
    }

    // Tambahan: Ambil riwayat log berdasarkan NIP
    public function log_by_nip($nip = null)
    {
        if (!$nip) {
            echo json_encode(['status' => false, 'message' => 'NIP tidak ditemukan']);
            return;
        }

        $this->db->where('nip', $nip);
        $this->db->order_by('timestamp', 'DESC');
        $logs_raw   = $this->db->get('tbl_simpeg_sync_log')->result();
        $logs       = [];

        foreach ($logs_raw as $log) {
            $logs[] = [
                'nip'           => $log->nip,
                'nama'          => $log->nama,
                'unit_kerja'    => $log->unit_kerja,
                'aksi'          => $log->aksi,
                'timestamp'     => IndonesiaTgl($log->timestamp) . ' ' . date('H:i', strtotime($log->timestamp)) . ' WIB'
            ];
        }

        echo json_encode(['status' => true, 'data' => $logs]);
    }
}
