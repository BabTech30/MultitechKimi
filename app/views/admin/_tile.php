<?php
/** Tuile de chiffre clé. Paramètres : $label, $value, $delta (float|null), $hint. */
$delta = $delta ?? null;
?>
<div class="tile">
  <p class="tile__label"><?= e($label) ?></p>
  <p class="tile__value"><?= e($value) ?></p>
  <p class="tile__meta">
    <?php if ($delta !== null): ?>
      <span class="delta delta--<?= $delta >= 0 ? 'up' : 'down' ?>"><?= $delta >= 0 ? '▲' : '▼' ?> <?= fr_number(abs($delta)) ?> %</span> vs période précédente
    <?php else: ?>
      <?= e($hint ?? '') ?>
    <?php endif; ?>
  </p>
</div>
