<?php
// contacto.php
require_once "conexion.php";

$errores      = [];
$exito        = false;
$nombre       = "";
$apellido     = "";
$telefono     = "";
$genero       = "";
$edad         = "";
$correo       = "";
$mensaje      = "";

// Procesar el formulario cuando se envía por POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Limpiar y obtener datos
    $nombre   = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $genero   = trim($_POST["genero"] ?? "");
    $edad     = trim($_POST["edad"] ?? "");
    $correo   = trim($_POST["correo"] ?? "");
    $mensaje  = trim($_POST["mensaje"] ?? "");

    // Nombre
    if ($nombre === "") {
        $errores[] = "El nombre es obligatorio.";
    } elseif (!preg_match("/^[a-zA-ZÁÉÍÓÚáéíóúÑñ\s]{2,50}$/u", $nombre)) {
        $errores[] = "El nombre solo debe contener letras y espacios, mínimo 2 caracteres.";
    }

    // Apellido
    if ($apellido === "") {
        $errores[] = "El apellido es obligatorio.";
    } elseif (!preg_match("/^[a-zA-ZÁÉÍÓÚáéíóúÑñ\s]{2,50}$/u", $apellido)) {
        $errores[] = "El apellido solo debe contener letras y espacios, mínimo 2 caracteres.";
    }

    // Teléfono
    if ($telefono === "") {
        $errores[] = "El número de teléfono es obligatorio.";
    } elseif (!preg_match("/^[0-9+\s-]{7,20}$/", $telefono)) {
        $errores[] = "El teléfono solo debe contener números, espacios, + o -, y tener entre 7 y 20 caracteres.";
    }

    // Género
    $generos_permitidos = ["Masculino", "Femenino", "Otro"];
    if ($genero === "") {
        $errores[] = "El género es obligatorio.";
    } elseif (!in_array($genero, $generos_permitidos, true)) {
        $errores[] = "El género seleccionado no es válido.";
    }

    // Edad
    if ($edad === "") {
        $errores[] = "La edad es obligatoria.";
    } else {
        $edad_filtrada = filter_var($edad, FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 1, "max_range" => 120]
        ]);
        if ($edad_filtrada === false) {
            $errores[] = "La edad debe ser un número entero entre 1 y 120.";
        } else {
            $edad = $edad_filtrada;
        }
    }

    // Correo
    if ($correo === "") {
        $errores[] = "El correo electrónico es obligatorio.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no tiene un formato válido.";
    }

    // Mensaje
    if ($mensaje === "") {
        $errores[] = "El mensaje es obligatorio.";
    } elseif (mb_strlen($mensaje) < 10) {
        $errores[] = "El mensaje debe tener al menos 10 caracteres.";
    }

    // Si no hay errores, guardar en la base de datos
    if (empty($errores)) {
        $consulta = "INSERT INTO informacion 
            (nombre, apellido, telefono, genero, edad, correo, mensaje) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

        $sentencia = $conexion->prepare($consulta);

        if ($sentencia === false) {
            $errores[] = "Error al preparar la consulta en la base de datos.";
        } else {
            // s = string, i = integer
            $sentencia->bind_param(
                "ssssiss",
                $nombre,
                $apellido,
                $telefono,
                $genero,
                $edad,
                $correo,
                $mensaje
            );

            if ($sentencia->execute()) {
                $exito = true;


                // Limpiar campos después de guardar
                $nombre   = "";
                $apellido = "";
                $telefono = "";
                $genero   = "";
                $edad     = "";
                $correo   = "";
                $mensaje  = "";
            } else {
                $errores[] = "Ocurrió un error al guardar los datos. Inténtalo nuevamente.";
            }

            $sentencia->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto - Mi sitio personal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header>
        <h1>Formulario de contacto</h1>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section aria-labelledby="titulo-contacto">
            <h2 id="titulo-contacto">Ponte en contacto conmigo</h2>

            <?php if (!empty($errores)): ?>
                <section aria-label="Mensajes de error">
                    <h3>Por favor considera lo siguiente:</h3>
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endif; ?>

            <?php if ($exito): ?>
                <section aria-label="Mensaje de confirmación">
                    <h3>Mensaje enviado correctamente</h3>
                    <p>Gracias por contactarme. Tus datos han sido recibidos y guardados.</p>
                </section>
            <?php endif; ?>

            <section aria-label="Formulario de contacto">
                <form action="contacto.php" method="post" novalidate>
                    <div>
                        <label for="nombre">Nombre:</label>
                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            required
                            minlength="2"
                            maxlength="50"
                            pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+"
                            value="<?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>"
                        >
                    </div>

                    <div>
                        <label for="apellido">Apellido:</label>
                        <input
                            type="text"
                            id="apellido"
                            name="apellido"
                            required
                            minlength="2"
                            maxlength="50"
                            pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+"
                            value="<?php echo htmlspecialchars($apellido, ENT_QUOTES, 'UTF-8'); ?>"
                        >
                    </div>

                    <div>
                        <label for="telefono">Número de teléfono:</label>
                        <input
                            type="tel"
                            id="telefono"
                            name="telefono"
                            required
                            pattern="[0-9+\s-]{7,20}"
                            maxlength="20"
                            placeholder="Ej: 0999999999"
                            value="<?php echo htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8'); ?>"
                        >
                    </div>

                    <div>
                        <label for="genero">Género:</label>
                        <select id="genero" name="genero" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Masculino" <?php if ($genero === "Masculino") echo "selected"; ?>>Masculino</option>
                            <option value="Femenino"  <?php if ($genero === "Femenino")  echo "selected"; ?>>Femenino</option>
                            <option value="Otro"      <?php if ($genero === "Otro")      echo "selected"; ?>>Otro</option>
                        </select>
                    </div>

                    <div>
                        <label for="edad">Edad:</label>
                        <input
                            type="number"
                            id="edad"
                            name="edad"
                            required
                            min="1"
                            max="120"
                            value="<?php echo htmlspecialchars($edad, ENT_QUOTES, 'UTF-8'); ?>"
                        >
                    </div>

                    <div>
                        <label for="correo">Correo electrónico:</label>
                        <input
                            type="email"
                            id="correo"
                            name="correo"
                            required
                            maxlength="100"
                            value="<?php echo htmlspecialchars($correo, ENT_QUOTES, 'UTF-8'); ?>"
                        >
                    </div>

                    <div>
                        <label for="mensaje">Mensaje:</label>
                        <textarea
                            id="mensaje"
                            name="mensaje"
                            required
                            minlength="10"
                            rows="5"
                            cols="30"
                        ><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>

                    <div>
                        <button type="submit">Enviar mensaje</button>
                    </div>
                </form>
            </section>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Mi sitio personal.</p>
    </footer>
</body>
</html>
