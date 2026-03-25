<?php
session_start();
$host = 'localhost';
$user = 'root';
$password = '';
$db   = 'registro';

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

