<?php
if(!isset($salas)) {
  $salas = [];
}
$logado = isset($_SESSION['usuario_id']);
?>

<main class="container mapa-page">
  <header class="mapa-header">
    <h1 class="page-title">Mapa de Salas</h1>
    <p class="mapa-intro">Todas as salas disponíveis para reserva.
      <?php if (!$logado) : ?>
        Faça <a href="<?= (BASE_URL === '' ? '' : BASE_URL . '/') ?>index.php?c=auth&a=login">login</a> para reservar.
      <?php endif; ?>
    </p>
  </header>

  <section class="mapa-table-section">
    <div class="table-wrapper card">
      <table class="mapa-table">
        <thead>
          <tr>
            <th>Sala</th>
            <th>Capacidade</th>
            <th>Andar</th>
            <th>Recursos</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          foreach ($salas as $sala):
          ?>
          <tr>
            <td><strong><?= htmlspecialchars($sala['nome']) ?></strong></td>
            <td><?= $sala['capacidade'] ?> pessoas</td>
            <td><?= $sala['andar'] ?></td>
            <td><?= $sala['recursos'] ?></td>
            <td><span class="badge <?= $sala['badge_classe'] ?? '' ?>"><?= $sala['badge_texto'] ?? '' ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>