<?php

require_once __DIR__ . '/../config/db.php';

function obtenirCategories() {
    $pdo = getPDO();
    $sql = "SELECT id, name FROM categories ORDER BY name ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function obtenirCategoriaPerID($id) {
    $pdo = getPDO();
    $sql = "SELECT id, name FROM categories WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function crearCategoriaModel($name) {
    $pdo = getPDO();
    $sql = "INSERT INTO categories (name) VALUES (:name)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name' => $name]);
    return $pdo->lastInsertId();
}