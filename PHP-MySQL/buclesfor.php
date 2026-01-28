<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <?php 
    for ($i=10;$i>=-10;$i--) {
       if ($i==0) {
        echo "División por 0 no es posible <br>";
    continue;
       }
       echo  "9 / $i = " . (9 / $i) . "<br>";
       
    }
    echo "Hemos salido del bucle";

    ?></body>
</html>