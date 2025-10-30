<?php
// conexion
require_once 'conexion.php'; 

// 🎯 SOLUCIÓN: Inicializa la variable $mensaje con un valor vacío.
$mensaje = ""; 

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}


$sql_clases = "SELECT clase_id, nombre_clase FROM clases ORDER BY nombre_clase";
$res_clases = $conn->query($sql_clases);

// 3. PROCESAR EL FORMULARIO AL RECIBIR DATOS POR POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recoger y sanitizar los datos del formulario
    $matricula = $_POST['matricula'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $apellido_paterno = $_POST['apellido_paterno'] ?? '';
    $apellido_materno = $_POST['apellido_materno'] ?? '';
    $clase_id = $_POST['clase_id'] ?? null; // Recibimos el ID de la clase seleccionada
    
    if (empty($clase_id)) {
         $mensaje = "<div class='alert alert-warning'>  Error de validación Debes seleccionar una clase</div>";
    } else {

        
        $sql_insert = "INSERT INTO alumnos (matricula, Nombre, apellido_paterno, apellido_materno, clase_id) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql_insert);

        if ($stmt) {
           
            $stmt->bind_param("ssssi", $matricula, $nombre, $apellido_paterno, $apellido_materno, $clase_id);
            
            if ($stmt->execute()) {
                $mensaje = "<div class='alert alert-success'> Alumno registrado</div>";
            } else {
            
                $mensaje = "<div class='alert alert-danger'> Error al registrar " . $stmt->error . "</div>";
            }
            $stmt->close();
        } else {
            $mensaje = "<div class='alert alert-danger'> Error en la preparación de la consulta: " . $conn->error . "</div>";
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
    <title>Registrar Nuevo Alumno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Registrar Nuevo Alumno</h2>
        
        <?php echo $mensaje; // Muestra el mensaje de éxito o error ?>
        
        <form method="POST" action="agregar_alumno.php" class="col-md-6 mx-auto">
            
            <div class="mb-3">
                <label for="matricula" class="form-label">Matrícula</label>
                <input type="text" class="form-control" id="matricula" name="matricula" required>
            </div>
            
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre(s)</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            
            <div class="mb-3">
                <label for="apellido_paterno" class="form-label">Apellido Paterno</label>
                <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno" required>
            </div>
            
            <div class="mb-3">
                <label for="apellido_materno" class="form-label">Apellido Materno</label>
                <input type="text" class="form-control" id="apellido_materno" name="apellido_materno">
            </div>

            <div class="mb-3">
                <label for="clase_id" class="form-label">Clase a Asignar</label>
                <select class="form-select" id="clase_id" name="clase_id" required>
                    <option value="">-- Seleccione una clase --</option>
                    
                    <?php 
                   
                    if ($res_clases && $res_clases->num_rows > 0) {
                       
                        mysqli_data_seek($res_clases, 0); // Reiniciar el puntero de resultados por si el bloque POST lo recorrió
                        while($clase = $res_clases->fetch_assoc()) {
                            $id = htmlspecialchars($clase['clase_id']);
                            $nombre = htmlspecialchars($clase['nombre_clase']);
                            echo "<option value='{$id}'>{$nombre}</option>";
                        }
                    } else {
                        echo "<option value='' disabled>No hay clases disponibles</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="btn btn-success btn-lg">
                    Registrar Alumno
                </button>
                <a href="lista_alumnos.php" class="btn btn-secondary btn-lg">
                    Volver a la Lista
                </a>
            </div>
            
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>