<section class="page-hero page-hero--slim">
  <div class="container">
    <p class="eyebrow"><?= icon('euro', 'ico ico--sm') ?> Tarifs <?= (int) cfg('prices_year') ?></p>
    <h1>Tarifs de dépannage à Montpellier : plomberie, chauffage, climatisation, électricité</h1>
    <p class="lead">Nos prix publics sont affichés ici, toutes taxes comprises. La réparation elle-même est toujours chiffrée avant d'être réalisée : vous décidez en connaissance de cause.</p>
  </div>
</section>

<section class="section">
  <div class="container container--narrow">
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Prestation</th><th>Prix TTC</th><th>Ce qui est compris</th></tr></thead>
        <tbody>
          <?php foreach (cfg('prices') as $p): ?>
          <tr>
            <td><strong><?= e($p['label']) ?></strong></td>
            <td class="table__price"><?= (int) $p['price'] === 0 ? 'Gratuit' : ($p['from'] ? 'dès ' : '') . (int) $p['price'] . ' €' ?></td>
            <td><?= e($p['note']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="note">Tarifs indicatifs pour les particuliers, valables sur notre <a href="/zones-intervention">zone d'intervention</a>. Les pièces détachées et les travaux au-delà du diagnostic font l'objet d'un chiffrage préalable.</p>

    <div class="prose">
      <h2>Comment se compose le prix d'un dépannage ?</h2>
      <ol>
        <li><strong>Le forfait dépannage (<?= (int) cfg('prices.depannage.price') ?> € TTC)</strong> : il couvre le déplacement et la recherche de panne.</li>
        <li><strong>La réparation</strong> : main-d'œuvre et pièces, annoncées sur place avant d'être engagées. Si vous refusez, vous ne réglez que le forfait.</li>
        <li><strong>Les travaux plus importants</strong> (remplacement d'un appareil, reprise d'un réseau, remise en état) : ils font l'objet d'un devis écrit, gratuit et sans engagement.</li>
      </ol>
      <h2>Professionnels de l'immobilier : une grille dédiée</h2>
      <p>Syndics, bailleurs et agences bénéficient de conditions fixées à l'avance : grille tarifaire, plafonds d'engagement sans devis, facturation regroupée par immeuble ou par lot. <a href="/professionnels">Voir l'espace professionnels</a> ou <a href="/contact?profil=pro">demander une proposition</a>.</p>
    </div>
  </div>
</section>

<?= view('partials/faq', ['faq' => $faq, 'faqTitle' => 'Questions fréquentes sur les tarifs']) ?>
<?= view('partials/cta') ?>
