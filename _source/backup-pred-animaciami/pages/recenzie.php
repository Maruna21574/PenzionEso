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
    <div class="rv-wall" data-noedit>
      <?php foreach (google_reviews() as $r) review_card(...$r); ?>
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
