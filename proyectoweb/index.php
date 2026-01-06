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
        $evento = $controller->evento;
        $tituloPagina = 'Detalle del Evento';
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
    $vista = 'views/admin/dashboard.php';
    $tituloPagina = 'Panel de Organizador';
    break;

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