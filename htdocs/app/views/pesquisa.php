<?php
// pesquisa.php
session_start();
require "conexao.php";
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$me = (int) $_SESSION['user_id'];
$q = trim($_GET['q'] ?? '');

// seguir/unfollow
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target = (int) ($_POST['target_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($target > 0) {
        if ($action === 'follow') {
            $ins = $mysqli->prepare("INSERT IGNORE INTO follows (follower_id, following_id) VALUES (?,?)");
            $ins->bind_param("ii", $me, $target);
            $ins->execute();
        } elseif ($action === 'unfollow') {
            $del = $mysqli->prepare("DELETE FROM follows WHERE follower_id = ? AND following_id = ?");
            $del->bind_param("ii", $me, $target);
            $del->execute();
        }
    }
    header('Location: pesquisa.php?q=' . urlencode($q));
    exit;
}

// resultados
$results = [];
if ($q !== '') {
    $st = $mysqli->prepare("SELECT id, nome, username, avatar FROM users WHERE nome LIKE CONCAT('%', ?, '%') OR username LIKE CONCAT('%', ?, '%') LIMIT 50");
    $st->bind_param("ss", $q, $q);
    $st->execute();
    $results = $st->get_result()->fetch_all(MYSQLI_ASSOC);
}

// quem sigo
$seguindo = [];
$r = $mysqli->query("SELECT following_id FROM follows WHERE follower_id = $me");
while ($row = $r->fetch_assoc()) $seguindo[] = $row['following_id'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Pesquisar</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<h2>Pesquisar usuários</h2>
<form method="GET"><input name="q" value="<?= htmlspecialchars($q) ?>"><button>Buscar</button></form>
<?php foreach($results as $u): ?>
  <div class="user-card">
    <strong><?= htmlspecialchars($u['nome']) ?></strong> @<?= htmlspecialchars($u['username']) ?>
    <form method="POST" style="display:inline">
      <input type="hidden" name="target_id" value="<?= $u['id'] ?>">
      <?php if (in_array($u['id'], $seguindo)): ?>
        <button name="action" value="unfollow">Deixar de seguir</button>
      <?php else: ?>
        <button name="action" value="follow">Seguir</button>
      <?php endif; ?>
    </form>
  </div>
<?php endforeach; ?>
<p><a href="feed.php">Voltar</a></p>
</body>
</html>
