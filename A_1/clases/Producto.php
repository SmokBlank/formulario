<?php
class Producto {
    public $nombre;
    public $precio;
    public $stock;

    public function __construct($nombre, $precio, $stock) {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function actualizarStock($cantidad) {
        if ($cantidad < 0) {
            throw new Exception("No se puede actualizar con cantidad negativa.");
        }
        $this->stock = $cantidad;
    }
}
?>
