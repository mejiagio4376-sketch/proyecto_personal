<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../model/modeloVentas.php';

class VentaController
{
    public function registrar(): void
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // validar campos
                if (empty($_POST['cliente_id']) || empty($_POST['joya_id']) || empty($_POST['cantidad']) || empty($_POST['precio_unitario'])) {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Campos obligatorios faltantes']);
                    exit;
                }

                $ventaModel = new Venta();
                $datos = [
                    'cliente_id' => $_POST['cliente_id'],
                    'joya_id' => $_POST['joya_id'],
                    'cantidad' => $_POST['cantidad'],
                    'precio_unitario' => $_POST['precio_unitario'],
                    'descuento' => $_POST['descuento'] ?? 0,
                    'metodo_pago' => $_POST['metodo_pago'] ?? 'Efectivo',
                    'observaciones' => $_POST['observaciones'] ?? ''
                ];

                if ($ventaModel->insertar($datos)) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => 'Venta registrada exitosamente']);
                } else {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al registrar la venta']);
                }
                exit;
            }
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function listar(): void
    {
        try {
            $v = new Venta();
            $datos = $v->listar();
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
            $v = new Venta();
            $datos = $v->listarID($id);

            if ($datos) {
                echo json_encode(['estado' => 'ok', 'datos' => $datos]);
            } else {
                echo json_encode(['estado' => 'error', 'mensaje' => 'No se encontró la venta']);
            }
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function eliminar(): void
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode(['estado' => 'error', 'mensaje' => 'Método no permitido']);
                return;
            }

            if (!isset($_POST['id']) || empty($_POST['id'])) {
                echo json_encode(['estado' => 'error', 'mensaje' => 'ID no proporcionado']);
                return;
            }

            $id = (int)$_POST['id'];
            $v = new Venta();
            $ok = $v->eliminar($id);

            if ($ok) {
                echo json_encode(['estado' => 'ok', 'mensaje' => 'Venta eliminada correctamente']);
            } else {
                echo json_encode(['estado' => 'error', 'mensaje' => 'No se encontró la venta o no pudo eliminarse']);
            }
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }
}

$controlador = new VentaController();
$ruta = $_GET['ruta'] ?? '';

switch ($ruta) {
    case 'registrar':
        $controlador->registrar();
        break;
    case 'listarId':
    case 'listarID':
        $controlador->listarID();
        break;
    case '':
        $controlador->listar();
        break;
    case 'eliminar':
        $controlador->eliminar();
        break;
    default:
        echo json_encode(['estado' => 'error', 'mensaje' => 'Ruta no encontrada']);
        break;
}
