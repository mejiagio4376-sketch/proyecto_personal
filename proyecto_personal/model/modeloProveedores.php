<?php

declare(strict_types=1);
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../config/app.php';

class Proveedor
{
    private PDO $conn;
    private ?int $id;
    private ?string $nit;
    private ?string $nombre_empresa;
    private ?string $nombre_contacto;
    private ?string $telefono;
    private ?string $correo;
    private ?string $direccion;
    private ?string $ciudad;
    private ?string $pais;

    public function __construct(
        ?int $id = null,
        ?string $nit = null,
        ?string $nombre_empresa = null,
        ?string $nombre_contacto = null,
        ?string $telefono = null,
        ?string $correo = null,
        ?string $direccion = null,
        ?string $ciudad = null,
        ?string $pais = 'Colombia'
    ) {
        $this->conn = Database::getInstance(require __DIR__ . '/../config/app.php')->getConnection();
        $this->id = $id;
        $this->nit = $nit;
        $this->nombre_empresa = $nombre_empresa;
        $this->nombre_contacto = $nombre_contacto;
        $this->telefono = $telefono;
        $this->correo = $correo;
        $this->direccion = $direccion;
        $this->ciudad = $ciudad;
        $this->pais = $pais;
    }

    public function insertar(): bool
    {
        $sql = "INSERT INTO proveedores (nit, nombre_empresa, nombre_contacto, telefono, correo, direccion, ciudad, pais)
                VALUES (:nit, :nombre_empresa, :nombre_contacto, :telefono, :correo, :direccion, :ciudad, :pais)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':nit' => $this->nit,
            ':nombre_empresa' => $this->nombre_empresa,
            ':nombre_contacto' => $this->nombre_contacto,
            ':telefono' => $this->telefono,
            ':correo' => $this->correo,
            ':direccion' => $this->direccion,
            ':ciudad' => $this->ciudad,
            ':pais' => $this->pais
        ]);
    }

    public function actualizar(int $id): bool
    {
        $sql = "UPDATE proveedores SET
                nit = :nit,
                nombre_empresa = :nombre_empresa,
                nombre_contacto = :nombre_contacto,
                telefono = :telefono,
                correo = :correo,
                direccion = :direccion,
                ciudad = :ciudad,
                pais = :pais
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':nit' => $this->nit,
            ':nombre_empresa' => $this->nombre_empresa,
            ':nombre_contacto' => $this->nombre_contacto,
            ':telefono' => $this->telefono,
            ':correo' => $this->correo,
            ':direccion' => $this->direccion,
            ':ciudad' => $this->ciudad,
            ':pais' => $this->pais
        ]);
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM proveedores WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function listar(): array
    {
        $sql = "SELECT * FROM proveedores ORDER BY nombre_empresa";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarID(int $id)
    {
        $sql = "SELECT * FROM proveedores WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarPorNIT(string $nit)
    {
        $sql = "SELECT * FROM proveedores WHERE nit = :nit";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':nit' => $nit]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
