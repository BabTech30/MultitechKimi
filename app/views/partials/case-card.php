<?php
/** Une réalisation. Paramètres : $case, $slug, $full (bool : texte complet). */
$services = content('services');
$svc = $services[$case['service']] ?? null;
$photos = [];
foreach ($case['photos'] ?? [] as $ph) {
    $file = ROOT . '/assets/img/chantiers/' . basename($ph['file']);
    if (is_file($file)) {
        $size = @getimagesize($file) ?: [1600, 1200];
        $photos[] = $ph + ['w' => $size[0], 'h' => $size[1]];
    }
}
?>
<article class="case" id="<?= e($slug) ?>">
  <?php if ($photos): ?>
  <div class="case__photos case__photos--<?= min(2, count($photos)) ?>">
    <?php foreach (array_slice($photos, 0, !empty($full) ? 6 : 2) as $ph): ?>
    <figure>
      <img src="/assets/img/chantiers/<?= e(basename($ph['file'])) ?>" alt="<?= e($ph['alt'] ?? $case['title']) ?>" width="<?= (int) $ph['w'] ?>" height="<?= (int) $ph['h'] ?>" loading="lazy" decoding="async">
      <?php if (!empty($ph['label'])): ?><figcaption><?= e($ph['label']) ?></figcaption><?php endif; ?>
    </figure>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <div class="case__body">
    <p class="tag"><?= e($case['client']) ?> · <?= e($case['city']) ?></p>
    <h3><?= e($case['title']) ?></h3>
    <?php if (!empty($full)): ?>
    <dl>
      <dt>Le problème</dt><dd><?= e($case['problem']) ?></dd>
      <dt>Notre intervention</dt><dd><?= e($case['solution']) ?></dd>
      <dt>Le résultat</dt><dd><?= e($case['result']) ?></dd>
    </dl>
    <?php if ($svc): ?><p><a class="link-more" href="<?= e(service_path($case['service'])) ?>"><?= e($svc['nav']) ?> : voir le service <?= icon('arrow', 'ico ico--sm') ?></a></p><?php endif; ?>
    <?php else: ?>
    <p><?= e($case['result']) ?></p>
    <a class="link-more" href="/realisations#<?= e($slug) ?>">Voir le chantier <?= icon('arrow', 'ico ico--sm') ?></a>
    <?php endif; ?>
  </div>
</article>
