// Base de datos simulada de productos
const productosDB = [
    { id: 1, nombre: "Vestido Floral Vintage", precio: 420, imagen: "https://placehold.co/400x500/e9c9b0/5a3e2b?text=Vestido+Vintage", descripcion: "Estilo retro con estampado de flores, ideal para primavera.", rating: 4.9, categoria: "ropa mujer" },
    { id: 2, nombre: "Chaqueta Denim Oversize", precio: 890, imagen: "https://placehold.co/400x500/aac7c5/2c3e50?text=Denim+Jacket", descripcion: "Chaqueta de mezclilla, tendencia oversize.", rating: 4.8, categoria: "ropa hombre" },
    { id: 3, nombre: "Set de Maquillaje Glow", precio: 350, imagen: "https://placehold.co/400x500/f9ded4/b85c3a?text=Makeup+Set", descripcion: "Ilumina tu rostro con nuestro kit de highlighter.", rating: 4.95, categoria: "belleza" },
    { id: 4, nombre: "Perfume Ámbar & Vainilla", precio: 1250, imagen: "https://placehold.co/400x500/e2cfb0/6b4c3b?text=Perfume", descripcion: "Fragancia envolvente con notas amaderadas.", rating: 4.7, categoria: "belleza" },
    { id: 5, nombre: "Sudadera Hoodie Retro", precio: 620, imagen: "https://placehold.co/400x500/c0d6d3/2f4858?text=Hoodie", descripcion: "Sudadera oversize con gráficos noventeros.", rating: 4.85, categoria: "ropa unisex" },
    { id: 6, nombre: "Pantalón Palazzo Lino", precio: 540, imagen: "https://placehold.co/400x500/d9c5a6/6d4c3c?text=Palazzo+Pants", descripcion: "Elegancia relajada, tela de lino natural.", rating: 4.6, categoria: "ropa mujer" }
];

// Carrito de compras
let cart = [];

// Función para renderizar estrellas según puntuación
function renderStars(rating) {
    const fullStars = Math.floor(rating);
    const hasHalf = rating % 1 >= 0.5;
    let starsHtml = '';
    for (let i = 0; i < fullStars; i++) {
        starsHtml += '<i class="bi bi-star-fill"></i>';
    }
    if (hasHalf) starsHtml += '<i class="bi bi-star-half"></i>';
    const emptyStars = 5 - Math.ceil(rating);
    for (let i = 0; i < emptyStars; i++) {
        starsHtml += '<i class="bi bi-star"></i>';
    }
    return starsHtml;
}

