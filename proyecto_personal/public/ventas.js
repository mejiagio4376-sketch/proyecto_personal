// Utilidades SweetAlert2
function showToast(message, icon = 'success') {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon,
        title: message,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        background: 'rgba(255, 255, 255, 0.95)',
        backdrop: false
    });
}

function showError(message) {
    Swal.fire({ 
        icon: 'error', 
        title: 'Error', 
        text: message,
        confirmButtonColor: '#667eea'
    });
}

function showSuccess(message) {
    Swal.fire({
        icon: 'success',
        title: '¡Éxito!',
        text: message,
        confirmButtonColor: '#667eea',
        timer: 2000
    });
}

function showConfirmation(total) {
    return Swal.fire({
        title: 'Confirmar Venta',
        html: `<p>Total a pagar: <strong>$${parseFloat(total).toLocaleString('es-CO')}</strong></p><p>¿Desea confirmar esta venta?</p>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, confirmar',
        cancelButtonText: 'Cancelar'
    });
}

function showDeleteConfirmation(ventaId, clienteNombre, joyaNombre) {
    return Swal.fire({
        title: '¿Eliminar venta?',
        html: `
            <p><strong>Venta ID:</strong> ${ventaId}</p>
            <p><strong>Cliente:</strong> ${clienteNombre}</p>
            <p><strong>Joya:</strong> ${joyaNombre}</p>
            <br>
            <p class="text-warning">⚠️ Esta acción:</p>
            <ul class="text-start">
                <li>Restaurará el stock de la joya</li>
                <li>Cambiará el estado de la joya a "Disponible"</li>
                <li>Eliminará el registro de venta</li>
            </ul>
            <p><strong>¿Desea continuar?</strong></p>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        customClass: {
            htmlContainer: 'text-start'
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    cargarClientes();
    cargarJoyas();
    cargarVentas();
    configurarEventos();
});

const API_CLIENTES = '/proyecto_personal/controller/controllerClientes.php';
const API_JOYAS = '/proyecto_personal/controller/controllerJoya.php';
const API_VENTAS = '/proyecto_personal/controller/controllerVentas.php';

function configurarEventos() {
    const form = document.getElementById('formVenta');
    if (form) {
        form.addEventListener('submit', guardarVenta);
        
        // Validación de Bootstrap
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    }

    // Evento para actualizar precio cuando se selecciona una joya
    const joyaSelect = document.getElementById('joya_id');
    if (joyaSelect) {
        joyaSelect.addEventListener('change', actualizarPrecioJoya);
    }

    // Calcular total automáticamente
    const cantidad = document.getElementById('cantidad');
    const precioUnitario = document.getElementById('precio_unitario');
    const descuento = document.getElementById('descuento');

    [cantidad, precioUnitario, descuento].forEach(input => {
        if (input) {
            input.addEventListener('input', mostrarTotalCalculado);
        }
    });
}

async function cargarClientes() {
    try {
        const res = await fetch(`${API_CLIENTES}?ruta=`);
        const data = await res.json();
        const sel = document.getElementById('cliente_id');
        
        if (!sel) return;
        
        sel.innerHTML = '<option value="">Seleccionar cliente...</option>';
        
        if (data.estado === 'ok' && data.datos) {
            data.datos.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = `${c.nombre} ${c.apellidos} - ${c.cedula}`;
                sel.appendChild(opt);
            });
        }
    } catch (err) {
        console.error('Error cargando clientes', err);
        showError('Error al cargar la lista de clientes');
    }
}

async function cargarJoyas() {
    try {
        const res = await fetch(`${API_JOYAS}?ruta=`);
        const data = await res.json();
        const sel = document.getElementById('joya_id');
        
        if (!sel) return;
        
        sel.innerHTML = '<option value="">Seleccionar joya...</option>';
        
        if (data.estado === 'ok' && data.datos) {
            // Filtrar solo joyas disponibles con stock > 0
            const joyasDisponibles = data.datos.filter(j => 
                j.estado === 'Disponible' && parseInt(j.stock) > 0
            );

            joyasDisponibles.forEach(j => {
                const opt = document.createElement('option');
                opt.value = j.id;
                opt.textContent = `${j.nombre} (${j.codigo}) - Stock: ${j.stock} - $${parseFloat(j.valor_venta).toLocaleString('es-CO')}`;
                opt.dataset.precio = j.valor_venta;
                opt.dataset.stock = j.stock;
                sel.appendChild(opt);
            });

            if (joyasDisponibles.length === 0) {
                sel.innerHTML = '<option value="">No hay joyas disponibles</option>';
            }
        }
    } catch (err) {
        console.error('Error cargando joyas', err);
        showError('Error al cargar la lista de joyas');
    }
}

