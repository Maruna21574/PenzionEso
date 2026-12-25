<?php
// Lokálny vývojový server:  php -S localhost:8000 router.php
$p = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $p;
if ($p !== '/' && is_file($file) && !preg_match('#^/(inc|data|config|pages|api|storage|build|_source|node_modules)/#', $p)) return false;
require __DIR__ . '/index.php';
