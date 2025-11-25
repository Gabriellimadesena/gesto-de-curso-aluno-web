<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/config.php';
/*
// usuário: admin
// senha: 1234
*/
session_start();
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha   = trim($_POST['senha'] ?? '');
    $stmt = $mysqli->prepare("SELECT id, usuario FROM login WHERE usuario=? AND senha=? LIMIT 1");
    $stmt->bind_param('ss', $usuario, $senha);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) { $_SESSION['usuario']=$row['usuario']; header('Location: sobre.php'); exit; }
    else { $erro='Usuário ou senha inválidos.'; }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Login - <?= htmlspecialchars(APP_NAME) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/assets/css/style.css">
  <style>
    body{display:flex;align-items:center;justify-content:center;height:100vh;background:#f7f7f7}
  </style>
</head>
<body> 
<div class="card shadow" style="min-width:360px;">
  <div class="card-body">
    <div class="text-center mb-3">
      <div class="h5 mb-0">Entrando no <strong>SUAP+2</strong></div>
      <small class="text-muted"><?= htmlspecialchars(APP_NAME) ?></small>
    </div>

    <h4 class="card-title mb-3 text-center visually-hidden"><?= htmlspecialchars(APP_NAME) ?></h4>

    <?php if ($erro): ?><div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div><?php endif; ?>

    <form method="post" autocomplete="off">
      <div class="mb-3">
        <label class="form-label">Usuário</label>
        <input type="text" name="usuario" class="form-control" required autofocus>
      </div>
      <div class="mb-3">
        <label class="form-label">Senha</label>
        <input type="password" name="senha" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100" type="submit">Entrar</button>
    </form>
  </div>
</div>
</body>
</html>
