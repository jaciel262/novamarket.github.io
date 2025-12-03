
// Cargo el carrito desde localStorage (si hay algo guardado)
let cart = JSON.parse(localStorage.getItem('cart-decoracion') || '[]');

// Referencias a elementos del DOM
const catalogEl = document.getElementById('catalog');
const cartSide = document.getElementById('cartSide');
const cartItemsEl = document.getElementById('cartItems');
const cartTotalEl = document.getElementById('cartTotal');
const cartCountEl = document.getElementById('cartCount');

// Función para dar formato al precio
function formatPrice(v){return '$' + v.toFixed(2)}

// Muestra los productos en pantalla
function renderCatalog(list){
    catalogEl.innerHTML = '';

    list.forEach(p => {
        const card = document.createElement('article');
        card.className = 'card';

        card.innerHTML = `
            <img src="${p.img}" alt="${p.name}" loading="lazy">

            <h3>${p.name}</h3>
            <div class="muted small">${p.desc}</div>

            <div class="card-footer">
                <div class="price">${formatPrice(p.price)}</div>

                <div class="actions">
                    <button class="addBtn" data-id="${p.id}">Añadir</button>
                    <button class="btn-ghost" onclick="viewDetails(${p.id})">Ver</button>
                    <button class="btn-edit" onclick="fillEditForm(${p.id})">Editar</button>

                    <form method="post" class="deleteForm"
                          onsubmit="return confirm('¿Eliminar este producto?');">
                        <input type="hidden" name="id" value="${p.id}">
                        <button type="submit" name="action" value="delete" class="btn-delete">❌</button>
                    </form>
                </div>
            </div>
        `;

        catalogEl.appendChild(card);
    });

    // Activar botones de añadir al carrito
    document.querySelectorAll('.addBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = Number(btn.dataset.id);
            addToCart(id);
        });
    });
}

    document.querySelectorAll('.addBtn').forEach(btn=>{
        btn.addEventListener('click',()=>{
            const id = Number(btn.dataset.id);
            addToCart(id);
        });
    });


// Muestra detalles del producto
function viewDetails(id){
    const p = products.find(x=>x.id===id);
    alert(p.name+"\n\n"+p.desc+"\nPrecio: "+formatPrice(p.price));
}

// Agrega productos al carrito
function addToCart(id){
    const product = products.find(p=>p.id===id);
    const existing = cart.find(i=>i.id===id);
    if(existing){ existing.qty += 1; }
    else cart.push({id:product.id,name:product.name,price:product.price,img:product.img,qty:1});
    saveCart();
    renderCart();
    openCart();
}

// Guarda el carrito
function saveCart(){
    localStorage.setItem('cart-decoracion', JSON.stringify(cart));
}

// Render del carrito
function renderCart(){
    cartItemsEl.innerHTML='';
    
    if(cart.length===0){
        cartItemsEl.innerHTML='<div style="padding:18px;color:var(--muted)">Tu carrito está vacío.</div>';
        cartCountEl.style.display='none';
    } else {
        cart.forEach(item=>{
            const row = document.createElement('div');
            row.className='cart-item';
            row.innerHTML=`
                <img src="${item.img}" alt="${item.name}">
                <div style="flex:1">
                    <div style="display:flex;justify-content:space-between;align-items:start">
                        <div>
                            <div style="font-weight:600">${item.name}</div>
                            <div class="small muted">${formatPrice(item.price)}</div>
                        </div>
                        <div style="text-align:right">
                            <div class="small">${formatPrice(item.price*item.qty)}</div>
                        </div>
                    </div>
                    <div style="margin-top:8px;display:flex;justify-content:space-between;align-items:center">
                        <div class="qty">
                            <button class="btn-ghost dec" data-id="${item.id}">−</button>
                            <div class="small">${item.qty}</div>
                            <button class="btn-ghost inc" data-id="${item.id}">+</button>
                        </div>
                        <div><button class="btn-ghost remove" data-id="${item.id}">Eliminar</button></div>
                    </div>
                </div>
            `;
            cartItemsEl.appendChild(row);
        });
        
        cartCountEl.style.display='block';
        cartCountEl.textContent = cart.reduce((s,i)=>s+i.qty,0);
    }

    const total = cart.reduce((s,i)=>s+i.price*i.qty,0);
    cartTotalEl.textContent = formatPrice(total);

    document.querySelectorAll('.inc').forEach(b=>b.addEventListener('click',()=>modifyQty(Number(b.dataset.id),1)));
    document.querySelectorAll('.dec').forEach(b=>b.addEventListener('click',()=>modifyQty(Number(b.dataset.id),-1)));
    document.querySelectorAll('.remove').forEach(b=>b.addEventListener('click',()=>removeItem(Number(b.dataset.id))));
}

// Cambiar cantidad
function modifyQty(id,delta){
    const it = cart.find(i=>i.id===id);
    if(!it) return;
    it.qty += delta;
    if(it.qty<=0) cart = cart.filter(i=>i.id!==id);
    saveCart();renderCart();
}

