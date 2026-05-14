<?php
// actions/vender.php
session_start();
require_once '../config/db.php';

$id = $_GET['id'];
$cantidad = (int)$_GET['cantidad'];

$result = $conn->query("SELECT stock, nombre FROM productos WHERE id_producto = '$id'");
$producto = $result->fetch_assoc();

if ($producto['stock'] >= $cantidad) {
    $conn->query("UPDATE productos SET stock = stock - $cantidad WHERE id_producto = '$id'");
    $_SESSION['mensaje'] = "✓ Venta realizada: $cantidad unidad(es) de {$producto['nombre']}";
    $_SESSION['tipo_mensaje'] = 'success';
} else {
    $_SESSION['mensaje'] = "✗ Stock insuficiente. Solo hay {$producto['stock']} unidades";
    $_SESSION['tipo_mensaje'] = 'error';
}
header("Location: ../index.php");
exit();
?>