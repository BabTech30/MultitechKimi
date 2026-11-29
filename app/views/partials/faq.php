<?php /** Questions fréquentes. Paramètres : $faq, $faqTitle (facultatif). */ ?>
<section class="section" aria-labelledby="faq-title">
  <div class="container container--narrow">
    <h2 id="faq-title"><?= e($faqTitle ?? 'Questions fréquentes') ?></h2>
    <div class="faq">
      <?php foreach ($faq as $i => $item): ?>
      <details<?= $i === 0 ? ' open' : '' ?>>
        <summary><?= e($item['q']) ?></summary>
        <div class="faq__a"><p><?= $item['a'] ?></p></div>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
