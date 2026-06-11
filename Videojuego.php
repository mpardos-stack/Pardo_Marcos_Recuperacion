<?php
require_once 'Producto.php';

class Videojuego extends Producto {
    private string $desarrolladora;
    private int $añoLanzamiento;
    private int $generoId;
    private int $plataformaId;

    // Ponemos los parámetros compartidos y dejamos el ID al final como null por defecto
    public function __construct(
        string $titulo, 
        float $precio, 
        int $stock, 
        string $desarrolladora, 
        int $añoLanzamiento, 
        int $generoId, 
        int $plataformaId, 
        ?int $idProducto = null
    ) {
        parent::__construct($titulo, $precio, $stock, 'videojuego', $idProducto);
        $this->desarrolladora = $desarrolladora;
        $this->añoLanzamiento = $añoLanzamiento;
        $this->generoId       = $generoId;
        $this->plataformaId   = $plataformaId;
    }

    /************************************
     * Getters 
     ************************************/

    public function getDesarrolladora(): string {
        return $this->desarrolladora;
    }

    public function getAñoLanzamiento(): int {
        return $this->añoLanzamiento;
    }

    public function getGeneroId(): int {
        return $this->generoId;
    }

    public function getPlataformaId(): int {
        return $this->plataformaId;
    }

    /************************************
     * Métodos
     ************************************/

    public static function obtenerVideojuegoPorId(int $idProducto): ?Videojuego {
        $conexion = BD::getConexion();
        
        // Unimos la tabla productos con videojuegos mediante el ID relacional
        $stmt = $conexion->prepare("
            SELECT p.*, v.desarrolladora, v.añoLanzamiento, v.generoId, v.plataformaId 
            FROM productos p
            INNER JOIN videojuegos v ON p.idProducto = v.idVideojuego
            WHERE p.idProducto = :idProducto
        ");
        $stmt->bindParam(':idProducto', $idProducto, PDO::PARAM_INT);
        $stmt->execute();
        
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($fila) {
            return new Videojuego(
                $fila['titulo'], 
                (float)$fila['precio'], 
                (int)$fila['stock'], 
                $fila['desarrolladora'], 
                (int)$fila['añoLanzamiento'], 
                (int)$fila['generoId'], 
                (int)$fila['plataformaId'], 
                (int)$fila['idProducto']
            );
        }
        return null;
    }

    public function crearVideojuego(): bool {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("INSERT INTO productos (titulo, precio, stock, tipo) VALUES (:titulo, :precio, :stock, 'videojuego')");
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':precio', $this->precio);
        $stmt->bindParam(':stock', $this->stock);

        if ($stmt->execute()) {
            $idProducto = $conexion->lastInsertId();
            $stmt = $conexion->prepare("INSERT INTO videojuegos (idVideojuego, desarrolladora, añoLanzamiento, generoId, plataformaId) VALUES (:idVideojuego, :desarrolladora, :añoLanzamiento, :generoId, :plataformaId)");
            $stmt->bindParam(':idVideojuego', $idProducto, PDO::PARAM_INT);
            $stmt->bindParam(':desarrolladora', $this->desarrolladora);
            $stmt->bindParam(':añoLanzamiento', $this->añoLanzamiento, PDO::PARAM_INT);
            $stmt->bindParam(':generoId', $this->generoId, PDO::PARAM_INT);
            $stmt->bindParam(':plataformaId', $this->plataformaId, PDO::PARAM_INT);

            return $stmt->execute();
        }
        return false;
    }

    public function actualizarVideojuego(): bool {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("UPDATE productos SET titulo = :titulo, precio = :precio, stock = :stock WHERE idProducto = :idProducto");
        $stmt->bindParam(':idProducto', $this->idProducto, PDO::PARAM_INT);
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':precio', $this->precio);
        $stmt->bindParam(':stock', $this->stock);

        if ($stmt->execute()) {
            $stmt = $conexion->prepare("UPDATE videojuegos SET desarrolladora = :desarrolladora, añoLanzamiento = :añoLanzamiento, generoId = :generoId, plataformaId = :plataformaId WHERE idVideojuego = :idVideojuego");
            $stmt->bindParam(':idVideojuego', $this->idProducto, PDO::PARAM_INT);
            $stmt->bindParam(':desarrolladora', $this->desarrolladora);
            $stmt->bindParam(':añoLanzamiento', $this->añoLanzamiento, PDO::PARAM_INT);
            $stmt->bindParam(':generoId', $this->generoId, PDO::PARAM_INT);
            $stmt->bindParam(':plataformaId', $this->plataformaId, PDO::PARAM_INT);

            return $stmt->execute();
        }
        return false;
    }

    public function eliminarVideojuego(): bool {
        $conexion = BD::getConexion();
        $stmt = $conexion->prepare("DELETE FROM videojuegos WHERE idVideojuego = :idVideojuego");
        $stmt->bindParam(':idVideojuego', $this->idProducto, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            $stmt = $conexion->prepare("DELETE FROM productos WHERE idProducto = :idProducto");
            $stmt->bindParam(':idProducto', $this->idProducto, PDO::PARAM_INT);
            return $stmt->execute();
        }
        return false;
    }

    public static function leerVideojuegos(): array {
        $conexion = BD::getConexion();
        $stmt = $conexion->query("
            SELECT p.*, v.desarrolladora, v.añoLanzamiento, v.generoId, v.plataformaId 
            FROM productos p
            INNER JOIN videojuegos v ON p.idProducto = v.idVideojuego
            ORDER BY p.idProducto DESC
        ");
        
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $videojuegos = [];
        
        foreach ($resultados as $fila) {
            $videojuegos[] = new Videojuego(
                $fila['titulo'], 
                (float)$fila['precio'], 
                (int)$fila['stock'], 
                $fila['desarrolladora'], 
                (int)$fila['añoLanzamiento'], 
                (int)$fila['generoId'], 
                (int)$fila['plataformaId'], 
                (int)$fila['idProducto']
            );
        }
        
        return $videojuegos;
    }
}