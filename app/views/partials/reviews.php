<?php
/** Avis clients réels (voir app/config.php). N'affiche rien tant que la liste est vide. */
$reviews = (array) cfg('reviews', []);
if (!$reviews) {
    return;
}
$rating = cfg('rating');
?>
<section class="section section--alt" aria-labelledby="reviews-title">
  <div class="container">
    <p class="eyebrow">Avis clients</p>
    <h2 id="reviews-title">Ce que disent nos clients<?php if ($rating): ?> <small class="rating"><?= icon('star', 'ico ico--sm') ?> <?= e(fr_number($rating['value'], 1)) ?>/5 sur <?= (int) $rating['count'] ?> avis Google</small><?php endif; ?></h2>
    <div class="grid grid--3 reviews">
      <?php foreach (array_slice($reviews, 0, 6) as $r): ?>
      <figure class="review">
        <blockquote><p><?= e($r['text']) ?></p></blockquote>
        <figcaption><strong><?= e($r['author']) ?></strong><?php if (!empty($r['role'])): ?><span><?= e($r['role']) ?></span><?php endif; ?><small><?= e($r['source'] ?? 'Avis client') ?><?= !empty($r['date']) ? ' · ' . e(fr_date(strtotime($r['date'] . '-01'), false)) : '' ?></small></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
    <?php if (cfg('google_business_url')): ?>
    <p class="center"><a class="link-more" href="<?= e(cfg('google_business_url')) ?>" target="_blank" rel="noopener">Lire tous les avis sur Google <?= icon('arrow', 'ico ico--sm') ?></a></p>
    <?php endif; ?>
  </div>
</section>
