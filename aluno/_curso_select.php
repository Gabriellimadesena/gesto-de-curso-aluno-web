
<?php $stmtC=$mysqli->prepare("SELECT id, nome FROM curso ORDER BY nome"); $stmtC->execute(); $cursos=$stmtC->get_result(); ?>
<select name="curso_id" class="form-select" required>
  <option value="">Selecione um curso...</option>
  <?php while($c=$cursos->fetch_assoc()): ?>
    <option value="<?= $c['id'] ?>" <?= isset($curso_id) && (int)$curso_id === (int)$c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nome']) ?></option>
  <?php endwhile; ?>
</select>
