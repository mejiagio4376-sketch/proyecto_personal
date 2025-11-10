<?php

declare(strict_types=1);
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../config/app.php';

class Venta
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getInstance(require __DIR__ . '/../config/app.php')->getConnection();
    }

    public function insertar(array $datos): bool
    {
        try {
            $this->conn->beginTransaction();

            $cliente_id = (int)$datos['cliente_id'];
            $joya_id = (int)$datos['joya_id'];
            $cantidad = (int)$datos['cantidad'];
            $precio_unitario = (float)$datos['precio_unitario'];
            $descuento = isset($datos['descuento']) ? (float)$datos['descuento'] : 0.0;

            // Verificar stock y obtener información de la joya
            $stmt = $this->conn->prepare('SELECT stock, estado FROM joyas WHERE id = :id FOR UPDATE');
            $stmt->execute([':id' => $joya_id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$row) {
                throw new Exception('Joya no encontrada');
            }

            $stock = (int)$row['stock'];
            $estadoActual = $row['estado'];

            // Verificar que la joya esté disponible
            if ($estadoActual !== 'Disponible') {
                throw new Exception('La joya no está disponible para venta');
            }

            // Verificar stock suficiente
            if ($stock < $cantidad) {
                throw new Exception('Stock insuficiente. Stock actual: ' . $stock);
            }

            // Decrementar stock y actualizar estado si es necesario
            $newStock = $stock - $cantidad;
            $nuevoEstado = ($newStock <= 0) ? 'Vendido' : 'Disponible';
            
            $upd = $this->conn->prepare('UPDATE joyas SET stock = :stock, estado = :estado WHERE id = :id');
            $upd->execute([
                ':stock' => $newStock, 
                ':estado' => $nuevoEstado,
                ':id' => $joya_id
            ]);

            // Calcular totales
            $subtotal = $precio_unitario * $cantidad;
            $total = $subtotal - $descuento;

            // Validar que el total no sea negativo
            if ($total < 0) {
                throw new Exception('El descuento no puede ser mayor al subtotal');
            }

            // Insertar la venta
            $ins = $this->conn->prepare('INSERT INTO ventas (cliente_id, joya_id, cantidad, precio_unitario, subtotal, descuento, total, metodo_pago, observaciones) VALUES (:cliente_id, :joya_id, :cantidad, :precio_unitario, :subtotal, :descuento, :total, :metodo_pago, :observaciones)');
            
            $ok = $ins->execute([
                ':cliente_id' => $cliente_id,
                ':joya_id' => $joya_id,
                ':cantidad' => $cantidad,
                ':precio_unitario' => $precio_unitario,
                ':subtotal' => $subtotal,
                ':descuento' => $descuento,
                ':total' => $total,
                ':metodo_pago' => $datos['metodo_pago'] ?? 'Efectivo',
                ':observaciones' => $datos['observaciones'] ?? ''
            ]);

            if (!$ok) {
                throw new Exception('Error al insertar venta');
            }

            $this->conn->commit();
            return true;
            
        } catch (Exception $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    public function listar(): array
    {
        $sql = "SELECT v.*, 
                       c.nombre as cliente_nombre, 
                       c.apellidos as cliente_apellidos, 
                       c.cedula as cliente_cedula,
                       j.nombre as joya_nombre, 
                       j.codigo as joya_codigo,
                       DATE_FORMAT(v.fecha_venta, '%Y-%m-%d %H:%i') as fecha_venta_formateada
                FROM ventas v
                LEFT JOIN clientes c ON v.cliente_id = c.id
                LEFT JOIN joyas j ON v.joya_id = j.id
                ORDER BY v.fecha_venta DESC";
        
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarID(int $id)
    {
        $sql = "SELECT v.*, 
                       c.nombre as cliente_nombre, 
                       c.apellidos as cliente_apellidos,
                       c.cedula as cliente_cedula,
                       j.nombre as joya_nombre, 
                       j.codigo as joya_codigo,
                       DATE_FORMAT(v.fecha_venta, '%Y-%m-%d %H:%i') as fecha_venta_formateada
                FROM ventas v
                LEFT JOIN clientes c ON v.cliente_id = c.id
                LEFT JOIN joyas j ON v.joya_id = j.id
                WHERE v.id = :id";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function eliminar(int $id): bool
    {
        try {
            $this->conn->beginTransaction();

            // Obtener información de la venta
            $stmt = $this->conn->prepare('SELECT joya_id, cantidad FROM ventas WHERE id = :id FOR UPDATE');
            $stmt->execute([':id' => $id]);
            $venta = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$venta) {
                throw new Exception('Venta no encontrada');
            }

            $joya_id = (int)$venta['joya_id'];
            $cantidad = (int)$venta['cantidad'];

            // Obtener el stock actual de la joya
            $stmtJoya = $this->conn->prepare('SELECT stock FROM joyas WHERE id = :id FOR UPDATE');
            $stmtJoya->execute([':id' => $joya_id]);
            $joya = $stmtJoya->fetch(PDO::FETCH_ASSOC);

            if (!$joya) {
                throw new Exception('Joya no encontrada');
            }

            $stockActual = (int)$joya['stock'];
            $nuevoStock = $stockActual + $cantidad;

            // Restaurar stock y cambiar estado a Disponible
            $upd = $this->conn->prepare('UPDATE joyas SET stock = :stock, estado = :estado WHERE id = :id');
            $upd->execute([
                ':stock' => $nuevoStock,
                ':estado' => 'Disponible', // Siempre volver a Disponible al eliminar una venta
                ':id' => $joya_id
            ]);

            // Eliminar la venta
            $del = $this->conn->prepare('DELETE FROM ventas WHERE id = :id');
            $resultado = $del->execute([':id' => $id]);

            if (!$resultado) {
                throw new Exception('Error al eliminar la venta');
            }

            $this->conn->commit();
            return true;
            
        } catch (Exception $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Obtener estadísticas de ventas
     */
    public function obtenerEstadisticas(): array
    {
        $sql = "SELECT 
                    COUNT(*) as total_ventas,
                    SUM(total) as ventas_totales,
                    AVG(total) as ticket_promedio,
                    SUM(cantidad) as productos_vendidos
                FROM ventas";
        
        $stmt = $this->conn->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * Obtener ventas por rango de fechas
     */
    public function listarPorFecha(string $fechaInicio, string $fechaFin): array
    {
        $sql = "SELECT v.*, 
                       c.nombre as cliente_nombre, 
                       c.apellidos as cliente_apellidos,
                       j.nombre as joya_nombre, 
                       j.codigo as joya_codigo
                FROM ventas v
                LEFT JOIN clientes c ON v.cliente_id = c.id
                LEFT JOIN joyas j ON v.joya_id = j.id
                WHERE DATE(v.fecha_venta) BETWEEN :fecha_inicio AND :fecha_fin
                ORDER BY v.fecha_venta DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':fecha_inicio' => $fechaInicio,
            ':fecha_fin' => $fechaFin
        ]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}