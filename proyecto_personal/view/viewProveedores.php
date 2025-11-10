<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Proveedores - Joyería Diamante</title>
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
                <h4 class="mb-0"><i class="bi bi-truck me-2"></i><span class="form-title">Registro de Proveedores</span></h4>
            </div>
            <div class="card-body p-4">
                <form id="formProveedor" novalidate>
                    <input type="hidden" id="id" name="id">
                    
                    <h6 class="text-muted mb-3 fw-bold">Información del Proveedor</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="nit" class="form-label">NIT <span class="required-mark">*</span></label>
                            <input type="text" class="form-control" id="nit" name="nit" required 
                                   placeholder="Ej: 900123456-7">
                            <div class="invalid-feedback">Por favor ingrese el NIT</div>
                        </div>
                        <div class="col-md-8">
                            <label for="nombre_empresa" class="form-label">Nombre Empresa <span class="required-mark">*</span></label>
                            <input type="text" class="form-control" id="nombre_empresa" name="nombre_empresa" required
                                   placeholder="Ej: Joyas & Diamantes S.A.">
                            <div class="invalid-feedback">Por favor ingrese el nombre de la empresa</div>
                        </div>
                        <div class="col-md-4">
                            <label for="nombre_contacto" class="form-label">Contacto <span class="required-mark">*</span></label>
                            <input type="text" class="form-control" id="nombre_contacto" name="nombre_contacto" required
                                   placeholder="Ej: Juan Pérez">
                            <div class="invalid-feedback">Por favor ingrese el nombre del contacto</div>
                        </div>
                        <div class="col-md-4">
                            <label for="telefono" class="form-label">Teléfono <span class="required-mark">*</span></label>
                            <input type="text" class="form-control" id="telefono" name="telefono" required
                                   placeholder="Ej: 300 123 4567">
                            <div class="invalid-feedback">Por favor ingrese el teléfono</div>
                        </div>
                        <div class="col-md-4">
                            <label for="ciudad" class="form-label">Ciudad</label>
                            <input type="text" class="form-control" id="ciudad" name="ciudad"
                                   placeholder="Ej: Bogotá">
                        </div>
                        <div class="col-12">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="direccion" name="direccion"
                                   placeholder="Ej: Calle 123 # 45-67">
                        </div>
                        <div class="col-md-6">
                            <label for="correo" class="form-label">Correo <span class="required-mark">*</span></label>
                            <input type="email" class="form-control" id="correo" name="correo" required
                                   placeholder="Ej: contacto@empresa.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">País</label>
                            <input type="text" id="pais" name="pais" class="form-control" value="Colombia">
                        </div>
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5>Listado de Proveedores</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>NIT</th>
                                <th>Empresa</th>
                                <th>Contacto</th>
                                <th>Teléfono</th>
                                <th>Ciudad</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyProveedores">
                            <tr><td colspan="6" class="text-center py-4">Cargando...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../public/proveedores.js"></script>
</body>
</html>
