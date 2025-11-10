<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Joyería Diamante - Sistema de Gestión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../public/styles/styles.css" rel="stylesheet">
</head>

<body>
    <div class="hero-section">
        <div class="container">
            <div class="diamond-icon">
                <i class="bi bi-gem"></i>
            </div>
            <h1 class="hero-title">Joyería Diamante</h1>
            <p class="hero-subtitle">Sistema Integral de Gestión</p>
            <div class="row g-4 mt-4 justify-content-center">
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-number"><i class="bi bi-gem"></i></div>
                        <div class="stats-label">Joyas de Lujo</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-number"><i class="bi bi-people"></i></div>
                        <div class="stats-label">Clientes VIP</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-number"><i class="bi bi-shield-check"></i></div>
                        <div class="stats-label">Calidad Garantizada</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        <!-- Sección de Descripción de la Empresa -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body p-5 text-white">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-4 fw-bold">
                                    <i class="bi bi-gem me-3"></i>
                                    Sobre Joyería Diamante
                                </h2>
                                <p class="lead mb-3" style="line-height: 1.8;">
                                    <strong>Joyería Diamante</strong> es una empresa líder en la comercialización de joyas 
                                    de alta calidad, con más de 20 años de experiencia en el mercado colombiano. 
                                    Nos especializamos en piezas únicas elaboradas con los mejores materiales: 
                                    oro, plata, platino y piedras preciosas de procedencia certificada.
                                </p>
                                <p class="mb-4" style="line-height: 1.8;">
                                    Nuestro compromiso es ofrecer a nuestros clientes productos excepcionales que 
                                    combinan elegancia, calidad y exclusividad. Cada pieza que ofrecemos cuenta con 
                                    certificación de autenticidad y garantía de por vida.
                                </p>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                                            <span>Diseños exclusivos y personalizados</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                                            <span>Materiales 100% certificados</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                                            <span>Asesoría personalizada</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                                            <span>Garantía de por vida</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="p-4 bg-white bg-opacity-10 rounded-4 backdrop-blur">
                                    <i class="bi bi-award-fill d-block mb-3" style="font-size: 5rem; color: #ffd700;"></i>
                                    <h4 class="fw-bold mb-2">20+ Años</h4>
                                    <p class="mb-0">De Excelencia y Tradición</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Módulos del Sistema -->
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="text-center mb-4" style="color: #2d3748; font-weight: 600;">
                    <i class="bi bi-grid-3x3-gap-fill me-2" style="color: #667eea;"></i>
                    Módulos del Sistema
                </h3>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <a href="viewClientes.php" class="text-decoration-none">
                    <div class="card card-menu">
                        <div class="card-body p-5 text-center">
                            <div class="card-menu-icon">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <h3 class="card-menu-title">Gestión de Clientes</h3>
                            <p class="card-menu-desc">
                                Administra la información de tus clientes VIP. Registra, edita y consulta 
                                datos personales, historial de compras y preferencias.
                            </p>
                            <div class="mt-3">
                                <span class="badge bg-primary rounded-pill px-3 py-2">
                                    <i class="bi bi-arrow-right-circle"></i> Acceder
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6">
                <a href="viewJoyas.php" class="text-decoration-none">
                    <div class="card card-menu">
                        <div class="card-body p-5 text-center">
                            <div class="card-menu-icon">
                                <i class="bi bi-gem"></i>
                            </div>
                            <h3 class="card-menu-title">Inventario de Joyas</h3>
                            <p class="card-menu-desc">
                                Controla tu inventario de joyas. Registra piezas únicas, gestiona proveedores,
                                precios, quilates y mantén el stock actualizado.
                            </p>
                            <div class="mt-3">
                                <span class="badge bg-primary rounded-pill px-3 py-2">
                                    <i class="bi bi-arrow-right-circle"></i> Acceder
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-md-6">
                <a href="viewProveedores.php" class="text-decoration-none">
                    <div class="card card-menu">
                        <div class="card-body p-5 text-center">
                            <div class="card-menu-icon">
                                <i class="bi bi-truck"></i>
                            </div>
                            <h3 class="card-menu-title">Gestión de Proveedores</h3>
                            <p class="card-menu-desc">
                                Administra la información de tus proveedores. Registra, edita y consulta 
                                datos de contacto, productos y términos comerciales.
                            </p>
                            <div class="mt-3">
                                <span class="badge bg-primary rounded-pill px-3 py-2">
                                    <i class="bi bi-arrow-right-circle"></i> Acceder
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6">
                <a href="viewVentas.php" class="text-decoration-none">
                    <div class="card card-menu">
                        <div class="card-body p-5 text-center">
                            <div class="card-menu-icon">
                                <i class="bi bi-cart-check"></i>
                            </div>
                            <h3 class="card-menu-title">Registro de Ventas</h3>
                            <p class="card-menu-desc">
                                Gestiona las ventas de la joyería. Registra nuevas ventas, selecciona
                                clientes y productos, y mantén un historial completo.
                            </p>
                            <div class="mt-3">
                                <span class="badge bg-primary rounded-pill px-3 py-2">
                                    <i class="bi bi-arrow-right-circle"></i> Acceder
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Sección de Información Adicional -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="mb-3" style="color: #2d3748; font-weight: 600;">
                                    <i class="bi bi-info-circle-fill me-2" style="color: #667eea;"></i>
                                    Acerca del Sistema
                                </h5>
                                <p class="mb-2" style="color: #718096; line-height: 1.7;">
                                    Sistema desarrollado para la gestión integral de joyerías. 
                                    Permite administrar clientes, inventario de joyas, proveedores y ventas 
                                    de manera eficiente y segura. Diseñado con las mejores prácticas de desarrollo web.
                                </p>
                                <div class="row mt-3 g-2">
                                    <div class="col-auto">
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi bi-code-slash me-1"></i> PHP 8+
                                        </span>
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi bi-database me-1"></i> MySQL
                                        </span>
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi bi-bootstrap me-1"></i> Bootstrap 5
                                        </span>
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi bi-shield-check me-1"></i> Secure
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <i class="bi bi-laptop" style="font-size: 5rem; color: #667eea;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Valores de la Empresa -->
        <div class="row mt-5">
            <div class="col-12">
                <h4 class="text-center mb-4" style="color: #2d3748; font-weight: 600;">
                    Nuestros Valores
                </h4>
            </div>
            <div class="col-md-3">
                <div class="card text-center border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <i class="bi bi-heart-fill text-danger mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title">Pasión</h5>
                        <p class="card-text small text-muted">
                            Amor por lo que hacemos, reflejado en cada pieza que creamos
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <i class="bi bi-shield-check text-success mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title">Confianza</h5>
                        <p class="card-text small text-muted">
                            Transparencia y honestidad en cada transacción
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <i class="bi bi-star-fill text-warning mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title">Excelencia</h5>
                        <p class="card-text small text-muted">
                            Compromiso con la máxima calidad en productos y servicio
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <i class="bi bi-lightbulb-fill text-primary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title">Innovación</h5>
                        <p class="card-text small text-muted">
                            Diseños únicos que marcan tendencia
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5 class="mb-3">
                        <i class="bi bi-gem me-2"></i>
                        Joyería Diamante
                    </h5>
                    <p class="small opacity-75">
                        Más de 20 años creando momentos especiales con joyas únicas y de calidad excepcional.
                    </p>
                </div>
                <div class="col-md-4">
                    <h6 class="mb-3">Contacto</h6>
                    <p class="mb-2 small">
                        <i class="bi bi-geo-alt"></i> Calle 10 #20-30, Medellín, Colombia
                    </p>
                    <p class="mb-2 small">
                        <i class="bi bi-envelope"></i> mejiagio4376@gmail.com
                    </p>
                    <p class="mb-2 small">
                        <i class="bi bi-telephone"></i> +57 3106644876
                    </p>
                    <p class="mb-2 small">
                        <i class="bi bi-whatsapp"></i> +57 3106644876
                    </p>
                </div>
                <div class="col-md-4">
                    <h6 class="mb-3">Horario de Atención</h6>
                    <p class="small mb-2">
                        <strong>Lunes a Viernes:</strong><br>
                        9:00 AM - 7:00 PM
                    </p>
                    <p class="small mb-2">
                        <strong>Sábados:</strong><br>
                        10:00 AM - 6:00 PM
                    </p>
                    <p class="small mb-0">
                        <strong>Domingos:</strong> Cerrado
                    </p>
                </div>
            </div>
            <hr class="my-4 opacity-25">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="small opacity-75 mb-0">
                        © <?= date('Y') ?> Joyería Diamante. Todos los derechos reservados.
                    </p>
                    <p class="small opacity-50 mb-0">
                        Sistema de Gestión desarrollado con tecnologías modernas
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>