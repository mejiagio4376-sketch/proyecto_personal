<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// Corregido: el archivo de modelo se llama 'modeloClientes.php' en la carpeta model
require_once __DIR__ . '/../model/modeloClientes.php';

class ClienteController
{
    public function insertarCliente(): void
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (empty($_POST['cedula']) || empty($_POST['nombre']) || 
                    empty($_POST['apellidos']) || empty($_POST['telefono'])) {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Campos obligatorios faltantes']);
                    exit;
                }

                $cliente = new Cliente(
                    null,
                    $_POST['cedula'],
                    $_POST['nombre'],
                    $_POST['apellidos'],
                    $_POST['fecha_nacimiento'] ?? null,
                    $_POST['direccion'] ?? '',
                    $_POST['telefono'],
                    $_POST['correo'] ?? '',
                    $_POST['ciudad'] ?? '',
                    $_POST['codigo_postal'] ?? ''
                );

                if ($cliente->insertar()) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => 'Cliente registrado exitosamente']);
                    exit;
                } else {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al registrar']);
                    exit;
                }
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                echo json_encode(['estado' => 'error', 'mensaje' => 'La cédula ya existe']);
            } else {
                echo json_encode(['estado' => 'error', 'mensaje' => 'Error de base de datos: ' . $e->getMessage()]);
            }
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function actualizarCliente(): void
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (empty($_POST['id']) || empty($_POST['cedula']) || 
                    empty($_POST['nombre']) || empty($_POST['apellidos'])) {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Campos obligatorios faltantes']);
                    exit;
                }

                $clienteActualizado = new Cliente(
                    (int)$_POST['id'],
                    $_POST['cedula'],
                    $_POST['nombre'],
                    $_POST['apellidos'],
                    $_POST['fecha_nacimiento'] ?? null,
                    $_POST['direccion'] ?? '',
                    $_POST['telefono'],
                    $_POST['correo'] ?? '',
                    $_POST['ciudad'] ?? '',
                    $_POST['codigo_postal'] ?? ''
                );

                if ($clienteActualizado->actualizar((int)$_POST['id'])) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => 'Cliente actualizado exitosamente']);
                    exit;
                } else {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al actualizar']);
                    exit;
                }
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                echo json_encode(['estado' => 'error', 'mensaje' => 'La cédula ya existe']);
            } else {
                echo json_encode(['estado' => 'error', 'mensaje' => 'Error de base de datos: ' . $e->getMessage()]);
            }
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }

    public function eliminarCliente(): void
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (empty($_POST['id'])) {
                    echo json_encode(['estado' => 'error', 'mensaje' => 'ID no proporcionado']);
                    exit;
                }

                $clienteEliminado = new Cliente();
                $id = (int)$_POST['id'];

                if ($clienteEliminado->eliminar($id)) {
                    echo json_encode(['estado' => 'ok', 'mensaje' => 'Cliente eliminado exitosamente']);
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
            $clientes = new Cliente();
            $datos = $clientes->listar();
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
            $clienteID = new Cliente();
            $datos = $clienteID->listarID($id);

            if ($datos) {
                echo json_encode(['estado' => 'ok', 'datos' => $datos]);
            } else {
                echo json_encode(['estado' => 'error', 'mensaje' => 'No se encontró el cliente']);
            }
        } catch (Exception $e) {
            echo json_encode(['estado' => 'error', 'mensaje' => $e->getMessage()]);
        }
    }
}

$controlador = new ClienteController();
$ruta = $_GET['ruta'] ?? '';

switch ($ruta) {
    case 'registrar':
        $controlador->insertarCliente();
        break;
    case 'actualizar':
        $controlador->actualizarCliente();
        break;
    case 'eliminar':
        $controlador->eliminarCliente();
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