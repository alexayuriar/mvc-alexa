<?php
spl_autoload_register(function ($class) {
    $class = str_replace("\\", "/", $class);
    require_once __DIR__ . "/" . $class . ".php";
});

use Controllers\ProductoController;
use Models\Producto;

$controller = new ProductoController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = new Producto();
    $p->setNombre($_POST['nombre']);
    $p->setDescripcion($_POST['descripcion']);
    $p->setExistencia($_POST['existencia']);
    $p->setPrecio($_POST['precio']);

    $controller->crear($p);
}

if (isset($_GET['eliminar'])) {
    $controller->eliminar($_GET['eliminar']);
}

$productos = $controller->listar();

require_once "views/index.php";
?>