<?php
require_once 'Productos.php';

class Dlc extends Producto {
    private int $juegoBaseId;
    private string $descripcion;

    public function __construct(
        string $titulo, 
        float $precio, 
        int $stock, 
        int $juegoBaseId, 
        string $descripcion, 
       // ?int $idProducto = null
    ) {
        parent::__construct($titulo, $precio, $stock, 'dlc', $idProducto);
        
        $this->juegoBaseId = $juegoBaseId;
        $this->descripcion = $descripcion;
    }

    /************************************
     * Getters
     ************************************/

    public function getJuegoBaseId(): int {
        return $this->juegoBaseId;
    }

    public function getDescripcion(): string {
        return $this->descripcion;
    }

    /************************************
     * Métodos
     ************************************/

    public static function obtenerDlcPorId(int $idProducto): ?Dlc {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("
            SELECT * 
            FROM dlcs 
            WHERE idDlc = :idProducto
        ");
        $stmt->bindParam(':idProducto', $idProducto, PDO::PARAM_INT);
        $stmt->execute();
        $dlcData = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dlcData) {
            return new Dlc(
                $dlcData['titulo'], 
                (float)$dlcData['precio'], 
                (int)$dlcData['stock'], 
                (int)$dlcData['juegoBaseId'], 
                $dlcData['descripcion'], 
                (int)$dlcData['idDlc']
            );
        }
        return null;
    }

    public function crearDlc(): bool {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("INSERT INTO dlcs (titulo, precio, stock, juegoBaseId, descripcion) VALUES (:titulo, :precio, :stock, :juegoBaseId, :descripcion)");
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':precio', $this->precio);
        $stmt->bindParam(':stock', $this->stock);
        $stmt->bindParam(':juegoBaseId', $this->juegoBaseId, PDO::PARAM_INT);
        $stmt->bindParam(':descripcion', $this->descripcion);
        
        return $stmt->execute();
    }
}
