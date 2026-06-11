<?php
require_once 'bd.php';

class Genero {
    private ?int $idGenero;
    private string $nombre;

    // El ID es opcional y null por defecto para facilitar la creación de nuevos géneros
    public function __construct(string $nombre, ?int $idGenero = null) {
        $this->idGenero = $idGenero;
        $this->nombre = $nombre;
    }

    /************************************
     * Getters y Setters
     ************************************/

    public function getIdGenero(): ?int {
        return $this->idGenero;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    /************************************
     * Métodos
     ************************************/

    public static function obtenerGeneroPorId(int $idGenero): ?Genero {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("SELECT * FROM generos WHERE idGenero = :idGenero");
        $stmt->bindParam(':idGenero', $idGenero, PDO::PARAM_INT);
        $stmt->execute();
        
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($fila) {
            return new Genero($fila['nombre'], (int)$fila['idGenero']);
        }
        return null;
    }

    public function crearGenero(): bool {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("INSERT INTO generos (nombre) VALUES (:nombre)");
        $stmt->bindParam(':nombre', $this->nombre);
        
        $ext = $stmt->execute();
        if ($ext) {
            // Sincronizamos el ID autogenerado de la BD con el objeto 
            $this->idGenero = (int)$conexion->lastInsertId(); 
        }
        return $ext;
    }

    public static function leerGeneros(): array {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("SELECT * FROM generos ORDER BY nombre ASC");
        $stmt->execute();
        
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $generos = [];
        
        foreach ($resultados as $fila) {
            $generos[] = new Genero($fila['nombre'], (int)$fila['idGenero']);
        }
        
        return $generos;
    }

    public function actualizarGenero(): bool {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("UPDATE generos SET nombre = :nombre WHERE idGenero = :idGenero");
        $stmt->bindParam(':idGenero', $this->idGenero, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $this->nombre);
        
        return $stmt->execute();
    }

    public function eliminarGenero(): bool {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("DELETE FROM generos WHERE idGenero = :idGenero");
        $stmt->bindParam(':idGenero', $this->idGenero, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
}