<?php /** Déroulé d'une intervention. Paramètre : $pro (bool) pour la version gestionnaires. */
$steps = !empty($pro) ? [
    ['Vous transmettez la demande', "Par téléphone, e-mail ou formulaire, avec l'adresse, le contact de l'occupant et votre plafond d'engagement."],
    ['Nous organisons l\'accès', "Nous appelons l'occupant, le gardien ou le conseil syndical et nous fixons le créneau."],
    ['Nous intervenons', "Sous " . cfg('urgent_delay') . " en règle générale pour une urgence. Diagnostic, mise en sécurité, réparation ; au-delà du plafond convenu : devis avant travaux."],
    ['Vous recevez le compte rendu', "Photos avant/après, cause, travaux réalisés, suites à prévoir. Facture au bon destinataire."],
] : [
    ['Vous appelez', "Vous décrivez la panne, nous vous indiquons le tarif applicable et une heure d'arrivée réaliste."],
    ['Nous diagnostiquons', "Recherche de la cause et mise en sécurité. Le forfait de " . (int) cfg('prices.depannage.price') . " € TTC couvre le déplacement et le diagnostic."],
    ['Nous réparons', "Vous recevez un devis avant toute réparation. La plupart des pannes sont résolues dès le premier passage."],
    ['Vous gardez une trace', "Facture détaillée et, sur demande, compte rendu avec photos pour votre assurance."],
];
?>
<ol class="steps">
  <?php foreach ($steps as $i => [$t, $d]): ?>
  <li><span class="steps__n"><?= $i + 1 ?></span><div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div></li>
  <?php endforeach; ?>
</ol>
