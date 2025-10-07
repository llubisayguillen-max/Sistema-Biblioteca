<?php
interface Autenticable {
    public function autenticar(string $email, string $password): bool;
}
?>