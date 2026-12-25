<?php
$meta = ['title' => 'Rodinná dovolenka v Turci pri Malej Fatre | Penzión Eso', 'description' => 'Ubytovanie pre rodiny v Bystričke pri Martine: rodinná izba, detská postieľka zdarma, detské jedlá a tipy na výlety s deťmi po okolí.', 'hero' => true];
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Ubytovanie', '/ubytovanie/'], ['Rodinná dovolenka', '/rodinna-dovolenka/']]);
page_hero('Pre rodiny s deťmi', 'Rodinná dovolenka <em>pod Malou Fatrou</em>', 'Priestor pre celú rodinu, jedlo aj pre malých a výlety na dosah.', 'okolie-turistika', [['Ubytovanie', '/ubytovanie/'], ['Rodinná dovolenka', '']],
  '<div class="hero__actions"><a class="btn btn--accent btn--lg" href="/rezervacia/">' . icon('calendar') . 'Vybrať termín</a></div>');
?>
<section class="section"><div class="container container--narrow prose">
  <h2>Ubytovanie s deťmi</h2>
  <p>Rodiny u nás môžu bývať v rodinnej izbe alebo v izbe s prístelkom. Izby majú vlastnú kúpeľňu a Wi-Fi, raňajky podávame od <?= e(breakfast_text()) ?> a sú v cene pobytu.</p>
  <ul><?php foreach (data('rooms')['extras'] as [$n, $p]): ?><li><?= e($n) ?>: <strong><?= e($p) ?></strong></li><?php endforeach; ?></ul>
  <h2>Jedlo pre malých</h2>
  <p>V jedálnom lístku je samostatná detská ponuka, napríklad pizzové koláčiky, špagety pomodoro alebo kuracie soté s kukuričkou. Celú ponuku s cenami nájdete v <a href="/menu/#jedalny-listok">jedálnom lístku</a>. Sladkú bodku si vyberiete z <a href="/cennik-zakuskov/">našich zákuskov</a>.</p>
  <h2>Tipy na výlety s deťmi</h2>
  <ul>
    <li><strong>Čertova brána</strong> – skalná brána uprostred lesa, vhodná aj pre rodiny s deťmi.</li>
    <li><strong>Múzeum slovenskej dediny v Martine</strong> – skanzen s ľudovou architektúrou, kde sa dá stráviť celé popoludnie.</li>
    <li><strong>Drevená rozhľadňa</strong> pri obci na cykloturistickej magistrále, dostupná aj autom.</li>
    <li><strong>Valčianska dolina</strong> – prechádzky v lete a lyžovanie v zime.</li>
  </ul>
  <p>Ďalšie nápady nájdete na stránke <a href="/relax-a-sport/">Relax a šport</a>.</p>
</div></section>
<?php related_links('rodinna-dovolenka'); ?>
