<?php
$meta = [
    'title'       => 'Penzión Eso Bystrička – ubytovanie, reštaurácia, pizzeria | Martin',
    'description' => 'Ubytovanie v Bystričke pri Martine pod Malou Fatrou. 25 izieb, raňajky v cene, parkovanie a Wi-Fi zdarma, reštaurácia, pizzeria s rozvozom a domáca cukráreň.',
    'hero'        => true,
    'preload'     => 'budova',
];
$rooms = data('rooms')['rooms'];
$pizzas = data('pizzas');
$faq = data('faq');
$reviews = data('reviews');
$schema[] = schema_faq($faq);
?>
<section class="hero">
  <div class="hero__media"><?= img('budova', 'Penzión Eso v Bystričke – budova penziónu s kvetmi na oknách', ['eager' => true, 'sizes' => '100vw']) ?></div>
  <div class="hero__shade"></div>
  <div class="container hero__in">
    <p class="hero__badge"><span class="stars-gold">★★★</span> Penzión v Bystričke pri Martine</p>
    <h1>Oddych pod <em>Malou Fatrou</em>, jedlo ako od babky</h1>
    <p class="hero__lead">Pokojné izby, raňajky v cene, reštaurácia, pizzeria s rozvozom a domáca cukráreň – všetko pod jednou strechou, len pár minút od Martina.</p>
    <div class="hero__actions">
      <a class="btn btn--accent btn--lg" href="/rezervacia/"><?= icon('calendar') ?>Rezervovať izbu</a>
      <a class="btn btn--ghost-light btn--lg" href="/pizzeria/"><?= icon('pizza') ?>Objednať pizzu</a>
    </div>
    <ul class="hero__proof">
      <li><b><?= e(cfg('rating.value')) ?> ★</b> <span><?= e(cfg('rating.count')) ?> recenzií na Googli</span></li>
      <li><b>Raňajky</b> <span>v cene ubytovania</span></li>
      <li><b>Parkovanie</b> <span>zdarma, s bránou</span></li>
    </ul>
  </div>
</section>

<div class="booking-wrap">
  <form class="booking container" action="/rezervacia/" method="get" aria-label="Rýchle vyhľadanie izby">
    <div class="booking__field">
      <label for="b-izba"><?= icon('bed') ?>Typ izby</label>
      <select id="b-izba" name="izba">
        <option value="standard">Standard od 35 €</option>
        <option value="deluxe">Deluxe od 45 €</option>
        <option value="rodinna">Rodinná izba 80 €</option>
      </select>
    </div>
    <div class="booking__field">
      <label for="b-od"><?= icon('calendar') ?>Príchod</label>
      <input id="b-od" type="date" name="od" data-date-from required>
    </div>
    <div class="booking__field">
      <label for="b-do"><?= icon('calendar') ?>Odchod</label>
      <input id="b-do" type="date" name="do" data-date-to required>
    </div>
    <div class="booking__field">
      <label for="b-hostia"><?= icon('users') ?>Hostia</label>
      <select id="b-hostia" name="hostia">
        <?php for ($i = 1; $i <= 6; $i++): ?><option value="<?= $i ?>"<?= $i === 2 ? ' selected' : '' ?>><?= $i ?> <?= $i === 1 ? 'osoba' : ($i < 5 ? 'osoby' : 'osôb') ?></option><?php endfor; ?>
      </select>
    </div>
    <button class="btn btn--primary btn--lg booking__submit" type="submit">Overiť termín<?= icon('arrow') ?></button>
  </form>
</div>

<div class="marquee" aria-hidden="true">
  <div class="marquee__track">
    <?php for ($k = 0; $k < 2; $k++): foreach (['Raňajky v cene', 'Wi-Fi zdarma', 'Uzamykateľné parkovisko', 'Rozvoz pizze zdarma v Martine', 'Domáce torty na objednávku', 'Pokojná príroda Malej Fatry', 'Vináreň so slovenskými vínami'] as $t): ?>
      <span><?= icon('star') ?><?= e($t) ?></span>
    <?php endforeach; endfor; ?>
  </div>
</div>

