<?php
// 1. Iniciar la sesión para guardar datos del profesor y clase
session_start();

// 2. Incluir la conexión a la base de datos
require_once 'conexion.php'; 

// 3. Obtener los datos del formulario (POST)
$usuario = isset($_POST['user']) ? $conn->real_escape_string($_POST['user']) : '';
$codigo_clase = isset($_POST['pass']) ? $_POST['pass'] : ''; // Usaremos el código en texto plano por simplicidad

// ******************************************************************************
// IMPORTANTE: DEBES TENER UNA TABLA DE PROFESORES/CLASES PARA VALIDAR
// Suponiendo que tienes una tabla 'clases' con columnas 'profesor_nombre' y 'codigo_acceso'
// ******************************************************************************

// 4. Consulta SQL para verificar el profesor y el código de clase
$sql = "SELECT clase_id, profesor_nombre, codigo_acceso 
        FROM clases 
        WHERE profesor_nombre = '$usuario' AND codigo_acceso = '$codigo_clase'";
        
$result = $conn->query($sql);

if ($result && $result->num_rows == 1) {
    // Éxito: Credenciales correctas
    $clase = $result->fetch_assoc();
    
    // Guardar información en la sesión para usarla en la lista de asistencia
    $_SESSION['profesor'] = $clase['profesor_nombre'];
    $_SESSION['clase_id'] = $clase['clase_id'];
    $_SESSION['loggedin'] = true;
    
    // 5. Redirigir al profesor a la lista de alumnos
    header("Location: lista_alumnos.php");
    exit();
    
} else {
    // Fallo: Credenciales incorrectas
    
    // Mostrar un mensaje de error y redirigir de vuelta al login
    $_SESSION['error_login'] = "Usuario o Código de Clase incorrectos. Inténtelo de nuevo.";
    header("Location: index.html");
    exit();
}

$conn->close();
?>