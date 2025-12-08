<?php
// app/views/feed.php
if (!isset($_SESSION)) { session_start(); }

require __DIR__ . '/../../config/conexao.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /public/?page=login');
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Buscar dados do usuário
$stmt = $mysqli->prepare("SELECT id, nome, username, email, avatar FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Buscar posts do feed
$sql = "
    SELECT p.id, p.content, p.image, p.created_at,
           u.nome, u.username,
           (SELECT COUNT(*) FROM likes WHERE post_id = p.id) AS likes_count,
           (SELECT COUNT(*) FROM likes WHERE post_id = p.id AND user_id = ?) AS i_like
    FROM posts p
    JOIN users u ON u.id = p.user_id
    ORDER BY p.created_at DESC
";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$posts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Feed</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>

<div class="sidebar">
    <a href="/public/?page=feed">Feed</a> |
    <a href="/public/?page=perfil">Perfil</a> |
    <a href="/public/?page=pesquisa">Pesquisar</a> |
    <a href="/public/?page=logout">Sair</a>
</div>

<main class="feed">

  <div class="profile">
      <h2><?= htmlspecialchars($user['nome']) ?></h2>
      <p>@<?= htmlspecialchars($user['username']) ?></p>
  </div>

  <!-- Form de post -->
  <div class="post-box">
      <form method="POST" action="/public/?page=postar" enctype="multipart/form-data">
          <textarea name="conteudo" placeholder="O que você está pensando?" required></textarea>
          <input type="file" name="imagem" accept="image/*">
          <button type="submit">Postar</button>
      </form>
  </div>

  <!-- Lista de posts -->
  <?php foreach($posts as $p): ?>
      <div class="post">
          <h3><?= htmlspecialchars($p['nome']) ?> <span>@<?= htmlspecialchars($p['username']) ?></span></h3>

          <p><?= nl2br(htmlspecialchars($p['content'])) ?></p>

          <?php if(!empty($p['image'])): ?>
              <img src="/public/<?= htmlspecialchars($p['image']) ?>" style="max-width:100%;">
          <?php endif; ?>

          <form method="POST" action="/public/?page=curtir" style="display:inline;">
              <input type="hidden" name="post_id" value="<?= $p['id'] ?>">
              <button type="submit">
                  <?= $p['i_like'] ? 'Descurtir' : 'Curtir' ?>
              </button>
          </form>

          <small>
              <?= $p['likes_count'] ?> curtidas ·
              <?= date('d/m/Y H:i', strtotime($p['created_at'])) ?>
          </small>
      </div>
  <?php endforeach; ?>

</main>
</body>
</html>
