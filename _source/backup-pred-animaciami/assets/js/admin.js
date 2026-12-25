/* Administrácia: potvrdenia, hľadanie v textoch, stráženie neuložených zmien, zmenšenie fotiek */
(() => {
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  $$('[data-confirm]').forEach(b => b.addEventListener('click', e => { if (!confirm(b.dataset.confirm)) e.preventDefault(); }));

  // riadky: pridať a zmazať
  let n = 1000;
  document.addEventListener('click', e => {
    const add = e.target.closest('[data-add]'), del = e.target.closest('[data-remove]');
    if (add) {
      const box = add.closest('[data-rows]'), list = box.querySelector('[data-list]');
      list.insertAdjacentHTML('beforeend', box.querySelector('template').innerHTML.replaceAll('__i__', n++));
      list.lastElementChild.querySelector('input:not([type=hidden])').focus();
      box.closest('form').dataset.changed = '1';
    }
    if (del) { del.closest('form').dataset.changed = '1'; del.closest('.line').remove(); }
  });
  document.querySelector('[data-menu]')?.addEventListener('click', e => {
    e.currentTarget.setAttribute('aria-expanded', e.currentTarget.closest('.side').classList.toggle('is-open'));
  });
  // rezervácia: odchod je vždy aspoň deň po príchode
  $$('form[data-booking]').forEach(f => {
    const { from, to } = f.elements;
    from.addEventListener('change', () => {
      if (!from.value) return;
      const d = new Date(from.value + 'T12:00:00');
      d.setDate(d.getDate() + 1);
      to.min = d.toISOString().slice(0, 10);
      if (!to.value || to.value < to.min) to.value = to.min;
    });
  });
  // kalendár posunieme na dnešný deň
  const cal = document.querySelector('.cal'), now = cal?.querySelector('.cal__day.is-today');
  if (now) cal.scrollLeft = Math.max(0, now.offsetLeft - now.offsetWidth);
  // kalendár: hľadanie hosťa, skok na dátum, tlač
  const norm = t => t.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
  document.querySelector('[data-calfind]')?.addEventListener('input', e => {
    const q = norm(e.target.value);
    $$('[data-find]').forEach(el => {
      const miss = q !== '' && !norm(el.dataset.find).includes(q);
      if (el.classList.contains('cal__bar')) el.classList.toggle('is-dim', miss);
      else el.hidden = miss;
    });
  });
  document.querySelector('[data-jump]')?.addEventListener('change', e => { if (e.target.value) e.target.form.submit(); });
  document.querySelector('[data-print]')?.addEventListener('click', () => print());
  // dlhé zoznamy (pizze, zákusky): hľadanie podľa názvu
  document.querySelector('[data-filter]')?.addEventListener('input', e => {
    const q = norm(e.target.value);
    $$('[data-row]').forEach(el => { el.hidden = q !== '' && !norm(el.dataset.row).includes(q); });
  });
  // upozornenie na neuložené zmeny
  $$('form[data-dirty]').forEach(f => {
    f.addEventListener('input', () => { f.dataset.changed = '1'; });
    f.addEventListener('submit', () => { delete f.dataset.changed; });
  });
  addEventListener('beforeunload', e => { if (document.querySelector('form[data-changed]')) e.preventDefault(); });
  // fotky vo formulároch zmenšíme pred odoslaním
  $$('input[type=file][data-shrink]').forEach(input => input.addEventListener('change', async () => {
    const buttons = $$('button', input.form);
    buttons.forEach(b => b.disabled = true);
    try {
      const dt = new DataTransfer();
      for (const [i, file] of [...input.files].entries()) dt.items.add(new File([await shrink(file)], `foto${i}.webp`, { type: 'image/webp' }));
      input.files = dt.files;
    } catch (err) { /* pošleme pôvodné */ }
    buttons.forEach(b => b.disabled = false);
  }));

  const editor = document.querySelector('[data-guard]');
  if (editor) {
    let dirty = false;
    editor.addEventListener('input', e => { if (e.target.matches('textarea')) dirty = true; });
    editor.addEventListener('submit', () => { dirty = false; });
    addEventListener('beforeunload', e => { if (dirty) e.preventDefault(); });

    const search = editor.querySelector('[data-search]');
    search.addEventListener('keydown', e => { if (e.key === 'Enter') e.preventDefault(); });
    search.addEventListener('input', () => {
      const q = search.value.trim().toLowerCase();
      $$('.group', editor).forEach((g, n) => {
        let hit = 0;
        $$('.field', g).forEach(f => {
          const ok = !q || f.querySelector('textarea').value.toLowerCase().includes(q);
          f.hidden = !ok;
          if (ok) hit++;
        });
        g.hidden = !hit;
        g.open = q ? hit > 0 : n === 0;
      });
    });
  }

  // fotku zmenšíme už v prehliadači, aby prešla aj cez malý limit nahrávania na hostingu
  async function shrink(file) {
    const bmp = await createImageBitmap(file, { imageOrientation: 'from-image' });
    const k = Math.min(1, 2400 / Math.max(bmp.width, bmp.height));
    const c = document.createElement('canvas');
    c.width = Math.round(bmp.width * k);
    c.height = Math.round(bmp.height * k);
    c.getContext('2d').drawImage(bmp, 0, 0, c.width, c.height);
    return new Promise(r => c.toBlob(r, 'image/webp', .9));
  }
  $$('form[data-upload]').forEach(form => {
    const input = form.querySelector('input[type=file]');
    input.addEventListener('change', async () => {
      if (!input.files[0]) return;
      form.closest('.photo').classList.add('is-busy');
      try {
        const small = await shrink(input.files[0]);
        const dt = new DataTransfer();
        dt.items.add(new File([small], 'foto.webp', { type: small.type }));
        input.files = dt.files;
      } catch (e) { /* prehliadač to nevie – pošleme pôvodný súbor */ }
      form.submit();
    });
  });
})();
