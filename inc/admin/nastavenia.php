<?php if (!function_exists('cfg')) { http_response_code(403); exit; } ?>
<div class="columns">
  <form method="post" class="card stack">
    <h2>Kontakty na webe</h2>
    <?= csrf_field() ?><input type="hidden" name="action" value="contacts">
    <label>Telefón<input type="text" name="phone" value="<?= e(cfg('phone')) ?>" required></label>
    <label>Mobil<input type="text" name="mobile" value="<?= e(cfg('mobile')) ?>" required></label>
    <label>E-mail<input type="email" name="email" value="<?= e(cfg('email')) ?>" required></label>
    <button class="btn btn--primary">Uložiť kontakty</button>
  </form>
  <form method="post" class="card stack">
    <h2>Zmena hesla</h2>
    <?= csrf_field() ?><input type="hidden" name="action" value="password">
    <label>Súčasné heslo<input type="password" name="current" required autocomplete="current-password"></label>
    <label>Nové heslo (aspoň 10 znakov)<input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
    <label>Nové heslo ešte raz<input type="password" name="password2" required minlength="10" autocomplete="new-password"></label>
    <button class="btn btn--primary">Zmeniť heslo</button>
  </form>
</div>
<h2>Otváracie hodiny</h2>
<form method="post" class="card stack">
  <?= csrf_field() ?><input type="hidden" name="action" value="hours">
  <?php foreach (['reception' => 'Recepcia', 'restaurant' => 'Reštaurácia a pizzeria'] as $k => $title): ?>
  <h3><?= e($title) ?></h3>
  <?php foreach ([1 => 'Pondelok', 'Utorok', 'Streda', 'Štvrtok', 'Piatok', 'Sobota', 'Nedeľa'] as $n => $day): $h = cfg("hours.$k.$n"); ?>
  <div class="hour"><b><?= $day ?></b>
    <label>od<input type="time" name="h[<?= $k ?>][<?= $n ?>][from]" value="<?= e($h[0] ?? '10:00') ?>"></label>
    <label>do<input type="time" name="h[<?= $k ?>][<?= $n ?>][to]" value="<?= e($h[1] ?? '20:00') ?>"></label>
    <label class="check1"><input type="checkbox" name="h[<?= $k ?>][<?= $n ?>][closed]" value="1"<?= $h ? '' : ' checked' ?>> Zatvorené</label>
  </div>
  <?php endforeach; endforeach; ?>
  <div class="grid2">
    <label>Raňajky od<input type="time" name="b_from" value="<?= e(cfg('breakfast.0')) ?>" required></label>
    <label>Raňajky do<input type="time" name="b_to" value="<?= e(cfg('breakfast.1')) ?>" required></label>
    <label>Príchod hostí od<input type="time" name="check_in" value="<?= e(cfg('check_in')) ?>" required></label>
    <label>Odchod hostí do<input type="time" name="check_out" value="<?= e(cfg('check_out')) ?>" required></label>
  </div>
  <button class="btn btn--primary btn--save">Uložiť hodiny</button>
</form>
