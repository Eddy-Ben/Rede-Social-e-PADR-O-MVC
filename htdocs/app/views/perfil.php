<?php
// perfil.php
session_start();
require "conexao.php";
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$me = (int) $_SESSION['user_id'];

$stmt = $mysqli->prepare("SELECT id, nome, username, email, avatar FROM users WHERE id = ?");
$stmt->bind_param("i", $me);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$errors = []; $success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nome === '' || $username === '' || $email === '') $errors[] = "Nome/username/email obrigatórios.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email inválido.";

    // checar unicidade
    $c = $mysqli->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
    $c->bind_param("si", $username, $me); $c->execute();
    if ($c->get_result()->num_rows > 0) $errors[] = "Username já em uso.";

    $c2 = $mysqli->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $c2->bind_param("si", $email, $me); $c2->execute();
    if ($c2->get_result()->num_rows > 0) $errors[] = "Email já em uso.";

    // avatar
    $avatar_path = $user['avatar'];
    if (!empty($_FILES['avatar']['name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
        $allowed = ['png','jpg','jpeg','gif'];
        if (in_array($ext, $allowed) && $_FILES['avatar']['size'] <= 2*1024*1024) {
            if (!is_dir('uploads')) mkdir('uploads', 0755);
            $new = "uploads/avatar_{$me}_" . time() . "." . $ext;
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $new)) $avatar_path = $new;
            else $errors[] = "Falha ao enviar avatar.";
        } else $errors[] = "Avatar inválido (extensão ou tamanho).";
    }

    if (empty($errors)) {
        $u = $mysqli->prepare("UPDATE users SET nome=?, username=?, email=?, avatar=? WHERE id=?");
        $u->bind_param("ssssi", $nome, $username, $email, $avatar_path, $me);
        if ($u->execute()) { $success = "Perfil atualizado."; $user['nome']=$nome; $user['username']=$username; $user['email']=$email; $user['avatar']=$avatar_path; }
        else $errors[] = "Erro ao salvar.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="utf-8"><title>Perfil</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<h2>Meu Perfil</h2>
<?php foreach($errors as $e): ?><div class="error"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
<?php if($success): ?><div class="success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

<form method="POST" enctype="multipart/form-data">
  <img src="<?= htmlspecialchars($user['avatar'] ?: 'uploads/default.png') ?>" style="width:100px;height:100px;border-radius:50%">
  <label>Alterar avatar</label><input type="file" name="avatar" accept="image/*"><br><br>
  <input name="nome" value="<?= htmlspecialchars($user['nome']) ?>"><br>
  <input name="username" value="<?= htmlspecialchars($user['username']) ?>"><br>
  <input name="email" value="<?= htmlspecialchars($user['email']) ?>"><br>
  <button type="submit">Salvar</button>
</form>
<p><a href="feed.php">Voltar</a></p>
</body></html>
