<?php
    if (isset($_GET["enviando"])) {
        $usuario = $_GET["usu"];
        $password = $_GET["con"];
        $perfil = $_GET["perfil"];

        require ("datos_conexion.php");
        $conexion = mysqli_connect($db_host, $db_usuario, $db_contra, $db_nombre);

        if(mysqli_connect_errno()){
            echo "Fallo al conectar: " . mysqli_connect_error();
            exit();
        }

        mysqli_set_charset($conexion, "utf8");

        $sql = "INSERT INTO PERFILUSUARIOS (USUARIO, PASSWORD, PERFIL) VALUES (?, ?, ?)";
        $resultado = mysqli_prepare($conexion, $sql);
        
        if ($resultado) {
            mysqli_stmt_bind_param($resultado, 'sss', $usuario, $password, $perfil);
            if(mysqli_stmt_execute($resultado)){
                echo "<h2>Registro guardado con éxito</h2>";
                echo "Bienvenido, " . $usuario . ". <a href='formulario_login.php'>Loguearse</a>";
            } else {
                echo "Error al ejecutar: " . mysqli_stmt_error($resultado);
            }
            mysqli_stmt_close($resultado);
        }
        mysqli_close($conexion);
    } else {
        echo "Acceso denegado.";
    }
?>