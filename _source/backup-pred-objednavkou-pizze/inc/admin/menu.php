<?php if (!function_exists('cfg')) { http_response_code(403); exit; } $m = menus(); ?>
<p class="muted">Denné menu môžete nahrať ako fotku alebo PDF, alebo ho napísať. Na webe sa zobrazí hneď po uložení. Povolené sú JPG, PNG, WebP a PDF, najviac <?= e(ini_get('upload_max_filesize')) ?> na súbor.</p>
<?php foreach (['daily' => 'Denné menu', 'card' => 'Jedálny lístok'] as $kind => $title): $cur = $m[$kind]; ?>
<div class="card menu-edit">
  <h2><?= e($title) ?></h2>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?><input type="hidden" name="action" value="menu"><input type="hidden" name="kind" value="<?= $kind ?>">
    <?php if ($cur['files']): ?>
    <p>Teraz na webe: <?php foreach ($cur['files'] as $i => $f): ?><a href="/assets/uploads/menu/<?= e($f) ?>" target="_blank" rel="noopener">súbor <?= $i + 1 ?></a> <?php endforeach; ?></p>
    <?php endif; ?>
    <label>Nahrať súbor (aj viac strán naraz, nahradia doterajšie)<input type="file" name="files[]" multiple accept="image/jpeg,image/png,image/webp,application/pdf"></label>
    <?php if ($kind === 'daily'): ?>
    <label>Platnosť<input type="text" name="valid" maxlength="80" value="<?= e($cur['valid']) ?>" placeholder="napr. 28. – 31. 12. 2026"></label>
    <label>Alebo menu napíšte (deň na samostatný riadok, každé jedlo na nový riadok, alergény za znakom |)<textarea name="text" rows="12" maxlength="6000" placeholder="Pondelok&#10;0,33 l Slepačí vývar | 1,3,9&#10;150 g Vyprážaný rezeň so zemiakmi | 1,3,7"><?= e($cur['text']) ?></textarea></label>
    <?php endif; ?>
    <div class="menu-edit__btns">
      <button class="btn btn--primary">Uložiť</button>
      <?php if ($cur['files']): ?><button class="btn" name="remove" value="1">Odstrániť nahrané súbory</button><?php endif; ?>
    </div>
  </form>
</div>
<?php endforeach; ?>
