<?php
class Plataforma {
    private ?int $idPlataforma; 
    private string $nombre;

    // Permitimos que el ID sea opcional y null por defecto al crear nuevas plataformas
    public function __construct(string $nombre, ?int $idPlataforma = null) {
        $this->idPlataforma = $idPlataforma;
        $this->nombre = $nombre;
    }

    /************************************
     * Getters y Setters
     ************************************/

    public function getIdPlataforma(): ?int {
        return $this->idPlataforma;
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

    public static function obtenerPlataformaPorId(int $idPlataforma): ?Plataforma {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("SELECT * FROM plataformas WHERE idPlataforma = :idPlataforma");
        $stmt->bindParam(':idPlataforma', $idPlataforma, PDO::PARAM_INT);
        $stmt->execute();
        
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($fila) {
            // Pasamos los parámetros ordenados según el constructor (nombre, id)
            return new Plataforma($fila['nombre'], (int)$fila['idPlataforma']);
        }
        return null;
    }

    public function crearPlataforma(): bool {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("INSERT INTO plataformas (nombre) VALUES (:nombre)");
        $stmt->bindParam(':nombre', $this->nombre);
        
        $ext = $stmt->execute();
        if ($ext) {
            // Sincronizamos el objeto con el ID generado automaticamente de la BD
            $this->idPlataforma = (int)$conexion->lastInsertId(); 
        }
        return $ext;
    }

    public static function leerPlataformas(): array {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("SELECT * FROM plataformas ORDER BY nombre ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function actualizarPlataforma(): bool {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("UPDATE plataformas SET nombre = :nombre WHERE idPlataforma = :idPlataforma");
        $stmt->bindParam(':idPlataforma', $this->idPlataforma, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $this->nombre);
        
        return $stmt->execute();
    }

    public function eliminarPlataforma(): bool {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("DELETE FROM plataformas WHERE idPlataforma = :idPlataforma");
        $stmt->bindParam(':idPlataforma', $this->idPlataforma, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
}