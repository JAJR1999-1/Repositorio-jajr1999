<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Comprobación de Acceso</title>
</head>

<body>

<?php

if (isset($_POST["enviar"])) {
    
    try{
    
        $login = $_POST["login"]; 
        $password = $_POST["password"]; 
        
        $contador = 0;
        
        // 2. Conexión a la base de datos (PDO)
        $base = new PDO("mysql:host=localhost; dbname=usuarios" , "root", "");
        
        $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        $sql = "SELECT * FROM usuarios_pass WHERE USUARIOS= :login";
        
        $resultado = $base->prepare($sql);     
            
        // 3. Ejecución de la consulta preparada
        $resultado->execute(array(":login" => $login));
            
        while($registro = $resultado->fetch(PDO::FETCH_ASSOC)){      
                
            // 4. Verificación de la contraseña (usando password_verify, asumiendo que las contraseñas están hasheadas)
            if(password_verify($password, $registro['PASSWORD'])){
                    
                $contador++;
            }
                
        }
            
        // 5. Resultado del login
        if($contador > 0){
            
            echo "<h2>✅ Acceso concedido. Usuario registrado.</h2>";         
        } else {

            echo "<h2>❌ Acceso denegado. Usuario o contraseña incorrectos.</h2>";
        }
            
        $resultado->closeCursor();

        
    } catch(Exception $e){
        
        die("Error en la base de datos: " . $e->getMessage());
        
    }

} else {
    // Mensaje si se accede directamente a este script sin enviar el formulario
    echo "<h2>⚠️ Error: Acceso denegado. Por favor, ingrese sus credenciales desde el formulario.</h2>";
}

?>
</body>
</html>