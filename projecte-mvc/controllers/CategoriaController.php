<?php

require_once __DIR__ . '/../models/CategoriaModel.php';

function llistarCategories() {
    $categories = obtenirCategories();
    require __DIR__ . '/../views/categories.php';
}

function mostrarFormulariCrearCategoria() {
    require __DIR__ . '/../views/crear_categoria.php';
}

function crearCategoria() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'] ?? '';
        
        if (!empty($name)) {
            crearCategoriaModel($name);
        }
        
        header('Location: index.php?accio=categories');
        exit;
    }
}