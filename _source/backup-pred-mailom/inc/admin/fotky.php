<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$changed = store_read('images');
$groups = [];
foreach (photo_slots() as $slug => $group) $groups[$group][] = $slug;
$names = [];
foreach (data('pizzas') as $p) $names[pizza_photo($p[0])] = $p[0];
foreach (data('cakes') as $c) $names[cake_photo($c[0])] = $c[0];
?>
<p class="muted">Po kliknutí na „Vymeniť“ vyberte fotku z počítača alebo mobilu. Veľká fotka sa sama zmenší. Výmena sa prejaví všade, kde sa fotka na webe používa.</p>
<?php foreach ($groups as $group => $slugs): ?>
<h2><?= e($group) ?></h2>
<div class="photos">
  <?php foreach ($slugs as $slug):
    $has = img_meta($slug) !== null;
    $pizza = str_starts_with($slug, 'menu-');   // fotka pizze: pôvodne žiadna
    $label = $names[$slug] ?? adm_photo_name($slug); ?>
  <figure class="card photo" id="f-<?= e($slug) ?>">
    <?php if ($has): ?><img src="<?= e(img_url($slug, 480)) ?>" alt="" loading="lazy"><?php else: ?><div class="photo__empty">Zatiaľ bez fotky</div><?php endif; ?>
    <figcaption><span><?= e($label) ?><?php if (isset($changed[$slug])): ?> <em><?= $pizza ? 'pridaná' : 'vymenená' ?></em><?php endif; ?></span>
      <div class="row">
        <form method="post" enctype="multipart/form-data" data-upload>
          <?= csrf_field() ?><input type="hidden" name="action" value="photo"><input type="hidden" name="slug" value="<?= e($slug) ?>">
          <label class="btn btn--sm"><?= adm_icon('image') ?> <?= $has ? 'Vymeniť' : 'Pridať fotku' ?><input type="file" name="photo" accept="image/jpeg,image/png,image/webp" hidden></label>
          <noscript><button class="btn">Nahrať</button></noscript>
        </form>
        <?php if (isset($changed[$slug])): ?>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="photo_reset"><input type="hidden" name="slug" value="<?= e($slug) ?>"><button class="btn btn--sm" data-confirm="<?= $pizza ? 'Odobrať fotku?' : 'Vrátiť pôvodnú fotku?' ?>"><?= $pizza ? 'Odobrať' : 'Pôvodná' ?></button></form>
        <?php endif; ?>
      </div>
    </figcaption>
  </figure>
  <?php endforeach; ?>
</div>
<?php endforeach; ?>
