<?php
require_once 'bd.php';  

abstract class Producto {
    protected ?int $idProducto; 
    protected string $titulo;
    protected float $precio;
    protected int $stock;
    protected string $tipo; 

    public function __construct(string $titulo, float $precio, int $stock, string $tipo, ?int $idProducto = null) {
        $this->idProducto = $idProducto;
        $this->titulo = $titulo;
        $this->precio = $precio;
        $this->stock = $stock;
        $this->tipo = $tipo;
    }

    /************************************
     * Getters
     ************************************/
    public function getIdProducto(): ?int {
        return $this->idProducto;
    }

    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getPrecio(): float {
        return $this->precio;
    }

    public function getStock(): int {
        return $this->stock;
    }

    public function getTipo(): string {
        return $this->tipo;
    }
}