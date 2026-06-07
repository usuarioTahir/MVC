<?php

require_once __DIR__ . '/../models/EstatModel.php';
require_once __DIR__ . '/../models/TascaModel.php';

function llistarEstats() {
    $estats = obtenirEstats();
    $tasquesPerEstat = [];
    
    foreach ($estats as $estat) {
        $tasquesPerEstat[$estat['id']] = obtenirTasquesPerEstat($estat['id']);
    }
    
    require __DIR__ . '/../views/estats.php';
}

function mostrarFormulariCrearEstat() {
    require __DIR__ . '/../views/crear_estat.php';
}

function crearEstat() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'] ?? '';
        
        if (!empty($name)) {
            crearEstatModel($name);
        }
        
        header('Location: index.php?accio=estats');
        exit;
    }
}