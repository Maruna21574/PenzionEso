<?php if (!function_exists('cfg')) { http_response_code(403); exit; } $full = rooms_full(); ?>
<form method="post" class="card stack occ<?= $full ? ' occ--full' : '' ?>">
  <?= adm_hidden('occupancy', ['on' => $full ? '0' : '1', 'back' => $view]) ?>
  <div class="occ__head">
    <span class="occ__switch" aria-hidden="true"><i></i></span>
    <div><b><?= $full ? 'PLNE OBSADENÉ – rezervácie sú vypnuté' : 'Izby sa dajú rezervovať' ?></b>
    <span><?= $full ? 'Hostia na webe vidia oznam, že izby sú plné.' . (cfg('full.until') ? ' Samo sa to zapne po ' . e(date('j. n. Y', strtotime((string)cfg('full.until')))) . '.' : '') : 'Keď budú všetky izby plné, vypnite rezervácie tlačidlom nižšie.' ?></span></div>
  </div>
  <?php if (!$full): ?>
  <div class="grid2">
    <label>Obsadené do (nepovinné – potom sa rezervácie samy zapnú)<input type="date" name="until" min="<?= date('Y-m-d') ?>"></label>
    <label>Vlastný oznam (nepovinné)<input type="text" name="note" maxlength="200" placeholder="napr. Na Silvestra máme plno."></label>
  </div>
  <?php endif; ?>
  <button class="btn btn--primary btn--save"><?= $full ? 'Znova zapnúť rezervácie' : 'Izby sú plné – vypnúť rezervácie' ?></button>
</form>
