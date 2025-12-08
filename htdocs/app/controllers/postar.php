<?php
// app/controllers/postar.php

session_start();
require_once __DIR__ . '/../../config/conexao.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /public/?page=login');
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$content = trim($_POST['conteudo'] ?? '');

if ($content === '') {
    header('Location: /public/?page=feed');
    exit;
}

$image_path = null;

if (!empty($_FILES['imagem']['name']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['png','jpg','jpeg','gif'];
    $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));

    if (in_array($ext, $allowed) && $_FILES['imagem']['size'] <= 2*1024*1024) {
        $upload_dir = __DIR__ . '/../../public/uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $filename = 'post_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $full_path = $upload_dir . $filename;

        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $full_path)) {
            $image_path = 'uploads/' . $filename; // caminho relativo para o site
        }
    }
}

// salvar no banco
$stmt = $mysqli->prepare("INSERT INTO posts (user_id, content, image) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $user_id, $content, $image_path);
$stmt->execute();

header('Location: /public/?page=feed');
exit;
