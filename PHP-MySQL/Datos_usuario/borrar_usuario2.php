<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Document</title>
</head>
<body>
    <?php 
    include("conexion_usuario2.php");

    $Id=$_GET["Id"];

    $base->query ("DELETE FROM datos_usuarios WHERE Id='$Id'");

    header("Location:index_datos_usuarios2.php");

    ?>
</body>
</html>