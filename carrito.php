<?php
session_start();

$carrito = $_SESSION['carrito'] ?? [];

$total = 0;
foreach ($carrito as $item) {
    $total += $item["precio"] * $item["cantidad"];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito</title>
</head>
<body>

<h2>Tu carrito</h2>

<?php if (empty($carrito)): ?>
    <p>No hay productos en el carrito.</p>
<?php else: ?>
    <table border="1" cellpadding="10">
        <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
            <th>Eliminar</th>
        </tr>

        <?php foreach ($carrito as $id => $item): ?>
        <tr>
            <td><?= $item["nombre"] ?></td>
            <td>$<?= number_format($item["precio"], 2) ?></td>
            <td><?= $item["cantidad"] ?></td>
            <td>$<?= number_format($item["precio"] * $item["cantidad"], 2) ?></td>
            <td>
                <a href="eliminar_carrito.php?id=<?= $id ?>">X</a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

    <h3>Total: $<?= number_format($total, 2) ?></h3>

<?php endif; ?>

<a href="catalogo.php">Seguir comprando</a>

</body>
</html>
