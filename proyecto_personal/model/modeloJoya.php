<?php

declare(strict_types=1);
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../config/app.php';

class Joya
{
    private PDO $conn;
    private ?int $id;
    private ?string $codigo;
    private ?string $nombre;
    private ?string $tipo;
    private ?string $material;
    private ?float $quilates;
    private ?float $peso_gramos;
    private ?string $piedras;
    private ?float $valor_compra;
    private ?float $valor_venta;
    private ?int $stock;
    private ?int $proveedor_id;
    private ?string $descripcion;
    private ?string $estado;

    public function __construct(
        ?int $id = null,
        ?string $codigo = null,
        ?string $nombre = null,
        ?string $tipo = null,
        ?string $material = null,
        ?float $quilates = null,
        ?float $peso_gramos = null,
        ?string $piedras = null,
        ?float $valor_compra = null,
        ?float $valor_venta = null,
        ?int $stock = null,
        ?int $proveedor_id = null,
        ?string $descripcion = null,
        ?string $estado = 'Disponible'
    ) {
        $this->conn = Database::getInstance(require __DIR__ . '/../config/app.php')->getConnection();
        $this->id = $id;
        $this->setCodigo($codigo);
        $this->setNombre($nombre);
        $this->setTipo($tipo);
        $this->setMaterial($material);
        $this->setQuilates($quilates);
        $this->setPesoGramos($peso_gramos);
        $this->setPiedras($piedras);
        $this->setValorCompra($valor_compra);
        $this->setValorVenta($valor_venta);
        $this->setStock($stock);
        $this->setProveedorId($proveedor_id);
        $this->setDescripcion($descripcion);
        $this->setEstado($estado);
    }

    // Setters con validación
    public function setCodigo(?string $codigo): void
    {
        if ($codigo !== null && (empty($codigo) || trim($codigo) === '')) {
            throw new Exception("El código no puede estar vacío");
        }
        $this->codigo = $codigo;
    }

    public function setNombre(?string $nombre): void
    {
        if ($nombre !== null && (empty($nombre) || trim($nombre) === '')) {
            throw new Exception("El nombre no puede estar vacío");
        }
        $this->nombre = $nombre;
    }

    public function setTipo(?string $tipo): void
    {
        $this->tipo = $tipo;
    }

    public function setMaterial(?string $material): void
    {
        $this->material = $material;
    }

    public function setQuilates(?float $quilates): void
    {
        if ($quilates !== null && $quilates < 0) {
            throw new Exception("Los quilates no pueden ser negativos");
        }
        $this->quilates = $quilates;
    }

    public function setPesoGramos(?float $peso_gramos): void
    {
        if ($peso_gramos !== null && $peso_gramos < 0) {
            throw new Exception("El peso no puede ser negativo");
        }
        $this->peso_gramos = $peso_gramos;
    }

    public function setPiedras(?string $piedras): void
    {
        $this->piedras = $piedras;
    }

    public function setValorCompra(?float $valor_compra): void
    {
        if ($valor_compra !== null && $valor_compra < 0) {
            throw new Exception("El valor de compra no puede ser negativo");
        }
        $this->valor_compra = $valor_compra;
    }

    public function setValorVenta(?float $valor_venta): void
    {
        if ($valor_venta !== null && $valor_venta < 0) {
            throw new Exception("El valor de venta no puede ser negativo");
        }
        $this->valor_venta = $valor_venta;
    }

    public function setStock(?int $stock): void
    {
        if ($stock !== null && $stock < 0) {
            throw new Exception("El stock no puede ser negativo");
        }
        $this->stock = $stock;
    }

    public function setProveedorId(?int $proveedor_id): void
    {
        $this->proveedor_id = $proveedor_id;
    }

    public function setDescripcion(?string $descripcion): void
    {
        $this->descripcion = $descripcion;
    }

    public function setEstado(?string $estado): void
    {
        $this->estado = $estado;
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getCodigo(): ?string { return $this->codigo; }
    public function getNombre(): ?string { return $this->nombre; }

    // Métodos CRUD
    public function insertar(): bool
    {
        $sql = "INSERT INTO joyas (codigo, nombre, tipo, material, quilates, peso_gramos, 
                piedras, valor_compra, valor_venta, stock, proveedor_id, descripcion, estado) 
                VALUES (:codigo, :nombre, :tipo, :material, :quilates, :peso_gramos, 
                :piedras, :valor_compra, :valor_venta, :stock, :proveedor_id, :descripcion, :estado)";
        
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            ':codigo' => $this->codigo,
            ':nombre' => $this->nombre,
            ':tipo' => $this->tipo,
            ':material' => $this->material,
            ':quilates' => $this->quilates,
            ':peso_gramos' => $this->peso_gramos,
            ':piedras' => $this->piedras,
            ':valor_compra' => $this->valor_compra,
            ':valor_venta' => $this->valor_venta,
            ':stock' => $this->stock,
            ':proveedor_id' => $this->proveedor_id,
            ':descripcion' => $this->descripcion,
            ':estado' => $this->estado
        ]);
    }

    public function actualizar(int $id): bool
    {
        $sql = "UPDATE joyas SET 
                codigo = :codigo,
                nombre = :nombre,
                tipo = :tipo,
                material = :material,
                quilates = :quilates,
                peso_gramos = :peso_gramos,
                piedras = :piedras,
                valor_compra = :valor_compra,
                valor_venta = :valor_venta,
                stock = :stock,
                proveedor_id = :proveedor_id,
                descripcion = :descripcion,
                estado = :estado
                WHERE id = :id";
        
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            ':id' => $id,
            ':codigo' => $this->codigo,
            ':nombre' => $this->nombre,
            ':tipo' => $this->tipo,
            ':material' => $this->material,
            ':quilates' => $this->quilates,
            ':peso_gramos' => $this->peso_gramos,
            ':piedras' => $this->piedras,
            ':valor_compra' => $this->valor_compra,
            ':valor_venta' => $this->valor_venta,
            ':stock' => $this->stock,
            ':proveedor_id' => $this->proveedor_id,
            ':descripcion' => $this->descripcion,
            ':estado' => $this->estado
        ]);
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM joyas WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function listar(): array
    {
        $sql = "SELECT j.*, p.nombre_empresa as proveedor_nombre, p.nit as proveedor_nit 
                FROM joyas j 
                LEFT JOIN proveedores p ON j.proveedor_id = p.id 
                ORDER BY j.id DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarID(int $id)
    {
        try {
            $sql = "SELECT j.*, p.nombre_empresa as proveedor_nombre, p.nit as proveedor_nit 
                    FROM joyas j 
                    LEFT JOIN proveedores p ON j.proveedor_id = p.id 
                    WHERE j.id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute(['id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error al buscar: " . $e->getMessage());
        }
    }

    public function listarPorEstado(string $estado): array
    {
        $sql = "SELECT j.*, p.nombre_empresa as proveedor_nombre 
                FROM joyas j 
                LEFT JOIN proveedores p ON j.proveedor_id = p.id 
                WHERE j.estado = :estado 
                ORDER BY j.nombre";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':estado' => $estado]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarProveedores(): array
    {
        $sql = "SELECT id, nit, nombre_empresa FROM proveedores ORDER BY nombre_empresa";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}