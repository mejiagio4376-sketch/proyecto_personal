// Validación de Bootstrap
(function() {
    'use strict';
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('formJoya');
        if (form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    form.classList.add('was-validated');
                }
            }, false);
        }
    });
})();

// Variables globales
// Ruta corregida: usar la carpeta del proyecto 'proyecto_personal' en el servidor local
// El archivo controlador se llama 'controllerJoya.php' (singular)
const API_URL = '/proyecto_personal/controller/controllerJoya.php';
let modoEdicion = false;
let idOriginal = '';
let joyasData = [];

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
    Swal.fire({ icon: 'error', title: 'Error', text: message, confirmButtonColor: '#667eea' });
}

function showSuccess(message) {
    Swal.fire({ icon: 'success', title: 'Éxito', text: message, confirmButtonColor: '#667eea', timer: 2000 });
}

document.addEventListener('DOMContentLoaded', () => {
    cargarJoyas();
    cargarProveedores();
    configurarEventos();
    configurarValidaciones();
});

function configurarEventos() {
    const form = document.getElementById('formJoya');
    if (form) form.addEventListener('submit', guardarJoya);
    
    const btnCancelar = document.getElementById('btnCancelar');
    if (btnCancelar) btnCancelar.addEventListener('click', cancelarEdicion);
    
    const buscar = document.getElementById('buscar');
    if (buscar) buscar.addEventListener('input', buscarJoyas);
    
    const filtroEstado = document.getElementById('filtroEstado');
    if (filtroEstado) filtroEstado.addEventListener('change', filtrarPorEstado);
}

function configurarValidaciones() {
    // Validación de código (alfanumérico y guiones)
    const codigo = document.getElementById('codigo');
    if (codigo) {
        codigo.addEventListener('input', function(e) {
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9-]/g, '');
        });
    }

    // Validación de números positivos
    ['quilates', 'peso_gramos', 'valor_compra', 'valor_venta'].forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field) {
            field.addEventListener('input', function() {
                if (this.value < 0) this.value = 0;
            });
        }
    });

    // Auto-calcular margen de ganancia
    const valorCompra = document.getElementById('valor_compra');
    const valorVenta = document.getElementById('valor_venta');
    
    if (valorCompra && valorVenta) {
        [valorCompra, valorVenta].forEach(input => {
            input.addEventListener('blur', function() {
                const compra = parseFloat(valorCompra.value) || 0;
                const venta = parseFloat(valorVenta.value) || 0;
                if (compra > 0 && venta < compra) {
                    showToast('El valor de venta es menor que el de compra', 'warning');
                }
            });
        });
    }
}

// Cargar proveedores
async function cargarProveedores() {
    try {
        const res = await fetch(`${API_URL}?ruta=listarProveedores`);
        const data = await res.json();
        
        const select = document.getElementById('proveedor_id');
        if (select && data.estado === 'ok') {
            select.innerHTML = '<option value="">Seleccionar proveedor...</option>';
            data.datos.forEach(p => {
                const option = document.createElement('option');
                option.value = p.id;
                option.textContent = `${p.nombre_empresa} - NIT: ${p.nit}`;
                select.appendChild(option);
            });
        }
    } catch (err) {
        console.error('Error cargando proveedores:', err);
    }
}

// Cargar joyas
async function cargarJoyas() {
    try {
        const res = await fetch(`${API_URL}?ruta=`);
        const text = await res.text();
        
        try {
            const data = JSON.parse(text);
            if (data.estado === 'ok') {
                joyasData = data.datos || [];
                mostrarJoyas(joyasData);
            } else {
                showError(data.mensaje || 'Error al cargar');
            }
        } catch (e) {
            console.error('Respuesta no JSON:', text);
            showError('Error: el servidor no respondió correctamente');
        }
    } catch (err) {
        console.error(err);
        showError('Error de conexión con el servidor');
    }
}

