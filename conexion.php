<?php
$host = "postgres";      // Nombre del servicio en el compose
$bd = "formularios_pg";
$user = "usuario";
$password = "password";

try {
    $conexion = new PDO("pgsql:host=$host;dbname=$bd", $user, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
