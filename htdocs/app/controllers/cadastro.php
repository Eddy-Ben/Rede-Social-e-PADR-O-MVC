<?php
// app/controllers/cadastro.php

session_start();
require_once __DIR__ . '/../../config/conexao.php';

$erro = "";
$ok = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha_raw = $_POST['senha'] ?? '';

    if ($nome === '' || $username === '' || $email === '' || $senha_raw === '') {
        $erro = "Preencha todos os campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Email inválido.";
    } else {

        $col = 'password';
        $r = $mysqli->query("SHOW COLUMNS FROM `users` LIKE 'password'");
        if ($r->num_rows === 0) {
            $r2 = $mysqli->query("SHOW COLUMNS FROM `users` LIKE 'password_hash'");
            if ($r2->num_rows > 0) $col = 'password_hash';
        }

        $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();

        if ($stmt->get_result()->fetch_assoc()) {
            $erro = "Email ou username já cadastrado.";
        } else {
            $password_hash = password_hash($senha_raw, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (nome, username, email, {$col}) VALUES (?,?,?,?)";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("ssss", $nome, $username, $email, $password_hash);

            if ($stmt->execute()) {
                $ok = "Conta criada com sucesso! Faça login.";
            } else {
                $erro = "Erro ao cadastrar.";
            }
        }
    }
}

// carrega a view
require __DIR__ . '/../views/cadastro.php';
