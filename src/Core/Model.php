<?php
namespace App\Core;
use PDO;
/**
 * Clase base para todos los modelos
 * Proporciona acceso a la base de datos
 */
abstract class Model
{
    /**
     * Conexión PDO
     */
    protected PDO $db;

    /**
     * Constructor
     * Obtiene la conexión desde Database
     */
    public function __construct()
    {
        $this->db = Database::getInstance();
    }
}
