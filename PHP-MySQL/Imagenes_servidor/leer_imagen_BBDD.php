<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Document</title>
</head>
<body>
<?php

require ("datos_conexion2.php");

$conexion=mysqli_connect($db_host,$db_usuario,$db_contra);

    if(mysqli_connect_errno()){
        echo "Fallo al conectar con la BBDD";
        exit();
    }

    mysqli_select_db($conexion,$db_nombrebd) or die("No se encuentra la BBDD");

    mysqli_set_charset($conexion,"utf8");

    $consulta="SELECT FOTO FROM productos WHERE CÓDIGOARTÍCULO='AR01'";

    $resultado=mysqli_query($conexion, $consulta);

    while ($fila=mysqli_fetch_array($resultado)){

        $ruta_img=$fila["FOTO"];

    }


?>

<div>

    <img src="/Subida_imagenes/<?php echo $ruta_img;?>"alt="Imagen del primer artículo" width="25%"/>

</div>

</body>
</html>