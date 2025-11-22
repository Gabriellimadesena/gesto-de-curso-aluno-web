
<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="/sobre.php"><?= htmlspecialchars(APP_NAME) ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="navMain" class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/sobre.php">Sobre</a></li>
        <li class="nav-item"><a class="nav-link" href="/curso/">Cursos</a></li>
        <li class="nav-item"><a class="nav-link" href="/aluno/">Alunos</a></li>
      </ul>
      <span class="navbar-text me-3">Olá, <?= htmlspecialchars($_SESSION['usuario']) ?></span>
      <a class="btn btn-outline-light" href="/logout.php">Logout</a>
    </div>
  </div>
</nav>
