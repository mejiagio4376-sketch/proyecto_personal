<?php

declare(strict_types=1);

class Database
{
    private static ?Database $instance = null;
    private \PDO $pdo;
    
    private function __construct(array $config)
    {
        $dsn = "mysql:host={$config['db_host']};port={$config['db_port']};dbname={$config['db_name']};charset=utf8mb4";
        
        $options = [
            // Configuración de la base de datos
            // => Array asociativo
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES => false,
            \PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        ];

        try {
            $this->pdo = new \PDO($dsn, $config['db_user'], $config['db_pass'], $options);
        } catch (\PDOException $e) {
            // Log del error (en producción deberías guardarlo en un archivo)
            error_log("Error de conexión a la base de datos: " . $e->getMessage());
            throw new \Exception("Error al conectar con la base de datos. Por favor, contacte al administrador.");
        }
    }

    /**
     * Obtiene la instancia única de la clase Database (Patrón Singleton)
     * 
     * @param array $config Configuración de la base de datos
     * @return Database Instancia única de Database
     */
    public static function getInstance(array $config): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database($config);
        }
        return self::$instance;
    }

    /**
     * Obtiene la conexión PDO
     * 
     * @return \PDO Objeto PDO para realizar consultas
     */
    public function getConnection(): \PDO
    {
        return $this->pdo;
    }

    /**
     * Prevenir la clonación del objeto
     */
    private function __clone()
    {
        // No se permite clonar el objeto
    }

    /**
     * Prevenir la deserialización del objeto
     */
    public function __wakeup()
    {
        throw new \Exception("No se puede deserializar un singleton.");
    }
}