<?php
include "conexion.php";
$id=$_GET['id'];
$conexion->query("CALL eliminarProducto($id)");
header("Location: index.php");
?>