<?php
require_once __DIR__ . '/../interface/Autenticable.php';

abstract class Usuario implements Autenticable {
    protected $conn;
    protected $table = "usuarios";

    protected $id;
    protected $nombre;
    protected $email;
    protected $password;
    protected $rol;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getEmail() { return $this->email; }
    public function getRol() { return $this->rol; }

    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function setEmail($email) { $this->email = $email; }
    public function setPassword($password) { $this->password = $password; }
    public function setRol($rol) { $this->rol = $rol; }
    public function setId($id) { $this->id = $id; }

    // Aqui implemento método autenticar de Autenticable
    public function autenticar(string $email, string $password): bool {
    $query = "SELECT * FROM {$this->table} WHERE email = :email AND rol = :rol LIMIT 1";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':rol', $this->rol); // cada hijo define su rol
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($password, $usuario['password'])) {
        $this->id = $usuario['id'];
        $this->nombre = $usuario['nombre'];
        $this->email = $usuario['email'];
        $this->rol = $usuario['rol'];
        return true;
    }
    return false;
}


    // Metodos crud
    public function getAll() {
        $query = "SELECT id, nombre, email, rol FROM {$this->table}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getById(int $id) {
        $query = "SELECT id, nombre, email, rol FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(): bool {
        $query = "INSERT INTO {$this->table} (nombre, email, password, rol) VALUES (:nombre, :email, :password, :rol)";
        $stmt = $this->conn->prepare($query);
        $hashed = password_hash($this->password, PASSWORD_DEFAULT);
        $stmt->bindParam(':nombre', $this->nombre);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $hashed);
        $stmt->bindParam(':rol', $this->rol);
        return $stmt->execute();
    }

    public function update(): bool {
        $query = "UPDATE {$this->table} SET nombre = :nombre, email = :email, rol = :rol WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $this->nombre);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':rol', $this->rol);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    public function delete(): bool {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }
}
