<body>
    <?php
        $busqueda = $_GET['buscar'];
        require ("datos_conexion.php");
        $conexion = mysqli_connect($db_host, $db_usuario, $db_contra);

        if (mysqli_connect_errno()) {
            echo "Fallo al conectar con la BBDD";
            exit();
        }

        mysqli_select_db($conexion, $db_nombre) or die("No se encuentra la BBDD");
        mysqli_set_charset($conexion, "utf8");

       // $consulta = "SELECT * FROM ARTICULOS WHERE NOMBREARTICULO LIKE '%$busqueda%'";
       $consulta = "SELECT * FROM PRODUCTOS WHERE NOMBREARTICULO LIKE '%$busqueda%'";

       echo "$consulta<br><br>"; 


        $resultados = mysqli_query($conexion, $consulta);

        while ($fila = mysqli_fetch_array($resultados, MYSQLI_ASSOC)) {
            echo "<table><tr><td>";
            echo $fila['CÓDIGOARTÍCULO'] . "</td><td>";
            echo $fila['NOMBREARTICULO'] . "</td><td>";
            echo $fila['SECCIÓN'] . "</td><td>";
            echo $fila['PRECIO'] . "</td><td>";
            echo $fila['FECHA'] . "</td><td>";
            echo $fila['IMPORTADO'] . "</td><td>";
            echo $fila['PAÍSDEORIGEN'] . "</td></tr></table><br>";
        }

        echo "<br>";
        mysqli_close($conexion);