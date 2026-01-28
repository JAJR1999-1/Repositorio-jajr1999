<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <?php 
   function cambia_mayus (&$param){
       $param = strtolower($param);
       $param=ucwords($param);
       return $param;
   }
$cadena="hOlA mUnDo";
echo cambia_mayus($cadena) . "<br>";
echo $cadena;


   ?>
</body>
</html>