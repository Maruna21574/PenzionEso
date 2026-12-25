<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$approved = count(array_filter($reviews, fn($r) => $r['status'] === 'approved'));
?>
<div class="tiles">
  <a class="card tile<?= $pending ? ' tile--alert' : '' ?>" href="/admin/?s=recenzie&amp;f=pending"><b><?= $pending ?></b><span>recenzií čaká na schválenie</span></a>
  <a class="card tile" href="/admin/?s=recenzie&amp;f=approved"><b><?= $approved ?></b><span>recenzií na webe</span></a>
  <a class="card tile" href="/admin/?s=fotky"><b><?= count(store_read('images')) ?></b><span>vymenených fotiek</span></a>
</div>
<h2>Čo chcete urobiť?</h2>
<div class="tiles">
  <a class="card task" href="/admin/?s=texty"><b>Upraviť texty</b><span>Vyberte stránku, prepíšte text a uložte.</span></a>
  <a class="card task" href="/admin/?s=fotky"><b>Vymeniť fotky</b><span>Izby, jedlá, okolie aj fotka na úvode.</span></a>
  <a class="card task" href="/admin/?s=nastavenia"><b>Zmeniť kontakty</b><span>Telefóny, e-mail a heslo do administrácie.</span></a>
</div>
