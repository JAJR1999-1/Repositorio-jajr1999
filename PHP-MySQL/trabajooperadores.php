<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <style>
        h1 (
            text-align: center;
        )

        table (
            background-color: #FFC;
            padding: 5px;
            border: #666 5 px solid;
        )

        .no_validado (
            front-size: 18px;
            color: #F00;
            front-weigth: bold;
        )
        .validado (
            front-size: 18px;
            color: #0C3;
            front-weigth: bold;
        )

    </style>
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
                <td><input type="number" name="edad_usuario" id="edad_usuario"></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
        </tr>
            <tr>
                <td colspan="2" align="center"><input type="submit" name="enviando" id="enviando" value="Enviar"></td>
            </tr>
        </table>
</form>


<?php
if(isset($_POST['enviando'])) {
    $usuario = $_POST['nombre_usuario'];
    $edad = $_POST['edad_usuario'];

    if ($usuario == "Jose" && $edad >= 18) {
        echo "<p class='validado'>Puedes entrar</p>";
    } else {
        echo "<p class='no_validado'>No puedes entrar</p>";
    }
}


?>

</body>
</html>