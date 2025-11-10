<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Joyas - Joyería Diamante</title>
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
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-gem me-2"></i><span class="form-title">Registro de Joyas</span></h4>
            </div>
            <div class="card-body p-4">
                <form id="formJoya" novalidate>
                    <input type="hidden" id="id" name="id">
                    
                    <h6 class="text-muted mb-3 fw-bold">Información General</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="codigo" class="form-label">Código <span class="required-mark">*</span></label>
                            <input type="text" class="form-control" id="codigo" name="codigo" required placeholder="JOY-001">
                            <div class="invalid-feedback">Ingrese el código</div>
                        </div>
                        <div class="col-md-5">
                            <label for="nombre" class="form-label">Nombre <span class="required-mark">*</span></label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required placeholder="Anillo de Compromiso">
                            <div class="invalid-feedback">Ingrese el nombre</div>
                        </div>
                        <div class="col-md-4">
                            <label for="tipo" class="form-label">Tipo <span class="required-mark">*</span></label>
                            <select class="form-select" id="tipo" name="tipo" required>
                                <option value="">Seleccionar...</option>
                                <option value="Anillo">Anillo</option>
                                <option value="Collar">Collar</option>
                                <option value="Pulsera">Pulsera</option>
                                <option value="Aretes">Aretes</option>
                                <option value="Reloj">Reloj</option>
                                <option value="Dije">Dije</option>
                                <option value="Cadena">Cadena</option>
                                <option value="Otro">Otro</option>
                            </select>
                            <div class="invalid-feedback">Seleccione el tipo</div>
                        </div>
                    </div>

                    <h6 class="text-muted mb-3 fw-bold mt-4">Características</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="material" class="form-label">Material <span class="required-mark">*</span></label>
                            <select class="form-select" id="material" name="material" required>
                                <option value="">Seleccionar...</option>
                                <option value="Oro">Oro</option>
                                <option value="Plata">Plata</option>
                                <option value="Platino">Platino</option>
                                <option value="Oro Blanco">Oro Blanco</option>
                                <option value="Oro Rosa">Oro Rosa</option>
                            </select>
                            <div class="invalid-feedback">Seleccione el material</div>
                        </div>
                        <div class="col-md-3">
                            <label for="quilates" class="form-label">Quilates <span class="required-mark">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="quilates" name="quilates" required placeholder="18.00">
                            <div class="invalid-feedback">Ingrese los quilates</div>
                        </div>
                        <div class="col-md-3">
                            <label for="peso_gramos" class="form-label">Peso (gramos)</label>
                            <input type="number" step="0.01" class="form-control" id="peso_gramos" name="peso_gramos" placeholder="5.50">
                        </div>
                        <div class="col-md-3">
                            <label for="stock" class="form-label">Stock</label>
                            <input type="number" class="form-control" id="stock" name="stock" value="1" min="0">
                        </div>
                        <div class="col-md-12">
                            <label for="piedras" class="form-label">Piedras Preciosas</label>
                            <input type="text" class="form-control" id="piedras" name="piedras" placeholder="Ej: Diamante 0.5ct, Esmeralda">
                        </div>
                    </div>

                    <h6 class="text-muted mb-3 fw-bold mt-4">Información Comercial</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="valor_compra" class="form-label">Valor Compra <span class="required-mark">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="valor_compra" name="valor_compra" required placeholder="1000000">
                            <div class="invalid-feedback">Ingrese el valor de compra</div>
                        </div>
                        <div class="col-md-3">
                            <label for="valor_venta" class="form-label">Valor Venta <span class="required-mark">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="valor_venta" name="valor_venta" required placeholder="1500000">
                            <div class="invalid-feedback">Ingrese el valor de venta</div>
                        </div>
                        <div class="col-md-3">
                            <label for="proveedor_id" class="form-label">Proveedor <span class="required-mark">*</span></label>
                            <select class="form-select" id="proveedor_id" name="proveedor_id" required>
                                <option value="">Cargando...</option>
                            </select>
                            <div class="invalid-feedback">Seleccione el proveedor</div>
                        </div>
                        <div class="col-md-3">
                            <label for="estado" class="form-label">Estado</label>
                            <select class="form-select" id="estado" name="estado">
                                <option value="Disponible">Disponible</option>
                                <option value="Vendido">Vendido</option>
                                <option value="Apartado">Apartado</option>
                                <option value="Reparacion">Reparación</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="2" placeholder="Descripción detallada de la joya"></textarea>
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="button" class="btn btn-secondary" id="btnCancelar" style="display:none">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnGuardar">
                            <i class="bi bi-save"></i> Guardar Joya
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row align-items-center g-3">
                    <div class="col-md-3">
                        <label class="form-label small">Filtrar por Estado</label>
                        <select class="form-select" id="filtroEstado">
                            <option value="">Todos</option>
                            <option value="Disponible">Disponible</option>
                            <option value="Vendido">Vendido</option>
                            <option value="Apartado">Apartado</option>
                            <option value="Reparacion">Reparación</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Buscar</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control border-start-0" id="buscar" placeholder="Buscar por código, nombre, material...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small d-block">&nbsp;</label>
                        <button class="btn btn-outline-primary w-100" onclick="cargarJoyas()">
                            <i class="bi bi-arrow-clockwise"></i> Recargar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-gem me-2"></i>Inventario de Joyas</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th>Material</th>
                                <th>Quilates</th>
                                <th>Valor Venta</th>
                                <th>Stock</th>
                                <th>Proveedor</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyJoyas">
                            <tr>
                                <td colspan="10" class="text-center py-5">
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
    <script src="../public/joyas.js"></script>
</body>
</html>