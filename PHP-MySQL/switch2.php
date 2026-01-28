<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    /*$valor = '2'; // String '2'

    // Con Switch (comparación flexible)
    switch ($valor) {        
        case 2:
            echo "Número 2"; //Esto se ejecuta, aunque $valor es un string

    }*/
    $estado = '3';
    $resultado = match ($estado) {
        1 => "pendiente", 
        2 => "en proceso",
        3 => "completado",
        
    };
    echo $resultado

    ?>
</body>
</html>