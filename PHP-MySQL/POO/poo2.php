<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <?php 
    class Persona {
       /* private $nombre;
        private $edad;
        private $genero;
        private $nacionalidad;

        public function __construct($nombre, $edad, $genero, $nacionalidad) {
            $this->nombre = $nombre;
            $this->edad = $edad;
            $this->genero = $genero;
            $this->nacionalidad = $nacionalidad;
        }  */

        public function __construct(
            private string $nombre,
            private int $edad,
            private string $genero,
            private string $nacionalidad
        ) {
            
        }

        // Métodos para obtener las propiedades
        public function getNombre() {
            return $this->nombre;
        }

        public function getEdad() {
            return $this->edad;
        }

        public function getGenero() {
            return $this->genero;
        }

        public function getNacionalidad() {
            return $this->nacionalidad;
        }

        // Métodos para establecer las propiedades
        public function setNombre($nombre) {
            $this->nombre = $nombre;
        }

        public function setEdad($edad) {
            $this->edad = $edad;
        }

        public function setGenero($genero) {
            $this->genero = $genero;
        }

        public function setNacionalidad($nacionalidad) {
            $this->nacionalidad = $nacionalidad;
        }

    }

    // Crear una instancia de  Persona
    $persona = new Persona("Jose", 26, "Masculino", "Española");

    // Acceder a las propiedades
    echo "Nombre: " . $persona->getNombre() . "<br>";
    echo "Edad: " . $persona->getEdad() . "<br>";
    echo "Género: " . $persona->getGenero() . "<br>";
    echo "Nacionalidad: " . $persona->getNacionalidad() . "<br>";   
    ?>
</body>
</html>