// Eliminar producto
function removeItem(id){
    cart = cart.filter(i=>i.id!==id);
    saveCart();renderCart();
}

// Botones
const openCartBtn=document.getElementById('openCartBtn');
const closeCartBtn=document.getElementById('closeCartBtn');
const clearCartBtn=document.getElementById('clearCartBtn');
const checkoutBtn=document.getElementById('checkoutBtn');
const checkoutForm=document.getElementById('checkoutForm');
const submitOrderBtn=document.getElementById('submitOrderBtn');
const cancelCheckout=document.getElementById('cancelCheckout');

// Abrir/cerrar carrito
openCartBtn.addEventListener('click',()=>{cartSide.classList.add('open');cartSide.setAttribute('aria-hidden','false');});
closeCartBtn.addEventListener('click',()=>{cartSide.classList.remove('open');cartSide.setAttribute('aria-hidden','true');});
clearCartBtn.addEventListener('click',()=>{if(confirm('Vaciar carrito?')){cart=[];saveCart();renderCart();}});

// Checkout
checkoutBtn.addEventListener('click',()=>{
    if(cart.length===0){ alert('Tu carrito está vacío.'); return; }
    checkoutForm.classList.add('active');
});
cancelCheckout.addEventListener('click',()=>checkoutForm.classList.remove('active'));

submitOrderBtn.addEventListener('click',()=>{
    const name=document.getElementById('nameInput').value.trim();
    const address=document.getElementById('addressInput').value.trim();
    const city=document.getElementById('cityInput').value.trim();
    const phone=document.getElementById('phoneInput').value.trim();

    if(!name || !address || !city || !phone){
        alert('Completa todos los campos.');
        return;
    }

    const orderId='PED-'+Math.random().toString(36).substring(2,9).toUpperCase();
    const total = cart.reduce((s,i)=>s+i.price*i.qty,0);

    const msg=`¡Gracias ${name}!\nTu pedido (${orderId}) por ${formatPrice(total)} ha sido registrado.\nModo de pago: ${document.getElementById('paymentMethod').value}.\nTe contactaremos al ${phone}.`;

    document.getElementById('orderMessage').style.display='block';
    document.getElementById('orderMessage').textContent=msg;

    cart=[]; saveCart(); renderCart(); checkoutForm.classList.remove('active');
});

// Búsqueda y orden
document.getElementById('searchInput').addEventListener('input',applyFilters);
document.getElementById('sortSelect').addEventListener('change',applyFilters);

function applyFilters(){
    const q=document.getElementById('searchInput').value.toLowerCase().trim();
    const sort=document.getElementById('sortSelect').value;

    let list=products.filter(
        p=> (p.name + ' ' + p.desc).toLowerCase().includes(q)
    );

    if(sort==='price-asc') list.sort((a,b)=>a.price-b.price);
    if(sort==='price-desc') list.sort((a,b)=>b.price-a.price);

    renderCatalog(list);
}

// CRUD
function fillEditForm(id){
    const p = products.find(x=>x.id==id);
    if(!p) return;
    document.getElementById('formTitle').textContent='Editar Producto';
    document.getElementById('productId').value = p.id;
    document.getElementById('productName').value = p.name;
    document.getElementById('productDesc').value = p.desc;
    document.getElementById('productPrice').value = p.price;
    document.getElementById('productImg').value = p.img;
    document.getElementById('submitBtn').textContent='Actualizar';
    document.getElementById('submitBtn').value='update';
}

function resetForm(){
    document.getElementById('formTitle').textContent='Agregar Producto';
    document.getElementById('productForm').reset();
    document.getElementById('productId').value='';
    document.getElementById('submitBtn').textContent='Agregar';
    document.getElementById('submitBtn').value='create';
}

// Inicializar
renderCatalog(products);
renderCart();
generateCategories();


function generateCategories() {
    const categoryList = document.getElementById('categoryList');

    // Extraer categorías automáticamente desde los productos
    const categories = [...new Set(products.map(p => p.name.split(" ")[0]))];

    categoryList.innerHTML = '';

    // Botón "Todos"
    const all = document.createElement('li');
    all.innerHTML = `<button class="categoryBtn" data-cat="all">Todos</button>`;
    categoryList.appendChild(all);

    // Crear categorías
    categories.forEach(cat => {
        const li = document.createElement('li');
        li.innerHTML = `<button class="categoryBtn" data-cat="${cat}">${cat}</button>`;
        categoryList.appendChild(li);
    });

    // Activar filtros
    document.querySelectorAll('.categoryBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const cat = btn.dataset.cat;

            if (cat === "all") {
                renderCatalog(products);
            } else {
                const filtered = products.filter(p =>
                    p.name.toLowerCase().startsWith(cat.toLowerCase())
                );
                renderCatalog(filtered);
            }
        });
    });
}


