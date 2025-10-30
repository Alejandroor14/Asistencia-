<?php
// conexion
require_once 'conexion.php'; 

// Inicializa la variable $mensaje.
$mensaje = ""; 

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// 3. PROCESAR EL FORMULARIO AL RECIBIR DATOS POR POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recoger y sanitizar los datos del formulario
    $nombre_clase = $_POST['nombre_clase'] ?? '';
    $codigo_asignatura = $_POST['codigo_asignatura'] ?? '';
    $profesor_nombre = $_POST['profesor_nombre'] ?? '';
    
    // 💡 NOTA: No se usa 'clase_id' ya que es autoincremental en tu tabla

    if (empty($nombre_clase) || empty($codigo_asignatura) || empty($profesor_nombre)) {
         $mensaje = "<div class='alert alert-warning'>  Error de validación: Todos los campos son requeridos.</div>";
    } else {
        
        // 1. Prepara la consulta SQL para insertar en la tabla 'clases'
        $sql_insert = "INSERT INTO clases (nombre_clase, codigo_asignatura, profesor_nombre) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql_insert);

        if ($stmt) {
           
            // 2. Vincula los parámetros: 's' para string
            $stmt->bind_param("sss", $nombre_clase, $codigo_asignatura, $profesor_nombre);
            
            if ($stmt->execute()) {
                $mensaje = "<div class='alert alert-success'> ✅ Clase y Profesor registrados correctamente.</div>";
                // Limpiar campos después de un registro exitoso (opcional, pero útil)
                $nombre_clase = $codigo_asignatura = $profesor_nombre = ''; 
            } else {
            
                $mensaje = "<div class='alert alert-danger'> ❌ Error al registrar: " . $stmt->error . "</div>";
            }
            $stmt->close();
        } else {
            $mensaje = "<div class='alert alert-danger'> ❌ Error en la preparación de la consulta: " . $conn->error . "</div>";
        }
    }
}

// Cerramos la conexión después de todas las operaciones de DB
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Clase y Profesor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Registrar Nueva Clase y Profesor</h2>
        
        <?php echo $mensaje; // Muestra el mensaje de éxito o error ?>
        
        <form method="POST" action="agregar_clase.php" class="col-md-6 mx-auto">
            
            <div class="mb-3">
                <label for="nombre_clase" class="form-label">Nombre de la Clase/Materia</label>
                <input type="text" class="form-control" id="nombre_clase" name="nombre_clase" value="<?php echo htmlspecialchars($nombre_clase ?? ''); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="codigo_asignatura" class="form-label">Código de Asignatura</label>
                <input type="text" class="form-control" id="codigo_asignatura" name="codigo_asignatura" value="<?php echo htmlspecialchars($codigo_asignatura ?? ''); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="profesor_nombre" class="form-label">Nombre del Profesor</label>
                <input type="text" class="form-control" id="profesor_nombre" name="profesor_nombre" value="<?php echo htmlspecialchars($profesor_nombre ?? ''); ?>" required>
            </div>
            
            <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="btn btn-success btn-lg">
                    Registrar Clase
                </button>
                <a href="index.html" class="btn btn-secondary btn-lg">
                    Volver al Inicio
                </a>
            </div>
            
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>