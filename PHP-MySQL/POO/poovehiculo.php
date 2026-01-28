<?php
class Coche {

    private int $ruedas;
    private string $color;
    private int $motor;

    public function __construct() {
        $this->ruedas = 4;
        $this->color = "rojo";
        $this->motor = 2600;
    }
       public function arrancar () {
            echo "Estoy arrancando <br>";

        }

        public function girar () {
            echo "Estoy girando";

        }   

        public function frenar () {
            echo "Estoy frenando <br>";

        }

        public function estableceColor ($color, $nombre_coche) {
            $this->color = $color;

            echo "El color de " . $nombre_coche . " es: " . $this->color . "<br>";
        }
        }

    class Camion {

    private int $ruedas;
    private string $color;
    private int $motor;

    public function __construct() {
        $this->ruedas = 8;
        $this->color = "gris";
        $this->motor = 2600;
    }
       public function arrancar () {
            echo "Estoy arrancando <br>";

        }

        public function girar () {
            echo "Estoy girando";

        }   

        public function frenar () {
            echo "Estoy frenando <br>";

        }
        }
        

?>