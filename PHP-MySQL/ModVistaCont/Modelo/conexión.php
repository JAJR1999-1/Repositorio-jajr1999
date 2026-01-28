<?php 
    class Conectar {
        public static function conexion (){
            try {
                $conexion=new PDO ('mysql:host=localhost; dbname=usuarios', 'root', '');

                $conexion->setAttribute (PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $conexion->exec("SET CHARACTER SET UTF8");


            }catch (Excepction $e){

                die ("Error" . $e->getMessage());

                echo "Línea del error" . $e->getLine();

            }
            return $conexion;

        }

    }

?>

