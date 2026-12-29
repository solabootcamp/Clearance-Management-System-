<?php
declare(strict_types=1);
const DB_HOST = '127.0.0.1';
const DB_NAME = 'woze_new';
const DB_USER = 'root';
const DB_PASS = '';
const APP_NAME = 'Wachemo University Clearance Management System';
const SESSION_TIMEOUT = 1800;



if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
mysqli_report(MYSQLI_REPORT_OFF);
$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($db->connect_errno) {
    http_response_code(500);
    exit('Database connection failed.  check database connection.');
}
$db->set_charset('utf8mb4');
