<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <h1>Operadores de comparación</h1>

    <form action="validacion.php" method="post" name="datos_usuario" id="datos_usuario">
        <table width="15%" align="center">
            <tr>
                <td>Nombre:</td>
                <td><input type="text" name="nombre_usuario" id="nombre_usuario"></td>
            </tr>
            <tr>
                <td>Edad:</td>
                <td><label for="edad_usuario"></label></td>
                <td><input type="number" name="edad_usuario" id="contra_usuario"></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
        </tr>
            <tr>
                <td colspan="2" align="center"><input type="submit" name="edad_usuario" id="enviando" value="Enviar"></td>
            </tr>
        </table>
</form>

<style>
    <?php 
    if (isset($_POST['enviando'])) {
        $edad=$_POST['edad_usuario'];
        $nombre=$_POST["nombre_usuario"];
        switch (true):
            case $edad <= 18:
                echo "Eres menor de edad";
                break;
            case $edad <= 40:
                echo "Eres joven";
                break;
            case $edad <= 65:
                echo "Eres maduro";
                break;
            default:
                echo "Cu&iacute;date";   

        endswitch;



        /*if ($edad < 18) {
            echo "Eres menor de edad";
        } elseif ($edad <= 40) {
            echo "Eres joven";
        } elseif ($edad <= 65) {
            echo "Eres maduro";
        } else {
            echo "Cu&iacute;date";

        }*/
    }
    
    
    ?>
</body>
</html>