// Mostrar joyas en tabla
function mostrarJoyas(joyas) {
    const tbody = document.getElementById('tbodyJoyas');
    if (!tbody) return;
    tbody.innerHTML = '';
    
    if (!joyas || joyas.length === 0) {
        tbody.innerHTML = '<tr><td colspan="10" class="text-center py-5 text-muted"><i class="bi bi-gem fs-1 d-block mb-2"></i>No hay joyas registradas</td></tr>';
        return;
    }
    
    joyas.forEach(j => {
        const tr = document.createElement('tr');
        
        // Badge de estado
        let badgeClass = 'badge-disponible';
        if (j.estado === 'Vendido') badgeClass = 'badge-vendido';
        if (j.estado === 'Apartado') badgeClass = 'badge-apartado';
        if (j.estado === 'Reparacion') badgeClass = 'badge-reparacion';
        
        // Formatear valores
        const valorVenta = parseFloat(j.valor_venta || 0).toLocaleString('es-CO', {
            style: 'currency',
            currency: 'COP',
            minimumFractionDigits: 0
        });
        
        tr.innerHTML = `
            <td><strong class="text-primary">${j.codigo || 'N/A'}</strong></td>
            <td>${j.nombre || 'N/A'}</td>
            <td><span class="badge bg-info">${j.tipo || 'N/A'}</span></td>
            <td>${j.material || 'N/A'}</td>
            <td><i class="bi bi-gem text-warning"></i> ${j.quilates || 'N/A'}k</td>
            <td><strong>${valorVenta}</strong></td>
            <td><span class="badge bg-secondary">${j.stock || 0}</span></td>
            <td><small>${j.proveedor_nombre || 'N/A'}</small></td>
            <td><span class="badge ${badgeClass}">${j.estado || 'N/A'}</span></td>
            <td>
                <button class="btn btn-success btn-sm" onclick="editarJoya(${j.id})">
                    <i class="bi bi-pencil-square"></i>
                </button>
                <button class="btn btn-danger btn-sm" onclick="eliminarJoya(${j.id}, '${j.nombre}')">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

// Guardar / actualizar
async function guardarJoya(e) {
    e.preventDefault();
    const form = document.getElementById('formJoya');
    if (!form) return;
    
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        showError('Por favor complete todos los campos obligatorios correctamente');
        return;
    }

    const formData = new FormData(form);
    const ruta = modoEdicion ? 'actualizar' : 'registrar';

    try {
        const res = await fetch(`${API_URL}?ruta=${ruta}`, { 
            method: 'POST', 
            body: formData 
        });
        
        const text = await res.text();
        
        try {
            const data = JSON.parse(text);
            
            if (data.estado === 'ok') {
                showSuccess(data.mensaje || 'Operación exitosa');
                limpiarFormulario();
                cargarJoyas();
            } else {
                showError(data.mensaje || 'Error al guardar');
            }
        } catch (e) {
            console.error('Error parseando respuesta:', text);
            showError('El servidor respondió con un error. Revisa la consola.');
        }
    } catch (err) {
        console.error('Error en guardarJoya:', err);
        showError('Error de conexión al guardar');
    }
}

// Cargar datos para editar
async function editarJoya(id) {
    try {
        const res = await fetch(`${API_URL}?ruta=listarID&id=${id}`);
        const text = await res.text();
        
        try {
            const data = JSON.parse(text);
            
            if (data.estado === 'ok' && data.datos) {
                const j = data.datos;
                
                document.getElementById('id').value = j.id || '';
                document.getElementById('codigo').value = j.codigo || '';
                document.getElementById('nombre').value = j.nombre || '';
                document.getElementById('tipo').value = j.tipo || '';
                document.getElementById('material').value = j.material || '';
                document.getElementById('quilates').value = j.quilates || '';
                document.getElementById('peso_gramos').value = j.peso_gramos || '';
                document.getElementById('piedras').value = j.piedras || '';
                document.getElementById('valor_compra').value = j.valor_compra || '';
                document.getElementById('valor_venta').value = j.valor_venta || '';
                document.getElementById('stock').value = j.stock || '';
                document.getElementById('proveedor_id').value = j.proveedor_id || '';
                document.getElementById('descripcion').value = j.descripcion || '';
                document.getElementById('estado').value = j.estado || 'Disponible';

                modoEdicion = true;
                idOriginal = j.id;
                
                const btnGuardar = document.getElementById('btnGuardar');
                if (btnGuardar) btnGuardar.innerHTML = '<i class="bi bi-save"></i> Actualizar Joya';
                
                const btnCancelar = document.getElementById('btnCancelar');
                if (btnCancelar) btnCancelar.style.display = 'inline-block';
                
                document.querySelector('.form-title').textContent = 'Editar Joya';
                
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                showError('No se encontró la joya');
            }
        } catch (e) {
            console.error('Error parseando respuesta editar:', text);
            showError('Error al procesar la respuesta del servidor');
        }
    } catch (err) {
        console.error('Error en editarJoya:', err);
        showError('Error al cargar datos');
    }
}

// Eliminar
async function eliminarJoya(id, nombre) {
    const result = await Swal.fire({
        title: '¿Estás seguro?',
        html: `Eliminar la joya <strong>${nombre}</strong>.<br>Esta acción no se puede deshacer.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#667eea'
    });

    if (!result.isConfirmed) return;

    try {
        const fd = new FormData();
        fd.append('id', id);
        const res = await fetch(`${API_URL}?ruta=eliminar`, { method: 'POST', body: fd });
        const text = await res.text();
        
        try {
            const data = JSON.parse(text);
            
            if (data.estado === 'ok') {
                showSuccess(data.mensaje || 'Eliminado correctamente');
                cargarJoyas();
            } else {
                showError(data.mensaje || 'Error al eliminar');
            }
        } catch (e) {
            console.error('Error parseando respuesta eliminar:', text);
            showError('Error al procesar la respuesta del servidor');
        }
    } catch (err) {
        console.error('Error en eliminarJoya:', err);
        showError('Error de conexión al eliminar');
    }
}

