<?php
require_once 'models/AdminModel.php';

class AdminController {
    public $usuarios; // Variable para pasar a la vista

    public function __construct() {
        // Verificar seguridad: Si no es admin (rol 3), fuera.
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 3) {
            header("Location: index.php?vista=login");
            exit;
        }
    }

    // Carga los datos para el dashboard
    public function dashboard() {
        $model = new AdminModel();
        $this->usuarios = $model->obtenerUsuarios();
        return 'views/admin/dashboard.php'; // Retorna la ruta de la vista
    }

    // Procesa el cambio de rol
    public function cambiarRol() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_usuario = $_POST['id_usuario'];
            $nuevo_rol = $_POST['nuevo_rol'];
            
            $model = new AdminModel();
            $model->actualizarRol($id_usuario, $nuevo_rol);
            
            // Redirige al dashboard con mensaje
            header("Location: index.php?vista=dashboard_administrador&msg=rol_actualizado");
            exit;
        }
    }

    public $eventos; // Variable para pasar a la vista

    // Carga la vista de gestión de eventos
    public function gestionarEventos() {
        $model = new AdminModel();
        $this->eventos = $model->obtenerTodosLosEventos();
        return 'views/admin/panel_eventos.php';
    }

    // Procesa el cambio de estatus (POST)
    public function actualizarEstatusEvento() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_evento = $_POST['id_evento'];
            $nuevo_estatus = $_POST['nuevo_estatus'];

            $model = new AdminModel();
            $model->cambiarEstatusEvento($id_evento, $nuevo_estatus);

            // Redirige de vuelta a la lista de eventos
            header("Location: index.php?vista=admin_eventos&msg=estatus_actualizado");
            exit;
        }
    }
    // ... dentro de la clase AdminController ...

    public $categorias; // Para pasar a la vista

    // Muestra el formulario de creación
    public function formularioCrearEvento() {
        $model = new AdminModel();
        $this->categorias = $model->obtenerCategorias();
        return 'views/admin/crear_evento.php';
    }

    // Procesa el formulario
    public function guardarEventoAdmin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 1. Manejo de la Imagen
            $ruta_imagen = null;
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
                $nombre_archivo = time() . "_" . $_FILES['imagen']['name'];
                $ruta_destino = "assets/img/eventos/" . $nombre_archivo;
                
                // Asegúrate de que la carpeta exista
                if (!file_exists("assets/img/eventos/")) {
                    mkdir("assets/img/eventos/", 0777, true);
                }

                if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino)) {
                    $ruta_imagen = $ruta_destino;
                }
            }

            // 2. Preparar datos
            $datos = [
                'titulo'         => $_POST['titulo'],
                'descripcion'    => $_POST['descripcion'],
                'fecha'          => $_POST['fecha'],
                'hora'           => $_POST['hora'],
                'ubicacion'      => $_POST['ubicacion'],
                'id_categoria'   => $_POST['categoria'],
                'imagen_url'     => $ruta_imagen,
                'id_organizador' => $_SESSION['id_usuario'] // El admin es el creador
            ];

            // 3. Guardar en BD
            $model = new AdminModel();
            $model->crearEventoAprobado($datos);

            header("Location: index.php?vista=admin_eventos&msg=evento_creado");
            exit;
        }
    }
}
?>