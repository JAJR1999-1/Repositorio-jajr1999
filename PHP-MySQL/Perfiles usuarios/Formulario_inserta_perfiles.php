<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registro de Perfiles</title>
</head>
<body>
    <h2>Formulario de Registro</h2>
    <form action="insertar_registros_perfiles.php" method="get">
        <p>
            <label>Usuario: <input type="text" name="usu"></label><br>
            <label>Contraseña: <input type="password" name="con"></label>
        </p>
        <p>Perfil: 
            <select name="perfil">
                <option value="administrador">administrador</option>
                <option value="usuario">usuario</option>
            </select>
        </p>
        <p>
            <input type="submit" name="enviando" value="Registro">
        </p>
    </form>
</body>
</html>