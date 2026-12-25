<?php
$meta = [
    'title'       => 'Rezervácia ubytovania online – Penzión Eso Bystrička',
    'description' => 'Rezervujte si izbu v penzióne Eso v Bystričke pri Martine. Vyberte termín a typ izby, odhad ceny uvidíte hneď. Bezplatné zrušenie do 1 dňa pred príchodom.',
];
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Rezervácia', '/rezervacia/']]);
$opts = reservation_options();
$pre = (string)($_GET['izba'] ?? '');
$sel = null;
foreach ($opts as $o) if ($o['value'] === $pre) $sel = $o;
// z odkazu „rezervovať izbu“ predvyberieme dvojlôžkovú
if (!$sel) foreach ($opts as $o) if ($o['key'] === $pre) $sel = $o;
$sel ??= $opts[1] ?? $opts[0];
page_hero('Rezervácia', 'Rezervujte si <em>pobyt u nás</em>', 'Vyberte izbu a termín. Cenu uvidíte hneď, rezerváciu vám potvrdíme e-mailom alebo telefonicky.', 'budova', [['Rezervácia', '/rezervacia/']]);
?>
<section class="section section--sand">
  <div class="container">
    <?php if (rooms_full()): full_notice(); else: ?>
    <form class="form resv" id="reservation" method="post" action="/api/kontakt" data-ajax-form data-reservation novalidate>
      <input type="hidden" name="type" value="rezervacia">
      <input type="hidden" name="token" value="<?= e(form_token()) ?>">
      <input type="hidden" name="estimate" value="">
      <div class="hp" aria-hidden="true"><label>Web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

      <div class="resv__main">
        <fieldset class="resv__block">
          <legend class="sr-only">Izba</legend>
          <h2 class="resv__title"><span>1</span>Ktorú izbu chcete?</h2>
          <div class="resv-rooms" role="radiogroup" aria-label="Typ izby">
            <?php foreach ($opts as $o): ?>
            <label class="resv-room">
              <input type="radio" name="room" value="<?= e($o['value']) ?>" data-price="<?= $o['price'] ?>" data-label="<?= e($o['label']) ?>" data-img="<?= e(img_url($o['image'], 800)) ?>"<?= $o['value'] === $sel['value'] ? ' checked' : '' ?>>
              <span class="resv-room__box">
                <?= img($o['image'], '', ['sizes' => '140px']) ?>
                <span class="resv-room__text"><b><?= e($o['name']) ?></b><small><?= e($o['sub']) ?></small></span>
                <span class="resv-room__price"><strong><?= e(money($o['price'])) ?></strong><small>za noc</small></span>
              </span>
            </label>
            <?php endforeach; ?>
          </div>
        </fieldset>

        <fieldset class="resv__block">
          <legend class="sr-only">Termín a hostia</legend>
          <h2 class="resv__title"><span>2</span>Kedy prídete?</h2>
          <div class="field-row">
            <div class="field"><label for="r-from">Príchod *</label><input id="r-from" type="date" name="from" value="<?= e($_GET['od'] ?? '') ?>" data-date-from required></div>
            <div class="field"><label for="r-to">Odchod *</label><input id="r-to" type="date" name="to" value="<?= e($_GET['do'] ?? '') ?>" data-date-to required></div>
            <div class="field"><label for="r-guests">Počet hostí *</label>
              <select id="r-guests" name="guests"><?php $g = (int)($_GET['hostia'] ?? 2); for ($i = 1; $i <= 6; $i++): ?><option value="<?= $i ?>"<?= $i === $g ? ' selected' : '' ?>><?= $i ?></option><?php endfor; ?></select>
            </div>
          </div>
          <div class="extras">
            <span class="extras__label">Chcete niečo navyše?</span>
            <label class="check check--pill"><input type="checkbox" name="extra[]" value="Prístelok"><span><?= icon('bed') ?>Prístelok</span></label>
            <label class="check check--pill"><input type="checkbox" name="extra[]" value="Detská postieľka"><span><?= icon('baby') ?>Detská postieľka</span></label>
            <label class="check check--pill"><input type="checkbox" name="extra[]" value="Neskorý check-out"><span><?= icon('clock') ?>Neskorý check-out</span></label>
          </div>
        </fieldset>

        <fieldset class="resv__block">
          <legend class="sr-only">Vaše údaje</legend>
          <h2 class="resv__title"><span>3</span>Kto ste?</h2>
          <div class="field-row">
            <div class="field"><label for="r-name">Meno a priezvisko *</label><input id="r-name" name="name" type="text" required autocomplete="name"></div>
            <div class="field"><label for="r-phone">Telefón *</label><input id="r-phone" name="phone" type="tel" required autocomplete="tel"></div>
          </div>
          <div class="field"><label for="r-email">E-mail *</label><input id="r-email" name="email" type="email" required autocomplete="email"></div>
          <div class="field"><label for="r-note">Poznámka</label><textarea id="r-note" name="message" rows="3" placeholder="Čas príchodu, špeciálne požiadavky, alergie…"></textarea></div>
          <label class="check"><input type="checkbox" name="consent" value="1" required><span>Súhlasím so spracovaním osobných údajov na účely vybavenia rezervácie a s <a href="/obchodne-podmienky/" target="_blank">obchodnými podmienkami</a>.</span></label>
        </fieldset>
      </div>

      <aside class="resv-sum">
        <div class="resv-sum__photo"><img data-s-img src="<?= e(img_url($sel['image'], 800)) ?>" alt=""></div>
        <div class="resv-sum__body">
          <h2 data-s-room><?= e($sel['label']) ?></h2>
          <dl class="summary" data-summary>
            <dt>Termín</dt><dd data-s-dates>Vyberte dátumy</dd>
            <dt>Počet nocí</dt><dd data-s-nights>–</dd>
            <dt>Cena za noc</dt><dd data-s-price><?= e(money($sel['price'])) ?></dd>
          </dl>
          <p class="resv-sum__total"><span>Spolu približne</span><b data-s-total>0 €</b></p>
          <button class="btn btn--accent btn--lg btn--block" type="submit"><span>Odoslať rezerváciu</span><?= icon('arrow') ?></button>
          <p class="form-status" role="status" aria-live="polite"></p>
          <ul class="resv-sum__ticks">
            <li><?= icon('check') ?>Raňajky, parkovanie a Wi-Fi v cene</li>
            <li><?= icon('check') ?>Bezplatné zrušenie do 1 dňa pred príchodom</li>
            <li><?= icon('check') ?>Príchod od <?= e(cfg('check_in')) ?>, odchod do <?= e(cfg('check_out')) ?></li>
          </ul>
          <a class="resv-sum__tel" href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?>Radšej zavolám: <?= e(cfg('phone')) ?></a>
        </div>
      </aside>
    </form>
    <?php endif; ?>
  </div>
</section>
