<?php
$todo = array_filter($checklist, static fn($c) => !$c['done']);
$maxChannel = max(array_merge([1], array_column($sources['channels'], 'visitors')));
?>
<header class="head">
  <div><h1>Vue d'ensemble</h1><p class="muted">Ce que le site vous rapporte sur les <?= (int) $days ?> derniers jours.</p></div>
  <?= view('admin/_period', ['days' => $days, 'base' => '/admin']) ?>
</header>

<?php if ($newLeads > 0): ?>
<a class="alert alert--action" href="/admin/demandes?statut=nouveau"><?= icon('mail') ?> <strong><?= (int) $newLeads ?> demande<?= $newLeads > 1 ? 's' : '' ?> à traiter</strong> — voir <?= icon('arrow', 'ico ico--sm') ?></a>
<?php endif; ?>

<section class="tiles">
  <?= view('admin/_tile', ['label' => 'Visiteurs', 'value' => fr_number($kpis['visitors']), 'delta' => stats_delta($kpis['visitors'], $prev['visitors']), 'hint' => 'Personnes différentes par jour']) ?>
  <?= view('admin/_tile', ['label' => 'Appels et WhatsApp', 'value' => fr_number($kpis['calls']), 'delta' => stats_delta($kpis['calls'], $prev['calls']), 'hint' => fr_number($kpis['tel']) . ' appel' . ($kpis['tel'] > 1 ? 's' : '') . ' · ' . fr_number($kpis['whatsapp']) . ' WhatsApp']) ?>
  <?= view('admin/_tile', ['label' => 'Demandes reçues', 'value' => fr_number($kpis['leads']), 'delta' => stats_delta($kpis['leads'], $prev['leads']), 'hint' => 'Formulaires envoyés']) ?>
  <?= view('admin/_tile', ['label' => 'Dont professionnels', 'value' => fr_number($kpis['leads_pro']), 'hint' => 'Syndics, bailleurs, agences']) ?>
  <?= view('admin/_tile', ['label' => 'Taux de contact', 'value' => fr_number($kpis['rate'], 1) . ' %', 'hint' => 'Appels, WhatsApp et demandes ÷ visiteurs']) ?>
  <?= view('admin/_tile', ['label' => 'Chiffre gagné', 'value' => fr_number($kpis['won']) . ' €', 'hint' => 'Demandes marquées « Gagné »']) ?>
</section>

<section class="cols">
  <div class="card">
    <h2>Visiteurs par jour</h2>
    <?= svg_daily_bars(array_map(static fn($d) => $d['visitors'], $daily), '#0e9f72', 'visiteurs') ?>
  </div>
  <div class="card">
    <h2>Contacts par jour <small>appels, WhatsApp et demandes</small></h2>
    <?= svg_daily_bars(array_map(static fn($d) => $d['contacts'], $daily), '#c2700a', 'contacts') ?>
  </div>
</section>

<section class="cols">
  <div class="card">
    <h2>D'où viennent vos visiteurs</h2>
    <?php if ($kpis['visitors'] === 0): ?>
    <p class="empty">Aucune visite enregistrée sur la période. Les chiffres apparaîtront dès les premières visites.</p>
    <?php else: ?>
    <table class="bars">
      <thead><tr><th>Canal</th><th class="num">Visiteurs</th><th class="num">Demandes</th></tr></thead>
      <tbody>
        <?php foreach ($sources['channels'] as $c): if ($c['visitors'] === 0 && $c['leads'] === 0) continue; ?>
        <tr>
          <td><span class="bars__label"><?= e($c['label']) ?></span><span class="bars__track"><span class="bars__fill" style="width:<?= round(100 * $c['visitors'] / $maxChannel, 1) ?>%"></span></span></td>
          <td class="num"><?= fr_number($c['visitors']) ?></td>
          <td class="num"><?= fr_number($c['leads']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
    <p class="more"><a href="/admin/audience?p=<?= (int) $days ?>">Détail de l'audience <?= icon('arrow', 'ico ico--sm') ?></a></p>
  </div>
  <div class="card">
    <h2>Les pages qui rapportent</h2>
    <?php if (!$pages): ?>
    <p class="empty">Pas encore de données.</p>
    <?php else: ?>
    <table class="table">
      <thead><tr><th>Page</th><th class="num">Visiteurs</th><th class="num" title="Clics sur le téléphone et sur WhatsApp">Appels</th><th class="num">Demandes</th></tr></thead>
      <tbody>
        <?php foreach ($pages as $p): ?>
        <tr><td><a href="<?= e($p['path']) ?>" target="_blank" rel="noopener"><?= e($p['path']) ?></a></td><td class="num"><?= fr_number($p['visitors']) ?></td><td class="num"><?= fr_number($p['tel']) ?></td><td class="num"><?= fr_number($p['form']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</section>

<section class="cols">
  <div class="card">
    <h2>Dernières demandes</h2>
    <?php if (!$latest): ?>
    <p class="empty">Aucune demande pour l'instant.</p>
    <?php else: ?>
    <table class="table">
      <tbody>
        <?php foreach ($latest as $l): ?>
        <tr>
          <td><a href="/admin/demandes/<?= (int) $l['id'] ?>"><strong><?= e($l['name']) ?></strong></a><br><small class="muted"><?= e(CLIENT_TYPES[$l['client_type']] ?? '') ?> · <?= e(LEAD_SERVICES[$l['service']] ?? '') ?></small></td>
          <td><span class="status status--<?= e($l['status']) ?>"><?= e(LEAD_STATUSES[$l['status']] ?? $l['status']) ?></span></td>
          <td class="num"><small><?= e(fr_date((int) $l['created_at'])) ?></small></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p class="more"><a href="/admin/demandes">Toutes les demandes <?= icon('arrow', 'ico ico--sm') ?></a></p>
    <?php endif; ?>
  </div>
  <div class="card">
    <h2>À faire <small><?= count($checklist) - count($todo) ?>/<?= count($checklist) ?> réglé<?= count($checklist) - count($todo) > 1 ? 's' : '' ?></small></h2>
    <ul class="todo">
      <?php foreach ($checklist as $c): ?>
      <li class="<?= $c['done'] ? 'is-done' : '' ?>"><span class="todo__box" aria-hidden="true"><?= $c['done'] ? '✓' : '' ?></span><div><strong><?= e($c['label']) ?></strong><?php if (!$c['done']): ?><br><small class="muted"><?= e($c['help']) ?></small><?php endif; ?></div></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
