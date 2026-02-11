<?php
class Plato {
    public $nombre, $tipo, $precio, $descripcion, $imagen;
    public function __construct($nombre, $tipo, $precio, $descripcion = "", $imagen = "") {
        $this->nombre = $nombre;
        $this->tipo = $tipo;
        $this->precio = $precio;
        $this->descripcion = $descripcion;
        $this->imagen = $imagen;
    }
}

class Bebida {
    public $nombre, $precio, $imagen;
    public function __construct($nombre, $precio, $imagen = "") {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->imagen = $imagen;
    }
}

class Restaurante {
    public $nombre, $descripcion, $telefonoWhatsapp, $platos = [], $bebidas = [];

    public function __construct($nombre, $descripcion, $telefonoWhatsapp) {
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->telefonoWhatsapp = $telefonoWhatsapp;
    }

    public function agregarPlato($plato) { $this->platos[] = $plato; }
    public function agregarBebida($bebida) { $this->bebidas[] = $bebida; }

    public function mostrarMenu() {
        $html = "";

        $html .= "<section class='menu-section'><h3 class='mb-3 text-center'>Platos Criollos</h3><div class='row justify-content-center'>";
        foreach ($this->platos as $p) if ($p->tipo === "criolla") $html .= $this->card($p);
        $html .= "</div></section>";

        $html .= "<section class='menu-section'><h3 class='mb-3 text-center'>Platos Fusión</h3><div class='row justify-content-center'>";
        foreach ($this->platos as $p) if ($p->tipo === "fusion") $html .= $this->card($p);
        $html .= "</div></section>";

        $html .= "<section class='menu-section'><h3 class='mb-3 text-center'>Bebidas</h3><div class='row justify-content-center'>";
        foreach ($this->bebidas as $b) $html .= $this->card($b);
        $html .= "</div></section>";

        return $html;
    }

    private function card($item) {
        $nombre = $item->nombre;
        $precio = $item->precio;
        $descripcion = property_exists($item, 'descripcion') ? $item->descripcion : "";
        $img = $item->imagen ?: "https://via.placeholder.com/150";

        return "
        <div class='col-md-3 mb-4 d-flex justify-content-center'>
            <div class='card selectable text-center h-100' data-nombre='$nombre' data-precio='$precio'>
                <img src='$img' class='card-img-top mx-auto mt-3' alt='$nombre' style='width:150px; height:150px; object-fit:cover; border-radius:8px;'>
                <div class='card-body d-flex flex-column align-items-center'>
                    <h5 class='card-title'>$nombre</h5>
                    ".($descripcion ? "<p class='card-text'>$descripcion</p>" : "")."
                    <p class='card-text fw-bold'>S/ $precio</p>
                    <div class='d-flex justify-content-center align-items-center mb-2 cantidad-control'>
                        <button type='button' class='btn btn-sm btn-outline-danger menos' disabled>−</button>
                        <input type='number' class='form-control form-control-sm mx-1 cantidad text-center' value='0' min='1' disabled style='width:60px;'>
                        <button type='button' class='btn btn-sm btn-outline-success mas' disabled>+</button>
                    </div>
                    <p class='subtotal fw-bold mb-3'>Subtotal: S/ 0</p>
                </div>
            </div>
        </div>";
    }
}

/* DATOS DEL RESTAURANTE (ejemplo) */
$restaurante = new Restaurante("Tamijo", "Comidas criollas y fusión", "929319427");

