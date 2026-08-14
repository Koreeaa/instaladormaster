<?php
/**
 * ZlSide — página inicial.
 * Todo o conteúdo vem de dados/site.json, editável em /painel.
 */

declare(strict_types=1);

require_once __DIR__ . '/inc/render.php';

$site = zls_site();

header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Cache-Control: public, max-age=0, must-revalidate');

echo zls_pagina_inicial($site);
