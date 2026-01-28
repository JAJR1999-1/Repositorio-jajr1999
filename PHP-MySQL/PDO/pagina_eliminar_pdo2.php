<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>

<body>
<?php

    $busqueda_cart = $_POST['c_art'] ?? '';

    

    try {
        $base=new PDO('mysql:host=localhost; dbname=usuarios', 'root', '');

        $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $base->exec("SET CHARACTER SET utf8");

        //$sql="SELECT NOMBREARTÍCULO, SECCIÓN, PRECIO, PAÍSDEORIGEN FROM PRODUCTOS WHERE SECCIÓN= :seccion AND PAÍSDEORIGEN= :p_orig";

        $sql="DELETE FROM PRODUCTOS WHERE CÓDIGOARTÍCULO = :c_art";
    
        $resultado=$base->prepare($sql);

        $resultado->execute(array(':c_art' => $busqueda_cart));
        
        /*while ($registro=$resultado->fetch(PDO::FETCH_ASSOC)) {
            echo "Nombre Artículo: " . $registro['NOMBREARTÍCULO'] . " Sección: " . $registro['SECCIÓN'] . " Precio: " . $registro['PRECIO'] . " País de Origen: " . $registro['PAÍSDEORIGEN'] . "<br/>";
        }*/
        echo "Registro eliminado";

        $resultado->closeCursor();

    }catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }finally {
        $base=null;
    }




?>
</body>
</html>