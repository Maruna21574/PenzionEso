<?php
$meta = ['title' => 'Recenzie hostí z Google | Penzión Eso Bystrička', 'description' => 'Čo o Penzióne Eso v Bystričke pri Martine píšu hostia: ubytovanie, raňajky, pizza, zákusky a obsluha. Vybrané recenzie z Google.', 'hero' => true];
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Recenzie', '/recenzie/']]);
page_hero('Recenzie', 'Čo hovoria <em>naši hostia</em>', 'Ubytovanie, kuchyňa aj obsluha očami tých, ktorí u nás boli.', 'izba-7', [['Recenzie', '']],
  '<div class="hero__actions"><button class="btn btn--accent btn--lg" type="button" data-review-open>Napísať recenziu</button><a class="btn btn--ghost-light btn--lg" href="' . e(google_reviews_url()) . '" target="_blank" rel="noopener">' . google_logo() . 'Recenzie na Google</a></div>');
$own = data('reviews');
?>
<section class="section section--sand">
  <div class="container">
    <p class="rv-source" data-noedit><?= google_logo() ?><span><b>Vybrané recenzie z Google</b>Všetky hodnotenia nájdete <a href="<?= e(google_reviews_url()) ?>" target="_blank" rel="noopener">na Google Mapách</a>.</span></p>
    <?php
    $google = array_map(fn($r) => [$r, review_topics($r[2])], google_reviews());
    $labels = ['' => 'Všetko', 'ubytovanie' => 'Ubytovanie', 'jedlo' => 'Jedlo', 'obsluha' => 'Obsluha'];
    ?>
    <div data-rv-filter data-noedit>
      <div class="chips-filter" role="group" aria-label="Téma recenzie" hidden>
        <?php foreach ($labels as $k => $label): ?>
        <button type="button" class="chip<?= $k === '' ? ' is-active' : '' ?>" data-topic="<?= $k ?>" aria-pressed="<?= $k === '' ? 'true' : 'false' ?>"><?= $label ?> <small><?= $k === '' ? count($google) : count(array_filter($google, fn($g) => str_contains($g[1], $k))) ?></small></button>
        <?php endforeach; ?>
      </div>
      <div class="rv-wall">
        <?php foreach ($google as [$r, $topics]) review_card($r[0], $r[1], $r[2], $r[3] ?? false, true, $topics); ?>
      </div>
      <p class="rv-more"><button class="btn btn--primary" type="button" hidden>Zobraziť ďalšie</button></p>
    </div>
  </div>
</section>

<?php if ($own): ?>
<section class="section">
  <div class="container">
    <?php section_head('Z nášho webu', 'Napísali <em>priamo nám</em>'); ?>
    <div class="reviews" data-noedit>
      <?php foreach ($own as [$who, $n, $text]) review_card($who, $n, $text, false, false); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php review_dialog(); stay_cta(); ?>
