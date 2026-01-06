<?php
// Ya no necesitas session_start() ni validaciones aquí, 
// el index.php y el controlador ya se encargaron de eso.
$nombre = $_SESSION['nombre'] ?? 'Estudiante';

// 1. Obtenemos el nombre de la foto de la sesión (si no existe, usamos la default)
$fotoPerfil = isset($_SESSION['foto_perfil']) && !empty($_SESSION['foto_perfil'])
              ? $_SESSION['foto_perfil']
              : 'default.jpg';

// 2. Construimos la ruta completa
$rutaFoto = "assets/img/perfiles/" . $fotoPerfil;

// 3. Verificación extra: Si el archivo físico no existe, usamos una imagen de respaldo
if (!file_exists($rutaFoto)) {
    // Puedes usar tu 'default.jpg' local o un placeholder de internet
    $rutaFoto = "assets/img/perfiles/default.jpg"; // Asegúrate de tener esta imagen
}
?>

<section class="seccion">
    <div class="seccion__encabezado">
        <div>
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">

    <div style="
        width: 60px;
        height: 60px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid var(--principal, #007bff); /* Usa tu color principal o un azul por defecto */
        flex-shrink: 0; /* Evita que se aplaste */
    ">
        <img src="<?php echo $rutaFoto; ?>"
             alt="Foto de perfil de <?php echo htmlspecialchars($_SESSION['nombre']); ?>"
             style="width: 100%; height: 100%; object-fit: cover;">
    </div>

    <div>
        <h1 class="h2" style="margin: 0;">Bienvenida, <?php echo htmlspecialchars($_SESSION['nombre']); ?></h1>
        <p class="texto-suave" style="margin: 5px 0 0 0;">Panel de control de estudiante</p>
    </div>

</div>
           
        </div>
    </div>

    <div class="rejilla" style="margin-top: 30px;">

        <article class="tarjeta">
            <div class="tarjeta__barra" style="background: var(--principal);"></div>
            <div class="tarjeta__contenido">
                <h3 class="h3">📅 Catálogo</h3>
                <p class="tarjeta__descripcion">Explora los próximos eventos de la ESCOM y regístrate.</p>
                <div class="tarjeta__pie">
                    <a class="boton boton--chico" href="index.php?vista=home">Ver catálogo</a>
                </div>
            </div>
        </article>

        <article class="tarjeta">
            <div class="tarjeta__barra"></div>
            <div class="tarjeta__contenido">
                <h3 class="h3">📝 Mis eventos</h3>
                <p class="tarjeta__descripcion">Consulta la lista de actividades en las que ya estás inscrita.</p>
                <div class="tarjeta__pie">
                    <a class="boton boton--chico" href="index.php?vista=mis_inscripciones">Mis registros</a>
                </div>
            </div>
        </article>

        <article class="tarjeta">
            <div class="tarjeta__barra"></div>
            <div class="tarjeta__contenido">
                <h3 class="h3">👤 Mi Perfil</h3>
                <p class="tarjeta__descripcion">Actualiza tu fotografía, biografía e intereses académicos.</p>
                <div class="tarjeta__pie">
                    <a class="boton boton--chico boton--suave" href="index.php?vista=perfil">Editar perfil</a>
                </div>
            </div>
        </article>

    </div>

    <div style="margin-top: 50px; text-align: center;">
        <a class="texto-suave" href="index.php?vista=logout" style="text-decoration: none; font-weight: bold;">
            🔒 Cerrar sesión segura
        </a>
    </div>
</section>