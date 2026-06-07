<?php

require_once __DIR__ . '/../controllers/TascaController.php';
require_once __DIR__ . '/../controllers/EstatController.php';

$accio = $_GET['accio'] ?? 'llistar';

switch ($accio) {
    case 'nou':
        mostrarFormulariCrear();
        break;
    case 'crear':
        crearTasca();
        break;
    case 'estats':
        llistarEstats();
        break;
    case 'nou_estat':
        mostrarFormulariCrearEstat();
        break;
    case 'crear_estat':
        crearEstat();
        break;
    case 'canviar_estat':
        canviarEstat();
        break;
    case 'llistar':
    default:
        llistarTasques();
        break;
}