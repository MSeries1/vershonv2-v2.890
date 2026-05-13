<footer class="bg-dark text-white pt-5 mt-5">
    <div class="container">
        <div class="row">
            <!-- Columna 1: Marca y contacto -->
            <div class="col-md-4 pt-3">
                <h2 class="h4 text-danger border-bottom pb-2 border-secondary">Nostalgia Shop</h2>
                <ul class="list-unstyled footer-link-list mt-3">
                    <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> 123 Calle Retro, Nuevo Casas Grandes, Chih., CP
                        31700</li>
                    <li class="mb-2"><i class="bi bi-telephone me-2"></i>
                        <a class="text-white text-decoration-none" href="tel:+526361301066">636-130-1066</a>
                    </li>
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i>
                        <a class="text-white text-decoration-none"
                            href="mailto:ventas@nostalgiashop.com">ventas@nostalgiashop.com</a>
                    </li>
                </ul>
                <!-- Redes sociales -->
                <div class="mt-3">
                    <a href="#" class="text-white me-3 fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white me-3 fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white me-3 fs-5"><i class="bi bi-tiktok"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-pinterest"></i></a>
                </div>
            </div>

            <!-- Columna 2: Enlaces Cuenta -->
            <div class="col-md-4 pt-3">
                <h2 class="h5 text-white border-bottom pb-2 border-secondary">Mi Cuenta</h2>
                <ul class="list-unstyled mt-3">
                    <li><a class="text-white text-decoration-none d-block mb-2"
                            href="<?php echo BASE_URL; ?>php/perfil.php"><i class="bi bi-person me-1"></i> Mi Perfil</a>
                    </li>
                    <li><a class="text-white text-decoration-none d-block mb-2"
                            href="<?php echo BASE_URL; ?>php/mis_compras.php"><i class="bi bi-bag-check me-1"></i> Mis
                            Compras</a></li>
                    <li><a class="text-white text-decoration-none d-block mb-2"
                            href="<?php echo BASE_URL; ?>php/direcciones.php"><i class="bi bi-geo-alt me-1"></i>
                            Direcciones</a></li>
                    <li><a class="text-white text-decoration-none d-block mb-2"
                            href="<?php echo BASE_URL; ?>php/favoritos.php"><i class="bi bi-heart me-1"></i>
                            Favoritos</a></li>
                    <li><a class="text-white text-decoration-none d-block mb-2"
                            href="<?php echo BASE_URL; ?>php/pagos.php"><i class="bi bi-receipt me-1"></i> Historial de
                            Pagos</a></li>
                    <?php if (isLoggedIn() && $isSeller): ?>
                        <li><a class="text-white text-decoration-none d-block mb-2"
                                href="<?php echo BASE_URL; ?>php/mis_productos.php"><i class="bi bi-box-seam me-1"></i> Mis
                                Productos</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Columna 3: Información y Newsletter -->
            <div class="col-md-4 pt-3">
                <h2 class="h5 text-white border-bottom pb-2 border-secondary">Información</h2>
                <ul class="list-unstyled mt-3">
                    <li><a class="text-white text-decoration-none d-block mb-2"
                            href="<?php echo BASE_URL; ?>php/terminos.php"><i class="bi bi-file-earmark-text me-1"></i>
                            Términos y Condiciones</a></li>
                    <li><a class="text-white text-decoration-none d-block mb-2" href="#"><i
                                class="bi bi-shield-lock me-1"></i> Políticas de Privacidad</a></li>
                    <li><a class="text-white text-decoration-none d-block mb-2"
                            href="<?php echo BASE_URL; ?>php/soporte.php"><i class="bi bi-headset me-1"></i> Soporte</a>
                    </li>
                    <li><a class="text-white text-decoration-none d-block mb-2"
                            href="<?php echo BASE_URL; ?>php/cupones.php"><i class="bi bi-ticket-perforated me-1"></i>
                            Cupones</a></li>
                </ul>
                <!-- Newsletter -->
                <h2 class="h5 text-white border-bottom pb-2 border-secondary mt-4">Suscríbete</h2>
                <p class="text-muted small mb-2">Recibe ofertas y novedades exclusivas.</p>
                <div class="input-group">
                    <input type="email" class="form-control bg-dark border-secondary text-white" id="newsletterEmail"
                        placeholder="Tu email">
                    <button class="btn btn-danger" onclick="subscribeNewsletter()">Suscribirme</button>
                </div>
            </div>
        </div>
        <div class="text-center py-3 mt-4 border-top border-secondary">
            <p class="m-0 small text-white">© 2026 Nostalgia Shop | Diseñado por Dev's 404</p>
        </div>
    </div>
</footer>

<!-- Scripts globales -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>js/main.js"></script>
</body>

</html>