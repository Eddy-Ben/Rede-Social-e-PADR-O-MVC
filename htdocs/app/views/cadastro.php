<?php
// cadastro.php
session_start();
require "conexao.php";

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
        // detecta se a tabela users usa 'password' ou 'password_hash'
        $col = 'password';
        $r = $mysqli->query("SHOW COLUMNS FROM `users` LIKE 'password'");
        if ($r->num_rows === 0) {
            // tenta 'password_hash'
            $r2 = $mysqli->query("SHOW COLUMNS FROM `users` LIKE 'password_hash'");
            if ($r2->num_rows > 0) $col = 'password_hash';
        }

        // checar email/username já existentes
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->fetch_assoc()) {
            $erro = "Email ou username já cadastrado.";
        } else {
            $password_hash = password_hash($senha_raw, PASSWORD_DEFAULT);
            // montar query dinamicamente dependendo do nome da coluna
            $sql = "INSERT INTO users (nome, username, email, {$col}) VALUES (?,?,?,?)";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("ssss", $nome, $username, $email, $password_hash);
            if ($stmt->execute()) {
                $ok = "Conta criada com sucesso! Faça login.";
                // opcional: logar automaticamente
                // $_SESSION['user_id'] = $stmt->insert_id;
                // header('Location: feed.php'); exit;
            } else {
                $erro = "Erro ao cadastrar (tente novamente).";
            }
        }
    }
}
?>
<!-- app/views/cadastro.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Cadastrar</title>
<link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
<div class="box">
  <h2>Criar Conta</h2>

  <?php if(!empty($erro)): ?>
    <div class="erro"><?= htmlspecialchars($erro) ?></div>
  <?php endif; ?>

  <?php if(!empty($ok)): ?>
    <div class="ok"><?= htmlspecialchars($ok) ?></div>
  <?php endif; ?>

  <form method="POST" action="/public/?page=cadastro">
    <input name="nome" placeholder="Nome completo" required>
    <input name="username" placeholder="Usuário" required>
    <input type="email" name="email" placeholder="E-mail" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button type="submit">Cadastrar</button>
  </form>

  <p><a href="/public/?page=login">Voltar</a></p>
</div>
</body>
</html>

