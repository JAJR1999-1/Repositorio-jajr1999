<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>

<body>

<?php
    session_start();

    if (!isset($_SESSION["usuario"])) {
        header("location:login2.php");
    
    }

?>

<h1>Bienvenidos Usuarios</h1>
<?php
    echo "Usuario: " . $_SESSION["usuario"] . "<br><br>";


?>


<p>Esto es información solo para usuarios registrados</p>
<p><a href="usuarios_registrados.php">Volver</a></p>
<p><a href="cierre2.php">Cierra sesión</a></p>
</body>
</html>