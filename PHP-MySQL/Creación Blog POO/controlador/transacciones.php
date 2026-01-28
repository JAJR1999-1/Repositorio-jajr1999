<?php 
    include_once ("../modelo/objeto_blog.php");
    include_once ("../modelo/manejo_objeto.php");

    try {
        $miconexion = new PDO("mysql:host=localhost; dbname=bbddblog", "root", "");
        $miconexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        if (isset($_POST['campo_titulo'])) {

            // 1. PROCESAMIENTO DE LA IMAGEN
            $nombre_imagen = ""; 
            if ($_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $destino_de_ruta = "imagenes/";
                if (!file_exists($destino_de_ruta)) {
                    mkdir($destino_de_ruta, 0777, true);
                }
                
                $nombre_imagen = $_FILES['imagen']['name'];
                move_uploaded_file($_FILES['imagen']['tmp_name'], $destino_de_ruta . $nombre_imagen);
                echo "Imagen copiada con éxito.<br/>";
            }

            // 2. CAPTURA Y LIMPIEZA DE DATOS (IMPORTANTE: Antes de crear el objeto)
            $titulo = htmlentities(addslashes($_POST['campo_titulo']), ENT_QUOTES);
            $comentario = htmlentities(addslashes($_POST['area_comentarios']), ENT_QUOTES);
            $fecha = date("Y-m-d H:i:s");

            // 3. INSTANCIACIÓN Y USO DE SETTERS
            // Ahora pasamos las variables ya definidas al constructor
            $blog = new objeto_blog(null, $titulo, $fecha, $comentario, $nombre_imagen);
            
            /* Si prefieres usar los setters explícitamente (como tenías en tu código), 
               ahora funcionarán porque ya existen en la clase objeto_blog:
            */
            // $blog->setTitulo($titulo); 
            // $blog->setFecha($fecha);

            // 4. INSERCIÓN
            $manejo_objeto = new manejo_objeto($miconexion);
            $manejo_objeto->insertaContenido($blog);

            echo "<br/>Entrada del blog agregada correctamente.<br/>";

        } else {
            echo "No has enviado el formulario.";
        }

    } catch(Exception $e) {
        die("Error: " . $e->getMessage());
    }
?>