<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Visualizar Imagen BLOB</title>
</head>
<body>
<?php
    require ("datos_conexion2.php");

    $conexion = mysqli_connect($db_host, $db_usuario, $db_contra);

    if(mysqli_connect_errno()){
        echo "Fallo al conectar con la BBDD";
        exit();
    }

    mysqli_select_db($conexion, $db_nombrebd) or die("No se encuentra la BBDD");
    mysqli_set_charset($conexion, "utf8");

    // CORRECCIÓN 1: Sintaxis SQL correcta
    $consulta = "SELECT ID, CONTENIDO, TIPO FROM ARCHIVOS WHERE ID='1'";

    $resultado = mysqli_query($conexion, $consulta);

    // Inicializamos variables para evitar errores si la consulta falla
    $id = "";
    $contenido = "";
    $tipo = "";

    while ($fila = mysqli_fetch_array($resultado)){
        // CORRECCIÓN 2: Asegúrate de que los nombres coincidan con tu BBDD
        $id = $fila["ID"];
        $contenido = $fila["CONTENIDO"]; // Aquí están los datos binarios (BLOB)
        $tipo = $fila["TIPO"];           // Ejemplo: "image/jpeg"
    }

    echo "<h3>ID del archivo: " . $id . "</h3>";
?>

<div>
    <?php if($contenido): ?>
        <img src="data:<?php echo $tipo; ?>;base64,<?php echo base64_encode($contenido); ?>" alt="Imagen de BBDD" width="25%"/>
    <?php else: ?>
        <p>No se encontró la imagen.</p>
    <?php endif; ?>
</div>

</body>
</html>