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
