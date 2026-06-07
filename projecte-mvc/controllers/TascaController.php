<?php

require_once __DIR__ . '/../models/TascaModel.php';
require_once __DIR__ . '/../models/EstatModel.php';

function llistarTasques() {
    $tasques = obtenirTasques();
    $estats = obtenirEstats();
    require __DIR__ . '/../views/tasques.php';
}

function mostrarFormulariCrear() {
    require __DIR__ . '/../views/crear_tasca.php';
}

function crearTasca() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        
        if (!empty($title)) {
            crearTascaModel($title, $description);
        }
        
        header('Location: index.php');
        exit;
    }
}

function canviarEstat() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $task_id = $_POST['task_id'] ?? null;
        $estat_id = $_POST['estat_id'] ?? null;
        
        if (!empty($task_id) && !empty($estat_id)) {
            canviarEstatTasca($task_id, $estat_id);
        }
        
        header('Location: index.php');
        exit;
    }
}