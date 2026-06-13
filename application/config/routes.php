<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
*/

// Rute Default: Arahkan ke Dashboard
$route['default_controller'] = 'Laporan/Dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// ==========================================
// 1. RUTE WEB KLASIK (Tampilan HTML / Session)
// ==========================================
$route['dashboard'] = 'Laporan/Dashboard/index';
$route['auth/login'] = 'Laporan/Auth/login';
$route['auth/register'] = 'Laporan/Auth/register';
$route['auth/logout'] = 'Laporan/Auth/logout';

$route['laporan'] = 'Laporan/Laporan/index';
$route['laporan/tambah'] = 'Laporan/Laporan/tambah';
$route['laporan/edit/(:num)'] = 'Laporan/Laporan/edit/$1';
$route['laporan/hapus/(:num)'] = 'Laporan/Laporan/hapus/$1';

// ==========================================
// 2. RUTE RESTful API (JSON / JWT / Postman)
// ==========================================
$route['api/auth/register'] = 'Api/Auth/register';
$route['api/auth/login'] = 'Api/Auth/login';
$route['api/auth/logout'] = 'Api/Auth/logout';
$route['api/auth/me'] = 'Api/Auth/me';

// Rute API Laporan Kerusakan sesuai Soal 7
$route['api/laporan/stats'] = 'Api/Laporan/stats';
$route['api/laporan/(:num)'] = 'Api/Laporan/handle/$1';
$route['api/laporan'] = 'Api/Laporan/handle';
