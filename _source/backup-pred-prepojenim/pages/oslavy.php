<?php
$meta = ['title' => 'Priestor na oslavu a svadobné torty pri Martine | Penzión Eso', 'description' => 'Rodinné oslavy, krstiny, jubileá a firemné posedenia v Bystričke pri Martine. Reštaurácia, torta z vlastnej cukrárne a ubytovanie pre hostí.', 'hero' => true];
$schema[] = schema_restaurant();
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Reštaurácia', '/restauracia/'], ['Oslavy a svadby', '/oslavy-a-svadby/']]);
page_hero('Oslavy a stretnutia', 'Oslava, na ktorú sa <em>bude spomínať</em>', 'Jedlo, torta aj nocľah pre hostí na jednom mieste.', 'jedlo-oslava', [['Reštaurácia', '/restauracia/'], ['Oslavy a svadby', '']],
  '<div class="hero__actions"><a class="btn btn--accent btn--lg" href="tel:' . e(cfg('phone_intl')) . '">' . icon('phone') . 'Dohodnúť termín</a><a class="btn btn--ghost-light btn--lg" href="/kontakt/">Napísať nám</a></div>');
?>
<section class="section"><div class="container container--narrow prose">
  <h2>Na aké príležitosti</h2>
  <p>Narodeninové oslavy, jubileá, krstiny, rodinné obedy, kary aj firemné posedenia. Reštaurácia má <?= (int)cfg('facts.seats') ?> miest, k dispozícii je aj vináreň s výberom slovenských a zahraničných vín.</p>
  <h2>Jedlo a torta</h2>
  <p>Menu zostavíme podľa vašej predstavy zo slovenskej aj medzinárodnej kuchyne. Torty a zákusky pripravujeme vo vlastnej cukrárni. Objednajte ich aspoň 2 – 3 dni vopred, na svadby a väčšie zákazky s väčším predstihom. Zákusky na svadobný či oslavný stôl si vyberiete v <a href="/cennik-zakuskov/">cenníku zákuskov</a> alebo si <a href="/cukraren/#cennik">poskladáte krabičku</a>.</p>
  <h2>Hostia môžu prespať</h2>
  <p>Kto prišiel zďaleka, nemusí sa večer nikam ponáhľať. Máme <?= (int)cfg('facts.rooms') ?> izieb, parkovanie zdarma a ráno raňajky v cene ubytovania. Pozrite si <a href="/ubytovanie/">izby a ceny</a>.</p>
  <h2>Ako postupovať</h2>
  <ol>
    <li>Zavolajte na <a href="tel:<?= e(cfg('phone_intl')) ?>"><?= e(cfg('phone')) ?></a> alebo napíšte termín a počet hostí.</li>
    <li>Dohodneme menu, tortu a priebeh.</li>
    <li>Potvrdíme termín a vy sa už len tešíte.</li>
  </ol>
</div></section>
<?php related_links('oslavy-a-svadby'); ?>
