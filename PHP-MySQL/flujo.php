<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>

<?php
   function dameDatos (){
        echo "Este es el mensaje del interior de la función <br>";

};
?>
    <?php 
    echo "Este es el primer mensaje <br>";

    include ("proporcionadatos.php"); 
   

    echo "Este es el segundo mensaje <br>";       
    
    ?>
</body>
</html>