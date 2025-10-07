<?php
require_once __DIR__ . '/../../clases/Usuario.php';

class UsuarioNormal extends Usuario {
    public function __construct($db) {
        parent::__construct($db);
        $this->rol = 'usuario'; 
    }
}