<section class="section">
  <div class="container split">
    <div class="split__media" data-reveal>
      <div class="collage">
        <?= img('izba-1', 'Izba v penzióne Eso', ['class' => 'collage__a', 'sizes' => '(min-width: 900px) 30vw, 60vw']) ?>
        <?= img('jedlo-stol', 'Tradičné slovenské jedlá v reštaurácii Eso', ['class' => 'collage__b', 'sizes' => '(min-width: 900px) 25vw, 50vw']) ?>
        <div class="collage__badge"><b>25</b><span>izieb pre<br>vaše pohodlie</span></div>
      </div>
    </div>
    <div class="split__text" data-reveal>
      <p class="eyebrow">O penzióne</p>
      <h2>Viac než ubytovanie. <em>Miesto, kam sa budete vracať.</em></h2>
      <p class="lead">Penzión Eso je miesto, kde sa spája komfortné ubytovanie, poctivá kuchyňa a sladké potešenie z vlastnej cukrárne. Sídlime v pokojnej Bystričke, na úpätí Malej Fatry a len kúsok od Martina.</p>
      <p>Či hľadáte rodinnú dovolenku, víkendový únik, základňu pre túry a lyžovanie alebo ubytovanie počas služobnej cesty, u nás nájdete čisté izby, ústretový prístup a atmosféru, v ktorej sa cítite ako doma.</p>
      <ul class="tick-list">
        <li><?= icon('check') ?>Vlastná kúpeľňa, TV, Wi-Fi a trezor na každej izbe</li>
        <li><?= icon('check') ?>Bohaté raňajky formou švédskych stolov v cene</li>
        <li><?= icon('check') ?>Parkovanie zdarma, monitorované a uzamykateľné</li>
      </ul>
      <a class="btn btn--primary" href="/ubytovanie/">Pozrieť ubytovanie<?= icon('arrow') ?></a>
    </div>
  </div>
  <div class="container stats" data-reveal>
    <div class="stat"><b data-count="<?= (int)cfg('facts.rooms') ?>">0</b><span>izieb</span></div>
    <div class="stat"><b data-count="<?= (int)cfg('facts.beds') ?>">0</b><span>lôžok vrátane prístelkov</span></div>
    <div class="stat"><b data-count="<?= (int)cfg('facts.seats') ?>">0</b><span>miest v reštaurácii</span></div>
    <div class="stat"><b data-count="4.3" data-decimals="1">0</b><span>priemerné hodnotenie na Googli</span></div>
  </div>
</section>

<section class="section section--sand">
  <div class="container">
    <?php section_head('Naše služby', 'Všetko, čo potrebujete, <em>na jednom mieste</em>', 'Prespite, dobre sa najedzte, doprajte si dezert a vyrazte do hôr. Všetko je len pár krokov od seba.'); ?>
    <div class="bento">
      <a class="tile tile--lg" href="/ubytovanie/" data-reveal>
        <?= img('izba-2', '', ['sizes' => '(min-width: 900px) 50vw, 100vw']) ?>
        <div class="tile__body"><span class="tile__icon"><?= icon('bed') ?></span><h3>Ubytovanie</h3><p>Útulné, moderne zariadené izby – jedno- aj dvojlôžkové, Standard a Deluxe. Od 35 € za noc.</p><span class="tile__more">Zobraziť izby <?= icon('arrow') ?></span></div>
      </a>
      <a class="tile" href="/restauracia/" data-reveal>
        <?= img('jedlo-stol', '', ['sizes' => '(min-width: 900px) 25vw, 100vw']) ?>
        <div class="tile__body"><span class="tile__icon"><?= icon('utensils') ?></span><h3>Reštaurácia</h3><p>Slovenská a medzinárodná kuchyňa z čerstvých surovín.</p><span class="tile__more">Viac <?= icon('arrow') ?></span></div>
      </a>
      <a class="tile" href="/pizzeria/" data-reveal>
        <?= img('pizza-margherita', '', ['sizes' => '(min-width: 900px) 25vw, 100vw']) ?>
        <div class="tile__body"><span class="tile__icon"><?= icon('pizza') ?></span><h3>Pizzeria</h3><p>Pizza z pece, rozvoz zdarma v rámci Martina.</p><span class="tile__more">Menu <?= icon('arrow') ?></span></div>
      </a>
      <a class="tile" href="/cukraren/" data-reveal>
        <?= img('torta-ovocna', '', ['sizes' => '(min-width: 900px) 25vw, 100vw']) ?>
        <div class="tile__body"><span class="tile__icon"><?= icon('cake') ?></span><h3>Cukráreň</h3><p>Domáce zákusky, torty a koláče na objednávku.</p><span class="tile__more">Cenník <?= icon('arrow') ?></span></div>
      </a>
      <a class="tile" href="/relax-a-sport/" data-reveal>
        <?= img('okolie-hrebene', '', ['sizes' => '(min-width: 900px) 25vw, 100vw']) ?>
        <div class="tile__body"><span class="tile__icon"><?= icon('mountain') ?></span><h3>Relax a šport</h3><p>Turistika, cyklistika a lyžovanie v Malej Fatre.</p><span class="tile__more">Objaviť okolie <?= icon('arrow') ?></span></div>
      </a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php section_head('Naše izby', 'Vyberte si izbu, v ktorej sa <em>dobre vyspíte</em>', 'Každá izba má vlastnú kúpeľňu, Wi-Fi a televízor. Raňajky, parkovanie aj internet máte v cene.'); ?>
    <div class="room-grid">
      <?php foreach ($rooms as $r) room_card($r); ?>
    </div>
    <p class="center mt"><a class="btn btn--text" href="/ubytovanie/#cennik">Pozrieť kompletný cenník <?= icon('arrow') ?></a></p>
  </div>
