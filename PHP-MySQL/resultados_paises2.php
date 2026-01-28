<!doctype html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Documento sin titulo </title>
</head>

<body>
    <?php
    $pais = $_GET["buscar"];
    require ("datos_conexion2.php");
    $conexion = mysqli_connect($db_host, $db_usuario, $db_contra);
    if (mysqli_connect_errno()) {
        echo "Fallo al conectar con la BBDD";
        exit();
    }
    mysqli_select_db($conexion, $db_nombrebd) or die ("No se encuentra la BBDD");
    mysqli_set_charset($conexion, "utf8");

    $sql = "SELECT CÓDIGOARTÍCULO, SECCIÓN, PRECIO, PAÍSDEORIGEN FROM PRODUCTOS WHERE PAÍSDEORIGEN= ?";

    $resultado = mysqli_prepare($conexion, $sql);

    $ok = mysqli_stmt_bind_param($resultado, "s", $pais);

    $ok = mysqli_stmt_execute($resultado);
    if ($ok == false) {
        echo "Error en la consulta";
    } else {
        $ok = mysqli_stmt_bind_result($resultado, $codigo, $seccion, $precio, $paisdeorigen);
            echo "Artículos encontrados: <br><br>";
            while (mysqli_stmt_fetch($resultado)) {
                echo $codigo . "" . $seccion . "" . $precio . "" . $paisdeorigen . "<br>";
               
            }
        }
    mysqli_stmt_close($resultado);

    ?>

</body>
</html>