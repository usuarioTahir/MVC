<?php
require_once __DIR__ . '/../config/db.php';

function obtenirTasques() {
    $pdo = getPDO();
    $sql = "SELECT t.id, t.title, t.description, t.estat_id, e.name as estat_name 
            FROM tasks t 
            LEFT JOIN estats e ON t.estat_id = e.id 
            ORDER BY t.id DESC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function crearTascaModel($title, $description) {
    $pdo = getPDO();
    $sql = "INSERT INTO tasks (title, description, estat_id) VALUES (:title, :description, 1)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':title' => $title,
        ':description' => $description
    ]);
    return $pdo->lastInsertId();
}
function obtenirTasquesPerEstat($estat_id) {
    $pdo = getPDO();
    $sql = "SELECT id, title, description FROM tasks WHERE estat_id = :estat_id ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':estat_id' => $estat_id]);
    return $stmt->fetchAll();
}

function canviarEstatTasca($task_id, $estat_id) {
    $pdo = getPDO();
    $sql = "UPDATE tasks SET estat_id = :estat_id WHERE id = :task_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':estat_id' => $estat_id,
        ':task_id' => $task_id
    ]);
}