<?php
require 'cn.php';

$ingrediente_id = $_POST['id_ingrediente'];
$nombre  = $_POST['nombre_ingrediente'];
$precio = $_POST['precio_ingrediente'];
$fecha_vencimiento = $_POST['vencimiento_ingrediente'];

$sql = "INSERT INTO ingredeintes(ingrediente_id,nombre,precio,fecha_vencimiento) VALUES('$ingrediente_id','$nombre','$precio','$fecha_vencimiento')";

if(mysqli_query($cn,$sql)){
    echo "Cocineroplatillo agreagado correctamente";
}
else{
    echo "ERROR AL REGISTRAR:" .
mysqli_error($cn);
}
?>

<a href="index.html">Regresar</a>