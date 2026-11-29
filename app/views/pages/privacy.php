<section class="section">
  <div class="container container--narrow prose">
    <h1>Politique de confidentialité</h1>
    <p>Cette page explique quelles données sont collectées sur ce site, pourquoi, et comment exercer vos droits. Responsable du traitement : <?= e(cfg('brand')) ?>, <?= e(cfg('owner')) ?> — <a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a>.</p>

    <h2>Formulaire de demande d'intervention ou de devis</h2>
    <ul>
      <li><strong>Données collectées</strong> : nom, téléphone, et si vous les indiquez : e-mail, société, ville, nombre de lots gérés, description de votre demande.</li>
      <li><strong>Finalité</strong> : vous recontacter, établir un devis, organiser et suivre l'intervention.</li>
      <li><strong>Base légale</strong> : mesures précontractuelles prises à votre demande.</li>
      <li><strong>Destinataire</strong> : <?= e(cfg('brand')) ?> uniquement. Vos données ne sont ni vendues ni cédées.</li>
      <li><strong>Durée de conservation</strong> : trois ans après notre dernier échange pour une demande restée sans suite ; les documents comptables (devis signés, factures) sont conservés dix ans, comme la loi l'impose.</li>
    </ul>

    <h2>Mesure d'audience sans cookie</h2>
    <p>Nous mesurons la fréquentation du site avec un outil développé pour ce site et hébergé sur le même serveur. Il ne dépose <strong>aucun cookie</strong>, n'enregistre <strong>pas votre adresse IP</strong> et ne transmet rien à un tiers. Chaque visite est comptée grâce à une empreinte anonyme recalculée chaque jour, ce qui rend impossible le suivi d'une personne d'un jour à l'autre ou d'un site à l'autre. Sont enregistrés : la page consultée, le site de provenance, le type d'appareil et les clics sur le numéro de téléphone, sur WhatsApp et sur l'adresse e-mail.</p>

    <h2>WhatsApp</h2>
    <p>Les boutons WhatsApp ouvrent l'application du même nom, éditée par la société Meta. Rien ne lui est transmis tant que vous ne cliquez pas ; si vous nous écrivez par ce moyen, vos messages et votre numéro sont traités par WhatsApp selon ses propres conditions. Vous pouvez toujours préférer le téléphone, l'e-mail ou le formulaire.</p>

    <h2>Cookies</h2>
    <p>Le site public ne dépose aucun cookie. Aucun bandeau de consentement n'est donc nécessaire.</p>

    <h2>Hébergement des données</h2>
    <p>Les données sont stockées sur les serveurs de notre hébergeur : <?= e(cfg('host_name')) ?>.</p>

    <h2>Vos droits</h2>
    <p>Vous disposez d'un droit d'accès, de rectification, d'effacement, de limitation et d'opposition sur les données qui vous concernent. Pour l'exercer, écrivez à <a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a>. Si vous estimez, après nous avoir contactés, que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL (<a href="https://www.cnil.fr" rel="noopener">cnil.fr</a>).</p>
  </div>
</section>
