<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Documento sin título</title>
</head>

<body>
<?php

    $cod=$_GET["c_art"];
    $sec=$_GET["seccion"];
    $nom=$_GET["n_art"];
    $pre=$_GET["precio"];   
    $fec=$_GET["fecha"];
    $imp=$_GET["importado"];
    $p_orig=$_GET["p_orig"];

    require("datos_conexion2.php");

    $conexion=mysqli_connect($db_host,$db_usuario,$db_contra);

    if(mysqli_connect_errno()){
        echo "Fallo al conectar con la BBDD";
        exit();
    }

    mysqli_select_db($conexion,$db_nombrebd) or die("No se encuentra la BBDD");

    mysqli_set_charset($conexion,"utf8");

    $consulta="UPDATE productos SET CÓDIGOARTÍCULO='$cod', SECCIÓN='$sec', NOMBREARTÍCULO='$nom', PRECIO='$pre', FECHA='$fec', IMPORTADO='$imp', PAÍSDEORIGEN='$p_orig' WHERE CÓDIGOARTÍCULO='$cod'";

    $resultados=mysqli_query($conexion,$consulta);
    if($resultados==false){
        echo "Error en la consulta";
    }else{
        echo "Registro actualizado correctamente<br><br>";
        echo "<table><tr><td>$cod</td></tr>";
        echo "<tr><td>$sec</td></tr>";
        echo "<tr><td>$nom</td></tr>";
        echo "<tr><td>$pre</td></tr>";
        echo "<tr><td>$fec</td></tr>";
        echo "<tr><td>$imp</td></tr>";
        echo "<tr><td>$p_orig</td></tr></table>";
    } 


    mysqli_close($conexion);


?>



</body>
</html>