<?php
include "conexion.php";
$id=$_POST['id'];
$nombre=$_POST['nombre'];
$anio=$_POST['año'];
$juego=$_POST['juego'];
$conexion->query("CALL actualizarProducto($id,'$nombre',$anio,'$juego')");
header("Location: index.php");
?>