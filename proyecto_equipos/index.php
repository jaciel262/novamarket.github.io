<?php
session_start();
$archivoProductos = 'productos.json';

// Cargar productos
if(!file_exists($archivoProductos)){
    $productos = [
        ["id"=>1,"name"=>"Cojín Boho","price"=>24.9,"img"=>"Cojin.JPG","desc"=>"Cojín decorativo con texturas artesanales."],
        ["id"=>2,"name"=>"Lámpara de Mesa","price"=>58.0,"img"=>"Lampara.JPG","desc"=>"Lámpara con pantalla de lino para ambiente cálido."],
        ["id"=>3,"name"=>"Jarrón Cerámico","price"=>34.5,"img"=>"jarron.JPG","desc"=>"Jarrón esmaltado, ideal para flores secas."],
        ["id"=>4,"name"=>"Manta Tejida","price"=>45.0,"img"=>"Manta tejida.JPG","desc"=>"Manta suave para sofás y sillones."],
        ["id"=>5,"name"=>"Alfombra Pequeña","price"=>72.0,"img"=>"Alfombra.JPG","desc"=>"Alfombra chingona"],

        ["id"=>6,"name"=>"Cojín de Terciopelo Azul","price"=>29.9,"img"=>"cojin de terciopelo azul.jpg","desc"=>"Cojín suave de terciopelo azul, ideal para sofás."],
        ["id"=>7,"name"=>"Porta Velas de Cerámica","price"=>15.5,"img"=>"porta velas de ceramica.jpg","desc"=>"Elegante porta velas de cerámica para decoración."],
        ["id"=>8,"name"=>"Lámpara de Mesa Vintage","price"=>65.0,"img"=>"lampara de mesa Vintage.jpg","desc"=>"Lámpara de mesa estilo vintage, con pantalla de tela."],
        ["id"=>9,"name"=>"Alfombra Redonda de Algodón","price"=>85.0,"img"=>"alfombra redonda de algodon.jpg","desc"=>"Alfombra redonda tejida en algodón, perfecta para sala."],
        ["id"=>10,"name"=>"Jarrón de Vidrio Transparente","price"=>38.0,"img"=>"jarron de vidrio transparente.jpg","desc"=>"Jarrón moderno de vidrio transparente, elegante y minimalista."],
        ["id"=>11,"name"=>"Manta de Lana Tejida","price"=>55.0,"img"=>"manta de lana tejida.jpg","desc"=>"Manta cálida de lana tejida para sofás y camas."],
        ["id"=>12,"name"=>"Cojín Bordado Bohemio","price"=>32.0,"img"=>"cojin bordado bohemio.jpg","desc"=>"Cojín con bordado bohemio, ideal para decoración artística."],
        ["id"=>13,"name"=>"Lámpara Colgante de Madera","price"=>75.0,"img"=>"lampara colgante de madera.jpg","desc"=>"Lámpara colgante de madera, perfecta para comedor o sala."]
    ];
    file_put_contents($archivoProductos,json_encode($productos,JSON_PRETTY_PRINT));
} else {
    $productos = json_decode(file_get_contents($archivoProductos), true);
}

