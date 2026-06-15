<?php
require_once 'Producto.php';

class Videojuego extends Producto {

    private string $desarrolladora;
    private int $annoLanzamiento;
    private int $generoId;
    private int $plataformaId;

    public function __construct(
        string $titulo,
        float $precio,
        int $stock,
        string $desarrolladora,
        int $annoLanzamiento,
        int $generoId,
        int $plataformaId,
        ?int $idProducto = null
    ) {
        parent::__construct($titulo, $precio, $stock, 'videojuego', $idProducto);

        $this->desarrolladora = $desarrolladora;
        $this->annoLanzamiento = $annoLanzamiento;
        $this->generoId = $generoId;
        $this->plataformaId = $plataformaId;
    }

    /************************************
     * Getters
     ************************************/

    public function getDesarrolladora(): string {
        return $this->desarrolladora;
    }

    public function getAñoLanzamiento(): int {
        return $this->annoLanzamiento;
    }

    public function getGeneroId(): int {
        return $this->generoId;
    }

    public function getPlataformaId(): int {
        return $this->plataformaId;
    }

    /************************************
     * METODOS
     ************************************/

    private static function obtenerSiguienteId(): int {
        $conexion = BD::getConexion();

        $stmt = $conexion->query("
            SELECT COALESCE(MAX(idVideojuego), 0) + 1 AS siguienteId
            FROM videojuegos
        ");

        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int)$resultado['siguienteId'];
    }

    public static function obtenerVideojuegoPorId(int $idProducto): ?Videojuego {
        $conexion = BD::getConexion();

        $stmt = $conexion->prepare("
            SELECT *
            FROM videojuegos
            WHERE idVideojuego = :idVideojuego
        ");

        $stmt->bindParam(':idVideojuego', $idProducto, PDO::PARAM_INT);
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
                (int)$fila['idVideojuego']
            );
        }

        return null;
    }

    public function crearVideojuego(): bool {
        $conexion = BD::getConexion();

        $this->idProducto = self::obtenerSiguienteId();
/*
                $stmt = $conexion->prepare("
            INSERT INTO videojuegos
            (
                idVideojuego,
                titulo,
                precio,
                stock,
                desarrolladora,
                añoLanzamiento,
                generoId,
                plataformaId
            )
            VALUES
            (
                $this->idProducto,
                '$this->titulo',
                $this->precio,
                $this->stock,
                '$this->desarrolladora',
                $this->annoLanzamiento,
                $this->generoId,
                $this->plataformaId
            )
        ");
        var_dump($stmt);
*/
        $stmt = $conexion->prepare("
            INSERT INTO videojuegos
            (
                idVideojuego,
                titulo,
                precio,
                stock,
                desarrolladora,
                añoLanzamiento,
                generoId,
                plataformaId
            )
            VALUES
            (
                :idVideojuego,
                :titulo,
                :precio,
                :stock,
                :desarrolladora,
                :annoLanzamiento,
                :generoId,
                :plataformaId
            )
        ");

        $stmt->bindParam(':idVideojuego', $this->idProducto, PDO::PARAM_INT);
        $stmt->bindParam(':titulo', $this->titulo,PDO::PARAM_STR);
        $stmt->bindParam(':precio', $this->precio);
        $stmt->bindParam(':stock', $this->stock,PDO::PARAM_INT);
        $stmt->bindParam(':desarrolladora', $this->desarrolladora,PDO::PARAM_STR);
        $stmt->bindParam(':annoLanzamiento', $this->annoLanzamiento, PDO::PARAM_INT);
        $stmt->bindParam(':generoId', $this->generoId, PDO::PARAM_INT);
        $stmt->bindParam(':plataformaId', $this->plataformaId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function actualizarVideojuego(): bool {
        $conexion = BD::getConexion();

        $stmt = $conexion->prepare("
            UPDATE videojuegos
            SET
                titulo = :titulo,
                precio = :precio,
                stock = :stock,
                desarrolladora = :desarrolladora,
                añoLanzamiento = :añoLanzamiento,
                generoId = :generoId,
                plataformaId = :plataformaId
            WHERE idVideojuego = :idVideojuego
        ");
        
        $stmt->bindParam(':idVideojuego', $this->idProducto, PDO::PARAM_INT);
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':precio', $this->precio);
        $stmt->bindParam(':stock', $this->stock);
        $stmt->bindParam(':desarrolladora', $this->desarrolladora);
        $stmt->bindParam(':añoLanzamiento', $this->añoLanzamiento, PDO::PARAM_INT);
        $stmt->bindParam(':generoId', $this->generoId, PDO::PARAM_INT);
        $stmt->bindParam(':plataformaId', $this->plataformaId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    public function eliminarVideojuego(): bool {
        $conexion = BD::getConexion();

        $stmt = $conexion->prepare("
            DELETE FROM videojuegos
            WHERE idVideojuego = :idVideojuego
        ");

        $stmt->bindParam(':idVideojuego', $this->idProducto, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public static function leerVideojuegos(): array {
        $conexion = BD::getConexion();

        $stmt = $conexion->query("
            SELECT *
            FROM videojuegos
            ORDER BY idVideojuego DESC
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
                (int)$fila['idVideojuego']
            );
        }

        return $videojuegos;
    }
}