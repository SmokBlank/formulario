<?php
session_start();
require_once 'clases/Producto.php';
require_once 'clases/Categoria.php';

if (!isset($_SESSION['categoria'])) {
    $_SESSION['categoria'] = serialize(new Categoria("Electrónica"));
}

$categoria = unserialize($_SESSION['categoria']);
$productos = $categoria->listarProductos();

// Lista fija de productos eléctricos
$productosElectricos = [
    "Caja de Conexiones",
    "Multímetro",
    "Disyuntor",
    "Cables",
    "Enchufes"
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="container">
    <h1>Gestión de Productos - <?php echo htmlspecialchars($categoria->nombre); ?></h1>

    <h2>Agregar Producto</h2>
    <form action="agregar.php" method="post">
        <select name="nombre" required>
            <option value="">Seleccione un producto</option>
            <?php foreach ($productosElectricos as $item): ?>
                <option value="<?php echo htmlspecialchars($item); ?>"><?php echo htmlspecialchars($item); ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" step="0.01" name="precio" placeholder="Precio" required>
        <input type="number" name="stock" placeholder="Stock" required>
        <button type="submit">Agregar</button>
    </form>

    <h2>Actualizar Stock</h2>
    <form action="actualizar.php" method="post">
        <select name="nombre" required>
            <option value="">Seleccione un producto</option>
            <?php foreach ($productosElectricos as $item): ?>
                <option value="<?php echo htmlspecialchars($item); ?>"><?php echo htmlspecialchars($item); ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="stock" placeholder="Nuevo stock" required>
        <button type="submit">Actualizar</button>
    </form>

    <h2>Productos Actuales</h2>
    <div id="tabla-productos">
        <?php if (count($productos) === 0): ?>
            <p>No hay productos aún.</p>
        <?php else: ?>
            <table border="1" cellpadding="5" cellspacing="0">
                <tr><th>Nombre</th><th>Precio (Bs)</th><th>Stock</th></tr>
                <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($p->nombre); ?></td>
                        <td><?php echo number_format($p->precio, 2); ?></td>
                        <td><?php echo $p->stock; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
