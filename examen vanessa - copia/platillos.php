<?php
require 'cn.php';

$platillo_id = $_POST['id_platillo'];
$nombre  = $_POST['nombre_platillo'];
$precio  = $_POST['precio_platillo'];
$descripcion = $_POST['descripcion_platillo'];

$sql = "INSERT INTO platillos(platillo_id,nombre,precio,descripcion) VALUES('$platillo_id','$nombre',$precio,'$descripcion')";

if(mysqli_query($cn,$sql)){
    echo "platillo agreagado correctamente";
}
else{
    echo "ERROR AL REGISTRAR:" .
mysqli_error($cn);
}
?>

<a href="index.html">Regresar</a>