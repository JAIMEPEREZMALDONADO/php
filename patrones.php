<!-- JAIME PÉREZ -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejemplo básico de patrón para nombre</title>
</head>
<body>

<?php

$nombre = "";
$mensaje = "";

// Función para validar
function validarNombre($nombre) {

    // Quitamos espacios al inicio/final
    $nombre = trim($nombre);

    
    $patron = "/^[A-Z]+$/"; // Patrón para mayúsculas
    $patron1 = "/^[A-Za-z]+$/"; // Patrón para Mayusculas, minusculas
    $patron2 = "/^[A-ZÁÉÍÓÚÑ ]+$/"; // Patrón para mayúsculas, vocales con tildes, Ñ
    $patron4 = "/^[a-z]+$/"; // Solo letras minúsculas sin espacios
    $patron5 = "/^[0-9]+$/"; // Solo dígitos del 0 al 9
    $patron6 = "/^[A-Za-z ]+$/"; // Nombres y apellidos sin acentos
    $patron7 = "/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/"; // Permite acentos y la ñ
    $patron8 = "/^[A-Za-z-]+$/"; // Nombres compuestos como MARIA-JOSE
    $patron9 = "/^[0-9]{5}$/"; // Exactamente 5 números (útil para códigos postales)
    $patron10 = "/^[A-Za-z0-9]+$/"; // Sin espacios
    $patron11 = "/^[A-Za-z0-9 ]+$/"; // Permite texto como "Casa 23"
    $patron12 = "/^[A-Za-z0-9-]+@[A-Za-z0-9-]+\.(com|es)$/"; // Usuario sin guiones bajos, dominio sin caracteres especiales, solo .com o .es
    $patron13 = "/^https?:\/\/www\.[A-Za-z0-9-]+\.(com|es)(\/.*)?$/"; // Empieza por http/https, contiene www., dominio simple, .com/.es y opcionales /rutas
    $patron14 = "/^([A-Z][a-z]+)( [A-Z][a-z]+)*$/"; // Ej: Juan Pérez López (no admite acentos en esta versión)
    $patron15 = "/^[a-zA-ZáéíóúÁÉÍÓÚäëïöüÄËÏÖÜàèìòùÀÈÌÒÙ\s]+$/";
    $patronEmail = "/^([a-zA-Z0-9])+([a-zA-Z0-9\._-])*@([a-zA-Z0-9_-])+([a-zA-Z0-9\._-]+)+$/";
    $patronFecha = "/^([0][1-9]|[12][0-9]|3[01])(\/|-)([0][1-9]|[1][0-2])(\/|-)(\d{4})$/";


    // Comprobamos si coincide
    if (preg_match($patron13, $nombre)) {
        return $nombre;   // válido
    } else {
        return false;     // no válido
    }
}

// Procesar si se pulsa enviar
if (isset($_GET['enviar'])) {
    $tmp = validarNombre($_GET['nombre']);
    if ($tmp !== false) {
        $nombre = $tmp;
        $mensaje = "Nombre válido: $nombre";
    } else {
        $mensaje = "El nombre NO es válido.";
    }
}

?>

<h2>Formulario básico</h2>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">

    <label>Introduce tu nombre:</label>
    <input type="text" name="nombre" value="<?php echo $nombre; ?>">
    <br><br>

    <input type="submit" name="enviar" value="Enviar">
</form>

<p><?php echo $mensaje; ?></p>

</body>
</html>
