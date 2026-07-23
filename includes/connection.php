<?php

$serverName = $_SERVER['SERVER_NAME'] ?? '';
$serverAddr = $_SERVER['SERVER_ADDR'] ?? '';
$onLocal = (strpos($serverName, 'localhost') !== false)
    || in_array($serverAddr, ['127.0.0.1', '::1'])
    || (php_sapi_name() === 'cli');

if ($onLocal) {
    // xampp
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'mystore';
} else {
    // InfinityFree 
    $host = 'sql304.infinityfree.com';
    $username = 'if0_40378064';
    $password = '2hJcynEQKINrtf';
    $database = 'if0_40378064_mystore';
}

$con = mysqli_connect($host, $username, $password, $database);

if (!$con) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    die('Database connection failed. Check server logs.');
}
?>