// Buscar joyas
function buscarJoyas(e) {
    const termino = (e.target.value || '').toLowerCase().trim();
    const estadoFiltro = document.getElementById('filtroEstado').value;
    
    let joyasFiltradas = joyasData;
    
    if (estadoFiltro) {
        joyasFiltradas = joyasFiltradas.filter(j => j.estado === estadoFiltro);
    }
    
    if (termino !== '') {
        joyasFiltradas = joyasFiltradas.filter(j => 
            Object.values(j).some(v => 
                String(v || '').toLowerCase().includes(termino)
            )
        );
    }
    
    mostrarJoyas(joyasFiltradas);
}

// Filtrar por estado
function filtrarPorEstado(e) {
    const estado = e.target.value;
    const terminoBusqueda = document.getElementById('buscar').value.toLowerCase().trim();
    
    let joyasFiltradas = joyasData;
    
    if (estado) {
        joyasFiltradas = joyasFiltradas.filter(j => j.estado === estado);
    }
    
    if (terminoBusqueda) {
        joyasFiltradas = joyasFiltradas.filter(j => 
            Object.values(j).some(v => 
                String(v || '').toLowerCase().includes(terminoBusqueda)
            )
        );
    }
    
    mostrarJoyas(joyasFiltradas);
}

function cancelarEdicion() { 
    limpiarFormulario(); 
}

function limpiarFormulario() {
    const form = document.getElementById('formJoya');
    if (form) {
        form.reset();
        form.classList.remove('was-validated');
    }
    
    document.getElementById('id').value = '';
    
    modoEdicion = false;
    idOriginal = '';
    
    const btnGuardar = document.getElementById('btnGuardar');
    if (btnGuardar) btnGuardar.innerHTML = '<i class="bi bi-save"></i> Guardar Joya';
    
    const btnCancelar = document.getElementById('btnCancelar');
    if (btnCancelar) btnCancelar.style.display = 'none';
    
    document.querySelector('.form-title').textContent = 'Registro de Joyas';
}