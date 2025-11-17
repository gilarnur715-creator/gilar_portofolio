<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// GANTI 'Home::index' JADI 'Cv::index'
$routes->get('/', 'Cv::index'); 

// TAMBAHKAN SEMUA RUTE INI
$routes->get('/keahlian', 'Cv::keahlian');
$routes->get('/pendidikan', 'Cv::pendidikan');
$routes->get('/pengalaman', 'Cv::pengalaman');
$routes->get('/proyek', 'Cv::proyek');