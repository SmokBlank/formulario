<?php
session_start();
require_once 'clases/Producto.php';
require_once 'clases/Categoria.php';

if (isset($_POST['nombre'], $_POST['stock'])) {
    if (!isset($_SESSION['categoria'])) {
        $_SESSION['categoria'] = serialize(new Categoria("Electrónica"));
    }

    $categoria = unserialize($_SESSION['categoria']);
    try {
        $categoria->actualizarProducto($_POST['nombre'], intval($_POST['stock']));
        $_SESSION['categoria'] = serialize($categoria);
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}

header("Location: index.php");
exit;
?>
