<?php
session_start();
require_once 'config/conexion.php'; 

// 2. Determinar qué vista quiere el usuario
$vista_solicitada = $_GET['vista'] ?? 'home';
$tituloPagina = 'Eventos ESCOM'; // Título por defecto

// 3. Procesar acciones que NO requieren mostrar el diseño (como el Login)
if ($vista_solicitada === 'procesar_login') {
    require_once 'controllers/AuthController.php';
    $auth = new AuthController();
    $auth->login(); // Este método valida y redirige con header()
    exit; 
}


if ($vista_solicitada === 'procesar_inscripcion') {
    require_once 'controllers/InscripcionController.php';
    $controller = new InscripcionController();
    $controller->inscribir();
    exit;
}

// 4. Lógica de navegación para mostrar contenido
switch ($vista_solicitada) {
  case 'logout':
    session_start(); // Asegura que PHP sepa qué sesión cerrar
    session_unset(); // Limpia las variables
    session_destroy(); // Destruye la sesión
    header("Location: index.php?vista=login"); // Te manda al login
    exit();
    case 'login':
        $vista = 'views/login.php';
        $tituloPagina = 'Iniciar Sesión - Eventos ESCOM';
        break;

    case 'register':
        $vista = 'views/registro_alumno.php';
        $tituloPagina = 'Registro  - Eventos ESCOM';
        break;

    case 'evento':
        require_once 'controllers/HomeController.php';
        $controller = new HomeController();
        // Le pasamos $pdo si el controlador lo requiere, o el controlador lo toma del scope global
        $vista = $controller->detalle();
        if ($vista === null) {
            // Si no se encontró el evento, redirigimos al home con un error
            header("Location: index.php?vista=home&error=evento_no_encontrado");
            exit;
        } 
        $evento = $controller->evento;
        $tituloPagina = $evento['titulo'] ?? 'Detalle del Evento';
        break;
      

    case 'dashboard_estudiante':
        // Aquí puedes verificar si realmente es un estudiante
       if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) {
        header("Location: index.php?vista=login&error=acceso_denegado");
        exit;
    }
       $vista = 'views/estudiante/dashboard.php';
       $tituloPagina = 'Mi Panel - Estudiante';
      break;

case 'dashboard_organizador':
    if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 2) {
        header("Location: index.php?vista=login");
        exit;
    }
    $vista = 'views/organizador/dashboard.php';
    $tituloPagina = 'Panel de Organizador';
    break;

    case 'dashboard_administrador':
    if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 3) {
        header("Location: index.php?vista=login");
        exit;
    }
    require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        
        // Ejecutamos el método que prepara los datos
        $vista = $controller->dashboard(); 
        
        // Extraemos los datos para que la vista los pueda usar
        // En tu 'views/admin/dashboard.php' podrás usar $lista_usuarios
        $lista_usuarios = $controller->usuarios;
        
        $tituloPagina = 'Panel de Administrador';
        break;

    // NUEVO CASE: Para procesar el formulario de cambio de rol
    case 'admin_cambiar_rol':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->cambiarRol(); // Esto redirige, no carga vista
        exit;

    // Reemplaza los casos de perfil anteriores con estos:
    
    case 'perfil':
        // Ya no necesitamos verificar rol específico, solo que esté logueado
        if (!isset($_SESSION['id_usuario'])) { 
            header("Location: index.php?vista=login"); 
            exit; 
        }
        
        require_once 'controllers/PerfilController.php';
        $controller = new PerfilController();
        $vista = $controller->mostrar();
        $tituloPagina = 'Editar Perfil';
        break;

    case 'guardar_perfil':
        require_once 'controllers/PerfilController.php';
        $controller = new PerfilController();
        $controller->guardar();
        exit;


    case 'mis_inscripciones':
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) {
            header("Location: index.php?vista=login");
            exit;
        }
      
        require_once 'controllers/EstudianteController.php';
        
        $controller = new EstudianteController();
        $vista = $controller->mis_inscripciones(); 
        $tituloPagina = 'Mis Inscripciones';
        break;
    
// VER LA LISTA DE EVENTOS
    case 'admin_eventos':
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 3) {
            header("Location: index.php?vista=login");
            exit;
        }
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $vista = $controller->gestionarEventos(); // Prepara los datos
        $lista_eventos = $controller->eventos;    // Extrae los datos
        $tituloPagina = 'Moderación de Eventos';
        break;

    // PROCESAR EL CAMBIO DE ESTATUS
    case 'admin_cambiar_estatus':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->actualizarEstatusEvento();
        exit;

    // MOSTRAR EL FORMULARIO
    case 'admin_crear_evento':
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 3) {
            header("Location: index.php?vista=login");
            exit;
        }
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $vista = $controller->formularioCrearEvento();
        $categorias = $controller->categorias; // Extraemos categorías
        $tituloPagina = 'Crear Evento Admin';
        break;

    // GUARDAR EL EVENTO
    case 'admin_guardar_nuevo_evento':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->guardarEventoAdmin();
        exit;
    
    // En tu index.php
case 'recuperar':
    $vista = 'views/recuperar.php';
    break;

case 'restablecer':
    $vista = 'views/restablecer.php';
    break;
    // ... otros casos ...
case 'cron_recordatorios':
    require_once 'controllers/RecordatorioController.php';
    $controller = new RecordatorioController();
    $controller->enviarRecordatorios();
    break;
// ...
    
    case 'home':
    default:
        require_once 'controllers/HomeController.php';
        $controller = new HomeController();
        $vista = $controller->home(); // Retorna 'vistas/home.php'
        $eventos = $controller->eventos;
        $tituloPagina = 'Inicio - Eventos ESCOM';
        break;
}

// 5. Carga del diseño base (Layout)
// Aquí es donde se inyecta la variable $vista dentro de principal.php
require_once 'views/layouts/principal.php';