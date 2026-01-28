<!doctype html>
<html>
<head>
<meta charset="utf-8"> 
<title>Documento sin título</title>
</head>
<body>
<?php

   setcookie("nombre_usuario", "Juan", time() - 1); // Destruye la cookie de la página en inglés

    echo "Cookie destruida";

?>
</body>
</html>