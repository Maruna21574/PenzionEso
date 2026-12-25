# Penzión Eso – web

PHP + SCSS + vanilla JS. Beží na bežnom Apache hostingu (Websupport), bez databázy.

## Nasadenie na Websupport
1. Nahrajte cez FTP **všetko okrem**: `node_modules/`, `_source/`, `build/`, `assets/scss/`, `assets/js/src/`, `package*.json`.
   (`assets/css/main.css` a `assets/js/main.min.js` už sú skompilované.)
2. V `config/site.php` zmeňte `secret` na vlastný náhodný reťazec a skontrolujte `mail_from` (adresa z vašej domény).
3. Priečinok `storage/` musí byť zapisovateľný (ukladá zálohu správ z formulárov do `messages.log`).
4. V `.htaccess` je presmerovanie na https://www.penzioneso.sk – po nasadení otestujte.
5. Po spustení pošlite `https://www.penzioneso.sk/sitemap.xml` do Google Search Console.

## Úpravy obsahu
- Kontakty, hodiny, IČO: `config/site.php`
- Izby a ceny: `data/rooms.php` · Pizze: `data/pizzas.php` · Zákusky: `data/cakes.php`
- Denné menu (raz týždenne): `data/daily-menu.php` · FAQ: `data/faq.php` · Recenzie: `data/reviews.php`
- Stránky: `pages/*.php`

## Vývoj
```
npm install
npm run serve      # php -S localhost:8000 router.php
npm run css        # SCSS -> assets/css/main.css   (css:watch pre sledovanie)
npm run js         # assets/js/src -> main.min.js
npm run img        # _source/img -> responzívne WebP v assets/img
```
