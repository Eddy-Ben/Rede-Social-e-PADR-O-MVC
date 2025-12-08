<?php
session_start();

$page = $_GET['page'] ?? 'login';

switch ($page) {

    case 'login':
        require __DIR__ . '/../app/views/auth/login.php';
        break;

    case 'cadastro':
        require __DIR__ . '/../app/views/cadastro.php';
        break;

    case 'feed':
        require __DIR__ . '/../app/views/feed.php';
        break;

    case 'perfil':
        require __DIR__ . '/../app/views/perfil.php';
        break;

    case 'pesquisa':
        require __DIR__ . '/../app/views/pesquisa.php';
        break;

    case 'postar':
        require __DIR__ . '/../app/controllers/postar.php';
        break;

    case 'curtir':
        require __DIR__ . '/../app/controllers/curtir.php';
        break;

    case 'logout':
        require __DIR__ . '/../app/controllers/logout.php';
        break;

    default:
        require __DIR__ . '/../app/views/auth/login.php';
}
