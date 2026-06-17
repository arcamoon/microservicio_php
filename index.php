<?php

header('Content-Type: application/json');

require_once 'database.php';

try {
    $sql = 'SELECT id_sucursal, nombre FROM sistema.sucursal;';

    $stmt = $pdo->query($sql);

    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($productos);
} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        'error' => $e->getMessage(),
    ]);
}
