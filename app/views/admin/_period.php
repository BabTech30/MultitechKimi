<?php /** Sélecteur de période. Paramètres : $days, $base. */ ?>
<nav class="period" aria-label="Période">
  <?php foreach ([7 => '7 jours', 30 => '30 jours', 90 => '90 jours'] as $d => $label): ?>
  <a href="<?= e($base) ?>?p=<?= $d ?>"<?= $days === $d ? ' class="is-active" aria-current="true"' : '' ?>><?= $label ?></a>
  <?php endforeach; ?>
</nav>
