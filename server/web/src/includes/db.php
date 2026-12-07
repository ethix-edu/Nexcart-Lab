<?php
// NexCart — database connection
// (Yes, credentials are hardcoded here. That's intentional - see the
// README's OWASP map, A05 Security Misconfiguration.)
$DB_HOST = 'nexcart-db';
$DB_USER = 'nexcart_app';
$DB_PASS = 'nexcart_app_pw';
$DB_NAME = 'nexcart';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    // A05: verbose errors leak internal details to anyone who trips one
    die('Database connection failed: ' . mysqli_connect_error());
}