</section>

<section class="section section--dark pizza-teaser">
  <div class="container split split--reverse">
    <div class="split__media" data-reveal>
      <div class="pizza-stack">
        <?= img('pizza-syr', 'Pizza zo zlatistou syrovou plnkou', ['class' => 'pizza-stack__a', 'sizes' => '(min-width: 900px) 30vw, 60vw']) ?>
        <?= img('pizza-margherita', 'Pizza Margherita pečená v peci', ['class' => 'pizza-stack__b', 'sizes' => '(min-width: 900px) 25vw, 50vw']) ?>
        <div class="pizza-stack__sticker"><?= icon('truck') ?><b>Rozvoz zadarmo</b><span>v rámci Martina</span></div>
      </div>
    </div>
    <div class="split__text" data-reveal>
      <p class="eyebrow eyebrow--amber">Pizzeria Eso</p>
      <h2>Pizza z pece, ktorá <em>príde až k vašim dverám</em></h2>
      <p class="lead">Pripravujeme ju zo kvalitných surovín a pečieme v tradičnej peci. Od klasických receptov po sezónne novinky – a od 7,80 €.</p>
      <ul class="menu-mini">
        <?php foreach (array_slice($pizzas, 0, 5) as [$name, $g, $ing, $price]): ?>
          <li><div><b><?= e($name) ?></b><small><?= e($ing) ?></small></div><span><?= e(money($price)) ?></span></li>
        <?php endforeach; ?>
      </ul>
      <div class="hero__actions">
        <a class="btn btn--accent btn--lg" href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?>Objednať: <?= e(cfg('phone')) ?></a>
        <a class="btn btn--ghost-light btn--lg" href="/pizzeria/">Celé menu (<?= count($pizzas) ?> pízz)</a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php section_head('Prečo Eso', 'Prečo si nás hostia <em>vyberajú</em>', 'Naším cieľom je jednoduché: príjemné a pohodlné ubytovanie, priateľská atmosféra a služby, na ktoré sa môžete spoľahnúť.'); ?>
    <div class="features">
      <?php foreach ([
        ['leaf',    'Pokojná poloha', 'Bystrička leží pod Malou Fatrou, v nadmorskej výške okolo 450 m. Ticho, čerstvý vzduch a Martin na dosah.'],
        ['coffee',  'Raňajky v cene', 'Švédske stoly od 7:00 do 9:00 – teplé aj studené jedlá, vrátane vegetariánskych možností.'],
        ['car',     'Bezpečné parkovanie', 'Parkovisko pri penzióne je zdarma, monitorované kamerami a chránené uzamykateľnou bránou.'],
        ['wifi',    'Wi-Fi zdarma', 'Vysokorýchlostné pripojenie v každej izbe – vhodné aj na prácu na cestách.'],
        ['users',   'Rodinná atmosféra', 'Osobný prístup, ochotný personál a rady na výlety. Detská postieľka zdarma.'],
        ['heart',   'Všetko v jednom', 'Reštaurácia, pizzeria, vináreň a cukráreň v budove. Nemusíte nikam cestovať.'],
      ] as [$ic, $t, $d]): ?>
      <article class="feature" data-reveal><span class="feature__icon"><?= icon($ic) ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--forest explore">
  <div class="container">
    <?php section_head('Okolie a aktivity', 'Malá Fatra, Turiec a Martin <em>máte hneď za dverami</em>', 'Penzión je ideálnou základňou pre turistov, cyklistov aj lyžiarov. Po dni v prírode vás čaká teplé jedlo a pohodlná posteľ.'); ?>
  </div>
  <div class="hscroll" data-reveal>
    <?php foreach ([
        ['okolie-turistika', 'Turistika', 'Veľká lúka, Veterné, Valčianska dolina'],
        ['okolie-cyklistika', 'Cyklistika', 'Trasy pre rodiny aj skúsených cyklistov'],
        ['okolie-lyzovanie', 'Lyžovanie', 'Tri obľúbené strediská v okolí'],
        ['okolie-certova-brana', 'Čertova brána', 'Skalná brána uprostred lesa'],
        ['okolie-skanzen', 'Múzeum slovenskej dediny', 'Skanzen v Martine'],
        ['okolie-wellness', 'Wellness a relax', 'Regenerácia po výlete'],
    ] as [$im, $t, $d]): ?>
    <a class="explore-card" href="/relax-a-sport/"><?= img($im, $t, ['sizes' => '(min-width: 900px) 30vw, 80vw']) ?><div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div></a>
    <?php endforeach; ?>
  </div>
  <p class="center mt"><a class="btn btn--ghost-light" href="/relax-a-sport/">Všetky tipy na výlety <?= icon('arrow') ?></a></p>
