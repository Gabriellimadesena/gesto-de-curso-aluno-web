
<?php require_once __DIR__ . '/../auth.php'; require_once __DIR__ . '/../db.php'; require_once __DIR__ . '/../header.php'; require_once __DIR__ . '/../flash.php'; ?>
<?php $id=(int)($_GET['id']??0); $stmt=$mysqli->prepare("SELECT * FROM aluno WHERE id=?"); $stmt->bind_param('i',$id); $stmt->execute(); $aluno=$stmt->get_result()->fetch_assoc(); if(!$aluno){ echo"<div class='alert alert-warning'>Aluno não encontrado.</div>"; require '../footer.php'; exit; } $erro=''; if($_SERVER['REQUEST_METHOD']==='POST'){ $nome=trim($_POST['nome']??''); $mat=trim($_POST['matricula']??''); $curso_id=(int)($_POST['curso_id']??0); if($nome===''||$mat===''||!$curso_id){ $erro='Preencha todos os campos.'; } else { $stmt=$mysqli->prepare("UPDATE aluno SET nome=?, matricula=?, curso_id=? WHERE id=?"); $stmt->bind_param('ssii',$nome,$mat,$curso_id,$id); if($stmt->execute()){ set_flash('success','Aluno atualizado com sucesso.'); header('Location: /aluno/'); exit; } else { $erro='Erro ao atualizar.'; } } } $curso_id=$aluno['curso_id']; ?>
<h3>Editar Aluno</h3>
<?php if($erro):?><div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div><?php endif;?>
<form method="post" class="row g-3">
  <div class="col-md-6"><label class="form-label">Nome</label><input class="form-control" name="nome" value="<?= htmlspecialchars($aluno['nome']) ?>" required></div>
  <div class="col-md-3"><label class="form-label">Matrícula</label><input class="form-control" name="matricula" value="<?= htmlspecialchars($aluno['matricula']) ?>" required></div>
  <div class="col-md-3"><label class="form-label">Curso</label><?php include __DIR__.'/_curso_select.php'; ?></div>
  <div class="col-12"><a class="btn btn-secondary" href="/aluno/">Voltar</a> <button class="btn btn-primary" type="submit">Salvar</button></div>
</form>
<?php require_once __DIR__ . '/../footer.php'; ?>