function actualizarPrecioJoya(e) {
    const opt = e.target.selectedOptions[0];
    const precioInput = document.getElementById('precio_unitario');
    const cantidadInput = document.getElementById('cantidad');
    
    if (opt && opt.dataset.precio) {
        precioInput.value = opt.dataset.precio;
        
        // Limitar cantidad al stock disponible
        if (opt.dataset.stock) {
            cantidadInput.max = opt.dataset.stock;
            if (parseInt(cantidadInput.value) > parseInt(opt.dataset.stock)) {
                cantidadInput.value = opt.dataset.stock;
                showToast(`Stock máximo disponible: ${opt.dataset.stock}`, 'info');
            }
        }
    } else {
        precioInput.value = '';
        cantidadInput.max = '';
    }
    
    mostrarTotalCalculado();
}

function calcularTotal() {
    const cantidad = parseFloat(document.getElementById('cantidad')?.value) || 0;
    const precio = parseFloat(document.getElementById('precio_unitario')?.value) || 0;
    const descuento = parseFloat(document.getElementById('descuento')?.value) || 0;
    
    const subtotal = cantidad * precio;
    const total = subtotal - descuento;
    
    return {
        subtotal: subtotal,
        total: total >= 0 ? total : 0
    };
}

function mostrarTotalCalculado() {
    const totales = calcularTotal();
    
    // Buscar o crear el elemento de visualización de total
    let totalDisplay = document.getElementById('totalDisplay');
    
    if (!totalDisplay) {
        totalDisplay = document.createElement('div');
        totalDisplay.id = 'totalDisplay';
        totalDisplay.className = 'alert alert-info mt-3';
        
        const descuentoInput = document.getElementById('descuento');
        if (descuentoInput && descuentoInput.parentElement) {
            descuentoInput.parentElement.parentElement.appendChild(totalDisplay);
        }
    }
    
    if (totales.subtotal > 0) {
        totalDisplay.innerHTML = `
            <strong>Subtotal:</strong> $${totales.subtotal.toLocaleString('es-CO', {minimumFractionDigits: 2})}
            <br>
            <strong>Total a pagar:</strong> <span class="fs-5 text-primary">$${totales.total.toLocaleString('es-CO', {minimumFractionDigits: 2})}</span>
        `;
        totalDisplay.style.display = 'block';
    } else {
        totalDisplay.style.display = 'none';
    }
}

