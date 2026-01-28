<?php 
    // 1. Llamada al modelo (correcta si se ejecuta desde el index raíz)
    require_once("Modelo/personas_modelo.php");

    $personas = new Personas_modelo();

    $matrizPersonas = $personas->get_personas();

    // 2. CORRECCIÓN: El archivo se llama productos_view.php, no index_mvc.php
    require_once("Vista/personas_view.php"); 
?>
