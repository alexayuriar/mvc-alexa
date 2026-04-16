<?php
namespace Models;

class Producto {
    private $nombre, $descripcion, $existencia, $precio;

    public function setNombre($n){ $this->nombre = $n; }
    public function getNombre(){ return $this->nombre; }

    public function setDescripcion($d){ $this->descripcion = $d; }
    public function getDescripcion(){ return $this->descripcion; }

    public function setExistencia($e){ $this->existencia = $e; }
    public function getExistencia(){ return $this->existencia; }

    public function setPrecio($p){ $this->precio = $p; }
    public function getPrecio(){ return $this->precio; }
}
?>