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

    $consulta="DELETE FROM PRODUCTOS WHERE CÓDIGOARTÍCULO='$cod'";
    
    $resultados=mysqli_query($conexion,$consulta);

    if($resultados==false){
        echo "Error en la consulta";
    }else
        //echo "Registro eliminado correctamente<br><br>";

        //echo mysqli_affected_rows($conexion)." Registros eliminados";

        if(mysqli_affected_rows($conexion)==0){
            echo "No se ha encontrado ningún registro con ese código de artículo";
    }else{
        echo "Se han eliminado " . mysqli_affected_rows($conexion). " registro(s)";
    }

    mysqli_close($conexion);


?>



</body>
</html>