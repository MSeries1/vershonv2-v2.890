<?php require_once __DIR__ . '/../includes/header.php'; ?>
<style>
    .services-icon-wap {
        background-color: white;
        transition: all 0.4s ease;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border-radius: 1rem;
    }

    .services-icon-wap:hover {
        background-color: #ff6b6b !important;
        transform: translateY(-5px);
    }

    .services-icon-wap:hover i,
    .services-icon-wap:hover h2,
    .services-icon-wap:hover p {
        color: white !important;
    }

    .brand-img {
        filter: grayscale(100%);
        opacity: 0.6;
        transition: 0.3s;
        font-weight: bold;
    }

    .brand-img:hover {
        filter: grayscale(0%);
        opacity: 1;
    }
</style>

<main>

    <!-- Sección Valores -->
    <section class="bg-white py-5">
        <div class="container">
            <h2 class="text-center mb-5">Nuestros Valores</h2>
            <div class="row text-center">
                <div class="col-md-4">
                    <i class="bi bi-shield-check fs-1 text-danger"></i>
                    <h4 class="mt-3">Confianza</h4>
                    <p>Compra con tranquilidad gracias a nuestra política de devolución y reseñas verificadas.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-recycle fs-1 text-danger"></i>
                    <h4 class="mt-3">Sostenibilidad</h4>
                    <p>Fomentamos la moda circular y responsable, dando nueva vida a prendas y accesorios.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-people fs-1 text-danger"></i>
                    <h4 class="mt-3">Comunidad</h4>
                    <p>Apoyamos a pequeños vendedores y creadores locales para crecer juntos.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonios -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-4">Lo que dicen nuestros clientes</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3">
                        <i class="bi bi-chat-quote fs-1 text-muted"></i>
                        <p>"Encontré una chaqueta que buscaba hace años. El envío fue rápido y la atención excelente."
                        </p>
                        <footer class="blockquote-footer">María G.</footer>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3">
                        <i class="bi bi-chat-quote fs-1 text-muted"></i>
                        <p>"Vendo mis productos vintage aquí y la plataforma es muy intuitiva. ¡Mis ventas aumentaron!"
                        </p>
                        <footer class="blockquote-footer">Carlos R. (Vendedor)</footer>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3">
                        <i class="bi bi-chat-quote fs-1 text-muted"></i>
                        <p>"La calidad de los productos superó lo esperado. Volveré a comprar sin dudar."</p>
                        <footer class="blockquote-footer">Laura T.</footer>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Preguntas frecuentes -->
    <section class="bg-white py-5">
        <div class="container">
            <h2 class="text-center mb-4">Preguntas frecuentes</h2>
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            ¿Cómo me registro como vendedor?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Una vez que tengas una cuenta de cliente, ve a tu perfil y haz clic en "Activar modo
                            vendedor". Completa el nombre de tu tienda y ya podrás publicar productos.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq2">
                            ¿Cuánto tiempo tarda el envío?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Depende del vendedor, pero generalmente de 3 a 7 días hábiles. El tiempo exacto lo verás en
                            la página del producto.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq3">
                            ¿Puedo devolver un producto?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Sí, dentro de los primeros 7 días si el producto no coincide con la descripción. Abre un
                            ticket en la sección de soporte.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-5">
        <div class="container my-4">
            <h2 class="text-center mb-4">Marcas que nos inspiran</h2>
            <div id="brandsCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row text-center">
                            <div class="col-3">
                                <h3 class="brand-img">NIKE</h3>
                            </div>
                            <div class="col-3">
                                <h3 class="brand-img">ADIDAS</h3>
                            </div>
                            <div class="col-3">
                                <h3 class="brand-img">GUCCI</h3>
                            </div>
                            <div class="col-3">
                                <h3 class="brand-img">ZARA</h3>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row text-center">
                            <div class="col-3">
                                <h3 class="brand-img">PRADA</h3>
                            </div>
                            <div class="col-3">
                                <h3 class="brand-img">PUMA</h3>
                            </div>
                            <div class="col-3">
                                <h3 class="brand-img">DIOR</h3>
                            </div>
                            <div class="col-3">
                                <h3 class="brand-img">H&M</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#brandsCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#brandsCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>