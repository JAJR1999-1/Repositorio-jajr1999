<?php
include_once ("objeto_blog.php");

class manejo_objeto {

    private $conexion;

    public function __construct($conexion) {
        $this->setConexion($conexion);
    }

    public function setConexion(PDO $conexion) {
        $this->conexion = $conexion;
    }

    public function getContenidoPorFecha() {
        $matriz = array();
        $contador = 0;
        
        // CORRECCIÓN: Nombre de tabla cambiado de 'contenido_blog' a 'contenido'
        $resultado = $this->conexion->query("SELECT * FROM contenido ORDER BY fecha DESC");
        
        while($registro = $resultado->fetch(PDO::FETCH_ASSOC)) {
            $blog = new objeto_blog();
            $blog->setId($registro['id']);
            $blog->setTitulo($registro['titulo']);
            $blog->setFecha($registro['fecha']);
            $blog->setComentarios($registro['comentarios']);
            $blog->setImagen($registro['imagen']);
            
            $matriz[$contador] = $blog;
            $contador++;
        }
        return $matriz;
    }

    public function insertaContenido(objeto_blog $blog) {
        // CORRECCIÓN: Nombre de tabla cambiado de 'contenido_blog' a 'contenido'
        $sql = "INSERT INTO contenido (titulo, fecha, comentario, imagen) VALUES (" .
               "'" . $blog->getTitulo() . "', " .
               "'" . $blog->getFecha() . "', " .
               "'" . $blog->getComentario() . "', " .
               "'" . $blog->getImagen() . "')";

        $this->conexion->exec($sql);
    }
}
?>