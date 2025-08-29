<?php
$host = 'localhost';
$user = 'cfa98663';
$pass = 'HSOkYskbkdaKjSYzJrrN';
$dbname = 'cfa98663_bd_clientes';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
