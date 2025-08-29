<?php
include 'db.php';
$res = $conn->query("SELECT SUM(cantidad) AS total FROM bingo_reservas");
$total = (int) $res->fetch_assoc()['total'];
echo 253 - $total;
