<?php
// actions/reponer.php
session_start();
require_once '../config/db.php';

$id = $_GET['id'];
$cantidad = (int)$_GET['cantidad'];

$conn->query("UPDATE productos SET stock = stock + $cantidad WHERE id_producto = '$id'");
$_SESSION['mensaje'] = "✓ Se agregaron $cantidad unidades";
$_SESSION['tipo_mensaje'] = 'success';
header("Location: ../index.php");
exit();
?>