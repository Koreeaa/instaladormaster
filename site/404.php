<?php
/**
 * ZlSide — página 404 com a identidade do site e caminho de volta.
 */

declare(strict_types=1);

require_once __DIR__ . '/inc/funcoes.php';

$site = zls_site();

http_response_code(404);
header('Content-Type: text/html; charset=utf-8');
header('X-Robots-Tag: noindex, follow');

echo zls_render(zls_view('404.html'), [
    'ACCENT'   => e($site['brand']['accent'] ?? '#7c5cff'),
    'BG'       => e($site['brand']['bg'] ?? '#0a0b14'),
    'WHATSAPP' => e(zls_whatsapp($site)),
]);
