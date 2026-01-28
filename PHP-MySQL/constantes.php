<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
<?php 
class Datos {
    const NOMBRE = "Jose";
    const EDAD = 20;
    const GENERO = "masculino";
}

define("AUTOR", "Patricia");

echo "El autor es: " . Datos::NOMBRE;

?>
</body>
</html>