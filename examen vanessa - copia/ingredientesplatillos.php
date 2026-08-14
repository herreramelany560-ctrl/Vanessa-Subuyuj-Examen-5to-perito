<?php
require 'cn.php';

$ingredienteplatillo_id = $_POST['id_ingredienteplatillo'];
$platillo_id  = $_POST['id_de_platillo'];
$ingrediente_id = $_POST['id_ingrediente'];
$descripcion = $_POST['descripcion_ingrediente'];

$sql = "INSERT INTO ingredientes_platillos(ingredienteplatillo_id,platillo_id,ingrediente_id,descripcion) VALUES('$ingredienteplatillo_id','$platillo_id','$ingrediente_id','$descripcion')";

if(mysqli_query($cn,$sql)){
    echo "Cocineroplatillo agreagado correctamente";
}
else{
    echo "ERROR AL REGISTRAR:" .
mysqli_error($cn);
}
?>

<a href="index.html">Regresar</a>