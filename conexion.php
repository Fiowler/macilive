<?php
$host = "sql306.infinityfree.com";
$usuario = "if0_40193195";
$clave ="dnDlOs8i43";
$base_datos = "if0_40193195_maci";

$conexion = new mysqli($host,$usuario,$clave,$base_datos);

if ($conexion->connect_error){
    die("Error de conexion" . $conexion->connect_error);
}
?>