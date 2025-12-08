<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require __DIR__ . '/../../config/conexao.php';


$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        $erro = "Preencha email e senha.";
    } else {

        // Aqui buscamos APENAS COLUNAS QUE EXISTEM NA TABELA
        $stmt = $mysqli->prepare("SELECT id, email, password FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();

        if (!$user) {
            $erro = "E-mail não encontrado.";
        } else {
            // Verificar senha (campo EXISTENTE no banco)
            if (password_verify($senha, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                header('Location: feed.php');
                exit;
            } else {
                $erro = "Senha incorreta.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="box">
  <h2>Login</h2>
  <?php if($erro): ?>
    <div class="erro"><?= htmlspecialchars($erro) ?></div>
  <?php endif; ?>

  <form method="POST" novalidate>
    <input type="email" name="email" placeholder="E-mail"
           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

    <input type="password" name="senha" placeholder="Senha" required>

    <button type="submit">Entrar</button>
  </form>

  <p>Não tem conta? <a href="cadastro.php">Cadastrar</a></p>
</div>
</body>
</html>
