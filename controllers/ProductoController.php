<?php
namespace Controllers;

use Config\Database;
use Models\Producto;

class ProductoController {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function crear($p) {
        try {
            $this->conn->beginTransaction();

            $sql = "INSERT INTO productos (nombre, descripcion, existencia, precio) VALUES (?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $p->getNombre(),
                $p->getDescripcion(),
                $p->getExistencia(),
                $p->getPrecio()
            ]);

            $this->conn->commit();
        } catch (\Exception $e) {
            $this->conn->rollBack();
            echo "Error: " . $e->getMessage();
        }
    }

    public function listar() {
        return $this->conn->query("SELECT * FROM productos")->fetchAll();
    }

    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM productos WHERE id=?");
        $stmt->execute([$id]);
    }
}
?>