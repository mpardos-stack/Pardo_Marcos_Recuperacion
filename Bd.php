<?php
class BD {
    private $server;
    private $user;
    private $pass;
    private $bd;

public function __construct($server, $user, $pass, $bd) {
    $this->server = $server;
    $this->user = $user;
    $this->pass = $pass;
    $this->bd = $bd;
}

public function conectar() {
    $conexion = new PDO("mysql:host=$this->server;dbname=$this->bd", $this->user, $this->pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conexion;
}

public static function getConexion() {
    $bd = new BD('localhost', 'root', '', 'catalogo_videojuegos_poo');
    return $bd->conectar();
}
}