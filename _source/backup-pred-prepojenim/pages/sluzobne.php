<?php
$meta = ['title' => 'Ubytovanie pre firmy a montérov pri Martine | Penzión Eso', 'description' => 'Ubytovanie na služobnú cestu v Bystričke pri Martine: izby s kúpeľňou, raňajky v cene, parkovanie a Wi-Fi zdarma, reštaurácia priamo v penzióne.', 'hero' => true];
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Ubytovanie', '/ubytovanie/'], ['Služobné cesty', '/ubytovanie-sluzobne-cesty/']]);
page_hero('Pre firmy a pracovné tímy', 'Ubytovanie na <em>služobnú cestu</em> pri Martine', 'Pokojné spanie, raňajky a parkovanie pri budove. Do Martina je to len pár minút autom.', 'budova', [['Ubytovanie', '/ubytovanie/'], ['Služobné cesty', '']],
  '<div class="hero__actions"><a class="btn btn--accent btn--lg" href="/rezervacia/">' . icon('calendar') . 'Rezervovať</a><a class="btn btn--ghost-light btn--lg" href="tel:' . e(cfg('phone_intl')) . '">' . icon('phone') . e(cfg('phone')) . '</a></div>');
?>
<section class="section"><div class="container container--narrow prose">
  <h2>Čo ocení človek na pracovnej ceste</h2>
  <p>Po celom dni v práci potrebujete hlavne ticho, teplú sprchu a dobré jedlo. Penzión Eso stojí v Bystričke, obci pod Malou Fatrou hneď pri Martine, takže ste blízko mesta a pritom mimo jeho ruchu. Kapacita penziónu je <?= (int)cfg('facts.rooms') ?> izieb a <?= (int)cfg('facts.beds') ?> lôžok vrátane prísteliek, preto u nás vieme ubytovať aj viacčlenný tím.</p>
  <ul>
    <li><strong>Vlastná kúpeľňa</strong>, televízor, Wi-Fi a trezor na každej izbe</li>
    <li><strong>Raňajky v cene</strong>, podávame ich od <?= e(breakfast_text()) ?></li>
    <li><strong>Parkovanie zdarma</strong> na monitorovanom a uzamykateľnom parkovisku</li>
    <li><strong>Reštaurácia a pizzeria</strong> v tej istej budove (<?= e(hours_line('restaurant')) ?>)</li>
    <li><strong>Príchod od <?= e(cfg('check_in')) ?></strong>, odchod do <?= e(cfg('check_out')) ?>; iný čas je možný po dohode</li>
  </ul>
  <h2>Ceny ubytovania za noc</h2>
  <ul><?php foreach (rooms_pricelist() as [$n, $p]): ?><li><?= e($n) ?>: <strong><?= e(money($p)) ?></strong></li><?php endforeach; ?></ul>
  <h2>Ako rezervovať pre firmu</h2>
  <p>Vyplňte <a href="/rezervacia/">rezervačný formulár</a> alebo zavolajte. Pri viacerých izbách napíšte do poznámky počet osôb a či potrebujete oddelené lôžka. Ak potrebujete doklad na firmu, uveďte v poznámke aj fakturačné údaje. Pri dlhšom pobyte sa s nami vopred dohodnite na cene a spôsobe platby.</p>
  <p><?= e(data('rooms')['cancellation']) ?></p>
</div></section>
<?php related_links('ubytovanie-sluzobne-cesty'); ?>
