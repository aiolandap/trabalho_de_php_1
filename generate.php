<?php
$post = filter_input_array(INPUT_POST, FILTER_UNSAFE_RAW) ?? [];
function h($str){ return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }
$nome = h($post['nome'] ?? '');
$email = h($post['email'] ?? '');
$telefone = h($post['telefone'] ?? '');
$endereco = h($post['endereco'] ?? '');
$habilidades = nl2br(h($post['habilidades'] ?? ''));
$experiencias = $post['experiencias'] ?? [];
$referencias = $post['referencias'] ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Currículo de <?= $nome ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
.cv{background:#fff;padding:20px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
.section-title{font-size:1.2rem;margin-bottom:8px;font-weight:600;}
.small{font-size:0.9rem;color:#555;}
@media print{
  body *{visibility:hidden;}
  .cv,.cv *{visibility:visible;}
  .cv{position:absolute;top:0;left:0;width:100%;}
}
</style>
</head>
<body>
<div class="container my-4">
  <div class="d-flex justify-content-between align-items-center no-print mb-3">
    <a href="index.php" class="btn btn-outline-secondary">&larr; Voltar</a>
    <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir/Baixar</button>
  </div>

  <div class="cv">
    <header class="mb-3 pb-2 border-bottom">
      <h1 class="h3 mb-1"><?= $nome ?></h1>
      <div class="text-muted small">
        <?= $email ? "<span><strong>Email:</strong> $email &middot; </span>" : '' ?>
        <?= $telefone ? "<span><strong>Tel.:</strong> $telefone &middot; </span>" : '' ?>
        <?= $endereco ? "<span><strong>End.:</strong> $endereco</span>" : '' ?>
      </div>
    </header>

    <?php if(!empty($experiencias)): ?>
    <section class="mb-4">
      <h2 class="section-title">Experiência Profissional</h2>
      <?php foreach($experiencias as $exp): ?>
        <div class="mb-3">
          <?= !empty($exp['cargo']) ? "<strong>".h($exp['cargo'])."</strong>" : '' ?>
          <?= !empty($exp['empresa']) ? " — ".h($exp['empresa']) : '' ?>
          <?= !empty($exp['periodo']) ? " <span class='text-muted'>(".h($exp['periodo']).")</span>" : '' ?>
          <?= !empty($exp['descricao']) ? "<div class='small'>".nl2br(h($exp['descricao']))."</div>" : '' ?>
        </div>
      <?php endforeach; ?>
    </section>
    <?php endif; ?>

    <?php if($habilidades): ?>
    <section class="mb-4">
      <h2 class="section-title">Habilidades</h2>
      <p><?= $habilidades ?></p>
    </section>
    <?php endif; ?>

    <?php if(!empty($referencias)): ?>
    <section>
      <h2 class="section-title">Referências</h2>
      <?php foreach($referencias as $ref): ?>
        <div class="mb-2">
          <?= !empty($ref['nome']) ? "<strong>".h($ref['nome'])."</strong>" : '' ?>
          <?= !empty($ref['contato']) ? " — <span class='text-muted'>".h($ref['contato'])."</span>" : '' ?>
        </div>
      <?php endforeach; ?>
    </section>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
