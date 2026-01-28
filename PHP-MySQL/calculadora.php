<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
<style>
    . resultado {
        color: red;
        font-weight: bold;
        font-size: 32px;
    }
<?php
if (isset ($_POST['button'])) {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operación = $_POST['operación'];

    calcular ($operación);

    }

    function calcular ($calculo) {
    if(!strcmp ("suma", $calculo)) {
         global $num1, $num2;
         $resultado = $num1 + $num2;
       echo "<p class='resultado'>El resultado es: $resuultado </p>";
    }

     if(!strcmp ("resta", $calculo)) {
         global $num1, $num2;
         $resultado = $num1 - $num2;
        echo "<p class='resultado'>El resultado es: $resultado </p>";
    }

     if(!strcmp ("multiplicación", $calculo)) {
         global $num1, $num2;
         $resultado = $num1 * $num2;
        echo "<p class='resultado'>El resultado es: $resultado </p>";
    }

     if(!strcmp ("división", $calculo)) {
         global $num1, $num2;
         $resultado = $num1 / $num2;
        echo "<p class='resultado'>El resultado es: $resultado </p>";
    }

    if(!strcmp ("módulo", $calculo)) {
         global $num1, $num2;
         $resultado = $num1 % $num2;
        echo "<p class='resultado'>El resultado es: $resultado </p>";
    }
    }

?>
</body>
</html>