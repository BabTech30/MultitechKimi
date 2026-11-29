<?php /** Bandeau d'appel à l'action. Paramètres : $ctaTitle, $ctaText, $ctaPro (bool). */ ?>
<section class="cta-band">
  <div class="container cta-band__in">
    <div>
      <h2><?= e($ctaTitle ?? 'Une urgence ? Un devis ?') ?></h2>
      <p><?= e($ctaText ?? 'Nous répondons ' . cfg('availability') . '. Devis de travaux gratuit et sans engagement.') ?></p>
    </div>
    <div class="cta-band__actions">
      <a class="btn btn--call btn--lg" href="<?= e(tel_href()) ?>"><?= icon('phone') ?> <?= e(cfg('phone_display')) ?></a>
      <?php if (wa_enabled()): ?><a class="btn btn--wa btn--lg" href="<?= e(wa_href()) ?>" target="_blank" rel="noopener"><?= icon('chat') ?> WhatsApp</a><?php endif; ?>
      <a class="btn btn--light btn--lg" href="<?= !empty($ctaPro) ? '/contact?profil=pro' : '/contact' ?>"><?= !empty($ctaPro) ? 'Ouvrir un compte pro' : 'Demander un devis' ?></a>
    </div>
  </div>
</section>