// Manejo CRUD
if(isset($_POST['action'])){
    switch($_POST['action']){
        case 'create':
            $nuevo = [
                "id"=>count($productos)>0 ? end($productos)['id']+1 : 1,
                "name"=>$_POST['name'],
                "desc"=>$_POST['desc'],
                "price"=>floatval($_POST['price']),
                "img"=>$_POST['img']
            ];
            $productos[] = $nuevo;
            file_put_contents($archivoProductos,json_encode($productos,JSON_PRETTY_PRINT));
            break;

        case 'update':
            foreach($productos as &$p){
                if($p['id']==$_POST['id']){
                    $p['name']=$_POST['name'];
                    $p['desc']=$_POST['desc'];
                    $p['price']=floatval($_POST['price']);
                    $p['img']=$_POST['img'];
                    break;
                }
            }
            file_put_contents($archivoProductos,json_encode($productos,JSON_PRETTY_PRINT));
            break;

        case 'delete':
            $productos = array_filter($productos, fn($p)=>$p['id'] != $_POST['id']);
            file_put_contents($archivoProductos,json_encode(array_values($productos),JSON_PRETTY_PRINT));
            break;
    }
    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
<style>

.category-bar {
  width: 100% !important;
  background: #232f3e !important;
  padding: 14px 20px !important;
  display: block !important;
  box-sizing: border-box !important;
}
.category-bar > ul {
  list-style: none !important;
  display: flex !important;
  flex-direction: row !important;
  gap: 12px !important;
  margin: 0 !important;
  padding: 0 !important;
  justify-content: center !important;
  align-items: center !important;
  flex-wrap: wrap !important;
}
.category-bar > ul > li {
  display: inline-flex !important;
  margin: 0 !important;
  padding: 0 !important;
}
.category-bar > ul > li > button {
  background: #37475a !important;
  color: #ffffff !important;
  border: 1px solid #485769 !important;
  padding: 8px 12px !important;
  border-radius: 6px !important;
  cursor: pointer !important;
  white-space: nowrap !important;
  font: inherit !important;
}
.category-bar > ul > li > button:hover {
  background: #485769 !important;
}


body .category-bar ul li button {}
</style>

<script>

document.addEventListener('DOMContentLoaded', () => {
  const cb = document.querySelector('.category-bar');
  if (!cb) {
    console.warn('No se encontró .category-bar en el DOM.');
    return;
  }
  let ul = cb.querySelector('ul');
  if (!ul) {
    ul = document.createElement('ul');
    cb.appendChild(ul);
  }
  if (!ul.id) ul.id = 'categoryList';
});
</script>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>NovaMarket</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
<h1>NovaMarket — productos variados</h1>
<div style="display:flex;gap:12px;align-items:center">
    <div class="cart-toggle">
        <button id="openCartBtn" aria-label="Abrir carrito">Carrito 🛒</button>
        <div id="cartCount" class="cart-count" style="display:none">0</div>
    </div>
</div>
</header>

<main class="container">

<!-- ⭐ BARRA DE CATEGORÍAS (CORRECTAMENTE UBICADA) -->
<div class="category-bar">
    <ul id="categoryList">
        <li><button onclick="filterProducts('todos')">Todos</button></li>
        <li><button onclick="filterProducts('cojin')">Cojín</button></li>
        <li><button onclick="filterProducts('lampara')">Lámpara</button></li>
        <li><button onclick="filterProducts('jarron')">Jarrón</button></li>
        <li><button onclick="filterProducts('manta')">Manta</button></li>
        <li><button onclick="filterProducts('alfombra')">Alfombra</button></li>
        <li><button onclick="filterProducts('porta')">Porta</button></li>
    </ul>
</div>

<!-- Contenido interior -->
<div class="controls">
  <input id="searchInput" type="text" placeholder="Buscar (ej. cojín, jarrón, lámpara)...">
  <select id="sortSelect">
    <option value="default">Orden: Recomendados</option>
    <option value="price-asc">Precio: menor a mayor</option>
    <option value="price-desc">Precio: mayor a menor</option>
  </select>
</div>

<section id="catalog" class="grid"></section>

<hr>
<h2 id="formTitle">Agregar Producto</h2>

<form method="post" id="productForm">
    <input type="hidden" name="id" id="productId">
    <label>Nombre</label><br>
    <input type="text" name="name" id="productName" required><br>
    <label>Descripción</label><br>
    <input type="text" name="desc" id="productDesc" required><br>
    <label>Precio</label><br>
    <input type="number" step="0.01" name="price" id="productPrice" required><br>
    <label>Imagen (ruta)</label><br>
    <input type="text" name="img" id="productImg" required><br><br>
    <button type="submit" name="action" value="create" id="submitBtn">Agregar</button>
    <button type="button" onclick="resetForm()">Cancelar</button>
</form>

</main>

<!-- 🔥 CARRITO -->
<aside id="cartSide" class="cart-side" aria-hidden="true">
    <div style="display:flex;align-items:center;justify-content:space-between">
        <h2>Carrito</h2>
        <button id="closeCartBtn" class="btn-ghost">Cerrar ✖</button>
    </div>

    <div id="cartItems" class="cart-items"></div>

    <div style="margin-top:12px">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <div class="small">Total</div>
            <div id="cartTotal" style="font-weight:700">$0.00</div>
        </div>

        <div style="margin-top:10px;display:flex;gap:8px">
            <button id="checkoutBtn">Ir a Pagar</button>
            <button id="clearCartBtn" class="btn-ghost">Vaciar</button>
        </div>

        <form id="checkoutForm" class="checkout-form" onsubmit="return false">
            <h3 style="margin-top:12px">Pago simulado</h3>
            <input id="nameInput" placeholder="Nombre completo" required>
            <input id="addressInput" placeholder="Dirección" required>
            <input id="cityInput" placeholder="Ciudad" required>
            <input id="phoneInput" placeholder="Teléfono" required>

            <select id="paymentMethod">
                <option value="efectivo">Pago contra entrega</option>
                <option value="simulado">Tarjeta (simulado)</option>
            </select>

            <div style="margin-top:12px;display:flex;gap:8px">
                <button id="submitOrderBtn">Confirmar pedido</button>
                <button id="cancelCheckout" class="btn-ghost">Cancelar</button>
            </div>

            <div id="orderMessage" style="margin-top:10px;color:green;display:none"></div>
        </form>
    </div>
</aside>

<footer>
    <div class="container">Hecho por Sintax-Error — Toda la comodidad de tu hogar a un solo Click</div>
</footer>

<!-- PASAR PRODUCTOS A JS -->
<script>
const products = <?php echo json_encode($productos); ?>;
</script>

<script src="script.js"></script>

</body>
</html>
