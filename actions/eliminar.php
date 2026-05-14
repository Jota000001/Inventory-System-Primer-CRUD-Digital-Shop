<?php
// actions/eliminar.php
session_start();
require_once '../config/db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM productos WHERE id_producto = '$id'");
$_SESSION['mensaje'] = "✓ Producto eliminado correctamente";
$_SESSION['tipo_mensaje'] = 'success';
header("Location: ../index.php");
exit();
?>