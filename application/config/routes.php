<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

/* AUTH */
$route['auth'] = 'auth';
$route['auth/proses'] = 'auth/proses';
$route['auth/logout'] = 'auth/logout';

/* DASHBOARD */
$route['dashboard'] = 'admin/dashboard';
$route['dashboard/index'] = 'admin/dashboard/index';