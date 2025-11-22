
<?php require_once __DIR__ . '/../auth.php'; require_once __DIR__ . '/../db.php'; require_once __DIR__ . '/../header.php'; require_once __DIR__ . '/../flash.php'; ?>
<?php $id=(int)($_GET['id']??0); $stmt=$mysqli->prepare("SELECT * FROM curso WHERE id=?"); $stmt->bind_param('i',$id); $stmt->execute(); $curso=$stmt->get_result()->fetch_assoc(); if(!$curso){ echo"<div class='alert alert-warning'>Curso não encontrado.</div>"; require '../footer.php'; exit; } $erro=''; if($_SERVER['REQUEST_METHOD']==='POST'){ $nome=trim($_POST['nome']??''); $dur=(int)($_POST['duracao']??0); if($nome===''||$dur<=0){ $erro='Preencha todos os campos com valores válidos.'; } else { $stmt=$mysqli->prepare("UPDATE curso SET nome=?, duracao=? WHERE id=?"); $stmt->bind_param('sii',$nome,$dur,$id); if($stmt->execute()){ set_flash('success','Curso atualizado com sucesso.'); header('Location: /curso/'); exit; } else { $erro='Erro ao atualizar.'; } } } ?>
<h3>Editar Curso</h3>
<?php if($erro):?><div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div><?php endif;?>
<form method="post" class="row g-3">
  <div class="col-md-8"><label class="form-label">Nome</label><input class="form-control" name="nome" value="<?= htmlspecialchars($curso['nome']) ?>" required></div>
  <div class="col-md-4"><label class="form-label">Duração (horas)</label><input class="form-control" type="number" name="duracao" min="1" value="<?= htmlspecialchars($curso['duracao']) ?>" required></div>
  <div class="col-12"><a class="btn btn-secondary" href="/curso/">Voltar</a> <button class="btn btn-primary" type="submit">Salvar</button></div>
</form>
<?php require_once __DIR__ . '/../footer.php'; ?>
