<?php 
// Verificamos que el formulario haya enviado algo
if (!isset($_FILES['archivo'])) {
    die("Error: No se ha enviado ningún archivo.");
}

// 1. Recibimos los datos
$nombre_archivo = $_FILES['archivo']['name'];
$tipo_archivo   = $_FILES['archivo']['type'];
$tamagno_archivo = $_FILES['archivo']['size'];
$temp_nombre    = $_FILES['archivo']['tmp_name'];

$carpeta_destino = 'Subida_imagenes/'; 

// VALIDACIÓN 1: Tamaño (1MB)
if($tamagno_archivo <= 1000000) { 

    // 2. Verificamos/Creamos carpeta
    if (!file_exists($carpeta_destino)) {
        mkdir($carpeta_destino, 0777, true);
    }

    // 3. Movemos el archivo (Usamos las variables correctas)
    if (move_uploaded_file($temp_nombre, $carpeta_destino . $nombre_archivo)) {
        echo "La imagen se ha subido a la carpeta correctamente.<br>";
    } else {
        echo "Error: No se pudo mover el archivo a la carpeta local.<br>";
    }

} else {
    die("Error: El tamaño es demasiado grande.");
}

require ("datos_conexion2.php");

$conexion = mysqli_connect($db_host, $db_usuario, $db_contra, $db_nombrebd);

    if(mysqli_connect_errno()){
    echo "Fallo al conectar con la BBDD";
    exit();
    }

    mysqli_set_charset($conexion, "utf8");

// 4. Tratamiento del contenido para BLOB
    $archivo_objetivo = fopen($carpeta_destino . $nombre_archivo, "r");
    $contenido = fread($archivo_objetivo, $tamagno_archivo);
// ESCAPAR CARACTERES ESPECIALES (Vital para BLOB)
    $contenido = mysqli_real_escape_string($conexion, $contenido);
    fclose($archivo_objetivo);

// 5. Consulta SQL (Corregida: sin el FROM)
$sql = "INSERT INTO archivos (Nombre, Tipo, Contenido) VALUES ('$nombre_archivo', '$tipo_archivo', '$contenido')";

$resultados = mysqli_query($conexion, $sql);

if(mysqli_affected_rows($conexion) > 0){
    echo "Se ha insertado el registro en la BBDD con éxito.";
} else {
    echo "No se ha podido insertar en la BBDD: " . mysqli_error($conexion);
}
?>