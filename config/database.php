<?php
// config/database.php
$conn = null;
date_default_timezone_set('America/Lima');

if (!extension_loaded('mysqli')) {
    return; // mysqli no disponible en entorno local — $conn queda null
}

$host     = 'localhost';
$username = 'iaplokxt_ifast_shipping';
$password = '_U+;5F@W-kge';
$database = 'iaplokxt_ifast_db';

try {
    $conn = new mysqli($host, $username, $password, $database);
    if ($conn->connect_error) {
        $conn = null;
    } else {
        $conn->set_charset("utf8mb4");
    }
} catch (Throwable $e) {
    $conn = null;
}
?>