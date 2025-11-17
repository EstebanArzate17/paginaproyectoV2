<?php
session_start();
include "conexion.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID de producto no válido.");
}

// Obtener datos del producto desde la base
$sql = "SELECT * FROM productos WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($producto = mysqli_fetch_assoc($result)) {

    // Si no existe carrito, lo creamos
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }

    // Si ya existe el producto, aumentar cantidad
    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad']++;
    } else {
        $_SESSION['carrito'][$id] = [
            "nombre" => $producto['nombre'],
            "precio" => $producto['precio'],
            "cantidad" => 1
        ];
    }

    header("Location: carrito.php");
    exit();

} else {
    echo "Producto no encontrado.";
}
?>
