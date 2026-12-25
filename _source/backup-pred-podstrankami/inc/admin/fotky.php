<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$changed = store_read('images');
$groups = [];
foreach (photo_slots() as $slug => $group) $groups[$group][] = $slug;
?>
<p class="muted">Po kliknutí na „Vymeniť“ vyberte fotku z počítača alebo mobilu. Veľká fotka sa sama zmenší. Výmena sa prejaví všade, kde sa fotka na webe používa.</p>
<?php foreach ($groups as $group => $slugs): ?>
<h2><?= e($group) ?></h2>
<div class="photos">
  <?php foreach ($slugs as $slug): ?>
  <figure class="card photo" id="f-<?= e($slug) ?>">
    <img src="<?= e(img_url($slug, 480)) ?>" alt="" loading="lazy">
    <figcaption><span><?= e($slug) ?><?php if (isset($changed[$slug])): ?> <em>vymenená</em><?php endif; ?></span>
      <div class="row">
        <form method="post" enctype="multipart/form-data" data-upload>
          <?= csrf_field() ?><input type="hidden" name="action" value="photo"><input type="hidden" name="slug" value="<?= e($slug) ?>">
          <label class="btn btn--primary">Vymeniť<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" hidden></label>
          <noscript><button class="btn">Nahrať</button></noscript>
        </form>
        <?php if (isset($changed[$slug])): ?>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="photo_reset"><input type="hidden" name="slug" value="<?= e($slug) ?>"><button class="btn" data-confirm="Vrátiť pôvodnú fotku?">Pôvodná</button></form>
        <?php endif; ?>
      </div>
    </figcaption>
  </figure>
  <?php endforeach; ?>
</div>
<?php endforeach; ?>
