<?php
$meta = [
    'title'       => 'Rezervácia ubytovania online – Penzión Eso Bystrička',
    'description' => 'Rezervujte si izbu v penzióne Eso v Bystričke pri Martine. Vyberte termín a typ izby, odhad ceny uvidíte hneď. Bezplatné zrušenie do 1 dňa pred príchodom.',
];
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Rezervácia', '/rezervacia/']]);
$opts = [
    ['standard-1', 'Izba Standard – jednoposteľová', 35, 'Standard'],
    ['standard-2', 'Izba Standard – dvojposteľová', 70, 'Standard'],
    ['deluxe-1',   'Izba Deluxe – jednoposteľová', 45, 'Deluxe'],
    ['deluxe-2',   'Izba Deluxe – dvojposteľová', 80, 'Deluxe'],
    ['rodinna',    'Rodinná izba', 80, 'Rodinná'],
];
$pre = $_GET['izba'] ?? 'standard';
$map = ['standard' => 'standard-2', 'deluxe' => 'deluxe-2', 'rodinna' => 'rodinna'];
$sel = $map[$pre] ?? (in_array($pre, array_column($opts, 0), true) ? $pre : 'standard-2');
page_hero('Rezervácia', 'Rezervujte si <em>pobyt u nás</em>', 'Vyberte termín a typ izby. Odhad ceny uvidíte hneď, rezerváciu vám potvrdíme e-mailom alebo telefonicky.', 'izba-4', [['Rezervácia', '/rezervacia/']]);
?>
<section class="section">
  <div class="container reserve">
    <form class="form reserve__form" id="reservation" method="post" action="/api/kontakt" data-ajax-form data-reservation novalidate>
      <input type="hidden" name="type" value="rezervacia">
      <input type="hidden" name="token" value="<?= e(form_token()) ?>">
      <input type="hidden" name="estimate" value="">
      <div class="hp" aria-hidden="true"><label>Web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

      <fieldset>
        <legend><span>1</span>Termín a izba</legend>
        <div class="room-pick" role="radiogroup" aria-label="Typ izby">
          <?php foreach ($opts as [$v, $l, $p, $short]): ?>
          <label class="room-pick__item">
            <input type="radio" name="room" value="<?= e($v) ?>" data-price="<?= $p ?>" data-label="<?= e($l) ?>"<?= $v === $sel ? ' checked' : '' ?>>
            <span><b><?= e($short) ?></b><small><?= e(str_ends_with($v, '-1') ? 'jednoposteľová' : (str_ends_with($v, '-2') ? 'dvojposteľová' : 'pre celú rodinu')) ?></small><em><strong><?= $p ?> €</strong> / noc</em></span>
          </label>
          <?php endforeach; ?>
        </div>
        <div class="field-row">
          <div class="field"><label for="r-from">Príchod *</label><input id="r-from" type="date" name="from" value="<?= e($_GET['od'] ?? '') ?>" data-date-from required></div>
          <div class="field"><label for="r-to">Odchod *</label><input id="r-to" type="date" name="to" value="<?= e($_GET['do'] ?? '') ?>" data-date-to required></div>
          <div class="field"><label for="r-guests">Počet hostí *</label>
            <select id="r-guests" name="guests"><?php $g = (int)($_GET['hostia'] ?? 2); for ($i = 1; $i <= 6; $i++): ?><option value="<?= $i ?>"<?= $i === $g ? ' selected' : '' ?>><?= $i ?></option><?php endfor; ?></select>
          </div>
        </div>
        <div class="extras">
          <span class="extras__label">Doplnkové služby</span>
          <label class="check check--pill"><input type="checkbox" name="extra[]" value="Prístelok"><span><?= icon('bed') ?>Prístelok</span></label>
          <label class="check check--pill"><input type="checkbox" name="extra[]" value="Detská postieľka"><span><?= icon('baby') ?>Detská postieľka</span></label>
          <label class="check check--pill"><input type="checkbox" name="extra[]" value="Neskorý check-out"><span><?= icon('clock') ?>Neskorý check-out</span></label>
        </div>
      </fieldset>

      <fieldset>
        <legend><span>2</span>Vaše údaje</legend>
        <div class="field-row">
          <div class="field"><label for="r-name">Meno a priezvisko *</label><input id="r-name" name="name" type="text" required autocomplete="name"></div>
          <div class="field"><label for="r-phone">Telefón *</label><input id="r-phone" name="phone" type="tel" required autocomplete="tel"></div>
        </div>
        <div class="field"><label for="r-email">E-mail *</label><input id="r-email" name="email" type="email" required autocomplete="email"></div>
        <div class="field"><label for="r-note">Poznámka</label><textarea id="r-note" name="message" rows="4" placeholder="Predpokladaný čas príchodu, špeciálne požiadavky, alergie…"></textarea></div>
        <label class="check"><input type="checkbox" name="consent" value="1" required><span>Súhlasím so spracovaním osobných údajov na účely vybavenia rezervácie a s <a href="/obchodne-podmienky/" target="_blank">obchodnými podmienkami</a>.</span></label>
      </fieldset>

      <button class="btn btn--primary btn--lg" type="submit"><span>Odoslať rezerváciu</span><?= icon('arrow') ?></button>
      <p class="form-status" role="status" aria-live="polite"></p>
    </form>

    <aside class="reserve__side">
      <div class="side-card side-card--sticky">
        <h2 class="h4">Súhrn pobytu</h2>
        <dl class="summary" data-summary>
          <dt>Izba</dt><dd data-s-room>–</dd>
          <dt>Termín</dt><dd data-s-dates>Vyberte dátumy</dd>
          <dt>Počet nocí</dt><dd data-s-nights>–</dd>
          <dt>Cena za noc</dt><dd data-s-price>–</dd>
        </dl>
        <p class="summary__total"><span>Odhad ceny</span><b data-s-total>0 €</b></p>
        <p class="side-card__note">Orientačný odhad bez prístelkov a ďalších služieb. Konečnú cenu vám potvrdíme pri vybavení rezervácie. Raňajky sú v cene.</p>
        <ul class="side-card__bullets">
          <li><?= icon('check') ?>Bezplatné zrušenie do 1 dňa pred príchodom</li>
          <li><?= icon('check') ?>Parkovanie a Wi-Fi zdarma</li>
          <li><?= icon('check') ?>Príchod od <?= e(cfg('check_in')) ?>, odchod do <?= e(cfg('check_out')) ?></li>
        </ul>
        <a class="btn btn--outline btn--block" href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?>Radšej zavolám: <?= e(cfg('phone')) ?></a>
      </div>
    </aside>
  </div>
</section>
