<?php
/**
 * ZlSide — configuração base.
 *
 * Funciona em hospedagem compartilhada (cPanel/Hostec) e em VPS.
 * Nenhuma dependência externa, nenhum Composer, nenhum banco de dados.
 */

declare(strict_types=1);

define('ZLS_RAIZ',    dirname(__DIR__));
define('ZLS_DADOS',   ZLS_RAIZ . '/dados');
define('ZLS_VIEWS',   ZLS_RAIZ . '/views');
define('ZLS_UPLOADS', ZLS_RAIZ . '/uploads');

define('ZLS_ARQ_SITE',   ZLS_DADOS . '/site.json');
define('ZLS_ARQ_SEED',   ZLS_DADOS . '/site.default.json');
define('ZLS_ARQ_LEADS',  ZLS_DADOS . '/leads.json');

/** Senha inicial do painel. Trocada pelo próprio painel no primeiro acesso. */
define('ZLS_SENHA_INICIAL', 'zlside@painel');

/** Tamanho máximo aceito em uploads de imagem (base64). */
define('ZLS_MAX_UPLOAD', 5 * 1024 * 1024);

date_default_timezone_set('America/Sao_Paulo');
mb_internal_encoding('UTF-8');

if (!is_dir(ZLS_UPLOADS)) {
    @mkdir(ZLS_UPLOADS, 0755, true);
}

/** Sessão só é iniciada onde faz sentido (painel e API). */
function zls_sessao(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_name('zls_painel');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => zls_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function zls_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    return (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}
