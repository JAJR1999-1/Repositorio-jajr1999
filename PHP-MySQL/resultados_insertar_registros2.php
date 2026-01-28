<!doctype html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Documento sin titulo </title>
</head>

<body>
    <?php
    $c_art = $_GET["c_art"];
    $sec = $_GET["sec"];
    $n_art= $_GET["n_art"];
    $pre = $_GET["pre"];
    $fec = $_GET["fec"];
    $imp = $_GET["imp"];
    $p_ori = $_GET["p_ori"];
   
    require ("datos_conexion2.php");
    $conexion = mysqli_connect($db_host, $db_usuario, $db_contra);
    if (mysqli_connect_errno()) {
        echo "Fallo al conectar con la BBDD";
        exit();
    }
    mysqli_select_db($conexion, $db_nombrebd) or die ("No se encuentra la BBDD");
    mysqli_set_charset($conexion, "utf8");

    $sql = "INSERT INTO PRODUCTOS (CÓDIGOARTÍCULO, SECCIÓN, NOMBREARTÍCULO, PRECIO, FECHA, IMPORTADO, PAÍSDEORIGEN) VALUES (?,?,?,?,?,?,?)";

    $resultado = mysqli_prepare($conexion, $sql);

    $ok = mysqli_stmt_bind_param($resultado, "sssssss", $c_art, $sec, $n_art, $pre, $fec, $imp, $p_ori);
    $ok = mysqli_stmt_execute($resultado);
    if ($ok == false) {
        echo "Error en la consulta";
    } else {
        //$ok = mysqli_stmt_bind_result($resultado, $codigo, $seccion, $precio, $paisdeorigen);
            echo "Agregado nuevo registro";
            //while (mysqli_stmt_fetch($resultado)) {
                //echo $codigo . "" . $seccion . "" . $precio . "" . $paisdeorigen . "<br>";
               
            }//
        
    mysqli_stmt_close($resultado);

    ?>

</body>
</html>