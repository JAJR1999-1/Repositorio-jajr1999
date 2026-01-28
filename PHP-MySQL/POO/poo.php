<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <?php 
    include ("poovehiculo.php");


    $mazda = new Coche();
    $pegaso = new Camion();

    echo "El mazda tiene " . $mazda->ruedas . " ruedas<br>";
    echo "El pegaso tiene " . $pegaso->ruedas . " ruedas<br>";


    ?>
</body>
</html>