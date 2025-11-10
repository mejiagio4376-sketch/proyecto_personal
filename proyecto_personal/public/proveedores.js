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
        confirmButtonColor: '#667eea'
    });
}

function showDeleteConfirmation(nombre) {
    return Swal.fire({
        title: '¿Estás seguro?',
        text: `¿Deseas eliminar al proveedor "${nombre}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    });
}

// Variables y configuración inicial
const API_URL = '/proyecto_personal/controller/controllerProveedores.php';
let proveedoresData = [];

document.addEventListener('DOMContentLoaded', () => {
    cargarProveedores();
    const form = document.getElementById('formProveedor');
    if (form) {
        form.addEventListener('submit', guardarProveedor);
        // Agregar validación de Bootstrap
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    }
});

async function cargarProveedores() {
    try {
        const res = await fetch(`${API_URL}?ruta=`);
        const data = await res.json();
        const tbody = document.getElementById('tbodyProveedores');
        proveedoresData = data.datos || [];
        if (!tbody) return;
        tbody.innerHTML = '';
        if (!proveedoresData.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-4">No hay proveedores</td></tr>';
            return;
        }
        proveedoresData.forEach(p => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${p.nit}</td>
                <td>${p.nombre_empresa}</td>
                <td>${p.nombre_contacto || ''}</td>
                <td>${p.telefono}</td>
                <td>${p.ciudad || ''}</td>
                <td>
                    <button class="btn btn-sm btn-success" onclick="editarProveedor(${p.id})">Editar</button>
                    <button class="btn btn-sm btn-danger" onclick="eliminarProveedor(${p.id}, '${(p.nombre_empresa||'').replace("'","\'")}')">Eliminar</button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    } catch (err) {
        console.error('Error cargando proveedores', err);
    }
}

async function guardarProveedor(e) {
    e.preventDefault();
    const form = document.getElementById('formProveedor');
    if (!form || !form.checkValidity()) {
        form.classList.add('was-validated');
        return;
    }
    const fd = new FormData(form);
    const id = document.getElementById('id')?.value || '';
    const ruta = id ? 'actualizar' : 'registrar';
    try {
        const res = await fetch(`${API_URL}?ruta=${ruta}`, { method: 'POST', body: fd });
        const text = await res.text();
        const data = JSON.parse(text);
        if (data.estado === 'ok') {
            showToast(data.mensaje || 'Operación exitosa');
            form.reset();
            form.classList.remove('was-validated');
            cargarProveedores();
        } else {
            showError(data.mensaje || 'Error en la operación');
        }
    } catch (err) {
        console.error('Error guardando proveedor', err);
        showError('Error de conexión con el servidor');
    }
}

async function editarProveedor(id) {
    try {
        const res = await fetch(`${API_URL}?ruta=listarID&id=${id}`);
        const data = await res.json();
        if (data.estado === 'ok' && data.datos) {
            const p = data.datos;
            document.getElementById('id').value = p.id || '';
            document.getElementById('nit').value = p.nit || '';
            document.getElementById('nombre_empresa').value = p.nombre_empresa || '';
            document.getElementById('nombre_contacto').value = p.nombre_contacto || '';
            document.getElementById('telefono').value = p.telefono || '';
            document.getElementById('correo').value = p.correo || '';
            document.getElementById('direccion').value = p.direccion || '';
            document.getElementById('ciudad').value = p.ciudad || '';
            document.getElementById('pais').value = p.pais || 'Colombia';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    } catch (err) {
        console.error('Error editar proveedor', err);
    }
}

async function eliminarProveedor(id, nombre) {
    const result = await showDeleteConfirmation(nombre);
    if (!result.isConfirmed) return;
    try {
        const fd = new FormData();
        fd.append('id', id);
        const res = await fetch(`${API_URL}?ruta=eliminar`, { method: 'POST', body: fd });
        const data = await res.json();
        if (data.estado === 'ok') {
            alert(data.mensaje || 'Eliminado');
            cargarProveedores();
        } else {
            alert(data.mensaje || 'Error al eliminar');
        }
    } catch (err) {
        console.error('Error eliminando', err);
    }
}
