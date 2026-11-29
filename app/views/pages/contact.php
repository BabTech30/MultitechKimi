<?php
$a = cfg('address');
$isPro = ($_GET['profil'] ?? '') === 'pro';
?>
<section class="page-hero page-hero--slim">
  <div class="container">
    <p class="eyebrow"><?= icon('mail', 'ico ico--sm') ?> Contact</p>
    <h1>Demander une intervention ou un devis</h1>
    <p class="lead">Urgence ? Le téléphone est le plus rapide. Pour un devis, une demande programmée ou l'ouverture d'un compte professionnel, utilisez le formulaire.</p>
  </div>
</section>

<section class="section">
  <div class="container layout-aside layout-aside--form">
    <div>
      <?= view('partials/lead-form', ['meta' => $meta, 'old' => $old ?? [], 'errors' => $errors ?? [], 'formType' => $isPro ? 'syndic' : 'particulier', 'formService' => $isPro ? 'contrat' : '']) ?>
    </div>
    <aside class="sidebar">
      <div class="panel">
        <h2>Nous joindre</h2>
        <ul class="contact-list">
          <li><?= icon('phone') ?><div><strong>Téléphone</strong><a href="<?= e(tel_href()) ?>"><?= e(cfg('phone_display')) ?></a><small>Urgences <?= e(cfg('availability')) ?></small></div></li>
          <?php if (wa_enabled()): ?><li><?= icon('chat') ?><div><strong>WhatsApp</strong><a href="<?= e(wa_href()) ?>" target="_blank" rel="noopener">Envoyer un message ou une photo</a><small>Pratique pour montrer la panne avant notre venue</small></div></li><?php endif; ?>
          <li><?= icon('mail') ?><div><strong>E-mail</strong><a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a><small>Devis et demandes non urgentes</small></div></li>
          <li><?= icon('pin') ?><div><strong>Adresse</strong><span><?= e($a['street']) ?><br><?= e($a['postcode'] . ' ' . $a['city']) ?></span><small>Interventions sur site uniquement</small></div></li>
        </ul>
        <hr>
        <p class="panel__title">En cas d'urgence</p>
        <ul class="checklist checklist--muted">
          <li><?= icon('clock', 'ico ico--sm') ?> Intervention sous <?= e(cfg('urgent_delay')) ?> en règle générale</li>
          <li><?= icon('check', 'ico ico--sm') ?> Priorité aux clients professionnels en compte</li>
        </ul>
      </div>
    </aside>
  </div>
</section>
