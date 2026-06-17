<?php

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    require_once 'database.php';

    $sql = 'SELECT id_sucursal, nombre FROM sistema.sucursal';

    $stmt = $pdo->query($sql);

    $sucursales = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $sql = 'SELECT id_producto, nombre FROM sistema.productos;';

    $stmt = $pdo->query($sql);

    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $sql = 'SELECT id_cliente, nombre FROM sistema.cliente';

    $stmt = $pdo->query($sql);

    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

<html>
<head>
    <title>Registrar Venta</title>
</head>

<body>
    <h1>Registrar venta</h1>

    <form method="POST">

        <label for="sucursal_id">Elige una sucursal:</label>

        <select name="sucursal_id" id="sucursal_id">

            <option value="" disabled selected>
                -- Selecciona --
            </option>

            <?php foreach ($sucursales as $sucursal) { ?>

                <option value="<?= $sucursal['id_sucursal'] ?>">
                    <?= $sucursal['nombre'] ?>
                </option>

            <?php } ?>

        </select>

        <br> 
        <label for="sucursal_id">Elige un producto:</label>
        <select name="producto_id" id="producto_id">

            <option value="" disabled selected>
                -- Selecciona --
            </option>

            <?php foreach ($productos as $producto) { ?>

                <option value="<?= $producto['id_producto'] ?>">
                    <?= $producto['nombre'] ?>
                </option>

            <?php } ?>

        </select>
        <br>
        <input type="number" value="" name="precio" placeholder="Ingresa el precio">
        <br>
        <input type="number" value="" name="cantidad" placeholder="Ingresa la cantidad">
        <br>
        <label for="cliente_id">Elige un cliente:</label>

        <select name="cliente_id" id="cliente_id">

            <option value="" disabled selected>
                -- Selecciona --
            </option>

            <?php foreach ($clientes as $cliente) { ?>

                <option value="<?= $cliente['id_cliente'] ?>">
                    <?= $cliente['nombre'] ?>
                </option>

            <?php } ?>

        </select>

<br>

        <button type="submit">Enviar</button>

    </form>
</body>
</html>

<?php
} else {
    require_once 'database.php';

    $idCliente = $_POST['cliente_id'];
    $idSucursal = $_POST['sucursal_id'];
    $idProducto = $_POST['producto_id'];
    $precio = $_POST['precio'];
    $cantidad = $_POST['cantidad'];

    $sql = '
    INSERT INTO sistema.venta
    (
        id_cliente,
        id_sucursal,
        id_producto,
        precio,
        cantidad,
        fecha_venta
    )
    VALUES
    (
        :id_cliente,
        :id_sucursal,
        :id_producto,
        :precio,
        :cantidad,
        NOW()
    )
    ';

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id_cliente' => $idCliente,
        ':id_sucursal' => $idSucursal,
        ':id_producto' => $idProducto,
        ':precio' => $precio,
        ':cantidad' => $cantidad,
    ]);

    echo 'Venta registrada correctamente';
}
