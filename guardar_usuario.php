<?php
include("conexion.php");

// Recibir datos del formulario
$cedula   = $_POST['cedula'];
$nombre   = $_POST['nombre'];
$email    = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$rol      = $_POST['rol'];

// Insertar en la tabla
$sql = "INSERT INTO usuarios (cedula, nombre, email, password, rol) 
        VALUES ('$cedula', '$nombre', '$email', '$password', '$rol')";

if ($conn->query($sql) === TRUE) {
    echo "✅ Usuario creado con éxito <br><a href='crear_usuario.php'>Volver</a>";
} else {
    echo "❌ Error: " . $conn->error;
}
?>
