<?php

require_once 'database.php';

$sql = '
SELECT
    v.id_venta,
    c.nombre AS cliente,
    s.nombre AS sucursal,
    p.nombre AS producto,
    v.precio,
    v.cantidad,
    (v.precio * v.cantidad) AS total,
    v.fecha_venta
FROM sistema.venta v
INNER JOIN sistema.cliente c
    ON c.id_cliente = v.id_cliente
INNER JOIN sistema.sucursal s
    ON s.id_sucursal = v.id_sucursal
INNER JOIN sistema.productos p
    ON p.id_producto = v.id_producto
ORDER BY v.id_venta DESC
';

$stmt = $pdo->query($sql);

$ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Lista de Ventas</title>
</head>
<body>

    <h1>Listado de Ventas</h1>

    <table border="1" cellpadding="5">

        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Sucursal</th>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Total</th>
                <th>Fecha</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($ventas as $venta) { ?>

                <tr>
                    <td><?= $venta['id_venta'] ?></td>
                    <td><?= htmlspecialchars($venta['cliente']) ?></td>
                    <td><?= htmlspecialchars($venta['sucursal']) ?></td>
                    <td><?= htmlspecialchars($venta['producto']) ?></td>
                    <td><?= $venta['precio'] ?></td>
                    <td><?= $venta['cantidad'] ?></td>
                    <td><?= $venta['total'] ?></td>
                    <td><?= $venta['fecha_venta'] ?></td>
                </tr>

            <?php } ?>

        </tbody>

    </table>

</body>
</html>