// Renderizar productos recomendados
function renderRecommendedProducts() {
    const container = document.getElementById('recommended-products-container');
    if (!container) return;
    
    const recomendados = [...productosDB].sort((a, b) => b.rating - a.rating);
    
    container.innerHTML = recomendados.map(product => `
        <div class="col-md-4 col-lg-4">
            <div class="product-card h-100">
                <img src="${product.imagen}" class="product-img" alt="${product.nombre}">
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start">
                        <h5 class="fw-bold">${product.nombre}</h5>
                        <span class="badge bg-warning text-dark">⭐ ${product.rating}</span>
                    </div>
                    <div class="rating-stars my-1">
                        ${renderStars(product.rating)}
                        <span class="text-muted ms-1 small">(${product.rating})</span>
                    </div>
                    <p class="text-muted small mt-2">${product.descripcion.substring(0, 70)}</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center pt-2">
                        <span class="product-price">$${product.precio}</span>
                        <button class="btn btn-outline-custom btn-sm" onclick="addToCart(${product.id})">
                            <i class="bi bi-cart-plus"></i> Añadir
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

// Renderizar collage de imágenes
function renderCollage() {
    const collageContainer = document.getElementById('collageGrid');
    if (!collageContainer) return;
    
    const collageItems = [
        { img: "https://placehold.co/600x400/eeddcc/5a3e2b?text=Urban+Streetwear", label: "Urban Style" },
        { img: "https://placehold.co/600x500/f2c6b6/2c3e50?text=Beauty+Essentials", label: "Belleza Esencial" },
        { img: "https://placehold.co/500x500/d9bfa8/4a2e2a?text=Vintage+Collection", label: "Vintage Edit" },
        { img: "https://placehold.co/600x400/b0c4b1/2c3e2f?text=Accesorios", label: "Accesorios" },
        { img: "https://placehold.co/600x350/e8d4c0/5c3b2f?text=Casual+Chic", label: "Casual Chic" },
        { img: "https://placehold.co/500x600/c9ada7/1f2f3c?text=Moda+Sostenible", label: "Moda Sostenible" },
        { img: "https://placehold.co/600x400/f4e3cf/8b5a2b?text=Perfumes+&+Fragancias", label: "Fragancias" },
        { img: "https://placehold.co/600x450/d8c2a6/384e3c?text=Cuidado+Facial", label: "Skincare" }
    ];
    
    collageContainer.innerHTML = collageItems.map(item => `
        <div class="collage-item" onclick="alert('Explora la categoría: ${item.label}')">
            <img src="${item.img}" alt="${item.label}">
            <div class="collage-overlay">${item.label}</div>
        </div>
    `).join('');
}

// Renderizar categorías
function renderCategories() {
    const container = document.getElementById('categoriesContainer');
    if (!container) return;
    
    const categories = [
        { icon: "bi-person-standing-dress", name: "Ropa Mujer", desc: "Vestidos, blusas, jeans y más tendencias" },
        { icon: "bi-person-walking", name: "Ropa Hombre", desc: "Camisas, chaquetas, estilo urbano y formal" },
        { icon: "bi-star-fill", name: "Belleza & Cosmética", desc: "Skincare, maquillaje, perfumes exclusivos" },
        { icon: "bi-gem", name: "Accesorios", desc: "Joyas, bolsos, complementos únicos" }
    ];
    
    container.innerHTML = categories.map(cat => `
        <div class="col-md-6 col-lg-3">
            <div class="category-card" onclick="alert('Explorar ${cat.name}')">
                <div class="category-icon"><i class="bi ${cat.icon}"></i></div>
                <h4>${cat.name}</h4>
                <p class="text-muted">${cat.desc}</p>
                <a href="#" class="text-decoration-none text-danger">Ver colección →</a>
            </div>
        </div>
    `).join('');
}

// Función para añadir al carrito
function addToCart(productId) {
    const product = productosDB.find(p => p.id === productId);
    if (product) {
        cart.push(product);
        updateCartCount();
        alert(`${product.nombre} añadido al carrito`);
    }
}

// Actualizar contador del carrito
function updateCartCount() {
    const cartCountElements = document.querySelectorAll('.cart-count');
    cartCountElements.forEach(el => {
        el.textContent = cart.length;
    });
}

// Mostrar información del producto
function showProductInfo() {
    alert("Explora todos los productos destacados con las mejores calificaciones. Visita nuestra sección de Productos para más detalles.");
}

// Suscribirse al newsletter
function subscribeNewsletter() {
    const email = document.getElementById('newsletterEmail')?.value;
    if (email) {
        alert(`¡Gracias por suscribirte ${email}! Recibirás nuestras ofertas exclusivas.`);
        if (document.getElementById('newsletterEmail')) {
            document.getElementById('newsletterEmail').value = '';
        }
    } else {
        alert("Por favor ingresa un email válido");
    }
}

// Inicializar todo cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    renderCollage();
    renderCategories();
    renderRecommendedProducts();
    
    // Manejar formulario de contacto
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const name = document.getElementById('contactName')?.value;
            alert(`¡Gracias ${name}! Tu mensaje ha sido enviado. Te contactaremos pronto.`);
            contactForm.reset();
        });
    }
});

// Exportar funciones para uso global
window.addToCart = addToCart;
window.showProductInfo = showProductInfo;
window.subscribeNewsletter = subscribeNewsletter;