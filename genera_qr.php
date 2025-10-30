<?php
include 'phpqrcode/qrlib.php'; 

// 2. Obtener el contenido a codificar (la matrícula)
if (isset($_GET['matricula']) && !empty($_GET['matricula'])) {
    $matricula = $_GET['matricula'];
} else {   
    exit;
}

// Generacion del QR
$tamaño = 4;        
$nivel_error = 'L'; 
$margen = 2;        

// Establecer la cabecera para que el navegador sepa que la salida es una imagen PNG
header('Content-Type: image/png');

// Generar el Código QR. El parámetro 'false' hace que se envíe la imagen directamente al navegador.
QRcode::png($matricula, false, $nivel_error, $tamaño, $margen);
?>