<?php
require 'cn.php';

$especialidad_id = $_POST['id_especialidad'];
$nombre  = $_POST['nombre_especialidad'];
$descripcion = $_POST['descripcion_especialidad'];

$sql = "INSERT INTO especialidad(especialidad_id,nombre,descripcion) VALUES('$especialidad_id','$nombre','$descripcion')";

if(mysqli_query($cn,$sql)){
    echo "Especialidad agreagada correctamente";
}
else{
    echo "ERROR AL REGISTRAR:" .
mysqli_error($cn);
}
?>

<a href="index.html">Regresar</a>