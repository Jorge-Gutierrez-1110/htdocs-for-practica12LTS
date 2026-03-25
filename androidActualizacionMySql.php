<?php
$conexion = mysqli_connect('localhost','root','');
if(!$conexion){ die('Conexion fallida'); }

mysqli_select_db($conexion, "agenda");
mysqli_set_charset($conexion, "utf8mb4");

$id = isset($_GET['idContacto']) ? intval($_GET['idContacto']) : 0;
$nombre = $_GET['nombre'] ?? '';
$apellidos = $_GET['apellidos'] ?? '';
$telefono = $_GET['telefono'] ?? '';
$email = $_GET['email'] ?? '';

if ($id > 0) {
    $sql = "UPDATE contactos
            SET Nombre='$nombre', Apellidos='$apellidos', Telefono='$telefono', Email='$email'
            WHERE idContacto=$id";
} else {
    $sql = "UPDATE contactos
            SET Telefono='$telefono', Email='$email'
            WHERE Nombre='$nombre' AND Apellidos='$apellidos'
            LIMIT 1";
}

mysqli_query($conexion, $sql) or die(mysqli_error($conexion));
echo mysqli_affected_rows($conexion);
mysqli_close($conexion);
?>
