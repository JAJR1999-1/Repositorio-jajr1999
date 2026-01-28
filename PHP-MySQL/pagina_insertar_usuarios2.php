<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Procesando Registro</title>
</head>

<body>

<?php
if (isset($_POST["usuario"]) && isset($_POST["contraseña"])) {

    // 1. Las variables se definen AQUI, dentro del if.
    $usuario = $_POST["usuario"];
    $contrasenia = $_POST["contraseña"];

	$pass_cifrado= password_hash($contrasenia, PASSWORD_DEFAULT, array("cost"=>12));
    
    // **TODO EL CÓDIGO DE BASE DE DATOS DEBE IR DENTRO DE ESTE BLOQUE**
    try{

        $base=new PDO('mysql:host=localhost; dbname=usuarios', 'root', '');
        
        $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $base->exec("SET CHARACTER SET utf8");       
        
        
        $sql="INSERT INTO usuarios_pass (USUARIOS, PASSWORD) VALUES (:usu, :contra)";
        
        $resultado=$base->prepare($sql);         
        
        
        // 2. Aquí se usan $usuario y $contrasenia, y como estamos dentro del if, están definidas.
        $resultado->execute(array(":usu"=>$usuario, ":contra"=>$pass_cifrado));         
        
        
        echo "Registro insertado con éxito para el usuario: " . htmlspecialchars($usuario);
        
        $resultado->closeCursor();

    }catch(Exception $e){             
        
        echo "Hubo un error en el registro.";
        echo "<br>Mensaje de error: " . $e->getMessage();
        echo "<br>Línea del error: " . $e->getLine(); // Probablemente esta sea la línea 44 que veías si el error era de SQL
        
    }finally{
        // Esto es opcional, ya que la conexión se cierra automáticamente
        // cuando el script termina, pero ayuda a liberar recursos.
        $base=null; 
    }
    
} else {
    // Este mensaje solo aparece si accedes a la página directamente
    echo "Esperando el envío del formulario...";
}

?>
</body>
</html>