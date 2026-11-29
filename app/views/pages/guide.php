<?php
$services = content('services');
$pros = content('pros');
?>
<article>
  <header class="page-hero page-hero--slim">
    <div class="container container--narrow">
      <p class="eyebrow"><?= $g['audience'] === 'pros' ? 'Guide pour gestionnaires et bailleurs' : 'Guide pour particuliers et locataires' ?> · lecture <?= e($g['read']) ?></p>
      <h1><?= e($g['h1']) ?></h1>
      <p class="lead"><?= e($g['lead']) ?></p>
      <p class="byline">Par <a href="/a-propos"><?= e(cfg('owner')) ?></a>, <?= e(cfg('brand')) ?> · mis à jour le <time datetime="<?= e($g['updated'] ?? $g['date']) ?>"><?= e(fr_date(strtotime($g['updated'] ?? $g['date']), false)) ?></time></p>
    </div>
  </header>

  <section class="section">
    <div class="container container--narrow">
      <div class="summary">
        <h2>L'essentiel</h2>
        <ul>
          <?php foreach ($g['summary'] as $point): ?><li><?= e($point) ?></li><?php endforeach; ?>
        </ul>
      </div>
      <div class="prose">
        <?php foreach ($g['sections'] as $sec): ?>
        <h2><?= e($sec['h2']) ?></h2>
        <?= $sec['html'] ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</article>

<?= view('partials/faq', ['faq' => $g['faq']]) ?>

<section class="section section--alt" aria-labelledby="related-title">
  <div class="container">
    <h2 id="related-title">Pour aller plus loin</h2>
    <div class="grid grid--3 cards cards--compact">
      <?php foreach ($g['related'] as $rel):
          if (str_starts_with($rel, 'pro:')) { $k = substr($rel, 4); if (!isset($pros[$k])) continue; $item = $pros[$k]; $href = pro_path($k); }
          else { if (!isset($services[$rel])) continue; $item = $services[$rel]; $href = service_path($rel); } ?>
      <a class="card" href="<?= e($href) ?>">
        <span class="card__icon"><?= icon($item['icon']) ?></span>
        <h3><?= e($item['nav']) ?></h3>
        <p><?= e($item['card']) ?></p>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?= view('partials/cta', ['ctaPro' => $g['audience'] === 'pros']) ?>
