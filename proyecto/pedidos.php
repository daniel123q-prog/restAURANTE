<?php
$conexion = new mysqli("localhost", "root", "", "tamijo_restaurante");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$resultado = $conexion->query("SELECT * FROM pedidos ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedidos - Cocina</title>
    <style>
      table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    overflow: hidden;
    border-radius: 10px;
}

th {
    background-color: #2c3e50;
    color: #fff;
    text-align: left;
    padding: 12px 15px;
    font-size: 16px;
}

td {
    padding: 12px 15px;
    border-bottom: 1px solid #eee;
    font-size: 15px;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f1f1f1;
    cursor: pointer;
}
    </style>
</head>
<body>
    <h2>📋 Pedidos Recibidos</h2>
    <table>
        <thead>
            <tr>
                <th>Mesa</th>
                <th>Platos y Bebidas</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($pedido = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $pedido['mesa'] ?></td>
                    <td>
                        <ul>
                            <?php foreach (json_decode($pedido['items']) as $item): ?>
                                <li><?= htmlspecialchars($item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </td>
                    <td><?= $pedido['fecha'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>

<?php $conexion->close(); ?>
