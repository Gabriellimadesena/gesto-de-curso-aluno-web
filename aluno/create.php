
<?php require_once __DIR__ . '/../auth.php'; require_once __DIR__ . '/../db.php'; require_once __DIR__ . '/../header.php'; require_once __DIR__ . '/../flash.php'; ?>
<?php $erro=''; if($_SERVER['REQUEST_METHOD']==='POST'){ $nome=trim($_POST['nome']??''); $mat=trim($_POST['matricula']??''); $curso_id=(int)($_POST['curso_id']??0); if($nome===''||$mat===''||!$curso_id){ $erro='Preencha todos os campos.'; } else { $stmt=$mysqli->prepare("INSERT INTO aluno (nome,matricula,curso_id) VALUES (?,?,?)"); $stmt->bind_param('ssi',$nome,$mat,$curso_id); if($stmt->execute()){ set_flash('success','Aluno criado com sucesso.'); header('Location: /aluno/'); exit; } else { $erro='Erro ao salvar.'; } } } ?>
<h3>Novo Aluno</h3>
<?php if($erro):?><div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div><?php endif;?>
<form method="post" class="row g-3">
  <div class="col-md-6"><label class="form-label">Nome</label><input class="form-control" name="nome" required></div>
  <div class="col-md-3"><label class="form-label">Matrícula</label><input class="form-control" name="matricula" required></div>
  <div class="col-md-3"><label class="form-label">Curso</label><?php $curso_id=null; include __DIR__.'/_curso_select.php'; ?></div>
  <div class="col-12"><a class="btn btn-secondary" href="/aluno/">Voltar</a> <button class="btn btn-primary" type="submit">Salvar</button></div>
</form>
<?php require_once __DIR__ . '/../footer.php'; ?>
