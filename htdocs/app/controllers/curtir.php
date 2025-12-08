<?php
// app/controllers/curtir.php

session_start();
require_once __DIR__ . '/../../config/conexao.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /public/?page=login');
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$post_id = (int) ($_GET['post_id'] ?? 0);

if ($post_id <= 0) {
    header('Location: /public/?page=feed');
    exit;
}

// Verifica se já curtiu
$check = $mysqli->prepare("SELECT id FROM likes WHERE post_id = ? AND user_id = ?");
$check->bind_param("ii", $post_id, $user_id);
$check->execute();
$res = $check->get_result();

if ($res->fetch_assoc()) {
    // Já curtiu → remover
    $del = $mysqli->prepare("DELETE FROM likes WHERE post_id = ? AND user_id = ?");
    $del->bind_param("ii", $post_id, $user_id);
    $del->execute();
} else {
    // Não curtiu → inserir
    $ins = $mysqli->prepare("INSERT INTO likes (post_id, user_id) VALUES (?, ?)");
    $ins->bind_param("ii", $post_id, $user_id);
    $ins->execute();
}

// Volta para o feed via roteador
header('Location: /public/?page=feed');
exit;
