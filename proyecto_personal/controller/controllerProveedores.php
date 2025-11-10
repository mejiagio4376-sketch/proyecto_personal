<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../model/modeloProveedores.php';

class ProveedorController
{
    public function insertar(): void
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (empty($_POST['nit']) || empty($_POST['nombre_empresa']) || empty($_POST['telefono'])) {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Campos obligatorios faltantes']);
                    exit;
                }

                $prov = new Proveedor(
                    null,
                    $_POST['nit'],
                    $_POST['nombre_empresa'],
                    $_POST['nombre_contacto'] ?? '',
                    $_POST['telefono'],
                    $_POST['correo'] ?? '',
                    $_POST['direccion'] ?? '',
                    $_POST['ciudad'] ?? '',
                    $_POST['pais'] ?? 'Colombia'
                );

                if ($prov->insertar()) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => 'Proveedor registrado exitosamente']);
                } else {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al registrar proveedor']);
                }
                exit;
            }
        } catch (PDOException $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function actualizar(): void
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (empty($_POST['id']) || empty($_POST['nit']) || empty($_POST['nombre_empresa'])) {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Campos obligatorios faltantes']);
                    exit;
                }

                $prov = new Proveedor(
                    (int)$_POST['id'],
                    $_POST['nit'],
                    $_POST['nombre_empresa'],
                    $_POST['nombre_contacto'] ?? '',
                    $_POST['telefono'] ?? '',
                    $_POST['correo'] ?? '',
                    $_POST['direccion'] ?? '',
                    $_POST['ciudad'] ?? '',
                    $_POST['pais'] ?? 'Colombia'
                );

                if ($prov->actualizar((int)$_POST['id'])) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => 'Proveedor actualizado exitosamente']);
                } else {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al actualizar proveedor']);
                }
                exit;
            }
        } catch (PDOException $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function eliminar(): void
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (empty($_POST['id'])) {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'ID no proporcionado']);
                    exit;
                }

                $prov = new Proveedor();
                $id = (int)$_POST['id'];

                if ($prov->eliminar($id)) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => 'Proveedor eliminado exitosamente']);
                } else {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al eliminar proveedor']);
                }
                exit;
            }
        } catch (PDOException $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function listar(): void
    {
        try {
            $p = new Proveedor();
            $datos = $p->listar();
            echo json_encode(['estado' => 'ok', 'datos' => $datos]);
            exit;
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function listarID(): void
    {
        try {
            if (!isset($_GET['id']) || empty($_GET['id'])) {
                echo json_encode(['estado' => 'error', 'mensaje' => 'ID no proporcionado']);
                return;
            }

            $id = (int)$_GET['id'];
            $prov = new Proveedor();
            $datos = $prov->listarID($id);

            if ($datos) {
                echo json_encode(['estado' => 'ok', 'datos' => $datos]);
            } else {
                echo json_encode(['estado' => 'error', 'mensaje' => 'No se encontró el proveedor']);
            }
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }
}

$controlador = new ProveedorController();
$ruta = $_GET['ruta'] ?? '';

switch ($ruta) {
    case 'registrar':
        $controlador->insertar();
        break;
    case 'actualizar':
        $controlador->actualizar();
        break;
    case 'eliminar':
        $controlador->eliminar();
        break;
    case 'listarId':
    case 'listarID':
        $controlador->listarID();
        break;
    case '':
        $controlador->listar();
        break;
    default:
        echo json_encode(['estado' => 'error', 'mensaje' => 'Ruta no encontrada']);
        break;
}
