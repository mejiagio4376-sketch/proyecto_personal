<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../model/modeloJoya.php';

class JoyaController
{
    public function insertarJoya(): void
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (empty($_POST['codigo']) || empty($_POST['nombre']) || 
                    empty($_POST['tipo']) || empty($_POST['material']) ||
                    empty($_POST['quilates']) || empty($_POST['valor_compra']) ||
                    empty($_POST['valor_venta']) || empty($_POST['proveedor_id'])) {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Campos obligatorios faltantes']);
                    exit;
                }

                $joya = new Joya(
                    null,
                    $_POST['codigo'],
                    $_POST['nombre'],
                    $_POST['tipo'],
                    $_POST['material'],
                    (float)$_POST['quilates'],
                    isset($_POST['peso_gramos']) ? (float)$_POST['peso_gramos'] : null,
                    $_POST['piedras'] ?? '',
                    (float)$_POST['valor_compra'],
                    (float)$_POST['valor_venta'],
                    (int)($_POST['stock'] ?? 1),
                    (int)$_POST['proveedor_id'],
                    $_POST['descripcion'] ?? '',
                    $_POST['estado'] ?? 'Disponible'
                );

                if ($joya->insertar()) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => 'Joya registrada exitosamente']);
                    exit;
                } else {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al registrar']);
                    exit;
                }
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                echo json_encode(['estado' => 'error', 'mensaje' => 'El código ya existe']);
            } else {
                echo json_encode(['estado' => 'error', 'mensaje' => 'Error de base de datos: ' . $e->getMessage()]);
            }
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function actualizarJoya(): void
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (empty($_POST['id']) || empty($_POST['codigo']) || 
                    empty($_POST['nombre']) || empty($_POST['proveedor_id'])) {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Campos obligatorios faltantes']);
                    exit;
                }

                $joyaActualizada = new Joya(
                    (int)$_POST['id'],
                    $_POST['codigo'],
                    $_POST['nombre'],
                    $_POST['tipo'],
                    $_POST['material'],
                    (float)$_POST['quilates'],
                    isset($_POST['peso_gramos']) ? (float)$_POST['peso_gramos'] : null,
                    $_POST['piedras'] ?? '',
                    (float)$_POST['valor_compra'],
                    (float)$_POST['valor_venta'],
                    (int)($_POST['stock'] ?? 1),
                    (int)$_POST['proveedor_id'],
                    $_POST['descripcion'] ?? '',
                    $_POST['estado'] ?? 'Disponible'
                );

                if ($joyaActualizada->actualizar((int)$_POST['id'])) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => 'Joya actualizada exitosamente']);
                    exit;
                } else {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al actualizar']);
                    exit;
                }
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                echo json_encode(['estado' => 'error', 'mensaje' => 'El código ya existe']);
            } else {
                echo json_encode(['estado' => 'error', 'mensaje' => 'Error de base de datos: ' . $e->getMessage()]);
            }
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function eliminarJoya(): void
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (empty($_POST['id'])) {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'ID no proporcionado']);
                    exit;
                }

                $joyaEliminada = new Joya();
                $id = (int)$_POST['id'];

                if ($joyaEliminada->eliminar($id)) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => 'Joya eliminada exitosamente']);
                    exit;
                } else {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al eliminar']);
                    exit;
                }
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                echo json_encode(['estado' => 'error', 'mensaje' => 'No se puede eliminar: tiene ventas registradas']);
            } else {
                echo json_encode(['estado' => 'error', 'mensaje' => 'Error de base de datos: ' . $e->getMessage()]);
            }
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function listar(): void
    {
        try {
            $joyas = new Joya();
            $datos = $joyas->listar();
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
            $joyaID = new Joya();
            $datos = $joyaID->listarID($id);

            if ($datos) {
                echo json_encode(['estado' => 'ok', 'datos' => $datos]);
            } else {
                echo json_encode(['estado' => 'error', 'mensaje' => 'No se encontró la joya']);
            }
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function listarProveedores(): void
    {
        try {
            $joya = new Joya();
            $datos = $joya->listarProveedores();
            echo json_encode(['estado' => 'ok', 'datos' => $datos]);
            exit;
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function listarPorEstado(): void
    {
        try {
            if (!isset($_GET['estado']) || empty($_GET['estado'])) {
                echo json_encode(['estado' => 'error', 'mensaje' => 'Estado no proporcionado']);
                return;
            }

            $estado = $_GET['estado'];
            $joya = new Joya();
            $datos = $joya->listarPorEstado($estado);
            echo json_encode(['estado' => 'ok', 'datos' => $datos]);
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }
}

$controlador = new JoyaController();
$ruta = $_GET['ruta'] ?? '';

switch ($ruta) {
    case 'registrar':
        $controlador->insertarJoya();
        break;
    case 'actualizar':
        $controlador->actualizarJoya();
        break;
    case 'eliminar':
        $controlador->eliminarJoya();
        break;
    case 'listarId':
    case 'listarID':
        $controlador->listarID();
        break;
    case 'listarProveedores':
        $controlador->listarProveedores();
        break;
    case 'listarPorEstado':
        $controlador->listarPorEstado();
        break;
    case '':
        $controlador->listar();
        break;
    default:
        echo json_encode(['estado' => 'error', 'mensaje' => 'Ruta no encontrada']);
        break;
}