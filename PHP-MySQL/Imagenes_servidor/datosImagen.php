<?php 
    // 1. Recibimos los datos
    $nombre_imagen = $_FILES['imagen']['name'];
    $tipo_imagen   = $_FILES['imagen']['type'];
    $tamagno_imagen = $_FILES['imagen']['size'];

    $carpeta_destino = 'Subida_imagenes/'; 

    // VALIDACIÓN 1: Tamaño
    if($tamagno_imagen <= 1000000) { 

        // VALIDACIÓN 2: Formato (Quitamos el ";" y abrimos llave "{")
        if ($tipo_imagen=="image/jpeg" || $tipo_imagen=="image/jpg" || $tipo_imagen=="image/png" || $tipo_imagen=="image/gif") {

            // 3. Verificamos/Creamos carpeta
            if (!file_exists($carpeta_destino)) {
                mkdir($carpeta_destino, 0777, true);
            }

            // 4. Movemos el archivo
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $carpeta_destino . $nombre_imagen)) {
                echo "La imagen se ha subido correctamente.";
            } else {
                echo "Error: No se pudo mover el archivo.";
            }

        } else {
            echo "Error: El formato de archivo no es válido.";
        }

    } else {
        echo "Error: El tamaño es demasiado grande.";
    }

require ("datos_conexion2.php");

$conexion=mysqli_connect($db_host,$db_usuario,$db_contra);

    if(mysqli_connect_errno()){
        echo "Fallo al conectar con la BBDD";
        exit();
    }

    mysqli_select_db($conexion,$db_nombrebd) or die("No se encuentra la BBDD");

    mysqli_set_charset($conexion,"utf8");

    //$sql="INSERT INTO FROM productos (FOTO) VALUES ('$nombre_imagen')";

    $sql="UPDATE productos SET FOTO='$nombre_imagen' WHERE CÓDIGOARTÍCULO='ARO1'";

    $resultados=mysqli_query($conexion,$sql);




?>
