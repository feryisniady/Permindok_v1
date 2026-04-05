<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] 	= "epermenperin/rekap_matriks/index";
$route['404_override'] 			= '';
$route['translate_uri_dashes'] 	= FALSE;

/*Auth Registrasi*/
$route['registrasi'] 			= 'auth/simpan_registrasi';
$route['otp/(:num)'] 			= 'auth/otp/$1';
$route['input_otp'] 			= 'auth/cek_otp';
$route['aktivasi/(:any)'] 		= 'auth/aktivasi/$1';
$route['block'] 				= 'auth/block_access';

//Modules Utama
$route['login'] 				= 'auth/login_ajax';
$route['logout']				= 'auth/logout';
$route['dashboard'] 			= 'dashboard/index';
$route['role']					= 'role';
$route['regenerate-captcha'] 	= 'auth/regenerate_captcha';
$route['cfg/pengguna'] 			= 'pengguna';


/*Modules MCSP KPK*/
$route['mcsp'] 					= 'mcsp/beranda';
$route['mcsp_login'] 			= 'mcsp/auth/login_ajax';
$route['mcsp_data']				= 'mcsp/mcsp';
$route['mcsp_dashboard']		= 'mcsp/dashboard';
$route['mcsp_captcha'] 			= 'mcsp/auth/regenerate_captcha';

// Laporan MCSP
$route['mcsp/laporan']             = 'mcsp/laporan/index';
$route['mcsp/laporan/api_laporan'] = 'mcsp/laporan/api_laporan';
$route['mcsp/laporan/cetak_pdf']   = 'mcsp/laporan/cetak_pdf';
$route['mcsp/laporan/cetak_tabel']   = 'mcsp/laporan/export_pdf_tabel';


/*Routes LHKAN*/
$route['pasti']             	  = 'lhkpn/dashboard';
$route['response'] 				  = 'lhkpn/lhkan/index';
$route['belum_lapor']             = 'lhkpn/lhkan/pegawai_belum_lapor';
$route['simpeg_sync']             = 'lhkpn/lhkan/refresh_simpeg';

/*NEXTCLOUD*/
$route['nc']	             	  = 'nextcloud/index';
$route['nc_create']            	  = 'nextcloud/nc_create_folder';
$route['nc_folder']          	  = 'nextcloud/get_folders';

/*Routes Menu*/
$route['menu']					= 'menu';
$route['edit/(:num)']			= 'menu/get/$1';
$route['update']				= 'menu/update';
$route['hapus/(:num)']			= 'menu/hapus/$1';
$route['clear-cache'] 			= 'menu/clear_sidebar_cache';

/*Routes Group*/
$route['group']					= 'group';
$route['group_edit/(:num)']		= 'group/get/$1';
$route['group_hapus/(:num)']	= 'group/hapus/$1';

/*API ENDPOINT*/
$route['public_api/(:any)'] 	= 'public_api/index/$1';
$route['public_api_ext'] 		= 'public_api/external';


/*Modul e-Permenperin*/
$route['epermenperin/matriks']	    		= 'epermenperin/rekap_matriks/index';
$route['epermenperin/md']	    			= 'epermenperin/master_dokumen/index';
$route['epermenperin/list_dokumen']	    	= 'epermenperin/permintaan/list_master_dokumen';
$route['epermenperin/list_permintaan']	    = 'epermenperin/permintaan/index';
$route['epermenperin/t_permintaan']	       	= 'epermenperin/permintaan/create_form';
$route['kirim_permintaan']	    			= 'epermenperin/permintaan/create';
$route['list_opd']	    					= 'epermenperin/permintaan/list_opd'; 
$route['detail_permintaan/(:any)'] 			= 'epermenperin/permintaan/detail/$1';


// OPD - List permintaan
/*$route['epermenperin/permintaan_opd'] 			= 'epermenperin/permintaan_opd/index';
$route['epermenperin/permintaan_opd/ajax_list'] = 'epermenperin/permintaan_opd/ajax_list';

// OPD - Detail pemenuhan
$route['epermenperin/permintaan_opd/(:num)'] 				= 'epermenperin/permintaan_opd/detail/$1';
$route['epermenperin/permintaan_opd/(:num)/ajax_pemenuhan'] = 'epermenperin/permintaan_opd/ajax_pemenuhan/$1';

// OPD - Upload file pemenuhan
$route['epermenperin/pemenuhan_opd/(:num)/upload'] = 'epermenperin/permintaan_opd/upload/$1';
$route['epermenperin/pemenuhan_opd/(:num)/files']  = 'epermenperin/permintaan_opd/files/$1';*/

