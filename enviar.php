<?php
include("conexion.php");
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nombre = $conexion->real_escape_string($_POST["nombre"]);
    $email = $conexion->real_escape_string($_POST["email"]);
    $mensaje = $conexion->real_escape_string($_POST["mensaje"]);
    $sql ="INSERT INTO mensajes (nombre,email,mensaje) values ('$nombre','$email','$mensaje')";
    if($conexion->query($sql)=== TRUE){
        echo "<script>alert('mensaje enviado')</script>";
    }else{
        echo "<script>alert('error al guardar el mensaje')</script>";
    }
    $conexion->close();
}
?>