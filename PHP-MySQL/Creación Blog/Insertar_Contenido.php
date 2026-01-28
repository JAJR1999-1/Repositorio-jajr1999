<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultado de la Inserción</title>
</head>
<body>

<?php 
// 1. Verificamos que el usuario llega aquí a través del formulario
if (isset($_POST['btn_enviar'])) {

    $miconexion = mysqli_connect("localhost", "root", "", "bbddblog");

    /* Comprobar conexión */ 
    if (!$miconexion) {
        die("La conexión ha fallado: " . mysqli_connect_error());
    }

    // 2. Procesamiento de la Imagen
    if ($_FILES['imagen']['error']) {
        switch($_FILES['imagen']['error']) {
            case 1: echo "El tamaño del archivo excede lo permitido por PHP (php.ini)<br/>"; break;
            case 2: echo "El tamaño del archivo excede los 2MB permitidos por el formulario<br/>"; break;
            case 3: echo "El envío de archivo se interrumpió<br/>"; break;
            case 4: echo "No se ha enviado ningún archivo<br/>"; break;
        }
    } else {
        // Si no hay errores, intentamos mover el archivo
        if (isset($_FILES['imagen']['name']) && ($_FILES['imagen']['error'] == UPLOAD_ERR_OK)) {
            $destino_de_ruta = "imagenes/";
            
            // Verificamos si la carpeta existe, si no, la intentamos crear
            if (!file_exists($destino_de_ruta)) {
                mkdir($destino_de_ruta, 0777, true);
            }

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino_de_ruta . $_FILES['imagen']['name'])) {
                echo "El archivo " . $_FILES['imagen']['name'] . " se ha copiado correctamente.<br/>";
            } else {
                echo "Error: El archivo no se pudo mover a la carpeta 'imagenes/'. Comprueba permisos.<br/>";
            }
        }
    }

    // 3. Recogida de datos y limpieza (para evitar errores con comillas)
    $eltitulo = mysqli_real_escape_string($miconexion, $_POST['campo_titulo']);
    $elcomentario = mysqli_real_escape_string($miconexion, $_POST['area_comentarios']);
    $laimagen = $_FILES['imagen']['name'];
    $lafecha = date("Y-m-d H:i:s");

    // 4. Ejecución de la consulta SQL
    $miconsulta = "INSERT INTO contenido (Titulo, Fecha, Comentario, Imagen) VALUES ('$eltitulo', '$lafecha', '$elcomentario', '$laimagen')";

    $resultado = mysqli_query($miconexion, $miconsulta);

    if ($resultado) {
        echo "<strong>Se ha agregado la entrada con éxito.</strong><br/>";
    } else {
        echo "Error al insertar en la base de datos: " . mysqli_error($miconexion) . "<br/>";
    }

    /* Cerramos conexión */ 
    mysqli_close($miconexion);

} else {
    // Si alguien intenta entrar directamente a este archivo sin pasar por el formulario
    echo "No has enviado el formulario. Por favor, vuelve atrás.";
}
?>

<br/>
<a href="formulario_blog.php">Volver al formulario</a> | 
<a href="Mostrar Blog.php">Ver el blog</a>

</body>
</html>