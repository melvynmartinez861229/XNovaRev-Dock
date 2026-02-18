<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Test de conexión a DB<br>";

$host = 'db';
$user = 'xnova';
$pass = 'xnova';
$db = 'xnova';

echo "Intentando conectar a: $host<br>";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    echo "Error de conexión: " . $mysqli->connect_error;
    exit;
}

echo "Conexión exitosa!<br>";
echo "Server: " . $mysqli->server_info . "<br>";

$result = $mysqli->query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = 'xnova'");
$row = $result->fetch_assoc();
echo "Tablas en xnova: " . $row['count'] . "<br>";

$mysqli->close();
?>
