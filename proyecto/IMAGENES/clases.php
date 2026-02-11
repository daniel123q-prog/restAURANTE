<?php
class Plato {
    public $nombre, $tipo, $precio, $descripcion, $imagen;

    public function __construct($nombre, $tipo, $precio, $descripcion = "", $imagen = "") {
        $this->nombre = $nombre;
        $this->tipo = $tipo; // 'criollo' o 'fusion'
        $this->precio = $precio;
        $this->descripcion = $descripcion;
        $this->imagen = $imagen;
    }
}

class Bebida {
    public $nombre, $categoria, $precio, $imagen;

    public function __construct($nombre, $categoria, $precio, $imagen = "") {
        $this->nombre = $nombre;
        $this->categoria = $categoria; // 'gaseosa', 'refresco', 'cerveza'
        $this->precio = $precio;
        $this->imagen = $imagen;
    }
}

class Restaurante {
    public $nombre, $descripcion, $telefonoWhatsapp;
    public $platos = [];
    public $bebidas = [];

    public function __construct($nombre, $descripcion, $telefonoWhatsapp) {
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->telefonoWhatsapp = $telefonoWhatsapp;
    }

    public function agregarPlato($plato) {
        $this->platos[] = $plato;
    }

    public function agregarBebida($bebida) {
        $this->bebidas[] = $bebida;
    }

    public function obtenerPlatosPorTipo($tipo) {
        return array_filter($this->platos, fn($p) => $p->tipo === $tipo);
    }

    public function obtenerBebidasPorCategoria($categoria) {
        return array_filter($this->bebidas, fn($b) => $b->categoria === $categoria);
    }
}

// Crear instancia del restaurante y agregar platos y bebidas

$restaurante = new Restaurante("Tamijo", "Comidas criollas y fusión en Chaclacayo", "929319427");

// Platos criollos
$restaurante->agregarPlato(new Plato("Lomo Saltado", "criollo", 25, "Clásico plato peruano con carne, tomate y cebolla.", "https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=150&q=80"));
$restaurante->agregarPlato(new Plato("Ají de Gallina", "criollo", 20, "Ají de gallina cremoso con arroz.", "https://images.unsplash.com/photo-1617191516830-0a95c59f31a6?auto=format&fit=crop&w=150&q=80"));

// Platos fusión
$restaurante->agregarPlato(new Plato("Ceviche de Trucha", "fusion", 30, "Ceviche con trucha fresca y toque especial.", "https://images.unsplash.com/photo-1562967916-eb82221dfb38?auto=format&fit=crop&w=150&q=80"));
$restaurante->agregarPlato(new Plato("Chaufa de Mariscos", "fusion", 32, "Arroz chaufa al estilo oriental con mariscos frescos.", "https://images.unsplash.com/photo-1607013251379-e6aa4eb69c82?auto=format&fit=crop&w=150&q=80"));

// Bebidas
$restaurante->agregarBebida(new Bebida("Inca Kola", "gaseosa", 6, "https://images.unsplash.com/photo-1582964981615-3c2d2c0a3086?auto=format&fit=crop&w=150&q=80"));
$restaurante->agregarBebida(new Bebida("Jugo de Maracuyá", "refresco", 7, "https://images.unsplash.com/photo-1615484477864-87cb8b7f60a1?auto=format&fit=crop&w=150&q=80"));
$restaurante->agregarBebida(new Bebida("Cerveza Cusqueña", "cerveza", 12, "https://images.unsplash.com/photo-1615484477814-41b03a23c3cf?auto=format&fit=crop&w=150&q=80"));

?>
