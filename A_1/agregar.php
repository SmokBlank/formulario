<?php
session_start();
require_once 'clases/Producto.php';
require_once 'clases/Categoria.php';

if (isset($_POST['nombre'], $_POST['precio'], $_POST['stock'])) {
    if (!isset($_SESSION['categoria'])) {
        $_SESSION['categoria'] = serialize(new Categoria("Electrónica"));
    }

    $categoria = unserialize($_SESSION['categoria']);
    $producto = new Producto($_POST['nombre'], floatval($_POST['precio']), intval($_POST['stock']));

    // Si ya existe, actualiza el stock
    foreach ($categoria->productos as $p) {
        if ($p->nombre === $_POST['nombre']) {
            $p->precio = floatval($_POST['precio']);
            $p->stock = intval($_POST['stock']);
            $_SESSION['categoria'] = serialize($categoria);
            header("Location: index.php");
            exit;
        }
    }

    $categoria->agregarProducto($producto);
    $_SESSION['categoria'] = serialize($categoria);
}

header("Location: index.php");
exit;
?>
