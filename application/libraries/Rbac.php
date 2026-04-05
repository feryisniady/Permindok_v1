<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * RBAC Library (CI3 + HMVC friendly + routes alias friendly)
 * - Sumber data RBAC: DB core (default connection)
 * - Pencocokan menu: berdasarkan URI publik (segmen), bukan fetch_class().
 * - Support: modul HMVC (module/alias), controller utama (controller), dan subpath action.
 */
class Rbac
{
    /** @var CI_Controller */
    protected $CI;

    /** @var CI_DB_query_builder */
    protected $db; // DB core (starter_kit)

    /** @var int */
    protected $superadmin_id = 1;

    /** @var array */
    protected $allowed_actions = ['akses','tambah','edit','hapus','lihat'];

    public function __construct($params = [])
    {
        $this->CI = &get_instance();

        // gunakan koneksi DB core (default)
        $this->db = $this->CI->db;

        if (isset($params['superadmin_id'])) {
            $this->superadmin_id = (int)$params['superadmin_id'];
        }
    }

    /**
     * Paksa cek akses 'akses' untuk halaman saat ini.
     * Jika gagal -> show_error 403
     */
    public function require_current($aksi = 'akses')
    {
        if (!$this->can($aksi)) {
            show_error('Akses ditolak', 403, 'Forbidden');
        }
        return true;
    }

    /**
     * Cek permission untuk halaman saat ini (berdasarkan URI publik).
     */
    public function can($aksi)
    {
        $aksi = strtolower(trim((string)$aksi));
        if (!in_array($aksi, $this->allowed_actions, true)) return false;

        $id_role = (int)($this->CI->session->userdata('login_session')['id_roles'] ?? 0);
        if ($id_role <= 0) return false;

        // superadmin by ID
        if ($id_role === $this->superadmin_id) return true;

        $url_menu = $this->resolve_menu_url();
        if ($url_menu === '') return false;

        $menu = $this->db->select('id_menu')
            ->from('menus')
            ->where('url', $url_menu)
            ->limit(1)
            ->get()
            ->row();

        if (!$menu) return false;

        $akses = $this->db->get_where('role_menus', [
            'id_roles' => $id_role,
            'id_menu'  => (int)$menu->id_menu
        ])->row();

        if (!$akses) return false;

        return ((int)($akses->{$aksi} ?? 0) === 1);
    }

    /**
     * Resolve menu url dari request (routes alias friendly).
     *
     * PRIORITAS PENCARIAN:
     * 1) module/alias  => seg1/seg2 (HMVC + routes alias)
     * 2) controller    => seg1 (controller utama)
     * 3) full uri      => fallback
     */
    public function resolve_menu_url()
    {
        $uri_full = trim(uri_string(), '/'); // contoh: epermenperin/md/create

        // Jika root
        if ($uri_full === '') return 'dashboard'; // boleh kamu sesuaikan

        $seg1 = trim((string)$this->CI->uri->segment(1), '/'); // contoh: epermenperin atau pengguna atau md
        $seg2 = trim((string)$this->CI->uri->segment(2), '/'); // contoh: md atau index

        // Case A: HMVC module/alias (epermenperin/md)
        if ($seg1 !== '' && $seg2 !== '') {
            $candidate = $seg1 . '/' . $seg2;

            // cocokkan langsung ke menus.url
            if ($this->menu_exists($candidate)) {
                return $candidate;
            }
        }

        // Case B: controller utama (pengguna)
        if ($seg1 !== '' && $this->menu_exists($seg1)) {
            return $seg1;
        }

        // Case C: fallback ke full uri (jika memang kamu simpan lengkap)
        if ($this->menu_exists($uri_full)) {
            return $uri_full;
        }

        // Jika tidak ada, kosongkan (berarti tidak terdaftar di tabel menus)
        return '';
    }

    /**
     * Helper: cek menu ada di tabel menus (db core)
     */
    protected function menu_exists($url)
    {
        $url = trim((string)$url, '/');
        if ($url === '') return false;

        $cnt = (int)$this->db->from('menus')->where('url', $url)->count_all_results();
        return $cnt > 0;
    }
}
