<?php
//-----------------------Paginación--------------------

  require_once("conexión.php");

  $base=Conectar::conexion();

  $tamagno_paginas=3;
    if (isset ($_GET["pagina"])){
            
        if ($_GET["pagina"]==1){

        header ("Location:index_datos_usuarios2.php");

    }else{
      $pagina=$_GET["pagina"];

    }
     }else{

      $pagina=1;

      }

$empezar_desde=($pagina-1)*$tamagno_paginas;

$sql_total = "SELECT * FROM datos_usuarios";

$resultado = $base->prepare($sql_total);

$resultado->execute(array());

$num_filas=$resultado->rowCount();

$total_paginas=ceil ($num_filas/$tamagno_paginas);

//---------------------------------------------------


?>