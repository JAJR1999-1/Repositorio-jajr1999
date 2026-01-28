<?php
class objeto_blog {
    private $id;
    private $titulo;
    private $fecha;
    private $comentario;
    private $imagen;

    // Hacemos los parámetros opcionales asignándoles null o ""
    public function __construct($id = null, $titulo = "", $fecha = "", $comentario = "", $imagen = "") {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->fecha = $fecha;
        $this->comentario = $comentario;
        $this->imagen = $imagen;
    }

    // --- MÉTODOS GETTERS ---
    public function getId() { return $this->id; }
    public function getTitulo() { return $this->titulo; }
    public function getFecha() { return $this->fecha; }
    public function getComentario() { return $this->comentario; }
    public function getImagen() { return $this->imagen; }

    // --- MÉTODOS SETTERS (Faltaban estos) ---
    public function setId($id) { $this->id = $id; }
    public function setTitulo($titulo) { $this->titulo = $titulo; }
    public function setFecha($fecha) { $this->fecha = $fecha; }
    public function setComentario($comentario) { $this->comentario = $comentario; }
    public function setImagen($imagen) { $this->imagen = $imagen; }
}
?>