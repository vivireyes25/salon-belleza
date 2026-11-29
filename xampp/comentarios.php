<?php
$conexion = new mysqli("localhost", "root", "", "comentarios");
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
if($_SERVER['REQUEST_METHOD'] == "POST") {
    $nombre = $_POST['nombre'];
    $calificacion= $_POST['calificacion'];
    $comentario = $_POST['comentario'];
    
    $sql = "INSERT INTO comentarios (nombre, calificacion, comentario) 
    VALUES ('$nombre', '$calificacion', '$comentario')"; 
    
    if ($conexion->query($sql) === TRUE) {
        echo "Comentario agregado exitosamente.";
    } else {
        echo "Error: " . $sql . "<br>" . $conexion->error;
    }
}
$conexion->close();
?>