<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <?php 
    function frase_mayusculas($frase, $conversion=true) {
   
        $frase = strtolower($frase);
        if ($conversion == true) {
            $resultado = ucwords($frase);
            
        } else {
            $resultado = strtoupper($frase);
            }
            return $resultado;
    }
    echo (frase_mayusculas("esto es una prueba", false));
    ?>
</body>
</html>