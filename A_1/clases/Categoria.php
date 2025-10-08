<?php
require_once 'Producto.php';

class Categoria {
    public $nombre;
    public $productos = [];

    public function __construct($nombre) {
        $this->nombre = $nombre;
    }

    public function agregarProducto($producto) {
        $this->productos[] = $producto;
    }

    public function listarProductos() {
        return $this->productos;
    }

    public function actualizarProducto($nombre, $nuevoStock) {
        foreach ($this->productos as $p) {
            if ($p->nombre === $nombre) {
                $p->actualizarStock($nuevoStock);
                return true;
            }
        }
        throw new Exception("Producto '$nombre' no encontrado.");
    }
}
?>
