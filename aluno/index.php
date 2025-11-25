<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../header.php';

$q     = trim($_GET['q'] ?? '');
$page  = max(1, (int)($_GET['page'] ?? 1));
$limit = 5;
$offset = ($page - 1) * $limit;
$where = 'WHERE 1=1';
$params = [];
$types  = '';
if ($q !== '') {
  $where .= ' AND (a.nome LIKE ? OR a.matricula LIKE ? OR c.nome LIKE ?)';
  $like = "%$q%"; $params[] = &$like; $types .= 's'; $params[] = &$like; $types .= 's'; $params[] = &$like; $types .= 's';
}
$sqlCount = "SELECT COUNT(*) AS total FROM aluno a JOIN curso c ON c.id=a.curso_id $where";
$stmt = $mysqli->prepare($sqlCount); if ($types) $stmt->bind_param($types, ...$params); $stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'] ?? 0; $pages = max(1, ceil($total/$limit));
// Alteração: ordenar por ID ao invés de nome
$sql = "SELECT a.id, a.nome, a.matricula, c.nome AS curso FROM aluno a JOIN curso c ON c.id=a.curso_id $where ORDER BY a.id ASC LIMIT ? OFFSET ?";
if ($types) { $typesPage=$types.'ii'; $paramsPage=$params; } else { $typesPage='ii'; $paramsPage=[]; }
$paramsPage[] = &$limit; $paramsPage[] = &$offset;
$stmt = $mysqli->prepare($sql); $stmt->bind_param($typesPage, ...$paramsPage); $stmt->execute(); $res=$stmt->get_result();
?>
<div class="d-flex align-items-center mb-3">
  <h3 class="me-auto">Alunos</h3>
  <a class="btn btn-success" href="create.php">+ Novo Aluno</a>
</div>
<form class="row g-2 mb-3" method="get">
  <div class="col-sm-10"><input class="form-control" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Buscar por nome, matrícula ou curso"></div>
  <div class="col-sm-2 d-grid"><button class="btn btn-primary">Buscar</button></div>
</form>
<div class="table-responsive"><table class="table table-striped">
  <thead><tr><th>#</th><th>Nome</th><th>Matrícula</th><th>Curso</th><th style="width:160px">Ações</th></tr></thead>
  <tbody>
  <?php while($row=$res->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['nome']) ?></td>
      <td><?= htmlspecialchars($row['matricula']) ?></td>
      <td><?= htmlspecialchars($row['curso']) ?></td>
      <td>
        <a class="btn btn-sm btn-warning" href="edit.php?id=<?= $row['id'] ?>">Editar</a>
        <a class="btn btn-sm btn-danger" href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Excluir este aluno?');">Excluir</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table></div>
<nav><ul class="pagination">
  <li class="page-item <?= $page<=1?'disabled':'' ?>"><a class="page-link" href="?q=<?= urlencode($q) ?>&page=<?= $page-1 ?>">« Anterior</a></li>
  <?php for($p=1;$p<=$pages;$p++): ?><li class="page-item <?= $p==$page?'active':'' ?>"><a class="page-link" href="?q=<?= urlencode($q) ?>&page=<?= $p ?>"><?= $p ?></a></li><?php endfor; ?>
  <li class="page-item <?= $page>=$pages?'disabled':'' ?>"><a class="page-link" href="?q=<?= urlencode($q) ?>&page=<?= $page+1 ?>">Próxima »</a></li>
</ul></nav>
<?php require_once __DIR__ . '/../footer.php'; ?>
