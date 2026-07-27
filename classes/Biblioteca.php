<?php
require_once 'Database.php';
require_once 'Libro.php';
require_once 'Usuario.php';
require_once 'Prestamo.php';

class Biblioteca {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    public function agregarLibro(Libro $libro) {
        $stmt = $this->conn->prepare("INSERT INTO libros (titulo, autor, isbn, cantidad) VALUES (:titulo, :autor, :isbn, :cantidad)");
        return $stmt->execute([":titulo" => $libro->getTitulo(), ":autor" => $libro->getAutor(), ":isbn" => $libro->getIsbn(), ":cantidad" => $libro->getCantidad()]);
    }

    public function editarLibro($id, $nuevosDatos) {
        $stmt = $this->conn->prepare("UPDATE libros SET titulo=:titulo, autor=:autor, isbn=:isbn, cantidad=:cantidad WHERE id=:id");
        return $stmt->execute([":titulo" => $nuevosDatos["titulo"], ":autor" => $nuevosDatos["autor"], ":isbn" => $nuevosDatos["isbn"], ":cantidad" => $nuevosDatos["cantidad"], ":id" => $id]);
    }

    public function eliminarLibro($id) {
        $stmt = $this->conn->prepare("DELETE FROM libros WHERE id=:id");
        return $stmt->execute([":id" => $id]);
    }

    public function obtenerLibros() {
        $stmt = $this->conn->prepare("SELECT * FROM libros");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarLibro($id) {
        $stmt = $this->conn->prepare("SELECT * FROM libros WHERE id=:id");
        $stmt->execute([":id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function agregarUsuario(Usuario $usuario) {
        $stmt = $this->conn->prepare("INSERT INTO usuarios (nombre, email, telefono) VALUES (:nombre, :email, :telefono)");
        return $stmt->execute([":nombre" => $usuario->getNombre(), ":email" => $usuario->getEmail(), ":telefono" => $usuario->getTelefono()]);
    }

    public function editarUsuario($id, $nuevosDatos) {
        $stmt = $this->conn->prepare("UPDATE usuarios SET nombre=:nombre, email=:email, telefono=:telefono WHERE id=:id");
        return $stmt->execute([":nombre" => $nuevosDatos["nombre"], ":email" => $nuevosDatos["email"], ":telefono" => $nuevosDatos["telefono"], ":id" => $id]);
    }

    public function eliminarUsuario($id) {
        $stmt = $this->conn->prepare("DELETE FROM usuarios WHERE id=:id");
        return $stmt->execute([":id" => $id]);
    }

    public function obtenerUsuarios() {
        $stmt = $this->conn->prepare("SELECT * FROM usuarios");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarUsuario($id) {
        $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE id=:id");
        $stmt->execute([":id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function prestarLibro($libro_id, $usuario_id) {
        try {
            $this->conn->beginTransaction();
            $stmt = $this->conn->prepare("SELECT cantidad FROM libros WHERE id=:id FOR UPDATE");
            $stmt->execute([":id" => $libro_id]);
            $libro = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$libro || $libro["cantidad"] <= 0) {
                $this->conn->rollBack();
                return false;
            }

            $stmt = $this->conn->prepare("INSERT INTO prestamos (libro_id, usuario_id, fecha_prestamo, estado) VALUES (:libro, :usuario, CURDATE(), 'activo')");
            $stmt->execute([":libro" => $libro_id, ":usuario" => $usuario_id]);

            $stmt = $this->conn->prepare("UPDATE libros SET cantidad=cantidad-1 WHERE id=:id");
            $stmt->execute([":id" => $libro_id]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            if ($this->conn->inTransaction()) $this->conn->rollBack();
            return false;
        }
    }

    public function devolverLibro($prestamo_id) {
        try {
            $this->conn->beginTransaction();
            $stmt = $this->conn->prepare("SELECT libro_id FROM prestamos WHERE id=:id");
            $stmt->execute([":id" => $prestamo_id]);
            $prestamo = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$prestamo) {
                $this->conn->rollBack();
                return false;
            }

            $stmt = $this->conn->prepare("UPDATE prestamos SET fecha_devolucion=CURDATE(), estado='devuelto' WHERE id=:id");
            $stmt->execute([":id" => $prestamo_id]);

            $stmt = $this->conn->prepare("UPDATE libros SET cantidad=cantidad+1 WHERE id=:id");
            $stmt->execute([":id" => $prestamo["libro_id"]]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            if ($this->conn->inTransaction()) $this->conn->rollBack();
            return false;
        }
    }

    public function obtenerPrestamosActivos() {
        $stmt = $this->conn->prepare("SELECT prestamos.*, libros.titulo, usuarios.nombre FROM prestamos INNER JOIN libros ON prestamos.libro_id=libros.id INNER JOIN usuarios ON prestamos.usuario_id=usuarios.id WHERE prestamos.estado='activo'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>