<?php
/**
 * ZlSide — painel administrativo.
 * Sem sessão, entrega a tela de login; com sessão, o editor completo.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/inc/funcoes.php';

zls_site(); // garante dados/site.json criado no primeiro acesso

header('Content-Type: text/html; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');

echo zls_view(zls_autenticado() ? 'painel.html' : 'login.html');
