<?php
declare(strict_types=1);
/** Pomocné kúsky formulárov administrácie */
if (!function_exists('cfg')) { http_response_code(403); exit; }

function adm_hidden(string $action, array $more = []): string
{
    $o = csrf_field() . '<input type="hidden" name="action" value="' . e($action) . '">';
    foreach ($more as $k => $v) $o .= '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">';
    return $o;
}

function adm_price($v): string { return $v === '' ? '' : str_replace('.', ',', number_format((float)$v, 2, '.', '')); }

/** Zoznam riadkov s tlačidlom „Pridať“. $fields: názov => [popis, typ šírky, nápoveda] */
function adm_rows(string $name, array $fields, array $rows, string $addLabel): void
{
    $row = function (string $i, array $v) use ($name, $fields) {
        echo '<div class="line">';
        foreach ($fields as $key => [$label, $size, $hint]) {
            echo '<label class="line__' . $size . '">' . e($label) . '<input type="text" name="' . e($name) . '[' . $i . '][' . e($key) . ']" value="' . e($v[$key] ?? '') . '" placeholder="' . e($hint) . '"></label>';
        }
        echo '<button type="button" class="btn btn--danger" data-remove>Zmazať riadok</button></div>';
    };
    echo '<div class="lines" data-rows><div data-list>';
    foreach (array_values($rows) as $i => $v) $row((string)$i, $v);
    echo '</div><template>'; $row('__i__', []); echo '</template>';
    echo '<button type="button" class="btn btn--add" data-add>+ ' . e($addLabel) . '</button></div>';
}

function adm_photo_field(string $slug): void
{
    echo '<div class="photo-field">';
    if ($slug !== '' && img_meta($slug)) echo '<img src="' . e(img_url($slug, 480)) . '" alt="">';
    echo '<label>Fotka (nepovinné) – vyberte z počítača alebo mobilu<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-shrink></label></div>';
}
