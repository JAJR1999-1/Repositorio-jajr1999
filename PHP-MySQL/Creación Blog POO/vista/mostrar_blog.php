<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Document</title>
</head>
<body>
    <?php 
        include ("../controlador/manejo_objeto.php");

        try {
        // 1. Conexión (PDO)
        $miconexion = new PDO("mysql:host=localhost; dbname=bbddblog", "root", "");
        $miconexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $manejo_objeto = new manejo_objeto($miconexion);

        $tabla_blog=$manejo_objeto->getContenidoPorFecha();
        if(empty($tabla_blog)){
            echo "No hay entradas de blog aún";
        }else{
            foreach($tabla_blog as $valor){
                echo "<h2>".$valor->getTitulo()."</h2>";
                echo "<h3>".$valor->getFecha()."</h3>";
                echo "<div style='width:400px'>";
                echo "<p>".$valor->getComentarios()."</p>";
                if ($valor->getImagen() != "") {
                    echo "<img src='../imagenes/"; 
                    echo $valor->getImagen() . "' width='300px' height='200px'/>";
            }
            echo "<hr/>";

            }
        }


        }catch(Exception $e) {
        die("Error: " . $e->getMessage());
    }
   
    
    ?>

    <br/>
    <a href="formulario_blog.php">Volver al formulario</a>
    
</body>
</body>
</html>