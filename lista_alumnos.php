<?php
require_once 'conexion.php'; 

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$sql = "
    SELECT 
        matricula,
        Nombre, 
        apellido_paterno, 
        apellido_materno
    FROM alumnos";
    
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asistencia</title>
    	<link rel="icon" type="image/png" href="images/logo_practica.png"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        /* Estilo para asegurar que el QR no sea demasiado grande */
        .qr-code {
            width: 70px; 
            height: 70px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center mb-4">Lista de Asistencia</h2>
        
        <form method="POST" action="guardar_asistencia.php"> 
            
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-warning">
                    <tr>
                        <th>Matrícula</th>
                        <th>Nombre</th>
                        <th>Apellido Paterno</th>
                        <th>Apellido Materno</th>
                        <th class="text-center">Código QR</th> 
                        <th class="text-center">Asistencia</th> 
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            
                            // 🚀 Sanitización de datos para visualización
                            $matricula_alumno = htmlspecialchars($row["matricula"]);
                            $nombre = htmlspecialchars($row["Nombre"]);
                            $apellido_paterno = htmlspecialchars($row["apellido_paterno"]);
                            $apellido_materno = htmlspecialchars($row["apellido_materno"]);
                            
                            // URL local para generar el QR
                            $qr_url_local = "genera_qr.php?matricula=" . urlencode($matricula_alumno);
                            
                            echo "<tr>";
                            // Datos de los alumnos
                            echo "<td>" . $matricula_alumno . "</td>";
                            echo "<td>" . $nombre . "</td>";
                            echo "<td>" . $apellido_paterno . "</td>";
                            echo "<td>" . $apellido_materno . "</td>";
                            
                            // Columna de Código QR
                            echo "<td class='text-center'>
                                <img src='" . $qr_url_local . "' alt='QR Matrícula " . $matricula_alumno . "' class='qr-code'>
                            </td>";
                            
                            // Columna de Asistencia (Checkbox)
                            // El 'name' del checkbox permite capturar todas las matrículas marcadas en $_POST['asistencia']
                            echo "<td class='text-center'>
                                <input type='checkbox' name='asistencia[{$matricula_alumno}]' value='1'>
                            </td>";
                            
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>No hay alumnos registrados en la base de datos.</td></tr>"; 
                    }
                    ?>
                </tbody>
            </table>

            <div class="d-flex justify-content-center mt-4 mb-5">
                <?php if ($result && $result->num_rows > 0): ?>
                    <button type="submit" class="btn btn-success btn-lg mx-2">
                        Guardar Asistencia
                    </button>
                <?php endif; ?>

                <a href="agregar_alumno.php" class="btn btn-primary btn-lg mx-2">
                    Registrar Nuevo Alumno
                </a>
            </div>
        </form>
    </div>

    <?php
    // Cierra la conexión al final del script
    $conn->close();
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>