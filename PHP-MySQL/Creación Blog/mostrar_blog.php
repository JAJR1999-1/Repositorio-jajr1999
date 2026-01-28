<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Blog - Resultados</title>
</head>
<body>

<h2>Blog</h2>
<hr/>

<?php 
    $miconexion = mysqli_connect("localhost", "root", "", "bbddblog");

    /* Comprobar conexión */ 
    if (!$miconexion) {
        die("La conexión ha fallado: " . mysqli_connect_error());
    }

    // Definimos la consulta
    $miconsulta = "SELECT * FROM contenido ORDER BY Fecha DESC";

    // Ejecutamos la consulta
    if ($resultado = mysqli_query($miconexion, $miconsulta)) {

        while ($registro = mysqli_fetch_assoc($resultado)) {
            echo "<h3>" . htmlspecialchars($registro['Titulo']) . "</h3>";
            echo "<h4><em>" . $registro['Fecha'] . "</em></h4>";
            echo "<div style='width:400px'>" . nl2br(htmlspecialchars($registro['Comentario'])) . "</div><br/><br/>";
            
            if (!empty($registro['Imagen'])) {
                echo "<img src='imagenes/" . $registro['Imagen'] . "' width='300px'/>";
            }

            echo "<hr/>";
        }
        
        // Liberar el conjunto de resultados
        mysqli_free_result($resultado);
    }

    // Cerrar la conexión
    mysqli_close($miconexion);
?>
</body>
</html>