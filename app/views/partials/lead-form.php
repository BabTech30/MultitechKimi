<?php
/**
 * Formulaire de demande d'intervention / de devis.
 * Paramètres facultatifs : $formType (profil présélectionné), $formService, $old, $errors, $formTitle, $formIntro.
 */
$old = $old ?? [];
$errors = $errors ?? [];
$val = static fn(string $k, string $default = '') => (string) ($old[$k] ?? $default);
$type = $val('client_type', $formType ?? 'particulier');
$service = $val('service', $formService ?? '');
$isPro = $type !== 'particulier';
$err = static fn(string $k) => isset($errors[$k]) ? '<p class="field__error">' . e($errors[$k]) . '</p>' : '';
?>
<form class="form<?= $isPro ? ' is-pro' : '' ?>" method="post" action="/api/demande" id="demande" data-lead-form>
  <?php if (!empty($formTitle)): ?><h2 class="form__title"><?= e($formTitle) ?></h2><?php endif; ?>
  <?php if (!empty($formIntro)): ?><p class="form__intro"><?= e($formIntro) ?></p><?php endif; ?>
  <?php if (isset($errors['form'])): ?><p class="form__alert" role="alert"><?= e($errors['form']) ?></p><?php endif; ?>
  <?php if ($errors && !isset($errors['form'])): ?><p class="form__alert" role="alert">Quelques informations sont à corriger ci-dessous.</p><?php endif; ?>

  <fieldset class="field field--full">
    <legend>Vous êtes</legend>
    <div class="pills">
      <?php foreach (CLIENT_TYPES as $k => $label): ?>
      <label class="pill"><input type="radio" name="client_type" value="<?= e($k) ?>"<?= $type === $k ? ' checked' : '' ?> required><span><?= e($label) ?></span></label>
      <?php endforeach; ?>
    </div>
    <?= $err('client_type') ?>
  </fieldset>

  <div class="field">
    <label for="f-service">Votre besoin</label>
    <select id="f-service" name="service">
      <?php foreach (LEAD_SERVICES as $k => $label): ?>
      <option value="<?= e($k) ?>"<?= $service === $k ? ' selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="field">
    <label for="f-urgency">Délai souhaité</label>
    <select id="f-urgency" name="urgency">
      <?php foreach (LEAD_URGENCIES as $k => $label): ?>
      <option value="<?= e($k) ?>"<?= $val('urgency', 'planifie') === $k ? ' selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="field">
    <label for="f-name">Nom et prénom <abbr title="obligatoire">*</abbr></label>
    <input id="f-name" name="name" type="text" autocomplete="name" required minlength="2" maxlength="120" value="<?= e($val('name')) ?>">
    <?= $err('name') ?>
  </div>
  <div class="field">
    <label for="f-phone">Téléphone <abbr title="obligatoire">*</abbr></label>
    <input id="f-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" required maxlength="30" value="<?= e($val('phone')) ?>">
    <?= $err('phone') ?>
  </div>

  <div class="field field--pro">
    <label for="f-company">Société / cabinet</label>
    <input id="f-company" name="company" type="text" autocomplete="organization" maxlength="160" value="<?= e($val('company')) ?>">
  </div>
  <div class="field field--pro">
    <label for="f-lots">Lots ou logements gérés</label>
    <select id="f-lots" name="lots">
      <?php foreach (['' => 'Non précisé', '1-20' => 'Moins de 20', '20-100' => '20 à 100', '100-500' => '100 à 500', '500+' => 'Plus de 500'] as $k => $label): ?>
      <option value="<?= e($k) ?>"<?= $val('lots') === $k ? ' selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="field">
    <label for="f-email">E-mail</label>
    <input id="f-email" name="email" type="email" autocomplete="email" maxlength="160" value="<?= e($val('email')) ?>">
    <?= $err('email') ?>
  </div>
  <div class="field">
    <label for="f-city">Ville de l'intervention</label>
    <input id="f-city" name="city" type="text" list="f-cities" autocomplete="address-level2" maxlength="80" value="<?= e($val('city')) ?>">
    <datalist id="f-cities">
      <option value="Montpellier">
      <?php foreach (content('cities') as $c): ?><option value="<?= e($c['name']) ?>"><?php endforeach; ?>
    </datalist>
  </div>

  <div class="field field--full">
    <label for="f-message">Décrivez la situation</label>
    <textarea id="f-message" name="message" rows="4" maxlength="3000" placeholder="Ex. : fuite au plafond du hall, résidence de 24 lots, accès par le gardien…"><?= e($val('message')) ?></textarea>
  </div>

  <div class="field field--full field--check">
    <label><input type="checkbox" name="consent" value="1" required<?= isset($old['phone']) ? ' checked' : '' ?>> <span>J'accepte d'être recontacté au sujet de ma demande. Mes données ne servent qu'à cela (<a href="/politique-de-confidentialite">confidentialité</a>).</span></label>
    <?= $err('consent') ?>
  </div>

  <div class="hp" aria-hidden="true">
    <label for="f-website">Ne pas remplir ce champ</label>
    <input id="f-website" name="website" type="text" tabindex="-1" autocomplete="off">
  </div>
  <input type="hidden" name="_t" value="<?= e(form_token()) ?>">
  <input type="hidden" name="page" value="<?= e($old['page'] ?? ($meta['path'] ?? '/')) ?>">

  <div class="field field--full form__actions">
    <button class="btn btn--primary btn--lg" type="submit">Envoyer ma demande</button>
    <p class="form__hint">Urgence ? Appelez directement le <a href="<?= e(tel_href()) ?>"><strong><?= e(cfg('phone_display')) ?></strong></a>, <?= e(cfg('availability')) ?>.</p>
  </div>
</form>
