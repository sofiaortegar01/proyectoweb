<?php

class HomeController
{
    // Variables públicas para que la Vista (o el Index) pueda leerlas
    public $eventos = [];
    public $evento = null; // Aquí se guardará el detalle de un solo evento

    public function home()
    {
        global $pdo;
        require_once __DIR__ . '/../config/conexion.php';
        require_once __DIR__ . '/../models/evento.php';

        $modelo = new Evento($pdo);
        
        // Guardamos en la propiedad de la clase ($this)
        $this->eventos = $modelo->obtenerEventosHome();

        // Retornamos la ruta (Patrón correcto según tu comentario anterior)
        return __DIR__ . '/../views/home.php';
    }

    public function detalle()
    {
        global $pdo; 
       

        require_once __DIR__ . '/../models/evento.php';
        
        // 1. Validar ID
        $id = $_GET['id'] ?? null;

        if (!$id) {
            echo "Error: Falta el ID del evento.";
            return null; 
        }

        $modelo = new Evento($pdo);
        
        
        $this->evento = $modelo->obtenerEventoPorId($id);

        // 2. Validar si el evento existe en la BD
        if (!$this->evento) {
            echo "Error: El evento no existe o fue eliminado.";
            return null;
        }

        
        return __DIR__ . '/../views/evento_detalles.php';
         $vista = __DIR__ . '/../views/evento_detalles.php';
        require_once __DIR__ . '/../views/layouts/principal.php';
    }
}