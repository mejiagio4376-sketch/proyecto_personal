<?php

declare(strict_types=1);
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../config/app.php';

class Cliente
{
    private PDO $conn;
    private ?int $id;
    private ?string $cedula;
    private ?string $nombre;
    private ?string $apellidos;
    private ?string $fecha_nacimiento;
    private ?string $direccion;
    private ?string $telefono;
    private ?string $correo;
    private ?string $ciudad;
    private ?string $codigo_postal;

    public function __construct(
        ?int $id = null,
        ?string $cedula = null,
        ?string $nombre = null,
        ?string $apellidos = null,
        ?string $fecha_nacimiento = null,
        ?string $direccion = null,
        ?string $telefono = null,
        ?string $correo = null,
        ?string $ciudad = null,
        ?string $codigo_postal = null
    ) {
        $this->conn = Database::getInstance(require __DIR__ . '/../config/app.php')->getConnection();
        $this->id = $id;
        $this->setCedula($cedula);
        $this->setNombre($nombre);
        $this->setApellidos($apellidos);
        $this->setFechaNacimiento($fecha_nacimiento);
        $this->setDireccion($direccion);
        $this->setTelefono($telefono);
        $this->setCorreo($correo);
        $this->setCiudad($ciudad);
        $this->setCodigoPostal($codigo_postal);
    }

    // Setters con validación
    public function setCedula(?string $cedula): void
    {
        if ($cedula !== null && (empty($cedula) || trim($cedula) === '')) {
            throw new Exception("La cédula no puede estar vacía");
        }
        $this->cedula = $cedula;
    }

    public function setNombre(?string $nombre): void
    {
        if ($nombre !== null && (empty($nombre) || trim($nombre) === '')) {
            throw new Exception("El nombre no puede estar vacío");
        }
        $this->nombre = $nombre;
    }

    public function setApellidos(?string $apellidos): void
    {
        if ($apellidos !== null && (empty($apellidos) || trim($apellidos) === '')) {
            throw new Exception("Los apellidos no pueden estar vacíos");
        }
        $this->apellidos = $apellidos;
    }

    public function setFechaNacimiento(?string $fecha_nacimiento): void
    {
        $this->fecha_nacimiento = $fecha_nacimiento;
    }

    public function setDireccion(?string $direccion): void
    {
        $this->direccion = $direccion;
    }

    public function setTelefono(?string $telefono): void
    {
        $this->telefono = $telefono;
    }

    public function setCorreo(?string $correo): void
    {
        if ($correo !== null && !empty($correo) && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("El correo electrónico no es válido");
        }
        $this->correo = $correo;
    }

    public function setCiudad(?string $ciudad): void
    {
        $this->ciudad = $ciudad;
    }

    public function setCodigoPostal(?string $codigo_postal): void
    {
        $this->codigo_postal = $codigo_postal;
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getCedula(): ?string { return $this->cedula; }
    public function getNombre(): ?string { return $this->nombre; }
    public function getApellidos(): ?string { return $this->apellidos; }

    // Métodos CRUD
    public function insertar(): bool
    {
        $sql = "INSERT INTO clientes (cedula, nombre, apellidos, fecha_nacimiento, direccion, 
                telefono, correo, ciudad, codigo_postal) 
                VALUES (:cedula, :nombre, :apellidos, :fecha_nacimiento, :direccion, 
                :telefono, :correo, :ciudad, :codigo_postal)";
        
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            ':cedula' => $this->cedula,
            ':nombre' => $this->nombre,
            ':apellidos' => $this->apellidos,
            ':fecha_nacimiento' => $this->fecha_nacimiento,
            ':direccion' => $this->direccion,
            ':telefono' => $this->telefono,
            ':correo' => $this->correo,
            ':ciudad' => $this->ciudad,
            ':codigo_postal' => $this->codigo_postal
        ]);
    }

    public function actualizar(int $id): bool
    {
        $sql = "UPDATE clientes SET 
                cedula = :cedula,
                nombre = :nombre,
                apellidos = :apellidos,
                fecha_nacimiento = :fecha_nacimiento,
                direccion = :direccion,
                telefono = :telefono,
                correo = :correo,
                ciudad = :ciudad,
                codigo_postal = :codigo_postal
                WHERE id = :id";
        
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            ':id' => $id,
            ':cedula' => $this->cedula,
            ':nombre' => $this->nombre,
            ':apellidos' => $this->apellidos,
            ':fecha_nacimiento' => $this->fecha_nacimiento,
            ':direccion' => $this->direccion,
            ':telefono' => $this->telefono,
            ':correo' => $this->correo,
            ':ciudad' => $this->ciudad,
            ':codigo_postal' => $this->codigo_postal
        ]);
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM clientes WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function listar(): array
    {
        $sql = "SELECT * FROM clientes ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarID(int $id)
    {
        try {
            $sql = "SELECT * FROM clientes WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute(['id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error al buscar: " . $e->getMessage());
        }
    }

    public function buscarPorCedula(string $cedula)
    {
        $sql = "SELECT * FROM clientes WHERE cedula = :cedula";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':cedula' => $cedula]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}