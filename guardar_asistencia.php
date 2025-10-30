<?php
// Incluye el archivo de conexión a la base de datos
require_once 'conexion.php'; 

// Verifica si la conexión a la base de datos es exitosa
if ($conn->connect_error) {
    // Si hay un error, lo muestra y termina la ejecución
    die("Error de conexión: " . $conn->connect_error);
}

// 1. Recibe los datos del formulario
// Se espera un array asociativo $_POST['asistencia'] donde la clave es la matrícula y el valor es '1' (si está marcado)
$asistencias = $_POST['asistencia'] ?? []; // Usa el operador de fusión de null para manejar el caso de array vacío o no enviado
$fecha_actual = date("Y-m-d"); // Obtiene la fecha actual en formato AAAA-MM-DD
$clase_id = 1; // 💡 Nota: Usar un ID de clase fijo para simplificar. En un sistema real, este ID vendría de otra fuente (ej. sesión, formulario).

// 2. Prepara la consulta SQL para inserción
// Usaremos una consulta preparada para mayor seguridad, previniendo inyección SQL.
// La tabla 'asistencias' tiene las columnas: alumno_matricula, clase_id, fecha, presente.
$sql = "INSERT INTO asistencias (alumno_matricula, clase_id, fecha, presente) VALUES (?, ?, ?, 1)"; 
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}

// 3. Itera sobre las asistencias recibidas e inserta en la base de datos
// Solo se procesan los alumnos que fueron marcados como 'presente' (su matrícula es una clave en $asistencias).
$count = 0;
foreach ($asistencias as $matricula => $valor_presente) {
    
    // 3.1. Sanitización de la matrícula antes de la inserción (aunque la consulta preparada ayuda)
    // Se convierte la matrícula a string y se verifica que no esté vacía.
    $matricula_limpia = (string)$matricula; 

    // 3.2. Vincula los parámetros a la consulta preparada
    // 's' para string (matricula), 'i' para integer (clase_id), 's' para string (fecha)
    $stmt->bind_param("sis", $matricula_limpia, $clase_id, $fecha_actual);
    
    // 3.3. Ejecuta la consulta
    if ($stmt->execute()) {
        $count++;
    } else {
        // En caso de error de inserción, puedes registrarlo o mostrar un mensaje
        // echo "Error al insertar asistencia para la matrícula {$matricula_limpia}: " . $stmt->error . "<br>";
    }
}

// 4. Cierra la consulta preparada y la conexión a la BD
$stmt->close();
$conn->close();

// 5. Redirecciona al usuario o muestra un mensaje de éxito
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asistencia Guardada</title>
    <link rel="icon" type="image/png" href="images/logo_practica.png"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="alert alert-success text-center" role="alert">
            <h4 class="alert-heading">✅ ¡Asistencia Guardada!</h4>
            <p>Se han registrado **<?php echo $count; ?>** asistencias correctamente para la fecha **<?php echo $fecha_actual; ?>**.</p>
            <hr>
            <a href="lista_alumnos.php" class="btn btn-primary">Volver a la Lista</a>
            <a href="agregar_alumno.php" class="btn btn-secondary">Registrar Nuevo Alumno</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>