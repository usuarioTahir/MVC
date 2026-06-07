<?php

require_once __DIR__ . '/../config/db.php';

function obtenirEstats() {
    $pdo = getPDO();
    $sql = "SELECT id, name FROM estats ORDER BY id ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function obtenirEstatPerID($id) {
    $pdo = getPDO();
    $sql = "SELECT id, name FROM estats WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function crearEstatModel($name) {
    $pdo = getPDO();
    $sql = "INSERT INTO estats (name) VALUES (:name)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name' => $name]);
    return $pdo->lastInsertId();
}