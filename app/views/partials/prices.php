<?php /** Cartes de prix. Paramètre : $priceKeys (clés de cfg('prices')). */ ?>
<div class="grid grid--3 prices">
  <?php foreach ($priceKeys as $k): $p = cfg('prices.' . $k); if (!$p) continue; ?>
  <div class="price-card">
    <p class="price-card__label"><?= e($p['label']) ?></p>
    <p class="price-card__price"><?php if ((int) $p['price'] === 0): ?>Gratuit<?php else: ?><?= !empty($p['from']) ? '<small>dès</small> ' : '' ?><?= !empty($p['plus']) ? '+ ' : '' ?><?= (int) $p['price'] ?> €<small> TTC</small><?php endif; ?></p>
    <p class="price-card__note"><?= e($p['note']) ?></p>
  </div>
  <?php endforeach; ?>
</div>
