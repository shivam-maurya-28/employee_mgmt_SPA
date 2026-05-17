<?php
$page = $_GET['page'] ?? 'dashboard';
$routes = [

    'login' => 'pages/login.php',
    'dashboard' => 'pages/dashboard.php',
    'employees' => 'pages/employees.php',
    'departments' => 'pages/departments.php'
];
if(array_key_exists($page, $routes)){
    include $routes[$page];
} else {
    include 'pages/404.php';
}