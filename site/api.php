<?php
/**
 * ZlSide — API do site e do painel.
 *
 * Chamada como /api.php?r=<rota> para não depender de mod_rewrite.
 */

declare(strict_types=1);

require_once __DIR__ . '/inc/funcoes.php';

header('X-Content-Type-Options: nosniff');

$rota   = (string) ($_GET['r'] ?? '');
$metodo = (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET');

/** Seções que o painel pode gravar. `admin` fica de fora de propósito. */
const ZLS_SECOES_EDITAVEIS = [
    'seo', 'tracking', 'brand', 'business', 'hero', 'stats', 'problems',
    'services', 'process', 'testimonials', 'plans', 'guarantee', 'faq',
    'cta', 'form', 'footer', 'nav', 'ceo',
];

switch ($rota) {

    /* ---------------------------------------------------------------- */
    /* Público: envio do formulário da landing                           */
    /* ---------------------------------------------------------------- */
    case 'lead':
        if ($metodo !== 'POST') {
            zls_json(['ok' => false, 'error' => 'Método não permitido.'], 405);
        }
        $dados = zls_corpo_json();

        // Campo-isca: preenchido só por robô.
        if (trim((string) ($dados['website'] ?? '')) !== '') {
            zls_json(['ok' => true]);
        }

        $nome     = trim(mb_substr((string) ($dados['name'] ?? ''), 0, 120));
        $telefone = trim(mb_substr((string) ($dados['phone'] ?? ''), 0, 40));

        if (mb_strlen($nome) < 2 || strlen(preg_replace('/\D/', '', $telefone)) < 10) {
            zls_json(['ok' => false, 'error' => 'Informe nome e um telefone válido com DDD.'], 422);
        }

        $lead = [
            'id'      => bin2hex(random_bytes(8)),
            'at'      => date('c'),
            'name'    => $nome,
            'phone'   => $telefone,
            'email'   => trim(mb_substr((string) ($dados['email'] ?? ''), 0, 160)),
            'company' => trim(mb_substr((string) ($dados['company'] ?? ''), 0, 120)),
            'service' => trim(mb_substr((string) ($dados['service'] ?? ''), 0, 120)),
            'message' => trim(mb_substr((string) ($dados['message'] ?? ''), 0, 1500)),
            'source'  => trim(mb_substr((string) ($dados['source'] ?? ''), 0, 300)),
            'ip'      => zls_ip(),
        ];

        $leads = zls_ler_json(ZLS_ARQ_LEADS, []);
        array_unshift($leads, $lead);
        zls_gravar_json(ZLS_ARQ_LEADS, array_slice($leads, 0, 5000));

        zls_json(['ok' => true, 'whatsapp' => zls_whatsapp(zls_site())]);
        // no break

    /* ---------------------------------------------------------------- */
    /* Sessão do painel                                                  */
    /* ---------------------------------------------------------------- */
    case 'login':
        if ($metodo !== 'POST') {
            zls_json(['ok' => false, 'error' => 'Método não permitido.'], 405);
        }
        if (zls_login_bloqueado()) {
            zls_json(['ok' => false, 'error' => 'Muitas tentativas. Tente de novo em 15 minutos.'], 429);
        }

        $dados   = zls_corpo_json();
        $site    = zls_site();
        $usuario = (string) ($dados['user'] ?? '');
        $senha   = (string) ($dados['password'] ?? '');

        $usuarioOk = hash_equals((string) ($site['admin']['user'] ?? 'admin'), $usuario);
        if (!$usuarioOk || !password_verify($senha, (string) ($site['admin']['passHash'] ?? ''))) {
            zls_login_falhou();
            zls_json(['ok' => false, 'error' => 'Usuário ou senha incorretos.'], 401);
        }

        zls_login_sucesso();
        zls_sessao();
        session_regenerate_id(true);
        $_SESSION['zls_admin'] = true;
        zls_json(['ok' => true]);
        // no break

    case 'logout':
        zls_sessao();
        $_SESSION = [];
        session_destroy();
        zls_json(['ok' => true]);
        // no break

    /* ---------------------------------------------------------------- */
    /* Conteúdo do site                                                  */
    /* ---------------------------------------------------------------- */
    case 'site':
        zls_exige_autenticacao();
        $site = zls_site();

        if ($metodo === 'GET') {
            $usuario = (string) ($site['admin']['user'] ?? 'admin');
            unset($site['admin']);
            zls_json(['ok' => true, 'site' => $site, 'user' => $usuario]);
        }

        $dados = zls_corpo_json();
        foreach (ZLS_SECOES_EDITAVEIS as $secao) {
            if (array_key_exists($secao, $dados) && is_array($dados[$secao])) {
                $site[$secao] = $dados[$secao];
            }
        }
        if (!zls_salvar_site($site)) {
            zls_json(['ok' => false, 'error' => 'Não foi possível gravar. Confira as permissões da pasta dados/.'], 500);
        }
        zls_json(['ok' => true]);
        // no break

    case 'password':
        zls_exige_autenticacao();
        if ($metodo !== 'POST') {
            zls_json(['ok' => false, 'error' => 'Método não permitido.'], 405);
        }
        $dados = zls_corpo_json();
        $site  = zls_site();

        if (!password_verify((string) ($dados['current'] ?? ''), (string) ($site['admin']['passHash'] ?? ''))) {
            zls_json(['ok' => false, 'error' => 'Senha atual incorreta.'], 401);
        }
        $nova = (string) ($dados['next'] ?? '');
        if (mb_strlen($nova) < 8) {
            zls_json(['ok' => false, 'error' => 'A nova senha precisa ter pelo menos 8 caracteres.'], 422);
        }

        $site['admin']['passHash'] = password_hash($nova, PASSWORD_DEFAULT);
        zls_salvar_site($site);
        zls_json(['ok' => true]);
        // no break

    /* ---------------------------------------------------------------- */
    /* Upload de imagens (logo, imagem de compartilhamento)              */
    /* ---------------------------------------------------------------- */
    case 'upload':
        zls_exige_autenticacao();
        if ($metodo !== 'POST') {
            zls_json(['ok' => false, 'error' => 'Método não permitido.'], 405);
        }
        $dados  = zls_corpo_json();
        $dataUrl = (string) ($dados['dataUrl'] ?? '');

        if (!preg_match('#^data:(image/(png|jpeg|jpg|webp|svg\+xml|x-icon));base64,([A-Za-z0-9+/=\s]+)$#', $dataUrl, $m)) {
            zls_json(['ok' => false, 'error' => 'Envie uma imagem PNG, JPG, WEBP, SVG ou ICO.'], 422);
        }

        $binario = base64_decode(preg_replace('/\s+/', '', $m[3]), true);
        if ($binario === false || strlen($binario) > ZLS_MAX_UPLOAD) {
            zls_json(['ok' => false, 'error' => 'Imagem inválida ou maior que 5 MB.'], 422);
        }

        $extensoes = [
            'image/png' => '.png', 'image/jpeg' => '.jpg', 'image/jpg' => '.jpg',
            'image/webp' => '.webp', 'image/svg+xml' => '.svg', 'image/x-icon' => '.ico',
        ];
        $apelido = strtolower(preg_replace('/[^a-z0-9]+/i', '-', (string) ($dados['name'] ?? 'imagem')));
        $apelido = trim(substr($apelido, 0, 40), '-');
        $arquivo = ($apelido !== '' ? $apelido : 'imagem') . '-' . bin2hex(random_bytes(3)) . $extensoes[$m[1]];

        if (file_put_contents(ZLS_UPLOADS . '/' . $arquivo, $binario) === false) {
            zls_json(['ok' => false, 'error' => 'Não foi possível gravar em uploads/. Confira as permissões.'], 500);
        }
        zls_json(['ok' => true, 'url' => '/uploads/' . $arquivo]);
        // no break

    /* ---------------------------------------------------------------- */
    /* Leads                                                             */
    /* ---------------------------------------------------------------- */
    case 'leads':
        zls_exige_autenticacao();
        zls_json(['ok' => true, 'leads' => zls_ler_json(ZLS_ARQ_LEADS, [])]);
        // no break

    case 'leads.csv':
        zls_exige_autenticacao();
        $leads   = zls_ler_json(ZLS_ARQ_LEADS, []);
        $colunas = ['at', 'name', 'phone', 'email', 'company', 'service', 'message'];

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="leads-zlside.csv"');

        $saida = fopen('php://output', 'w');
        fwrite($saida, "\xEF\xBB\xBF"); // BOM: Excel abre com acento certo
        fputcsv($saida, ['Data', 'Nome', 'WhatsApp', 'E-mail', 'Empresa', 'Interesse', 'Mensagem'], ';');
        foreach ($leads as $lead) {
            fputcsv($saida, array_map(static fn($c) => (string) ($lead[$c] ?? ''), $colunas), ';');
        }
        fclose($saida);
        exit;

    case 'reset':
        zls_exige_autenticacao();
        if ($metodo !== 'POST') {
            zls_json(['ok' => false, 'error' => 'Método não permitido.'], 405);
        }
        $seed  = zls_ler_json(ZLS_ARQ_SEED, []);
        $site  = zls_site();
        $seed['admin'] = $site['admin'];
        zls_salvar_site($seed);
        zls_json(['ok' => true]);
        // no break

    default:
        zls_json(['ok' => false, 'error' => 'Rota não encontrada.'], 404);
}