// Agregar platos y bebidas
$restaurante->agregarPlato(new Plato("Lomo Saltado", "criolla", 25, "Trozos de carne salteados con cebolla, tomate y papas fritas.", "IMAGENES/lomo saltado.jpg"));
$restaurante->agregarPlato(new Plato("Ceviche de Trucha", "fusion", 30, "Trucha marinada en limón con toque andino y ají amarillo.", "IMAGENES/ceviche de trucha.jpg"));
$restaurante->agregarPlato(new Plato("Ají de Gallina", "criolla", 20, "Pechuga de pollo deshilachada en crema de ají amarillo.", "IMAGENES/ajidegallina.jpg"));
$restaurante->agregarPlato(new Plato("Tacu Tacu con Lomo", "criolla", 28, "Tacu tacu crocante acompañado de jugoso lomo salteado.", "IMAGENES/tacutacuconlomo.jpg"));
$restaurante->agregarPlato(new Plato("Chaufa de Mariscos", "fusion", 32, "Arroz salteado al wok con mariscos y sabor oriental peruano.", "IMAGENES/mariscos chaufa.jpg"));
$restaurante->agregarPlato(new Plato("Carapulcra con Sopa Seca", "criolla", 26, "Carapulcra de papa seca con fideos en salsa criolla.", "IMAGENES/carapulcrasopa.jpg"));
$restaurante->agregarPlato(new Plato("Quinotto de Champiñones", "fusion", 27, "Risotto de quinua cremosa con champiñones y parmesano.", "IMAGENES/quinottocampiniones.jpg"));
$restaurante->agregarPlato(new Plato("Causa Rellena de Pollo", "criolla", 18, "Causa limeña de papa amarilla con relleno de pollo.", "IMAGENES/causa-rellena-de-pollo-2.jpg"));
$restaurante->agregarPlato(new Plato("Pollo Nikkei", "fusion", 29, "Pechuga de pollo glaseada con salsa oriental nikkei.", "IMAGENES/pollo nikkei.jpg"));
$restaurante->agregarPlato(new Plato("Sudado de Pescado", "criolla", 24, "Pescado cocido al vapor con tomate, cebolla y hierbas.", "IMAGENES/sudadopescado.jpg"));
$restaurante->agregarPlato(new Plato("Tiradito de Mango", "fusion", 28, "Finas láminas de pescado con salsa de mango y ají limo.", "IMAGENES/tiradodemango.jpg"));
$restaurante->agregarPlato(new Plato("Causa de Pulpo al Olivo", "fusion", 30, "Causa amarilla con pulpo bañado en crema de aceituna.", "IMAGENES/causadepulpo.jpg"));

$restaurante->agregarBebida(new Bebida("Chicha Morada", 8, "IMAGENES/chichamorada.png"));
$restaurante->agregarBebida(new Bebida("Inca Kola", 2.5, "IMAGENES/inca_personal.jpg"));
$restaurante->agregarBebida(new Bebida("Agua de Cebada", 7, "IMAGENES/agua-cebada.jpg"));
$restaurante->agregarBebida(new Bebida("Jugo de Maracuyá", 7, "IMAGENES/jugomaracuya.jpg"));
$restaurante->agregarBebida(new Bebida("Limonada con Hierba Buena", 6, "IMAGENES/limonadahierbabuena.jpg"));
$restaurante->agregarBebida(new Bebida("Té Helado Artesanal", 6, "IMAGENES/teartesanal.jpg"));
$restaurante->agregarBebida(new Bebida("Café Pasado", 5, "IMAGENES/cafepasado.jpg"));
$restaurante->agregarBebida(new Bebida("Refresco de Camu Camu", 8, "IMAGENES/camucamurefresco.jpg"));
$restaurante->agregarBebida(new Bebida("Smoothie de Papaya", 9, "IMAGENES/smoothiedepapaya.jpg"));
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Duos Sabrosos - Menú Profesional</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="estilos.css" rel="stylesheet">
</head>

<body>
<div class="container py-4">
<header class="text-center mb-4">
    <img src="IMAGENES/logoduo.png" alt="Duos Sabrosos" class="img-fluid" style="max-width:250px;">
</header>

<?= $restaurante->mostrarMenu(); ?>

<section class="menu-section mt-4 text-center">
    <h4>Seleccione mesa</h4>
    <div class="mesa-btns">
        <?php for($i=1;$i<=5;$i++): ?>
            <button type="button" class="btn btn-outline-primary">Mesa <?= $i ?></button>
        <?php endfor; ?>
    </div>
    <input type="hidden" id="mesaSeleccionada">
    <p id="total">Total: S/ 0</p>
    <button type="button" class="btn btn-success mt-2" onclick="hacerPedido()">Hacer pedido</button>
