<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Documento sin título</title>
<link rel="stylesheet" type="text/css" href="hoja.css">
</head>

<body>

<h1>ACTUALIZAR</h1>

<?php
include("conexion_usuario2.php");
if (isset($_GET["Id"])) {
    $Id = $_GET["Id"];
    $nom = $_GET["nom"];
    $ape = $_GET["ape"];
    $dir = $_GET["dir"];
} else {
    $Id = $_POST["id"] ?? "";
    $nom = $_POST["nom"] ?? ""; 
    $ape = $_POST["ape"] ?? "";
    $dir = $_POST["dir"] ?? "";
    $sql = "UPDATE datos_usuarios SET Nombre=:nom, Apellido=:ape, Direccion=:dir WHERE Id=:id";
    $resultado = $base->prepare($sql);
    $resultado->execute(array(":id" => $Id, ":nom" => $nom, ":ape" => $ape, ":dir" => $dir));
    header("Location: index_datos_usuarios2.php");
}



if (isset($_POST["bot_actualizar"])) {
    include("conexion_usuario2.php");
    }
?>

<p>
 
</p>
<p>&nbsp;</p>
<form name="form1" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
 <table width="25%" border="0" align="center">
 <tr>
 <td></td>
 <td><label for="id"></label>
 <input type="hidden" name="id" id="id" value="<?php echo htmlspecialchars($Id); ?>">
 <span>ID: <?php echo htmlspecialchars($Id); ?></span>
      </td>
 </tr>
 <tr>
 <td>Nombre</td>
 <td><label for="nom"></label>
 <input type="text" name="nom" id="nom" value="<?php echo htmlspecialchars($nom); ?>"></td>
 </tr>
 <tr>
 <td>Apellido</td>
 <td><label for="ape"></label>
 <input type="text" name="ape" id="ape" value="<?php echo htmlspecialchars($ape); ?>"></td>
 </tr>
 <tr>
 <td>Dirección</td>
 <td><label for="dir"></label>
 <input type="text" name="dir" id="dir" value="<?php echo htmlspecialchars($dir); ?>"></td>
 </tr>
 <tr>
 <td colspan="2"><input type="submit" name="bot_actualizar" id="bot_actualizar" value="Actualizar"></td>
 </tr>
 </table>
</form>
<p>&nbsp;</p>
</body>
</html>