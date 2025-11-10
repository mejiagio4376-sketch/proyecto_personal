<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Clientes - Joyería Diamante</title>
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
                <h4 class="mb-0"><i class="bi bi-person-plus-fill me-2"></i><span class="form-title">Registro de Clientes</span></h4>
            </div>
            <div class="card-body p-4">
                <form id="formCliente" novalidate>
                    <input type="hidden" id="id" name="id">
                    
                    <h6 class="text-muted mb-3 fw-bold">Datos Personales</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="cedula" class="form-label">Cédula <span class="required-mark">*</span></label>
                            <input type="text" class="form-control" id="cedula" name="cedula" required 
                                   placeholder="Ej: 1234567890">
                            <div class="invalid-feedback">Por favor ingrese la cédula</div>
                        </div>
                        <div class="col-md-4">
                            <label for="nombre" class="form-label">Nombre <span class="required-mark">*</span></label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required
                                   placeholder="Ej: Juan">
                            <div class="invalid-feedback">Por favor ingrese el nombre</div>
                        </div>
                        <div class="col-md-4">
                            <label for="apellidos" class="form-label">Apellidos <span class="required-mark">*</span></label>
                            <input type="text" class="form-control" id="apellidos" name="apellidos" required
                                   placeholder="Ej: Pérez García">
                            <div class="invalid-feedback">Por favor ingrese los apellidos</div>
                        </div>
                        <div class="col-md-4">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento">
                        </div>
                        <div class="col-md-4">
                            <label for="telefono" class="form-label">Teléfono <span class="required-mark">*</span></label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" required
                                   placeholder="Ej: 3001234567">
                            <div class="invalid-feedback">Por favor ingrese el teléfono</div>
                        </div>
                        <div class="col-md-4">
                            <label for="correo" class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="correo" name="correo"
                                   placeholder="ejemplo@correo.com">
                            <div class="invalid-feedback">Por favor ingrese un correo válido</div>
                        </div>
                        <div class="col-md-8">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="direccion" name="direccion"
                                   placeholder="Ej: Calle 123 #45-67">
                        </div>
                        <div class="col-md-2">
                            <label for="ciudad" class="form-label">Ciudad</label>
                            <input type="text" class="form-control" id="ciudad" name="ciudad"
                                   placeholder="Ej: Bogotá">
                        </div>
                        <div class="col-md-2">
                            <label for="codigo_postal" class="form-label">Código Postal</label>
                            <input type="text" class="form-control" id="codigo_postal" name="codigo_postal"
                                   placeholder="110111">
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="button" class="btn btn-secondary" id="btnCancelar" style="display:none">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnGuardar">
                            <i class="bi bi-save"></i> Guardar Cliente
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Buscador -->
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0"><i class="bi bi-people-fill me-2"></i>Lista de Clientes</h5>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" id="buscar" 
                                   placeholder="Buscar cliente por nombre, cédula, teléfono...">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de registros -->
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Cédula</th>
                                <th>Nombre Completo</th>
                                <th>Teléfono</th>
                                <th>Correo</th>
                                <th>Ciudad</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyClientes">
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Cargando...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../public/clientes.js"></script>
</body>
</html>