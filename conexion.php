<?php
// Datos de tu servidor en InfinityFree
$host = "sql100.byetcluster.com"; // Este lo saqué de tu captura anterior
$user = "if0_41603394";           // Tu usuario de la base de datos
$pass = "3yVtbS7woh9";     // La contraseña que anotaste del panel
$db   = "if0_41603394_libreria";  // El nombre de la base de datos que creaste

// Crear la conexión
$conn = mysqli_connect($host, $user, $pass, $db);

// Verificar si funcionó
if (!$conn) {
    die("Error al conectar: " . mysqli_connect_error());
} else {
    // Si quieres estar segura de que conectó, puedes descomentar la línea de abajo
    // echo "Conexión exitosa"; 
}
?>