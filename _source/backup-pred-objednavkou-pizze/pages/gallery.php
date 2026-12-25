<?php
$meta = [
    'title'       => 'Galéria – izby, jedlo a okolie | Penzión Eso Bystrička',
    'description' => 'Fotogaléria penziónu Eso: izby Standard a Deluxe, reštaurácia, pizza, domáce zákusky a krásne okolie Malej Fatry a Martina.',
    'hero'        => true,
];
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Galéria', '/galeria/']]);
$sets = [
    'ub' => ['Ubytovanie', [['budova', 'Budova penziónu Eso'], ['izba-1', 'Izba v penzióne'], ['izba-2', 'Izba Standard'], ['izba-3', 'Izba s televízorom a stolíkom'], ['izba-4', 'Izba s dvoma oknami'], ['izba-5', 'Izba s televízorom'], ['izba-6', 'Priestranná izba'], ['izba-7', 'Izba Deluxe']]],
    'ga' => ['Jedlo a cukráreň', [['jedlo-stol', 'Slovenské jedlá'], ['jedlo-kuracie', 'Kuracie prsia s ryžou'], ['pizza-syr', 'Syrová pizza'], ['pizza-margherita', 'Pizza Margherita'], ['torta-ovocna', 'Ovocná torta'], ['zakusky-rezy', 'Zákusky'], ['zakusky-brownies', 'Brownies s malinami'], ['zakusky-cokolada', 'Čokoládový zákusok'], ['zakusky-kremes', 'Krémeš'], ['zakusky-cheesecake', 'Cheesecake'], ['zakusky-malina', 'Malinový koláč']]],
    'ok' => ['Okolie', [['okolie-hrebene', 'Hrebene Malej Fatry'], ['okolie-turistika', 'Turistika'], ['okolie-cyklistika', 'Cyklistika'], ['okolie-lyzovanie', 'Zjazdové lyžovanie'], ['okolie-bezky', 'Bežecké lyžovanie'], ['okolie-lyziarske-stredisko', 'Lyžiarske stredisko'], ['okolie-martin-zima', 'Martin v zime'], ['okolie-certova-brana', 'Čertova brána'], ['okolie-skanzen', 'Múzeum slovenskej dediny'], ['okolie-wellness', 'Wellness']]],
];
page_hero('Galéria', 'Pozrite sa, <em>ako to u nás vyzerá</em>', 'Izby, jedlo a okolie, ktoré vás čaká.', 'okolie-martin-zima', [['Galéria', '/galeria/']]);
?>
<section class="section">
  <div class="container">
    <div class="chips-filter center-chips" role="group" aria-label="Kategórie galérie">
      <button type="button" class="chip is-active" data-gfilter="all">Všetko <small><?= array_sum(array_map(fn($s) => count($s[1]), $sets)) ?></small></button>
      <?php foreach ($sets as $k => [$l, $list]): ?><button type="button" class="chip" data-gfilter="<?= $k ?>"><?= e($l) ?> <small><?= count($list) ?></small></button><?php endforeach; ?>
    </div>
    <div class="masonry">
      <?php foreach ($sets as $k => [$l, $list]): foreach ($list as [$s, $alt]): ?>
        <a class="masonry__item" href="<?= e(img_url($s, 1800)) ?>" data-lightbox="gal" data-cat="<?= $k ?>" data-caption="<?= e($alt) ?>">
          <?= img($s, $alt, ['sizes' => '(min-width: 1000px) 33vw, (min-width: 600px) 50vw, 100vw']) ?>
          <span><?= e($alt) ?></span>
        </a>
      <?php endforeach; endforeach; ?>
    </div>
  </div>
</section>
