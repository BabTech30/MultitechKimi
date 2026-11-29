<?php
$qs = static function (array $over) use ($status, $type) {
    $q = array_filter(array_merge(['statut' => $status, 'profil' => $type], $over), static fn($v) => $v !== '');
    return '/admin/demandes' . ($q ? '?' . http_build_query($q) : '');
};
$total = array_sum($counts);
?>
<header class="head">
  <div><h1>Demandes</h1><p class="muted">Chaque formulaire envoyé depuis le site arrive ici. Faites avancer le statut pour suivre ce qui se transforme en chantier.</p></div>
  <a class="btn btn--ghost" href="/admin/demandes.csv<?= $status || $type ? '?' . http_build_query(array_filter(['statut' => $status, 'profil' => $type])) : '' ?>">Exporter (CSV)</a>
</header>

<nav class="filters" aria-label="Filtrer par statut">
  <a href="<?= e($qs(['statut' => ''])) ?>"<?= $status === '' ? ' class="is-active"' : '' ?>>Toutes <b><?= (int) $total ?></b></a>
  <?php foreach (LEAD_STATUSES as $k => $label): ?>
  <a href="<?= e($qs(['statut' => $k])) ?>"<?= $status === $k ? ' class="is-active"' : '' ?>><?= e($label) ?> <b><?= (int) $counts[$k] ?></b></a>
  <?php endforeach; ?>
  <span class="filters__sep"></span>
  <a href="<?= e($qs(['profil' => ''])) ?>"<?= $type === '' ? ' class="is-active"' : '' ?>>Tous profils</a>
  <a href="<?= e($qs(['profil' => 'pro'])) ?>"<?= $type === 'pro' ? ' class="is-active"' : '' ?>>Professionnels</a>
  <a href="<?= e($qs(['profil' => 'particulier'])) ?>"<?= $type === 'particulier' ? ' class="is-active"' : '' ?>>Particuliers</a>
</nav>

<section class="card">
  <?php if (!$leads): ?>
  <p class="empty">Aucune demande ne correspond à ce filtre.</p>
  <?php else: ?>
  <div class="scroll">
  <table class="table table--leads">
    <thead><tr><th>Reçue le</th><th>Contact</th><th>Profil</th><th>Besoin</th><th>Provenance</th><th>Statut</th><th class="num">Montant</th></tr></thead>
    <tbody>
      <?php foreach ($leads as $l): ?>
      <tr>
        <td><small><?= e(fr_date((int) $l['created_at'])) ?></small></td>
        <td><a href="/admin/demandes/<?= (int) $l['id'] ?>"><strong><?= e($l['name']) ?></strong></a><?= $l['company'] !== '' ? '<br><small class="muted">' . e($l['company']) . '</small>' : '' ?><br><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $l['phone'])) ?>"><?= e($l['phone']) ?></a></td>
        <td><?= e(CLIENT_TYPES[$l['client_type']] ?? $l['client_type']) ?><?= $l['lots'] !== '' ? '<br><small class="muted">' . e($l['lots']) . ' lots</small>' : '' ?></td>
        <td><?= e(LEAD_SERVICES[$l['service']] ?? $l['service']) ?><?= $l['urgency'] === 'urgent' ? '<br><span class="status status--urgent">Urgent</span>' : '' ?><?= $l['city'] !== '' ? '<br><small class="muted">' . e($l['city']) . '</small>' : '' ?></td>
        <td><small><?= e($l['source']) ?><br><span class="muted"><?= e($l['page']) ?></span></small></td>
        <td><span class="status status--<?= e($l['status']) ?>"><?= e(LEAD_STATUSES[$l['status']] ?? $l['status']) ?></span></td>
        <td class="num"><?= (int) $l['amount'] > 0 ? fr_number($l['amount']) . ' €' : '—' ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <?php endif; ?>
</section>
