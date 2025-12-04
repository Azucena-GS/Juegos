<?php
// mostrar errores de PHP para depuración (quita esto en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "conexion.php";

// validar que vengan los datos
if (!isset($_POST['nombre'], $_POST['año'], $_POST['juego'])) {
    die("Faltan datos POST: nombre, año o juego.");
}

// escapar entradas (evita problemas con comillas)
$nombre = $conexion->real_escape_string($_POST['nombre']);
$anio   = (int) $_POST['año']; // forzar int
$juego  = $conexion->real_escape_string($_POST['juego']);

$query = "CALL insertarProducto('$nombre', $anio, '$juego')";

// limpiar resultados pendientes (importante si ya se hicieron CALLs antes)
while ($conexion->more_results() && $conexion->next_result()) {
    // vaciar resultados previos
}

// ejecutar y comprobar error
if (!$conexion->query($query)) {
    // imprimir información útil para depurar:
    die("Error ejecutando query: " . $conexion->error . "\nQuery: " . $query);
}

// todo bien: redirigir
header("Location: index.php");
exit;
?>
