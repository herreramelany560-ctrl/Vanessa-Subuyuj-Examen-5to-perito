<?php
require 'cn.php';

$cocineroplatillo_id = $_POST['id_cocineroplatillo'];
$cocinero_id  = $_POST['id_cocinero'];
$platillo_id = $_POST['id_de_platillo'];
$descripcion = $_POST['descripcion_cocineroplatillo'];

$sql = "INSERT INTO cocineroplatillo(cocineroplatillo_id,cocinero_id,platillo_id,descripcion) VALUES('$cocineroplatillo_id','$cocinero_id','$platillo_id','$descripcion')";

if(mysqli_query($cn,$sql)){
    echo "Cocineroplatillo agreagado correctamente";
}
else{
    echo "ERROR AL REGISTRAR:" .
mysqli_error($cn);
}
?>

<a href="index.html">Regresar</a>