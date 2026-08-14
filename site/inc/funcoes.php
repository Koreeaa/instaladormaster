<?php
/**
 * ZlSide — funções de dados, segurança e template.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

/* ------------------------------------------------------------------ */
/* Leitura e gravação                                                  */
/* ------------------------------------------------------------------ */

function zls_ler_json(string $arquivo, $padrao = [])
{
    if (!is_file($arquivo)) {
        return $padrao;
    }
    $conteudo = file_get_contents($arquivo);
    if ($conteudo === false) {
        return $padrao;
    }
    $dados = json_decode($conteudo, true);
    return is_array($dados) ? $dados : $padrao;
}

/** Grava de forma atômica para o site nunca ler um JSON pela metade. */
function zls_gravar_json(string $arquivo, array $dados): bool
{
    $json = json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }
    $temp = $arquivo . '.' . getmypid() . '.tmp';
    if (file_put_contents($temp, $json, LOCK_EX) === false) {
        return false;
    }
    return rename($temp, $arquivo);
}

/** Objetos se fundem; listas e valores simples são substituídos. */
function zls_mesclar(array $base, array $novo): array
{
    foreach ($novo as $chave => $valor) {
        if (is_array($valor) && isset($base[$chave]) && is_array($base[$chave])
            && !array_is_list($valor) && !array_is_list($base[$chave])) {
            $base[$chave] = zls_mesclar($base[$chave], $valor);
        } else {
            $base[$chave] = $valor;
        }
    }
    return $base;
}

/**
 * Carrega o conteúdo do site. Campos novos vindos do seed entram
 * automaticamente sem apagar o que já foi editado no painel.
 */
function zls_site(): array
{
    static $site = null;
    if ($site !== null) {
        return $site;
    }

    $seed = zls_ler_json(ZLS_ARQ_SEED, []);
    if (!is_file(ZLS_ARQ_SITE)) {
        $seed['admin'] = [
            'user'     => 'admin',
            'passHash' => password_hash(ZLS_SENHA_INICIAL, PASSWORD_DEFAULT),
        ];
        zls_gravar_json(ZLS_ARQ_SITE, $seed);
        $site = $seed;
        zls_gerar_arquivos_seo($site);
        return $site;
    }

    $atual = zls_ler_json(ZLS_ARQ_SITE, []);
    $site  = zls_mesclar($seed, $atual);

    if (empty($site['admin']['passHash'])) {
        $site['admin'] = [
            'user'     => $site['admin']['user'] ?? 'admin',
            'passHash' => password_hash(ZLS_SENHA_INICIAL, PASSWORD_DEFAULT),
        ];
        zls_gravar_json(ZLS_ARQ_SITE, $site);
    }
    return $site;
}

function zls_salvar_site(array $site): bool
{
    $ok = zls_gravar_json(ZLS_ARQ_SITE, $site);
    if ($ok) {
        zls_gerar_arquivos_seo($site);
    }
    return $ok;
}

/* ------------------------------------------------------------------ */
/* Escape e template                                                   */
/* ------------------------------------------------------------------ */

function e($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** JSON seguro para uso dentro de <script>. */
function zls_jsonld(array $dados): string
{
    $json = json_encode(
        $dados,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
    );
    return str_replace('<', '\\u003c', (string) $json);
}

function zls_view(string $arquivo): string
{
    $caminho = ZLS_VIEWS . '/' . basename($arquivo);
    return is_file($caminho) ? (string) file_get_contents($caminho) : '';
}

/** Troca {{TOKEN}} pelos valores do mapa (já prontos e escapados). */
function zls_render(string $template, array $mapa): string
{
    return preg_replace_callback('/\{\{(\w+)\}\}/', static function (array $m) use ($mapa) {
        return $mapa[$m[1]] ?? '';
    }, $template) ?? '';
}

/* ------------------------------------------------------------------ */
/* Dados derivados                                                     */
/* ------------------------------------------------------------------ */

function zls_url_base(array $site): string
{
    $url = trim((string) ($site['seo']['siteUrl'] ?? ''));
    if ($url === '') {
        $esquema = zls_https() ? 'https' : 'http';
        $url = $esquema . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    }
    return rtrim($url, '/');
}

function zls_url_absoluta(array $site, string $caminho): string
{
    if ($caminho === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $caminho)) {
        return $caminho;
    }
    return zls_url_base($site) . '/' . ltrim($caminho, '/');
}

function zls_whatsapp(array $site): string
{
    $numero = preg_replace('/\D/', '', (string) ($site['business']['whatsapp'] ?? ''));
    $texto  = (string) ($site['business']['whatsappMessage'] ?? '');
    if ($numero === '') {
        return '#contato';
    }
    return 'https://wa.me/' . $numero . ($texto !== '' ? '?text=' . rawurlencode($texto) : '');
}

