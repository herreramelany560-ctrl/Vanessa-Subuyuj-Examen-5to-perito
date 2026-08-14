<?php
include 'cn.php';

$cocinero_id = $_POST['id_cocinero'];
$nombre = $_POST['nombre_cocinero'];
$apellido = $_POST['apellido_cocinero'];
$telefono = $_POST['telefono_cocinero'];
$direccion = $_POST['direccion_cocinero'];
$correo_electronico = $_POST['correo_cocinero'];
$especialidad_id = $_POST['id_especialidad'];

$sql = "INSERT INTO cocineros(cocinero_id,nombre,apellido,telefono,direccion,correo_electronico,especialidad_id) VALUES('$cocinero_id','$nombre','$apellido','$telefono','$direccion','$correo_electronico','$especialidad_id')";

if(mysqli_query($cn,$sql)){
    echo "cocinero agreagado correctamente";
}
else{
    echo "ERROR AL REGISTRAR:" .
mysqli_error($cn);
}

?>

<a href="index.html">Regresar</a>