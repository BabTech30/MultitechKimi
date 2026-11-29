<?php
$maxSource = max(array_merge([1], array_column($sources['detail'], 'visitors')));
$totalDevices = max(1, array_sum(array_column($devices, 'visitors')));
?>
<header class="head">
  <div><h1>Audience</h1><p class="muted">Mesure sans cookie, hébergée sur votre serveur. Les robots ne sont pas comptés.</p></div>
  <?= view('admin/_period', ['days' => $days, 'base' => '/admin/audience']) ?>
</header>

<section class="tiles tiles--4">
  <?= view('admin/_tile', ['label' => 'Visiteurs', 'value' => fr_number($kpis['visitors']), 'hint' => 'Personnes différentes par jour']) ?>
  <?= view('admin/_tile', ['label' => 'Pages vues', 'value' => fr_number($kpis['views']), 'hint' => $kpis['visitors'] ? fr_number($kpis['views'] / $kpis['visitors'], 1) . ' pages par visiteur' : '']) ?>
  <?= view('admin/_tile', ['label' => 'Clics téléphone', 'value' => fr_number($kpis['tel']), 'hint' => 'Appels lancés depuis le site']) ?>
  <?= view('admin/_tile', ['label' => 'Clics WhatsApp', 'value' => fr_number($kpis['whatsapp']), 'hint' => fr_number($kpis['email']) . ' clic' . ($kpis['email'] > 1 ? 's' : '') . ' sur l\'e-mail']) ?>
</section>

<section class="card">
  <h2>Visiteurs par jour</h2>
  <?= svg_daily_bars(array_map(static fn($d) => $d['visitors'], $daily), '#0e9f72', 'visiteurs') ?>
</section>

<section class="cols">
  <div class="card">
    <h2>Sources détaillées</h2>
    <?php if (!$sources['detail']): ?><p class="empty">Pas encore de données.</p><?php else: ?>
    <table class="bars">
      <thead><tr><th>Source</th><th class="num">Visiteurs</th></tr></thead>
      <tbody>
        <?php foreach ($sources['detail'] as $s): ?>
        <tr>
          <td><span class="bars__label"><?= e($s['source']) ?> <small class="muted"><?= e(CHANNEL_LABELS[$s['channel']] ?? $s['channel']) ?></small></span><span class="bars__track"><span class="bars__fill" style="width:<?= round(100 * $s['visitors'] / $maxSource, 1) ?>%"></span></span></td>
          <td class="num"><?= fr_number($s['visitors']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
    <p class="hint">Astuce : dans votre fiche Google Business, mettez comme lien du site <code><?= e(url('/')) ?>?utm_source=google&amp;utm_medium=fiche</code> pour distinguer les visites venues de Google Maps.</p>
  </div>
  <div class="card">
    <h2>Appareils</h2>
    <?php if (!$devices): ?><p class="empty">Pas encore de données.</p><?php else: ?>
    <table class="bars">
      <thead><tr><th>Appareil</th><th class="num">Visiteurs</th><th class="num">Part</th></tr></thead>
      <tbody>
        <?php foreach ($devices as $d): ?>
        <tr>
          <td><span class="bars__label"><?= e(ucfirst($d['device'])) ?></span><span class="bars__track"><span class="bars__fill" style="width:<?= round(100 * $d['visitors'] / $totalDevices, 1) ?>%"></span></span></td>
          <td class="num"><?= fr_number($d['visitors']) ?></td>
          <td class="num"><?= fr_number(100 * $d['visitors'] / $totalDevices) ?> %</td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</section>

<section class="card">
  <h2>Toutes les pages</h2>
  <?php if (!$pages): ?><p class="empty">Pas encore de données.</p><?php else: ?>
  <div class="scroll">
  <table class="table">
    <thead><tr><th>Page</th><th class="num">Visiteurs</th><th class="num">Pages vues</th><th class="num" title="Clics sur le téléphone et sur WhatsApp">Appels</th><th class="num">Demandes</th><th class="num">Taux de contact</th></tr></thead>
    <tbody>
      <?php foreach ($pages as $p): ?>
      <tr><td><a href="<?= e($p['path']) ?>" target="_blank" rel="noopener"><?= e($p['path']) ?></a></td><td class="num"><?= fr_number($p['visitors']) ?></td><td class="num"><?= fr_number($p['views']) ?></td><td class="num"><?= fr_number($p['tel']) ?></td><td class="num"><?= fr_number($p['form']) ?></td><td class="num"><?= $p['visitors'] ? fr_number(100 * ($p['tel'] + $p['form']) / $p['visitors'], 1) . ' %' : '—' ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <?php endif; ?>
</section>