async function guardarVenta(e) {
    e.preventDefault();
    
    const form = document.getElementById('formVenta');
    if (!form || !form.checkValidity()) {
        form.classList.add('was-validated');
        showError('Por favor complete todos los campos obligatorios');
        return;
    }

    const fd = new FormData(form);
    const totales = calcularTotal();

    // Validar que el descuento no sea mayor al subtotal
    if (totales.total < 0) {
        showError('El descuento no puede ser mayor al subtotal de la venta');
        return;
    }

    try {
        const result = await showConfirmation(totales.total);
        if (!result.isConfirmed) return;

        // Mostrar indicador de carga
        Swal.fire({
            title: 'Procesando venta...',
            text: 'Por favor espere',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        const res = await fetch(`${API_VENTAS}?ruta=registrar`, { 
            method: 'POST', 
            body: fd 
        });
        
        const text = await res.text();
        
        try {
            const data = JSON.parse(text);
            
            if (data.estado === 'ok') {
                await Swal.close();
                showSuccess(data.mensaje || 'Venta registrada con éxito');
                form.reset();
                form.classList.remove('was-validated');
                
                // Ocultar el display de total
                const totalDisplay = document.getElementById('totalDisplay');
                if (totalDisplay) {
                    totalDisplay.style.display = 'none';
                }
                
                cargarVentas();
                cargarJoyas(); // Recargar joyas para actualizar stock
            } else {
                await Swal.close();
                showError(data.mensaje || 'Error al registrar la venta');
            }
        } catch (parseError) {
            await Swal.close();
            console.error('Error parseando respuesta:', text);
            showError('Error al procesar la respuesta del servidor');
        }
    } catch (err) {
        await Swal.close();
        console.error('Error guardando venta', err);
        showError('Error de conexión con el servidor');
    }
}

async function cargarVentas() {
    try {
        const res = await fetch(`${API_VENTAS}?ruta=`);
        const data = await res.json();
        const tbody = document.getElementById('tbodyVentas');
        
        if (!tbody) return;
        
        tbody.innerHTML = '';
        
        if (data.estado === 'ok' && data.datos && data.datos.length > 0) {
            data.datos.forEach(v => {
                const tr = document.createElement('tr');
                
                // Formatear valores
                const total = parseFloat(v.total || 0).toLocaleString('es-CO', {
                    style: 'currency',
                    currency: 'COP',
                    minimumFractionDigits: 0
                });
                
                const precioUnitario = parseFloat(v.precio_unitario || 0).toLocaleString('es-CO', {
                    style: 'currency',
                    currency: 'COP',
                    minimumFractionDigits: 0
                });

                // Formatear fecha
                const fecha = v.fecha_venta_formateada || v.fecha_venta || 'N/A';
                
                tr.innerHTML = `
                    <td><strong>#${v.id}</strong></td>
                    <td><small>${fecha}</small></td>
                    <td>${v.cliente_nombre || ''} ${v.cliente_apellidos || ''}<br><small class="text-muted">${v.cliente_cedula || ''}</small></td>
                    <td>${v.joya_nombre || 'N/A'}<br><small class="text-muted">(${v.joya_codigo || ''})</small></td>
                    <td><span class="badge bg-secondary">${v.cantidad}</span></td>
                    <td>${precioUnitario}</td>
                    <td><strong class="text-success">${total}</strong></td>
                    <td>
                        <button class="btn btn-sm btn-danger" 
                                title="Eliminar venta" 
                                onclick="eliminarVenta(${v.id}, '${(v.cliente_nombre || '')} ${(v.cliente_apellidos || '')}', '${(v.joya_nombre || '').replace(/'/g, "\\'")}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        } else {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        No hay ventas registradas
                    </td>
                </tr>
            `;
        }
    } catch (err) {
        console.error('Error cargando ventas', err);
        const tbody = document.getElementById('tbodyVentas');
        if (tbody) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger py-4">Error al cargar las ventas</td></tr>';
        }
    }
}

// Exponer la función en el scope global
window.eliminarVenta = eliminarVenta;

async function eliminarVenta(id, clienteNombre, joyaNombre) {
    try {
        const result = await showDeleteConfirmation(id, clienteNombre, joyaNombre);
        
        if (!result.isConfirmed) return;

        // Mostrar indicador de carga
        Swal.fire({
            title: 'Eliminando venta...',
            text: 'Restaurando stock y eliminando registro',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        const fd = new FormData();
        fd.append('id', id);

        const res = await fetch(`${API_VENTAS}?ruta=eliminar`, { 
            method: 'POST', 
            body: fd 
        });
        
        const text = await res.text();
        
        try {
            const data = JSON.parse(text);

            await Swal.close();

            if (data.estado === 'ok') {
                showSuccess(data.mensaje || 'Venta eliminada correctamente');
                cargarVentas();
                cargarJoyas(); // Recargar joyas para actualizar stock
            } else {
                showError(data.mensaje || 'No se pudo eliminar la venta');
            }
        } catch (parseError) {
            await Swal.close();
            console.error('Error parseando respuesta:', text);
            showError('Error al procesar la respuesta del servidor');
        }
    } catch (err) {
        await Swal.close();
        console.error('Error eliminando venta', err);
        showError('Error de conexión con el servidor');
    }
}

// Inicializar tooltips de Bootstrap si están disponibles
document.addEventListener('DOMContentLoaded', () => {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    if (window.bootstrap && window.bootstrap.Tooltip) {
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
});