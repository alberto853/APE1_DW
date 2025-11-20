<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi sitio personal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header>
        <h1>Bienvenido a mi sitio personal</h1>
        <nav>
            <ul>
                <li><a href="contacto.php">Contacto</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section aria-labelledby="titulo-biografia">
            <h2 id="titulo-biografia">Sobre mí</h2>
            <article>
                <figure>
                    <img src="imagenes/foto.png" alt="Foto de mi perfil" width="200">
                    <figcaption>Este soy yo.</figcaption>
                </figure>

                <p>
                    Hola, mi nombre es <strong>Luis Alberto Villarroel Carrasco</strong>. 
                    Actualmente tengo 19 años, soy estudiante de la Universidas Técnica Particular de Loja, cursando el quinto semestre de la Carrera 
                    de Tecnologías de la Información. Mis hobbies son ver series y películas, aunque, algo que me apasiona mucho es ir al gimnasio. Esta
                    es mi actividad favorita y podría estar hablando horas sobre todo lo que tiene que ver con entrnamiento, dieta, técnica, competición, entre muchas
                    otras cosas más. Sin embargo también disfruto mucho de realizar actividades al aire libre como acampar, hacer senderísmo, escalar montañas, y prácticamente
                    cualquier actividad física en la naturaleza. Con esto ya he contado los aspectos más característicos sobre mi, así que ahora espero me compartas un poco sobre
                    ti dando clic al botón "Contacto" y mandando un mensaje.
                </p>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Mi sitio personal.</p>
    </footer>
</body>
</html>
