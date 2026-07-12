<?php

$pageName = $_GET['page'] ?? 'dashboard';

$routes = [
    'dashboard' => [
        'title' => 'Dashboard',
        'file' => 'pages/dashboard.php'
    ],

    'users' => [
        'title' => 'Users',
        'file' => 'pages/users.php'
    ],

    'settings' => [
        'title' => 'Settings',
        'file' => 'pages/settings.php'
    ]
];

if (!isset($routes[$pageName])) {

    http_response_code(404);

    $pageTitle = '404';
    $page = 'pages/404.php';

} else {

    $pageTitle = $routes[$pageName]['title'];
    $page = $routes[$pageName]['file'];

}

include 'layout.php';