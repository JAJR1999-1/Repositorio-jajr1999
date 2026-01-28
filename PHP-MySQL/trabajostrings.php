<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <style>
    .resaltar {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
</body>
<?php
$variable1="CASA";
$variable2="CASA";

$resultado = strcmp($variable1, $variable2); //Devuelve 1 si no son iguales, 0 si son iguales

if ($resultado) {
    echo "No coinciden";
}else {
    echo "Coinciden";
}

?>
</body>
</html>