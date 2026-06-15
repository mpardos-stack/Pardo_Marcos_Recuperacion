<?php
require_once 'Producto.php';

class Dlc extends Producto {

    private int $juegoBaseId;
    private string $descripcion;

    public function __construct(
        string $titulo,
        float $precio,
        int $stock,
        int $juegoBaseId,
        string $descripcion,
        ?int $idProducto = null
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

    private static function obtenerSiguienteId(): int {
        $conexion = BD::getConexion();

        $stmt = $conexion->query("
            SELECT COALESCE(MAX(idDlc), 0) + 1 AS siguienteId
            FROM dlcs
        ");

        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int)$resultado['siguienteId'];
    }

    /************************************
     * METODOS
     ************************************/

    public static function obtenerDlcPorId(int $idProducto): ?Dlc {
        $conexion = BD::getConexion();

        $stmt = $conexion->prepare("
            SELECT *
            FROM dlcs
            WHERE idDlc = :idDlc
        ");

        $stmt->bindParam(':idDlc', $idProducto, PDO::PARAM_INT);
        $stmt->execute();

        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($fila) {

            return new Dlc(
                $fila['titulo'],
                (float)$fila['precio'],
                (int)$fila['stock'],
                (int)$fila['juegoBaseId'],
                $fila['descripcion'],
                (int)$fila['idDlc']
            );
        }

        return null;
    }

    public function crearDlc(): bool {
        $conexion = BD::getConexion();

        $this->idProducto = self::obtenerSiguienteId();

        $stmt = $conexion->prepare("
            INSERT INTO dlcs
            (
                idDlc,
                titulo,
                precio,
                stock,
                juegoBaseId,
                descripcion
            )
            VALUES
            (
                :idDlc,
                :titulo,
                :precio,
                :stock,
                :juegoBaseId,
                :descripcion
            )
        ");

        $stmt->bindParam(':idDlc', $this->idProducto, PDO::PARAM_INT);
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':precio', $this->precio);
        $stmt->bindParam(':stock', $this->stock);
        $stmt->bindParam(':juegoBaseId', $this->juegoBaseId, PDO::PARAM_INT);
        $stmt->bindParam(':descripcion', $this->descripcion);

        return $stmt->execute();
    }

    public function actualizarDlc(): bool {
        $conexion = BD::getConexion();

        $stmt = $conexion->prepare("
            UPDATE dlcs
            SET
                titulo = :titulo,
                precio = :precio,
                stock = :stock,
                juegoBaseId = :juegoBaseId,
                descripcion = :descripcion
            WHERE idDlc = :idDlc
        ");

        $stmt->bindParam(':idDlc', $this->idProducto, PDO::PARAM_INT);
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':precio', $this->precio);
        $stmt->bindParam(':stock', $this->stock);
        $stmt->bindParam(':juegoBaseId', $this->juegoBaseId, PDO::PARAM_INT);
        $stmt->bindParam(':descripcion', $this->descripcion);

        return $stmt->execute();
    }

    public function eliminarDlc(): bool {
        $conexion = BD::getConexion();

        $stmt = $conexion->prepare("
            DELETE FROM dlcs
            WHERE idDlc = :idDlc
        ");

        $stmt->bindParam(':idDlc', $this->idProducto, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public static function leerDlcs(): array {
        $conexion = BD::getConexion();

        $stmt = $conexion->query("
            SELECT *
            FROM dlcs
            ORDER BY idDlc DESC
        ");

        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $dlcs = [];

        foreach ($resultados as $fila) {

            $dlcs[] = new Dlc(
                $fila['titulo'],
                (float)$fila['precio'],
                (int)$fila['stock'],
                (int)$fila['juegoBaseId'],
                $fila['descripcion'],
                (int)$fila['idDlc']
            );
        }

        return $dlcs;
    }
}