<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <?php
    $var1=true;
    $var2=false;
    $resultado = $var1 && $var2; // resultado será false porque ambos deben ser true para que el resultado sea true

    if ($resultado == true) {
        echo "El resultado es correcto.";
    } else {
        echo "El resultado es incorrecto.";
    }

    ?>
</body>
</html>