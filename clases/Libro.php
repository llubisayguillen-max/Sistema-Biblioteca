<?php
class Libro {
    private $conn;
    private $table = "libro";

    public $id;
    public $titulo;
    public $autor;
    public $anio_publicacion;
    public $nro_ejemplar;
    public $imagen;

    // Aqui uso propiedad estatica
    private static $contadorLibros = 0;

    public function __construct($db) {
        $this->conn = $db;
    }

    //cruds

    public function getAll() {
        $query = "SELECT * FROM ".$this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO ".$this->table." 
                  (titulo, autor, anio_publicacion, nro_ejemplar, imagen) 
                  VALUES (:titulo, :autor, :anio_publicacion, :nro_ejemplar, :imagen)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":titulo", $this->titulo); 
        $stmt->bindParam(":autor", $this->autor);
        $stmt->bindParam(":anio_publicacion", $this->anio_publicacion);
        $stmt->bindParam(":nro_ejemplar", $this->nro_ejemplar);
        $stmt->bindParam(":imagen", $this->imagen);

        $ok = $stmt->execute();

        if ($ok) {
            // al agg un libro incrementa el cont
            self::$contadorLibros++;
        }

        return $ok;
    }

    public function update() {
        $query = "UPDATE ".$this->table." 
                  SET titulo=:titulo, autor=:autor, anio_publicacion=:anio_publicacion, 
                      nro_ejemplar=:nro_ejemplar, imagen=:imagen 
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":titulo", $this->titulo);
        $stmt->bindParam(":autor", $this->autor);
        $stmt->bindParam(":anio_publicacion", $this->anio_publicacion);
        $stmt->bindParam(":nro_ejemplar", $this->nro_ejemplar);
        $stmt->bindParam(":imagen", $this->imagen);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM ".$this->table." WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $ok = $stmt->execute();

        if ($ok) {
            // al eliminar se modifica el cont
            self::$contadorLibros--;
        }

        return $ok;
    }

    //metodo estatico

    public static function getContadorLibros() {
        return self::$contadorLibros;
    }

    public static function cargarContador($db) {
        $query = "SELECT COUNT(*) AS total FROM libro";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        self::$contadorLibros = $row['total'] ?? 0;
    }
}