function zls_endereco(array $site): string
{
    $b = $site['business'] ?? [];
    $partes = array_filter([
        $b['street'] ?? '', $b['district'] ?? '', $b['city'] ?? '', $b['state'] ?? '',
    ], static fn($v) => trim((string) $v) !== '');
    return implode(', ', $partes);
}

/* ------------------------------------------------------------------ */
/* robots.txt e sitemap.xml                                            */
/* ------------------------------------------------------------------ */

/**
 * Grava robots.txt e sitemap.xml como arquivos reais na raiz.
 * Assim não dependemos de mod_rewrite na Hostec.
 */
function zls_gerar_arquivos_seo(array $site): void
{
    $base = zls_url_base($site);

    $robotsDiretiva = (string) ($site['seo']['robots'] ?? 'index, follow');
    if (stripos($robotsDiretiva, 'noindex') !== false) {
        $robots = "User-agent: *\nDisallow: /\n";
    } else {
        $robots = "User-agent: *\n"
            . "Allow: /\n"
            . "Disallow: /painel\n"
            . "Disallow: /inc/\n"
            . "Disallow: /dados/\n"
            . "Disallow: /views/\n"
            . "Disallow: /api.php\n\n"
            . "Sitemap: {$base}/sitemap.xml\n";
    }
    @file_put_contents(ZLS_RAIZ . '/robots.txt', $robots);

    $freq    = e($site['seo']['sitemapChangefreq'] ?? 'weekly');
    $prio    = e($site['seo']['sitemapPriority'] ?? '1.0');
    $lastmod = date('Y-m-d');

    $paginas = [
        ['loc' => $base . '/',              'prio' => $prio,    'freq' => $freq],
        ['loc' => $base . '/sobre-o-ceo/',  'prio' => '0.8',    'freq' => 'monthly'],
    ];

    $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($paginas as $pagina) {
        $sitemap .= "  <url>\n"
            . '    <loc>' . e($pagina['loc']) . "</loc>\n"
            . "    <lastmod>{$lastmod}</lastmod>\n"
            . '    <changefreq>' . e($pagina['freq']) . "</changefreq>\n"
            . '    <priority>' . e($pagina['prio']) . "</priority>\n"
            . "  </url>\n";
    }
    $sitemap .= "</urlset>\n";
    @file_put_contents(ZLS_RAIZ . '/sitemap.xml', $sitemap);
}

/* ------------------------------------------------------------------ */
/* Autenticação do painel                                              */
/* ------------------------------------------------------------------ */

function zls_autenticado(): bool
{
    zls_sessao();
    return !empty($_SESSION['zls_admin']);
}

function zls_exige_autenticacao(): void
{
    if (!zls_autenticado()) {
        zls_json(['ok' => false, 'error' => 'Sessão expirada. Entre de novo.'], 401);
    }
}

function zls_ip(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? 'desconhecido');
}

/** Bloqueio simples por tentativas, guardado em arquivo. */
function zls_login_bloqueado(): bool
{
    $registro = zls_ler_json(ZLS_DADOS . '/tentativas.json', []);
    $entrada  = $registro[zls_ip()] ?? null;
    return is_array($entrada) && ($entrada['ate'] ?? 0) > time();
}

function zls_login_falhou(): void
{
    $arquivo  = ZLS_DADOS . '/tentativas.json';
    $registro = zls_ler_json($arquivo, []);
    $ip       = zls_ip();
    $entrada  = $registro[$ip] ?? ['contador' => 0, 'ate' => 0];

    $entrada['contador'] = ((int) $entrada['contador']) + 1;
    if ($entrada['contador'] >= 5) {
        $entrada['ate']      = time() + 900; // 15 minutos
        $entrada['contador'] = 0;
    }
    $registro[$ip] = $entrada;

    // Limpa bloqueios já vencidos para o arquivo não crescer sem fim.
    foreach ($registro as $chave => $valor) {
        if (($valor['ate'] ?? 0) < time() && ($valor['contador'] ?? 0) === 0) {
            unset($registro[$chave]);
        }
    }
    zls_gravar_json($arquivo, $registro);
}

function zls_login_sucesso(): void
{
    $arquivo  = ZLS_DADOS . '/tentativas.json';
    $registro = zls_ler_json($arquivo, []);
    unset($registro[zls_ip()]);
    zls_gravar_json($arquivo, $registro);
}

/* ------------------------------------------------------------------ */
/* Respostas HTTP                                                      */
/* ------------------------------------------------------------------ */

function zls_json(array $dados, int $status = 200): void
{
    if (!headers_sent()) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-store');
    }
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function zls_corpo_json(): array
{
    $bruto = file_get_contents('php://input');
    if ($bruto === false || $bruto === '') {
        return [];
    }
    if (strlen($bruto) > ZLS_MAX_UPLOAD + 512 * 1024) {
        zls_json(['ok' => false, 'error' => 'Conteúdo grande demais.'], 413);
    }
    $dados = json_decode($bruto, true);
    if (!is_array($dados)) {
        zls_json(['ok' => false, 'error' => 'Requisição inválida.'], 400);
    }
    return $dados;
}
