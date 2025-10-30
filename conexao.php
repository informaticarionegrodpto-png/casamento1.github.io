<?php
$host = "localhost";
$user = "root";
$pass = ""; // sua senha do MySQL
$db = "casamento";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) die("Falha na conexão: " . mysqli_connect_error());
?>