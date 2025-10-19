<?php
class Conexion {
    private $link;

    public function __construct() {
        $this->link = new mysqli("localhost", "root", "", "myweb");
        if ($this->link->connect_errno) {
            die("Error de conexión: " . $this->link->connect_error);
        }
    }

    public function getLink() {
        return $this->link;
    }
}
?>
