<?php $tel = preg_replace('/[^\d+]/', '', $lead['phone']); ?>
<header class="head">
  <div><p class="crumb"><a href="/admin/demandes">← Toutes les demandes</a></p><h1><?= e($lead['name']) ?><?= $lead['company'] !== '' ? ' <small>' . e($lead['company']) . '</small>' : '' ?></h1>
  <p class="muted">Reçue le <?= e(fr_date((int) $lead['created_at'])) ?> · <span class="status status--<?= e($lead['status']) ?>"><?= e(LEAD_STATUSES[$lead['status']] ?? $lead['status']) ?></span><?= $lead['urgency'] === 'urgent' ? ' <span class="status status--urgent">Urgent</span>' : '' ?></p></div>
  <div class="head__actions">
    <a class="btn" href="tel:<?= e($tel) ?>"><?= icon('phone') ?> Appeler</a>
    <a class="btn btn--ghost" href="https://wa.me/<?= e(wa_number($lead['phone'])) ?>" target="_blank" rel="noopener"><?= icon('chat') ?> WhatsApp</a>
    <?php if ($lead['email'] !== ''): ?><a class="btn btn--ghost" href="mailto:<?= e($lead['email']) ?>"><?= icon('mail') ?> Écrire</a><?php endif; ?>
  </div>
</header>
<?php if ($saved): ?><p class="alert alert--ok" role="status">Modifications enregistrées.</p><?php endif; ?>

<section class="cols">
  <div class="card">
    <h2>La demande</h2>
    <dl class="dl">
      <dt>Téléphone</dt><dd><a href="tel:<?= e($tel) ?>"><?= e($lead['phone']) ?></a></dd>
      <?php if ($lead['email'] !== ''): ?><dt>E-mail</dt><dd><a href="mailto:<?= e($lead['email']) ?>"><?= e($lead['email']) ?></a></dd><?php endif; ?>
      <dt>Profil</dt><dd><?= e(CLIENT_TYPES[$lead['client_type']] ?? $lead['client_type']) ?></dd>
      <?php if ($lead['lots'] !== ''): ?><dt>Lots gérés</dt><dd><?= e($lead['lots']) ?></dd><?php endif; ?>
      <dt>Besoin</dt><dd><?= e(LEAD_SERVICES[$lead['service']] ?? $lead['service']) ?></dd>
      <dt>Délai souhaité</dt><dd><?= e(LEAD_URGENCIES[$lead['urgency']] ?? $lead['urgency']) ?></dd>
      <?php if ($lead['city'] !== ''): ?><dt>Ville</dt><dd><?= e($lead['city']) ?></dd><?php endif; ?>
      <dt>Page d'envoi</dt><dd><a href="<?= e($lead['page']) ?>" target="_blank" rel="noopener"><?= e($lead['page']) ?></a></dd>
      <dt>Provenance</dt><dd><?= e($lead['source']) ?> <small class="muted">(<?= e(CHANNEL_LABELS[$lead['channel']] ?? $lead['channel']) ?>)</small></dd>
    </dl>
    <h3>Message</h3>
    <p class="message"><?= $lead['message'] !== '' && $lead['message'] !== null ? nl2br(e($lead['message'])) : '<span class="muted">Aucun message.</span>' ?></p>
  </div>
  <div class="card">
    <h2>Suivi</h2>
    <form method="post" class="stack">
      <?= csrf_field() ?>
      <label>Statut
        <select name="status">
          <?php foreach (LEAD_STATUSES as $k => $label): ?><option value="<?= e($k) ?>"<?= $lead['status'] === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label>Montant du devis ou du chantier (€ TTC)
        <input type="number" name="amount" min="0" step="1" value="<?= (int) $lead['amount'] ?>">
      </label>
      <label>Notes internes
        <textarea name="notes" rows="7" placeholder="Rappelé le…, devis envoyé le…, accès par le gardien…"><?= e($lead['notes']) ?></textarea>
      </label>
      <button class="btn" type="submit">Enregistrer</button>
    </form>
    <?php if ($lead['status'] === 'gagne'): ?>
    <hr>
    <h3>Demander un avis</h3>
    <?php if (cfg('google_review_url')): $msg = 'Bonjour, merci de votre confiance. Si vous êtes satisfait de l\'intervention, votre avis en deux minutes nous aiderait beaucoup : ' . cfg('google_review_url') . ' — ' . cfg('owner_first') . ', ' . cfg('brand'); ?>
    <p class="muted">Le chantier est gagné : c'est le bon moment. Le message est prérempli, vous pouvez le modifier avant l'envoi.</p>
    <p><a class="btn btn--ghost" href="https://wa.me/<?= e(wa_number($lead['phone'])) ?>?text=<?= rawurlencode($msg) ?>" target="_blank" rel="noopener"><?= icon('star') ?> Par WhatsApp</a>
       <a class="btn btn--ghost" href="sms:<?= e($tel) ?>?&amp;body=<?= rawurlencode($msg) ?>"><?= icon('mail') ?> Par SMS</a></p>
    <?php else: ?>
    <p class="muted">Renseignez l'adresse d'avis de votre fiche Google dans <code>app/config.php</code> (ligne « google_review_url ») : un bouton apparaîtra ici pour envoyer la demande d'avis en un clic.</p>
    <?php endif; ?>
    <?php endif; ?>
    <hr>
    <form method="post" data-confirm="Supprimer définitivement cette demande ?">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="delete">
      <button class="linkbtn linkbtn--danger" type="submit">Supprimer cette demande</button>
    </form>
  </div>
</section>
