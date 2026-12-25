<?php
/** Opakované časti šablón */

/** Hlavička vnútornej stránky s fotkou */
function page_hero(string $eyebrow, string $h1, string $lead, string $image, array $crumbs = [], string $extra = ''): void
{
    $GLOBALS['has_hero'] = true;
    ?>
    <section class="page-hero">
      <div class="page-hero__media"><?= img($image, '', ['eager' => true, 'sizes' => '100vw']) ?></div>
      <div class="container page-hero__in">
        <?php if ($crumbs): ?>
        <nav class="crumbs" aria-label="Omrvinková navigácia"><ol>
          <li><a href="/">Domov</a></li>
          <?php foreach ($crumbs as $i => [$name, $path]): ?>
            <li<?= $i === count($crumbs) - 1 ? ' aria-current="page"' : '' ?>><?= $path && $i < count($crumbs) - 1 ? '<a href="' . e($path) . '">' . e($name) . '</a>' : e($name) ?></li>
          <?php endforeach; ?>
        </ol></nav>
        <?php endif; ?>
        <p class="eyebrow eyebrow--light"><?= e($eyebrow) ?></p>
        <h1><?= $h1 ?></h1>
        <p class="lead"><?= e($lead) ?></p>
        <?= $extra ?>
      </div>
    </section>
    <?php
}

function section_head(string $eyebrow, string $title, string $lead = '', string $align = 'center'): void
{
    ?>
    <header class="section-head section-head--<?= e($align) ?>" data-reveal>
      <p class="eyebrow"><?= e($eyebrow) ?></p>
      <h2><?= $title ?></h2>
      <?php if ($lead): ?><p class="lead"><?= $lead ?></p><?php endif; ?>
    </header>
    <?php
}

function faq_block(array $faq, string $title = 'Často kladené otázky'): void
{
    ?>
    <section class="section section--sand" id="faq">
      <div class="container container--narrow">
        <?php section_head('FAQ', $title, 'Odpovede na to, čo sa nás hostia pýtajú najčastejšie. Nenašli ste svoju otázku? Zavolajte nám.'); ?>
        <div class="faq" data-reveal>
          <?php foreach ($faq as $i => [$q, $a]): ?>
          <details class="faq__item"<?= $i === 0 ? ' open' : '' ?>>
            <summary><span><?= e($q) ?></span><i aria-hidden="true"></i></summary>
            <div class="faq__body"><p><?= $a ?></p></div>
          </details>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/** Kontaktný formulár (odosiela sa cez fetch -> /api/kontakt/, funguje aj bez JS) */
function contact_form(string $type = 'kontakt', string $title = 'Napíšte nám', string $lead = 'Odpovieme vám zvyčajne do niekoľkých hodín v pracovných dňoch.'): void
{
    static $n = 0; $n++;
    $id = 'cf' . $n;
    ?>
    <form class="form card-form" id="<?= $id ?>" method="post" action="/api/kontakt" data-ajax-form novalidate>
      <h3><?= e($title) ?></h3>
      <p class="muted"><?= e($lead) ?></p>
      <input type="hidden" name="type" value="<?= e($type) ?>">
      <input type="hidden" name="token" value="<?= e(form_token()) ?>">
      <div class="hp" aria-hidden="true"><label>Web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="field"><label for="<?= $id ?>-name">Vaše meno *</label><input id="<?= $id ?>-name" name="name" type="text" required autocomplete="name"></div>
      <div class="field-row">
        <div class="field"><label for="<?= $id ?>-email">E-mail *</label><input id="<?= $id ?>-email" name="email" type="email" required autocomplete="email"></div>
        <div class="field"><label for="<?= $id ?>-phone">Telefón</label><input id="<?= $id ?>-phone" name="phone" type="tel" autocomplete="tel"></div>
      </div>
      <div class="field"><label for="<?= $id ?>-msg">Správa *</label><textarea id="<?= $id ?>-msg" name="message" rows="5" required></textarea></div>
      <label class="check"><input type="checkbox" name="consent" value="1" required><span>Súhlasím so spracovaním osobných údajov na účely vybavenia správy (<a href="/ochrana-osobnych-udajov/" target="_blank">viac</a>).</span></label>
      <button class="btn btn--primary btn--lg" type="submit"><span>Odoslať správu</span><?= icon('arrow') ?></button>
      <p class="form-status" role="status" aria-live="polite"></p>
    </form>
    <?php
}

/** Karta izby */
function room_card(array $r): void
{
    ?>
    <article class="room-card" data-reveal>
      <a class="room-card__media" href="<?= e(url('ubytovanie/' . $r['slug'])) ?>" tabindex="-1" aria-hidden="true">
        <?= img($r['image'], '', ['sizes' => '(min-width: 900px) 45vw, 100vw']) ?>
        <span class="room-card__price"><small>od</small> <?= e(money($r['from'])) ?> <small>/ noc</small></span>
      </a>
      <div class="room-card__body">
        <h3><a href="<?= e(url('ubytovanie/' . $r['slug'])) ?>"><?= e($r['name']) ?></a></h3>
        <p><?= e($r['short']) ?></p>
        <ul class="chips">
          <?php foreach (array_slice($r['amenities'], 0, 5) as $a): ?><li><?= e($a) ?></li><?php endforeach; ?>
        </ul>
        <div class="room-card__actions">
          <a class="btn btn--primary" href="<?= e(url('ubytovanie/' . $r['slug'])) ?>">Zobraziť izbu</a>
          <a class="btn btn--text" href="/rezervacia/?izba=<?= e(str_replace('izba-', '', $r['slug'])) ?>">Rezervovať <?= icon('arrow') ?></a>
        </div>
      </div>
    </article>
    <?php
}
