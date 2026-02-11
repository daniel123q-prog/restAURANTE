<?php
// Conexión
$conexion = new mysqli("localhost", "root", "", "tamijo_restaurante");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect);
}

// Recibir datos del formulario
$mesa = isset($_POST['mesa']) ? intval($_POST['mesa']) : 0;
$items = isset($_POST['items']) ? trim($_POST['items']) : '';

if ($mesa > 0 && !empty($items)) {
    $sql = "INSERT INTO pedidos (mesa, items) VALUES (?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("is", $mesa, $items);

   if ($stmt->execute()) {
    echo "ok";  
} else {
    echo "error";  
}
    $stmt->close();
} else {
    echo "Error: datos inválidos.";
}

$conexion->close();
?>
