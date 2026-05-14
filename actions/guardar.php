<?php
// actions/guardar.php
session_start();
require_once '../config/db.php';

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$marca = $_POST['marca'];
$categoria = $_POST['categoria'];
$stock = (int)$_POST['stock'];

// Verificar si el producto existe
$check = $conn->query("SELECT * FROM productos WHERE id_producto = '$id'");

if ($check->num_rows > 0) {
    $conn->query("UPDATE productos SET stock = stock + $stock WHERE id_producto = '$id'");
    $mensaje = "✓ Stock actualizado: +$stock unidades";
} else {
    $conn->query("INSERT INTO productos (id_producto, nombre, marca, categoria, stock) 
                  VALUES ('$id', '$nombre', '$marca', '$categoria', $stock)");
    $mensaje = "✓ Producto '$nombre' creado exitosamente";
}

$_SESSION['mensaje'] = $mensaje;
$_SESSION['tipo_mensaje'] = 'success';
header("Location: ../index.php");
exit();
?>