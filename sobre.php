<?php require_once __DIR__ . '/auth.php'; require_once __DIR__ . '/header.php'; ?>

<div class="p-5 mb-4 bg-primary text-white rounded-3">
  <div class="container">
    <h1 class="display-5 mb-1">SUAP+2</h1>
    <h2 class="h5 fw-normal mb-2"><?= htmlspecialchars(APP_NAME) ?></h2>
    <p class="lead mb-0">Sistema de Gestão Acadêmica para organização e acompanhamento de cursos e alunos</p>
  </div>
</div>

<div class="container">
  <div class="row g-4">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="card-title">Visão Geral</h2>
          <p class="card-text">
            SUAP+2 é uma aplicação web desenvolvida para apoiar a gestão de atividades acadêmicas da disciplina <?= htmlspecialchars(DISCIPLINA) ?>.
            O objetivo é fornecer uma interface limpa e segura para o cadastro e acompanhamento de entidades acadêmicas, com foco em usabilidade e eficiência no dia a dia de professores e gestores.
          </p>
          <p class="mb-0"><small class="text-muted">Versão: 1.0.0 — Ambiente de desenvolvimento local (XAMPP / PHP)</small></p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card border-0">
        <div class="card-body">
          <h5 class="card-title">Equipe de Desenvolvimento</h5>

          <div class="d-flex align-items-center mb-3">
            <img src="assets/avatars/gabriel_lima.jpg" alt="Gabriel Lima" class="rounded-circle me-2" style="width:48px;height:48px;object-fit:cover" onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; width=&quot;48&quot; height=&quot;48&quot;><rect width=&quot;100%&quot; height=&quot;100%&quot; fill=&quot;%23dee2e6&quot; /><text x=&quot;50%&quot; y=&quot;55%&quot; font-size=&quot;18&quot; fill=&quot;%23666&quot; text-anchor=&quot;middle&quot; font-family=&quot;Arial&quot;>G</text></svg>';">
            <div>
              <div class="fw-bold">Gabriel Lima</div>
              <div class="small text-muted">Matrícula: segredo</div>
            </div>
          </div>

          <div class="d-flex align-items-center mb-2">
            <img src="assets/avatars/gabriel_silva.jpg" alt="Gabriel Silva" class="rounded-circle me-2" style="width:48px;height:48px;object-fit:cover" onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; width=&quot;48&quot; height=&quot;48&quot;><rect width=&quot;100%&quot; height=&quot;100%&quot; fill=&quot;%23dee2e6&quot; /><text x=&quot;50%&quot; y=&quot;55%&quot; font-size=&quot;18&quot; fill=&quot;%23666&quot; text-anchor=&quot;middle&quot; font-family=&quot;Arial&quot;>S</text></svg>';">
            <div>
              <div class="fw-bold">Gabriel Silva</div>
              <div class="small text-muted">Matrícula: segredo</div>
            </div>
          </div>

          <h6 class="mt-3">Contato</h6>
          <p class="small text-muted mb-0">Para dúvidas ou melhorias, entre em contato com os desenvolvedores.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
