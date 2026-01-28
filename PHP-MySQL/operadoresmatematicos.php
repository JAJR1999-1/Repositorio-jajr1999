<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <p>&nbsp;</p>
    <form name="form1" method="post" action="">
        <p>
            <label for="num1"></label>
            <input type="text" name="num1" id="num1">
            <label for="num2"></label>
            <input type="text" name="num2" id="num2">
            <label for="operación"></label>
            <select name="operación" id="operación">
                <option value="suma">Suma</option>
                <option value="resta">Resta</option>
                <option value="multiplicación">Multiplicación</option>
                <option value="división">División</option>
                <option value="módulo">Módulo</option>
            </select>
        </p>
        <p>
            <input type="submit" name="button" id="button" value="Enviar" onClick="prueba()">
        </p>
    </form>
       <p>&nbsp;</p>
    <?php
if (isset ($_POST['button'])) {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operación = $_POST['operación'];

    if(!strcmp ("suma", $operación)) {
       echo "El resultado es:" . ($num1 + $num2);
    }

     if(!strcmp ("resta", $operación)) {
        echo "El resultado es:" . ($num1 - $num2);
    }


     if(!strcmp ("multiplicación", $operación)) {
        echo "El resultado es:" . ($num1 * $num2);
    }

     if(!strcmp ("división", $operación)) {
        echo "El resultado es:" . ($num1 / $num2);
    }

    if(!strcmp ("módulo", $operación)) {
        echo "El resultado es:" . ($num1 % $num2);
    }
    }
    ?>

</body>
</html>