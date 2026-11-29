<?php $configured = !empty($report['configured']); ?>
<header class="head">
  <div><h1>Positions Google</h1><p class="muted">Vos requêtes, clics et positions moyennes, lus directement dans Google Search Console (28 derniers jours).</p></div>
  <?php if ($configured): ?>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="refresh"><button class="btn btn--ghost" type="submit">Actualiser</button></form>
  <?php endif; ?>
</header>
<?php if ($notice): ?><p class="alert alert--ok" role="status"><?= e($notice) ?></p><?php endif; ?>
<?php if ($error): ?><p class="alert alert--error" role="alert"><?= e($error) ?></p><?php endif; ?>
<?php if (!empty($report['error'])): ?><p class="alert alert--error" role="alert"><strong>Lecture impossible.</strong> <?= e($report['error']) ?> — vérifiez la propriété et que l'adresse du compte de service a bien été ajoutée comme utilisateur dans Search Console.</p><?php endif; ?>

<?php if ($configured && empty($report['error'])): $t = $report['totals']; ?>
<section class="tiles tiles--4">
  <?= view('admin/_tile', ['label' => 'Clics depuis Google', 'value' => fr_number($t['clicks']), 'hint' => 'Du ' . date('d/m', strtotime($report['start'])) . ' au ' . date('d/m', strtotime($report['end']))]) ?>
  <?= view('admin/_tile', ['label' => 'Affichages', 'value' => fr_number($t['impressions']), 'hint' => 'Fois où le site est apparu']) ?>
  <?= view('admin/_tile', ['label' => 'Taux de clic', 'value' => fr_number($t['ctr'], 1) . ' %', 'hint' => 'Clics ÷ affichages']) ?>
  <?= view('admin/_tile', ['label' => 'Position moyenne', 'value' => fr_number($t['position'], 1), 'hint' => '1 = premier résultat']) ?>
</section>
<?php endif; ?>

<section class="card">
  <h2>Vos mots-clés prioritaires</h2>
  <p class="muted">Liste modifiable dans <code>app/config.php</code> (« target_keywords »).</p>
  <div class="scroll">
  <table class="table">
    <thead><tr><th>Mot-clé</th><th class="num">Position</th><th class="num">Clics</th><th class="num">Affichages</th><th class="num">Taux de clic</th></tr></thead>
    <tbody>
      <?php foreach ($targets as $kw => $row): ?>
      <tr>
        <td><?= e($kw) ?></td>
        <?php if ($row): ?>
        <td class="num"><span class="pos pos--<?= $row['position'] <= 3 ? 'top' : ($row['position'] <= 10 ? 'page1' : 'far') ?>"><?= fr_number($row['position'], 1) ?></span></td>
        <td class="num"><?= fr_number($row['clicks']) ?></td><td class="num"><?= fr_number($row['impressions']) ?></td><td class="num"><?= fr_number($row['ctr'], 1) ?> %</td>
        <?php else: ?>
        <td class="num muted" colspan="4"><?= $configured && empty($report['error']) ? 'Pas encore visible sur cette requête' : '—' ?></td>
        <?php endif; ?>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <p class="hint">Position 1 à 3 : haut de page · 4 à 10 : première page · au-delà : à travailler.</p>
</section>

<?php if (!empty($report['queries'])): ?>
<section class="cols">
  <div class="card">
    <h2>Toutes les requêtes <small><?= count($report['queries']) ?></small></h2>
    <div class="scroll scroll--tall">
    <table class="table">
      <thead><tr><th>Requête</th><th class="num">Pos.</th><th class="num">Clics</th><th class="num">Affich.</th></tr></thead>
      <tbody>
        <?php foreach ($report['queries'] as $q): ?>
        <tr><td><?= e($q['key']) ?></td><td class="num"><?= fr_number($q['position'], 1) ?></td><td class="num"><?= fr_number($q['clicks']) ?></td><td class="num"><?= fr_number($q['impressions']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
  <div class="card">
    <h2>Pages les plus vues dans Google</h2>
    <div class="scroll scroll--tall">
    <table class="table">
      <thead><tr><th>Page</th><th class="num">Pos.</th><th class="num">Clics</th><th class="num">Affich.</th></tr></thead>
      <tbody>
        <?php foreach ($report['pages'] as $p): ?>
        <tr><td><?= e((string) parse_url($p['key'], PHP_URL_PATH)) ?></td><td class="num"><?= fr_number($p['position'], 1) ?></td><td class="num"><?= fr_number($p['clicks']) ?></td><td class="num"><?= fr_number($p['impressions']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="card">
  <h2><?= gsc_configured() ? 'Connexion à Google Search Console' : 'Connecter Google Search Console' ?></h2>
  <?php if (!gsc_configured()): ?>
  <ol class="guide">
    <li>Ajoutez votre site dans <strong>Google Search Console</strong> (search.google.com/search-console) et validez-en la propriété.</li>
    <li>Dans <strong>Google Cloud</strong> (console.cloud.google.com), créez un projet, activez « Google Search Console API », puis créez un <strong>compte de service</strong> et téléchargez sa <strong>clé JSON</strong>.</li>
    <li>Dans Search Console &gt; Paramètres &gt; Utilisateurs et autorisations, ajoutez l'adresse e-mail du compte de service (elle finit par <code>…iam.gserviceaccount.com</code>) avec un accès « Restreint ».</li>
    <li>Collez ci-dessous le nom de la propriété et le contenu du fichier JSON.</li>
  </ol>
  <p class="muted">Le guide pas à pas est dans <code>docs/DEPLOIEMENT-HOSTINGER.md</code>.</p>
  <?php else: ?>
  <p>Connecté avec le compte <code><?= e($settings['credentials']['client_email']) ?></code><?= !empty($report['fetched_at']) ? ' · données lues le ' . e(fr_date((int) $report['fetched_at'])) : '' ?>.</p>
  <?php endif; ?>
  <form method="post" class="stack">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <label>Propriété Search Console
      <input type="text" name="site" value="<?= e($settings['site']) ?>" placeholder="sc-domain:multitech34.fr" required>
    </label>
    <label>Clé JSON du compte de service <?= gsc_configured() ? '(laissez vide pour conserver la clé actuelle)' : '' ?>
      <textarea name="credentials" rows="5" placeholder='{ "type": "service_account", … }' autocomplete="off" spellcheck="false"<?= gsc_configured() ? '' : ' required' ?>></textarea>
    </label>
    <button class="btn" type="submit">Enregistrer</button>
  </form>
  <?php if (gsc_configured()): ?>
  <hr>
  <form method="post" data-confirm="Supprimer la connexion à Google ?"><?= csrf_field() ?><input type="hidden" name="action" value="disconnect"><button class="linkbtn linkbtn--danger" type="submit">Supprimer la connexion</button></form>
  <?php endif; ?>
</section>
