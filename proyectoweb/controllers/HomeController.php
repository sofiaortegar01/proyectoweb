<?php

class HomeController
{
    // Creamos estas variables para que el Index las pueda leer
    public $eventos = [];
    public $evento = null;

    public function home()
    {
        global $pdo;
        require_once __DIR__ . '/../config/conexion.php';
        require_once __DIR__ . '/../models/evento.php';

        $modelo = new Evento($pdo);
        // Guardamos los datos en la propiedad de la clase ($this)
        $this->eventos = $modelo->obtenerEventosHome();

        // QUITAMOS el require_once de home.php de aquí
        // Solo retornamos la ruta del archivo
        return __DIR__ . '/../views/home.php';
    }

    public function detalle()
    {
        require_once __DIR__ . '/../config/conexion.php';
        require_once __DIR__ . '/../models/evento.php';

        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo "Evento no encontrado";
            return;
        }

        $modelo = new Evento($pdo);
        $this->evento = $modelo->obtenerEventoPorId($id);

        // QUITAMOS el require_once de aquí también
        return __DIR__ . '/../views/evento_detalle.php';
    }
}