</section>

<section class="section">
  <div class="container">
    <?php section_head('Recenzie', 'Čo hovoria <em>naši hostia</em>', 'Spokojnosť hostí je pre nás najdôležitejšia. Vaše odozvy nás inšpirujú k neustálemu zlepšovaniu.'); ?>
    <div class="rating-badge" data-reveal>
      <b><?= e(cfg('rating.value')) ?></b>
      <div><?= stars(5) ?><span><?= e(cfg('rating.count')) ?> recenzií na Googli</span></div>
    </div>
    <div class="reviews">
      <?php foreach ($reviews as [$who, $n, $text]): ?>
      <figure class="review" data-reveal>
        <?= stars($n) ?>
        <blockquote><p>„<?= e($text) ?>“</p></blockquote>
        <figcaption><span class="avatar"><?= e(mb_strtoupper(mb_substr($who, 0, 1))) ?></span><b><?= e($who) ?></b></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="container split">
    <div class="split__text" data-reveal>
      <p class="eyebrow">Kde nás nájdete</p>
      <h2>Bystrička 235, <em>len pár minút od Martina</em></h2>
      <p class="lead">Sme v pokojnej obci Bystrička v okrese Martin, pod pohorím Malá Fatra. Autom sa k nám dostanete rýchlo a parkovanie je zdarma.</p>
      <div class="info-cards">
        <div class="info-card"><?= icon('pin') ?><div><b>Adresa</b><span><?= e(cfg('address.street')) ?>, <?= e(cfg('address.zip')) ?> <?= e(cfg('address.city')) ?></span></div></div>
        <div class="info-card"><?= icon('phone') ?><div><b>Telefón</b><span><a href="tel:<?= e(cfg('phone_intl')) ?>"><?= e(cfg('phone')) ?></a> · <a href="tel:<?= e(cfg('mobile_intl')) ?>"><?= e(cfg('mobile')) ?></a></span></div></div>
        <div class="info-card"><?= icon('clock') ?><div><b>Reštaurácia</b><span>Po – So 10:00 – 20:00 · <?= open_badge('restaurant') ?></span></div></div>
      </div>
      <a class="btn btn--primary" href="/kontakt/#mapa">Zobraziť mapu a trasu<?= icon('arrow') ?></a>
    </div>
    <div class="split__media" data-reveal>
      <div class="frame"><?= img('okolie-martin-zima', 'Pohľad na Martin a Turčiansku kotlinu v zime', ['sizes' => '(min-width: 900px) 45vw, 100vw']) ?></div>
    </div>
  </div>
</section>

<?php faq_block($faq); ?>

