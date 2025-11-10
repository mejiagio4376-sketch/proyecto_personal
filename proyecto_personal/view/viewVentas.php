<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ventas - Joyería Diamante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../public/styles/styles.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light mb-4">
        <div class="container">
            <a class="navbar-brand" href="menu.php">
                <i class="bi bi-gem icon-diamond"></i>
                Joyería Diamante
            </a>
            <div class="ms-auto">
                <a class="btn btn-outline-primary" href="menu.php">
                    <i class="bi bi-house-door"></i> Volver al Menú
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Formulario de registro -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-cart-check me-2"></i><span class="form-title">Registro de Ventas</span></h4>
            </div>
            <div class="card-body p-4">
                <form id="formVenta" novalidate>
                    <h6 class="text-muted mb-3 fw-bold">Datos de la Venta</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="cliente_id" class="form-label">Cliente <span class="required-mark">*</span></label>
                            <select id="cliente_id" name="cliente_id" class="form-select" required>
                                <option value="">Seleccione un cliente...</option>
                            </select>
                            <div class="invalid-feedback">Por favor seleccione un cliente</div>
                        </div>
                        <div class="col-md-4">
                            <label for="joya_id" class="form-label">Joya <span class="required-mark">*</span></label>
                            <select id="joya_id" name="joya_id" class="form-select" required>
                                <option value="">Seleccione una joya...</option>
                            </select>
                            <div class="invalid-feedback">Por favor seleccione una joya</div>
                        </div>
                        <div class="col-md-2">
                            <label for="cantidad" class="form-label">Cantidad <span class="required-mark">*</span></label>
                            <input type="number" id="cantidad" name="cantidad" class="form-control" 
                                   value="1" min="1" required>
                            <div class="invalid-feedback">La cantidad debe ser mayor a 0</div>
                        </div>
                        <div class="col-md-2">
                            <label for="precio_unitario" class="form-label">Precio Unitario <span class="required-mark">*</span></label>
                            <input type="number" step="0.01" id="precio_unitario" name="precio_unitario" 
                                   class="form-control" required>
                            <div class="invalid-feedback">Ingrese el precio unitario</div>
                        </div>
                        <div class="col-md-3">
                            <label for="descuento" class="form-label">Descuento ($)</label>
                            <input type="number" step="0.01" id="descuento" name="descuento" 
                                   class="form-control" value="0">
                        </div>
                        <div class="col-md-3">
                            <label for="metodo_pago" class="form-label">Método de Pago <span class="required-mark">*</span></label>
                            <select id="metodo_pago" name="metodo_pago" class="form-select" required>
                                <option value="Efectivo">Efectivo</option>
                                <option value="Tarjeta">Tarjeta</option>
                                <option value="Transferencia">Transferencia</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Observaciones</label>
                            <input type="text" name="observaciones" class="form-control">
                        </div>
                    </div>
                    <div class="mt-3 text-end">
                        <button class="btn btn-primary">Registrar Venta</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5>Ventas Registradas</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Joya</th>
                                <th>Cantidad</th>
                                <th>Precio Unit.</th>
                                <th>Total</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyVentas">
                            <tr><td colspan="7" class="text-center py-4">Cargando...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../public/ventas.js"></script>
</body>
</html>