</section>
</div>

<footer class="bg-brown text-beige py-4 mt-5">
  <div class="container text-center">
    <p class="mb-1">&copy; <?= date('Y') ?> Duos Sabrosos - Todos los derechos reservados.</p>
    <p class="mb-1">📞 Contáctanos: <a href="tel:+<?= $restaurante->telefonoWhatsapp ?>" class="text-beige text-decoration-none"><?= $restaurante->telefonoWhatsapp ?></a> | 
    <a href="https://wa.me/<?= $restaurante->telefonoWhatsapp ?>" target="_blank" class="text-beige text-decoration-none">WhatsApp</a></p>
    <p class="mb-0">Dirección: Av. Sabores 123, Ciudad Gourmet</p>
  </div>
</footer>

<script>
const cards = document.querySelectorAll('.selectable');
const totalEl = document.getElementById('total');

function actualizarTotal() {
    let total = 0;
    cards.forEach(c => total += parseFloat(c.querySelector('.subtotal').textContent.replace('Subtotal: S/ ','')));
    totalEl.textContent = "Total: S/ " + total.toFixed(2);
}

cards.forEach(card => {
    const input = card.querySelector('.cantidad');
    const mas = card.querySelector('.mas');
    const menos = card.querySelector('.menos');
    const subtotalEl = card.querySelector('.subtotal');
    const precio = parseFloat(card.dataset.precio);

    function activar() {
        card.classList.add('selected');
        input.disabled = mas.disabled = menos.disabled = false;
        if(input.value==0) input.value=1;
        actualizarSubtotal();
    }
    function desactivar() {
        card.classList.remove('selected');
        input.value=0; input.disabled=mas.disabled=menos.disabled=true;
        subtotalEl.textContent = "Subtotal: S/ 0";
        actualizarTotal();
    }
    function actualizarSubtotal() {
        const cantidad = parseInt(input.value) || 0;
        subtotalEl.textContent = "Subtotal: S/ " + (precio * cantidad).toFixed(2);
        actualizarTotal();
    }

    card.addEventListener('click', e => { if(!e.target.closest('.cantidad-control')) card.classList.contains('selected')?desactivar():activar(); });
    mas.onclick = e => { e.stopPropagation(); input.value++; actualizarSubtotal(); };
    menos.onclick = e => { e.stopPropagation(); if(input.value>1){ input.value--; actualizarSubtotal(); } };
    input.oninput = actualizarSubtotal;
});

document.querySelectorAll('.mesa-btns .btn').forEach(btn=>{
    btn.onclick = () => {
        document.querySelectorAll('.mesa-btns .btn').forEach(b=>b.classList.remove('selected'));
        btn.classList.add('selected');
        document.getElementById('mesaSeleccionada').value = btn.textContent.replace('Mesa ','');
    };
});

function hacerPedido() {
    const mesa = document.getElementById('mesaSeleccionada').value;
    const seleccionados = document.querySelectorAll('.selectable.selected');

    if(!mesa || seleccionados.length===0){ alert("Selecciona al menos una mesa y productos"); return; }

    const items = Array.from(seleccionados).map(c=>({
        nombre:c.dataset.nombre,
        cantidad:c.querySelector('.cantidad').value,
        subtotal:c.querySelector('.subtotal').textContent.replace('Subtotal: S/ ','')
    }));

    console.log({mesa, items, total: totalEl.textContent});

    cards.forEach(c=>{
        c.classList.remove('selected');
        c.querySelector('.cantidad').value=0;
        c.querySelector('.cantidad').disabled=true;
        c.querySelector('.mas').disabled=true;
        c.querySelector('.menos').disabled=true;
        c.querySelector('.subtotal').textContent="Subtotal: S/ 0";
    });
    document.querySelectorAll('.mesa-btns .btn').forEach(b=>b.classList.remove('selected'));
    document.getElementById('mesaSeleccionada').value='';
    actualizarTotal();
    alert("Pedido registrado correctamente!");
}
</script>
</body>
</html>
