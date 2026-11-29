<?php /** Preuves de confiance : uniquement des éléments réels (voir app/config.php). */ ?>
<ul class="trust">
  <?php foreach (cfg('certifications') as $c): ?>
  <li><?= icon('shield') ?><span><strong><?= e($c['label']) ?></strong><small><?= e($c['detail']) ?></small></span></li>
  <?php endforeach; ?>
</ul>
