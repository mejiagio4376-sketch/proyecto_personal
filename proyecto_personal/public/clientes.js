// Validación de Bootstrap
(function() {
    'use strict';
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('formCliente');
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
const API_URL = '/proyecto_personal/controller/controllerClientes.php';
let modoEdicion = false;
let idOriginal = '';
let clientesData = [];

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
        title: 'Éxito', 
        text: message,
        confirmButtonColor: '#667eea',
        timer: 2000
    });
}

document.addEventListener('DOMContentLoaded', () => {
    cargarClientes();
    configurarEventos();
    configurarValidaciones();
});

function configurarEventos() {
    const form = document.getElementById('formCliente');
    if (form) form.addEventListener('submit', guardarCliente);
    
    const btnCancelar = document.getElementById('btnCancelar');
    if (btnCancelar) btnCancelar.addEventListener('click', cancelarEdicion);
    
    const buscar = document.getElementById('buscar');
    if (buscar) buscar.addEventListener('input', buscarClientes);
}

function configurarValidaciones() {
    // Validación de cédula (solo números)
    const cedula = document.getElementById('cedula');
    if (cedula) {
        cedula.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
            }
        });
    }

    // Validación de teléfono (solo números)
    const telefono = document.getElementById('telefono');
    if (telefono) {
        telefono.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
            }
        });
    }

    // Validación de nombre y apellidos (solo letras y espacios)
    const nombre = document.getElementById('nombre');
    const apellidos = document.getElementById('apellidos');
    
    [nombre, apellidos].forEach(input => {
        if (input) {
            input.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^a-záéíóúñA-ZÁÉÍÓÚÑ\s]/g, '');
            });
        }
    });

    // Validación de correo
    const correo = document.getElementById('correo');
    if (correo) {
        correo.addEventListener('blur', function() {
            if (this.value && !validarEmail(this.value)) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    }
}

function validarEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Cargar clientes
async function cargarClientes() {
    try {
        const res = await fetch(`${API_URL}?ruta=`);
        const text = await res.text();
        
        try {
            const data = JSON.parse(text);
            if (data.estado === 'ok') {
                clientesData = data.datos || [];
                mostrarClientes(clientesData);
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

// Mostrar clientes en tabla
function mostrarClientes(clientes) {
    const tbody = document.getElementById('tbodyClientes');
    if (!tbody) return;
    tbody.innerHTML = '';
    
    if (!clientes || clientes.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2"></i>No hay clientes registrados</td></tr>';
        return;
    }
    
    clientes.forEach(c => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><strong><i class="bi bi-person-badge text-primary"></i> ${c.cedula || 'N/A'}</strong></td>
            <td>${c.nombre || ''} ${c.apellidos || ''}</td>
            <td><i class="bi bi-telephone"></i> ${c.telefono || 'N/A'}</td>
            <td><i class="bi bi-envelope"></i> ${c.correo || 'N/A'}</td>
            <td><i class="bi bi-geo-alt"></i> ${c.ciudad || 'N/A'}</td>
            <td>
                <button class="btn btn-success btn-sm" onclick="editarCliente(${c.id})">
                    <i class="bi bi-pencil-square"></i> Editar
                </button>
                <button class="btn btn-danger btn-sm" onclick="eliminarCliente(${c.id}, '${c.nombre} ${c.apellidos}')">
                    <i class="bi bi-trash"></i> Eliminar
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

// Guardar / actualizar
async function guardarCliente(e) {
    e.preventDefault();
    const form = document.getElementById('formCliente');
    if (!form) return;
    
    // Validar formulario
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        showError('Por favor complete todos los campos obligatorios correctamente');
        return;
    }

    // Validar email si está presente
    const correo = document.getElementById('correo').value;
    if (correo && !validarEmail(correo)) {
        showError('El correo electrónico no es válido');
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
                cargarClientes();
            } else {
                showError(data.mensaje || 'Error al guardar');
            }
        } catch (e) {
            console.error('Error parseando respuesta:', text);
            showError('El servidor respondió con un error. Revisa la consola.');
        }
    } catch (err) {
        console.error('Error en guardarCliente:', err);
        showError('Error de conexión al guardar');
    }
}

// Cargar datos para editar
async function editarCliente(id) {
    try {
        const res = await fetch(`${API_URL}?ruta=listarID&id=${id}`);
        const text = await res.text();
        
        try {
            const data = JSON.parse(text);
            
            if (data.estado === 'ok' && data.datos) {
                const c = data.datos;
                
                document.getElementById('id').value = c.id || '';
                document.getElementById('cedula').value = c.cedula || '';
                document.getElementById('nombre').value = c.nombre || '';
                document.getElementById('apellidos').value = c.apellidos || '';
                document.getElementById('fecha_nacimiento').value = c.fecha_nacimiento || '';
                document.getElementById('direccion').value = c.direccion || '';
                document.getElementById('telefono').value = c.telefono || '';
                document.getElementById('correo').value = c.correo || '';
                document.getElementById('ciudad').value = c.ciudad || '';
                document.getElementById('codigo_postal').value = c.codigo_postal || '';

                modoEdicion = true;
                idOriginal = c.id;
                
                const btnGuardar = document.getElementById('btnGuardar');
                if (btnGuardar) btnGuardar.innerHTML = '<i class="bi bi-save"></i> Actualizar Cliente';
                
                const btnCancelar = document.getElementById('btnCancelar');
                if (btnCancelar) btnCancelar.style.display = 'inline-block';
                
                document.querySelector('.form-title').textContent = 'Editar Cliente';
                
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                showError('No se encontró el cliente');
            }
        } catch (e) {
            console.error('Error parseando respuesta editar:', text);
            showError('Error al procesar la respuesta del servidor');
        }
    } catch (err) {
        console.error('Error en editarCliente:', err);
        showError('Error al cargar datos');
    }
}

// Eliminar con confirmación SweetAlert2
async function eliminarCliente(id, nombre) {
    const result = await Swal.fire({
        title: '¿Estás seguro?',
        html: `Eliminar al cliente <strong>${nombre}</strong>.<br>Esta acción no se puede deshacer.`,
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
                cargarClientes();
            } else {
                showError(data.mensaje || 'Error al eliminar');
            }
        } catch (e) {
            console.error('Error parseando respuesta eliminar:', text);
            showError('Error al procesar la respuesta del servidor');
        }
    } catch (err) {
        console.error('Error en eliminarCliente:', err);
        showError('Error de conexión al eliminar');
    }
}

// Buscar clientes
function buscarClientes(e) {
    const termino = (e.target.value || '').toLowerCase().trim();
    if (termino === '') { 
        mostrarClientes(clientesData); 
        return; 
    }
    const filtrados = clientesData.filter(c => 
        Object.values(c).some(v => 
            String(v || '').toLowerCase().includes(termino)
        )
    );
    mostrarClientes(filtrados);
}

function cancelarEdicion() { 
    limpiarFormulario(); 
}

function limpiarFormulario() {
    const form = document.getElementById('formCliente');
    if (form) {
        form.reset();
        form.classList.remove('was-validated');
    }
    
    document.getElementById('id').value = '';
    
    modoEdicion = false;
    idOriginal = '';
    
    const btnGuardar = document.getElementById('btnGuardar');
    if (btnGuardar) btnGuardar.innerHTML = '<i class="bi bi-save"></i> Guardar Cliente';
    
    const btnCancelar = document.getElementById('btnCancelar');
    if (btnCancelar) btnCancelar.style.display = 'none';
    
    document.querySelector('.form-title').textContent = 'Registro de Clientes';
}