<?php
/**
 * ZlSide — montagem do HTML da landing page.
 */

declare(strict_types=1);

require_once __DIR__ . '/funcoes.php';

/* ------------------------------------------------------------------ */
/* Ícones (inline, sem requisição externa)                             */
/* ------------------------------------------------------------------ */

function zls_icone(string $nome, string $classe = 'ico'): string
{
    static $formas = [
        'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'repeat'    => '<path d="M17 2l4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><path d="M7 22l-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>',
        'eye'       => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>',
        'chart'     => '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
        'bot'       => '<rect x="4" y="8" width="16" height="12" rx="3"/><path d="M12 8V4"/><circle cx="12" cy="3" r="1.4"/><path d="M9 14h.01M15 14h.01"/><path d="M9.5 17.5h5"/>',
        'brush'     => '<path d="M15 3l6 6-9 9H6v-6z"/><path d="M13 5l6 6"/><path d="M4 21c1.5-1 2.5-2.2 2.5-4"/>',
        'megaphone' => '<path d="M3 11v2a1 1 0 0 0 1 1h3l7 4V6L7 10H4a1 1 0 0 0-1 1z"/><path d="M18 9a4 4 0 0 1 0 6"/><path d="M7 14v5"/>',
        'check'     => '<path d="M20 6L9 17l-5-5"/>',
        'shield'    => '<path d="M12 3l8 3v6c0 5-3.4 8.2-8 9-4.6-.8-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
    ];
    $forma = $formas[$nome] ?? $formas['check'];

    return '<svg class="' . e($classe) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor"'
        . ' stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"'
        . ' focusable="false">' . $forma . '</svg>';
}

/* ------------------------------------------------------------------ */
/* Blocos da página                                                    */
/* ------------------------------------------------------------------ */

/**
 * Logotipo: usa a imagem enviada no painel quando existir,
 * senão desenha a marca em texto com o degradê da paleta.
 */
function zls_html_logo(array $site): string
{
    $marca  = $site['brand'] ?? [];
    $imagem = trim((string) ($marca['logoImage'] ?? ''));
    $nome   = (string) ($marca['logoText'] ?? '');

    if ($imagem !== '') {
        return '<img class="logo-img" src="' . e($imagem) . '" alt="' . e($nome) . '" width="150" height="42">';
    }

    $trecho = (string) ($marca['logoAccent'] ?? '');
    $inicio = ($trecho !== '' && str_ends_with($nome, $trecho))
        ? substr($nome, 0, -strlen($trecho))
        : $nome;

    return '<span class="logo-mark" aria-hidden="true"></span>'
        . '<span class="logo-text">' . e($inicio) . '<b>' . e($trecho) . '</b></span>';
}

function zls_html_menu(array $itens): string
{
    $html = '';
    foreach ($itens as $item) {
        $html .= '<li><a href="' . e($item['href'] ?? '#') . '">' . e($item['label'] ?? '') . '</a></li>';
    }
    return $html;
}

function zls_html_ticks(array $itens): string
{
    $html = '';
    foreach ($itens as $texto) {
        $html .= '<li>' . zls_icone('check', 'ico ico-xs') . '<span>' . e($texto) . '</span></li>';
    }
    return $html;
}

function zls_html_stats(array $itens): string
{
    $html = '';
    foreach ($itens as $item) {
        $html .= '<div class="stat">'
            . '<span class="stat-value">' . e($item['value'] ?? '') . '</span>'
            . '<span class="stat-label">' . e($item['label'] ?? '') . '</span>'
            . '</div>';
    }
    return $html;
}

function zls_html_dores(array $itens): string
{
    $html = '';
    foreach ($itens as $item) {
        $html .= '<article class="pain">'
            . '<span class="pain-ico">' . zls_icone((string) ($item['icon'] ?? 'check')) . '</span>'
            . '<h3>' . e($item['title'] ?? '') . '</h3>'
            . '<p>' . e($item['text'] ?? '') . '</p>'
            . '</article>';
    }
    return $html;
}

function zls_html_servicos(array $itens): string
{
    $html = '';
    foreach ($itens as $item) {
        $etiqueta = trim((string) ($item['tag'] ?? '')) !== ''
            ? '<span class="tag">' . e($item['tag']) . '</span>'
            : '';

        $html .= '<article class="service" id="' . e($item['slug'] ?? '') . '">'
            . '<header class="service-head">'
            . '<span class="service-ico">' . zls_icone((string) ($item['icon'] ?? 'check')) . '</span>'
            . $etiqueta
            . '</header>'
            . '<h3>' . e($item['title'] ?? '') . '</h3>'
            . '<p>' . e($item['text'] ?? '') . '</p>'
            . '<ul class="ticks">' . zls_html_ticks((array) ($item['bullets'] ?? [])) . '</ul>'
            . '<a class="service-cta" href="#contato">Quero isso na minha empresa<span aria-hidden="true">→</span></a>'
            . '</article>';
    }
    return $html;
}

function zls_html_etapas(array $itens): string
{
    $html = '';
    foreach ($itens as $item) {
        $html .= '<li class="step">'
            . '<span class="step-n">' . e($item['n'] ?? '') . '</span>'
            . '<h3>' . e($item['title'] ?? '') . '</h3>'
            . '<p>' . e($item['text'] ?? '') . '</p>'
            . '</li>';
    }
    return $html;
}

function zls_html_depoimentos(array $itens): string
{
    $html = '';
    foreach ($itens as $item) {
        $nota = max(0, min(5, (int) ($item['rating'] ?? 5)));
        $html .= '<figure class="quote">'
            . '<div class="stars" aria-label="Nota ' . $nota . ' de 5">' . str_repeat('★', $nota) . '</div>'
            . '<blockquote><p>' . e($item['text'] ?? '') . '</p></blockquote>'
            . '<figcaption><strong>' . e($item['name'] ?? '') . '</strong>'
            . '<span>' . e($item['role'] ?? '') . '</span></figcaption>'
            . '</figure>';
    }
    return $html;
}

function zls_html_planos(array $itens): string
{
    $html = '';
    foreach ($itens as $item) {
        $destaque = !empty($item['highlight']);
        $html .= '<article class="plan' . ($destaque ? ' plan-top' : '') . '">'
            . ($destaque ? '<span class="plan-flag">Mais escolhido</span>' : '')
            . '<h3>' . e($item['name'] ?? '') . '</h3>'
            . '<p class="plan-pitch">' . e($item['pitch'] ?? '') . '</p>'
            . '<p class="plan-price">' . e($item['price'] ?? '')
            . '<small>' . e($item['period'] ?? '') . '</small></p>'
            . '<ul class="ticks">' . zls_html_ticks((array) ($item['features'] ?? [])) . '</ul>'
            . '<a class="btn ' . ($destaque ? 'btn-primary' : 'btn-ghost') . ' btn-block" href="#contato">'
            . e($item['cta'] ?? 'Quero saber mais') . '</a>'
            . '</article>';
    }
    return $html;
}

function zls_html_faq(array $itens): string
{
    $html = '';
    foreach ($itens as $i => $item) {
        $html .= '<details class="faq-item"' . ($i === 0 ? ' open' : '') . '>'
            . '<summary><span>' . e($item['q'] ?? '') . '</span></summary>'
            . '<div class="faq-answer"><p>' . e($item['a'] ?? '') . '</p></div>'
            . '</details>';
    }
    return $html;
}

function zls_html_redes(array $redes): string
{
    $rotulos = [
        'instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn',
        'youtube' => 'YouTube', 'tiktok' => 'TikTok',
    ];
    $html = '';
    foreach ($rotulos as $chave => $rotulo) {
        $url = trim((string) ($redes[$chave] ?? ''));
        if ($url === '') {
            continue;
        }
        $html .= '<li><a href="' . e($url) . '" target="_blank" rel="noopener">' . $rotulo . '</a></li>';
    }
    return $html;
}

/* ------------------------------------------------------------------ */
/* SEO                                                                 */
/* ------------------------------------------------------------------ */

/**
 * Monta as metatags. $pagina permite que páginas internas (como a do CEO)
 * substituam título, descrição e canônica sem duplicar código.
 */
function zls_head_seo(array $site, array $pagina = []): string
{
    $seo      = $site['seo'] ?? [];
    $rastreio = $site['tracking'] ?? [];

    $titulo    = $pagina['title'] ?? ($seo['title'] ?? '');
    $descricao = $pagina['description'] ?? ($seo['description'] ?? '');

    if (isset($pagina['url'])) {
        $canonical = $pagina['url'];
    } elseif (trim((string) ($seo['canonical'] ?? '')) !== '') {
        $canonical = (string) $seo['canonical'];
    } else {
        $canonical = zls_url_base($site) . '/';
    }
    $ogImagem = zls_url_absoluta($site, (string) ($pagina['image'] ?? $seo['ogImage'] ?? ''));

    $tags = [];
    $tags[] = '<title>' . e($titulo) . '</title>';
    $tags[] = '<meta name="description" content="' . e($descricao) . '">';

    if (trim((string) ($seo['keywords'] ?? '')) !== '') {
        $tags[] = '<meta name="keywords" content="' . e($seo['keywords']) . '">';
    }
    $tags[] = '<meta name="robots" content="' . e($seo['robots'] ?? 'index, follow') . '">';
    $tags[] = '<meta name="googlebot" content="' . e($seo['robots'] ?? 'index, follow') . '">';

    if (trim((string) ($seo['author'] ?? '')) !== '') {
        $tags[] = '<meta name="author" content="' . e($seo['author']) . '">';
    }
    $tags[] = '<link rel="canonical" href="' . e($canonical) . '">';
    $tags[] = '<meta name="theme-color" content="' . e($seo['themeColor'] ?? '#0a0b14') . '">';

    $tags[] = '<meta property="og:type" content="website">';
    $tags[] = '<meta property="og:site_name" content="' . e($site['business']['name'] ?? '') . '">';
    $tags[] = '<meta property="og:locale" content="' . e($seo['locale'] ?? 'pt_BR') . '">';
    $tags[] = '<meta property="og:title" content="' . e($titulo) . '">';
    $tags[] = '<meta property="og:description" content="' . e($descricao) . '">';
    $tags[] = '<meta property="og:url" content="' . e($canonical) . '">';

    if ($ogImagem !== '') {
        $tags[] = '<meta property="og:image" content="' . e($ogImagem) . '">';
        $tags[] = '<meta property="og:image:width" content="1200">';
        $tags[] = '<meta property="og:image:height" content="630">';
        $tags[] = '<meta property="og:image:alt" content="' . e($seo['ogImageAlt'] ?? '') . '">';
    }

    $tags[] = '<meta name="twitter:card" content="summary_large_image">';
    $tags[] = '<meta name="twitter:title" content="' . e($titulo) . '">';
    $tags[] = '<meta name="twitter:description" content="' . e($descricao) . '">';
    if ($ogImagem !== '') {
        $tags[] = '<meta name="twitter:image" content="' . e($ogImagem) . '">';
    }

    $tags[] = '<meta name="geo.region" content="BR-' . e($site['business']['state'] ?? '') . '">';
    $tags[] = '<meta name="geo.placename" content="' . e($site['business']['city'] ?? '') . '">';

    foreach ([
        'googleSiteVerification'    => 'google-site-verification',
        'bingSiteVerification'      => 'msvalidate.01',
        'facebookDomainVerification' => 'facebook-domain-verification',
    ] as $chave => $nomeMeta) {
        $valor = trim((string) ($rastreio[$chave] ?? ''));
        if ($valor !== '') {
            $tags[] = '<meta name="' . $nomeMeta . '" content="' . e($valor) . '">';
        }
    }

    $tags[] = '<link rel="alternate" hreflang="pt-br" href="' . e($canonical) . '">';
    $tags[] = '<link rel="alternate" hreflang="x-default" href="' . e($canonical) . '">';

    return implode("\n  ", $tags);
}

function zls_dados_estruturados(array $site): string
{
    $b    = $site['business'] ?? [];
    $base = zls_url_base($site);
    $url  = $base . '/';

    $redes = array_values(array_filter(array_map('strval', array_values((array) ($b['social'] ?? [])))));

    $organizacao = [
        '@type'       => 'ProfessionalService',
        '@id'         => $base . '/#organizacao',
        'name'        => $b['name'] ?? '',
        'legalName'   => $b['legalName'] ?? ($b['name'] ?? ''),
        'url'         => $url,
        'description' => $site['seo']['description'] ?? '',
        'slogan'      => $b['tagline'] ?? '',
        'address'     => array_filter([
            '@type'           => 'PostalAddress',
            'streetAddress'   => $b['street'] ?? '',
            'addressLocality' => $b['city'] ?? '',
            'addressRegion'   => $b['state'] ?? '',
            'postalCode'      => $b['postalCode'] ?? '',
            'addressCountry'  => $b['country'] ?? 'BR',
        ], static fn($v) => $v !== ''),
    ];

    foreach ([
        'telephone'  => $b['phone'] ?? '',
        'email'      => $b['email'] ?? '',
        'priceRange' => $b['priceRange'] ?? '',
    ] as $chave => $valor) {
        if (trim((string) $valor) !== '') {
            $organizacao[$chave] = $valor;
        }
    }

    $imagem = zls_url_absoluta($site, (string) ($site['seo']['ogImage'] ?? ''));
    if ($imagem !== '') {
        $organizacao['image'] = $imagem;
    }
    if ($redes) {
        $organizacao['sameAs'] = $redes;
    }
    if (trim((string) ($b['latitude'] ?? '')) !== '' && trim((string) ($b['longitude'] ?? '')) !== '') {
        $organizacao['geo'] = [
            '@type'     => 'GeoCoordinates',
            'latitude'  => $b['latitude'],
            'longitude' => $b['longitude'],
        ];
    }
    if (!empty($b['areaServed'])) {
        $organizacao['areaServed'] = array_map(
            static fn($area) => ['@type' => 'AdministrativeArea', 'name' => $area],
            (array) $b['areaServed']
        );
    }
    if (trim((string) ($b['openingHours'] ?? '')) !== '') {
        $organizacao['openingHoursSpecification'] = [[
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
            'opens'     => '09:00',
            'closes'    => '18:00',
        ]];
    }

    $grafo = [
        $organizacao,
        [
            '@type'      => 'WebSite',
            '@id'        => $base . '/#site',
            'url'        => $url,
            'name'       => $b['name'] ?? '',
            'inLanguage' => 'pt-BR',
            'publisher'  => ['@id' => $base . '/#organizacao'],
        ],
        [
            '@type'       => 'WebPage',
            '@id'         => $url,
            'url'         => $url,
            'name'        => $site['seo']['title'] ?? '',
            'description' => $site['seo']['description'] ?? '',
            'isPartOf'    => ['@id' => $base . '/#site'],
            'about'       => ['@id' => $base . '/#organizacao'],
            'inLanguage'  => 'pt-BR',
        ],
        [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => $url],
            ],
        ],
    ];

    foreach ((array) ($site['services']['items'] ?? []) as $servico) {
        $grafo[] = [
            '@type'       => 'Service',
            'name'        => $servico['title'] ?? '',
            'description' => $servico['text'] ?? '',
            'serviceType' => $servico['title'] ?? '',
            'provider'    => ['@id' => $base . '/#organizacao'],
            'areaServed'  => implode(', ', (array) ($b['areaServed'] ?? [])),
            'url'         => $url . '#' . ($servico['slug'] ?? ''),
        ];
    }

    $perguntas = [];
    foreach ((array) ($site['faq']['items'] ?? []) as $item) {
        $perguntas[] = [
            '@type'          => 'Question',
            'name'           => $item['q'] ?? '',
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a'] ?? ''],
        ];
    }
    if ($perguntas) {
        $grafo[] = ['@type' => 'FAQPage', '@id' => $base . '/#faq', 'mainEntity' => $perguntas];
    }

    return '<script type="application/ld+json">'
        . zls_jsonld(['@context' => 'https://schema.org', '@graph' => $grafo])
        . '</script>';
}

/* ------------------------------------------------------------------ */
/* Pixels e rastreamento                                               */
/* ------------------------------------------------------------------ */

/** Tags que entram no <head>: GTM, GA4, Google Ads, Meta, TikTok, LinkedIn, Pinterest, Hotjar, Clarity. */
function zls_rastreio_head(array $site): string
{
    $t     = $site['tracking'] ?? [];
    $saida = [];

    $gtm = trim((string) ($t['gtmId'] ?? ''));
    if ($gtm !== '') {
        $saida[] = "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});"
            . "var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;"
            . "j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})"
            . "(window,document,'script','dataLayer','" . e($gtm) . "');</script>";
    }

    // GA4 e Google Ads compartilham o mesmo gtag.js.
    $ga4  = trim((string) ($t['ga4Id'] ?? ''));
    $ads  = trim((string) ($t['googleAdsId'] ?? ''));
    $base = $ga4 !== '' ? $ga4 : $ads;
    if ($base !== '') {
        $saida[] = '<script async src="https://www.googletagmanager.com/gtag/js?id=' . rawurlencode($base) . '"></script>';
        $configs = "window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());";
        if ($ga4 !== '') {
            $configs .= "gtag('config','" . e($ga4) . "');";
        }
        if ($ads !== '') {
            $configs .= "gtag('config','" . e($ads) . "');";
        }
        $saida[] = '<script>' . $configs . '</script>';
    }

    $meta = trim((string) ($t['metaPixelId'] ?? ''));
    if ($meta !== '') {
        $saida[] = "<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?"
            . "n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;"
            . "n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];"
            . "s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');"
            . "fbq('init','" . e($meta) . "');fbq('track','PageView');</script>";
    }

    $tiktok = trim((string) ($t['tiktokPixelId'] ?? ''));
    if ($tiktok !== '') {
        $saida[] = "<script>!function(w,d,t){w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];"
            . "ttq.methods=['page','track','identify','instances','debug','on','off','once','ready','alias','group','enableCookie','disableCookie'];"
            . "ttq.setAndDefer=function(e,i){e[i]=function(){e.push([i].concat(Array.prototype.slice.call(arguments,0)))}};"
            . "for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);"
            . "ttq.load=function(e){var i='https://analytics.tiktok.com/i18n/pixel/events.js';ttq._i=ttq._i||{};"
            . "ttq._i[e]=[];ttq._i[e]._u=i;ttq._t=ttq._t||{};ttq._t[e]=+new Date;ttq._o=ttq._o||{};ttq._o[e]={};"
            . "var o=d.createElement('script');o.type='text/javascript';o.async=!0;o.src=i+'?sdkid='+e+'&lib='+t;"
            . "var a=d.getElementsByTagName('script')[0];a.parentNode.insertBefore(o,a)};"
            . "ttq.load('" . e($tiktok) . "');ttq.page();}(window,document,'ttq');</script>";
    }

    $linkedin = trim((string) ($t['linkedinPartnerId'] ?? ''));
    if ($linkedin !== '') {
        $saida[] = "<script>_linkedin_partner_id='" . e($linkedin) . "';window._linkedin_data_partner_ids="
            . "window._linkedin_data_partner_ids||[];window._linkedin_data_partner_ids.push(_linkedin_partner_id);"
            . "(function(l){if(!l){window.lintrk=function(a,b){window.lintrk.q.push([a,b])};window.lintrk.q=[]}"
            . "var s=document.getElementsByTagName('script')[0];var b=document.createElement('script');b.type='text/javascript';"
            . "b.async=true;b.src='https://snap.licdn.com/li.lms-analytics/insight.min.js';s.parentNode.insertBefore(b,s);})"
            . "(window.lintrk);</script>";
    }

    $pinterest = trim((string) ($t['pinterestTagId'] ?? ''));
    if ($pinterest !== '') {
        $saida[] = "<script>!function(e){if(!window.pintrk){window.pintrk=function(){window.pintrk.queue.push("
            . "Array.prototype.slice.call(arguments))};var n=window.pintrk;n.queue=[],n.version='3.0';"
            . "var t=document.createElement('script');t.async=!0,t.src=e;var r=document.getElementsByTagName('script')[0];"
            . "r.parentNode.insertBefore(t,r)}}('https://s.pinimg.com/ct/core.js');"
            . "pintrk('load','" . e($pinterest) . "');pintrk('page');</script>";
    }

    $hotjar = trim((string) ($t['hotjarId'] ?? ''));
    if ($hotjar !== '') {
        $saida[] = "<script>(function(h,o,t,j,a,r){h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};"
            . "h._hjSettings={hjid:" . (int) $hotjar . ",hjsv:6};a=o.getElementsByTagName('head')[0];"
            . "r=o.createElement('script');r.async=1;r.src=t+h._hjSettings.hjid+j;a.appendChild(r);})"
            . "(window,document,'https://static.hotjar.com/c/hotjar-','.js?sv=');</script>";
    }

    $clarity = trim((string) ($t['clarityId'] ?? ''));
    if ($clarity !== '') {
        $saida[] = "<script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};"
            . "t=l.createElement(r);t.async=1;t.src='https://www.clarity.ms/tag/'+i;"
            . "y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})"
            . "(window,document,'clarity','script','" . e($clarity) . "');</script>";
    }

    // Campo livre: entra exatamente como foi colado no painel.
    $livre = trim((string) ($t['headScripts'] ?? ''));
    if ($livre !== '') {
        $saida[] = $livre;
    }

    return implode("\n  ", $saida);
}

/** Tags logo após a abertura do <body> (noscript do GTM, Meta, TikTok). */
function zls_rastreio_body_inicio(array $site): string
{
    $t     = $site['tracking'] ?? [];
    $saida = [];

    $gtm = trim((string) ($t['gtmId'] ?? ''));
    if ($gtm !== '') {
        $saida[] = '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . e($gtm)
            . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>';
    }

    $meta = trim((string) ($t['metaPixelId'] ?? ''));
    if ($meta !== '') {
        $saida[] = '<noscript><img height="1" width="1" style="display:none" alt=""'
            . ' src="https://www.facebook.com/tr?id=' . e($meta) . '&ev=PageView&noscript=1"></noscript>';
    }

    $livre = trim((string) ($t['bodyStartScripts'] ?? ''));
    if ($livre !== '') {
        $saida[] = $livre;
    }

    return implode("\n  ", $saida);
}

/** Tags no fim do <body>: bom lugar para chats e scripts pesados. */
function zls_rastreio_body_fim(array $site): string
{
    $t = $site['tracking'] ?? [];

    $config = [
        'lead'     => (string) ($t['leadEventName'] ?? 'Lead'),
        'whatsapp' => (string) ($t['whatsappEventName'] ?? 'Contact'),
        'adsId'    => (string) ($t['googleAdsId'] ?? ''),
        'adsLabel' => (string) ($t['googleAdsLabel'] ?? ''),
    ];

    $saida = ['<script>window.ZLS_TRACK=' . json_encode($config, JSON_UNESCAPED_UNICODE) . ';</script>'];

    $livre = trim((string) ($t['bodyEndScripts'] ?? ''));
    if ($livre !== '') {
        $saida[] = $livre;
    }

    return implode("\n  ", $saida);
}

/* ------------------------------------------------------------------ */
/* Página completa                                                     */
/* ------------------------------------------------------------------ */

/**
 * Página /sobre-o-ceo/ — mesma identidade da home, conteúdo próprio.
 */
function zls_pagina_ceo(array $site): string
{
    $ceo      = $site['ceo'] ?? [];
    $b        = $site['business'] ?? [];
    $marca    = $site['brand'] ?? [];
    $whatsapp = zls_whatsapp($site);
    $url      = zls_url_base($site) . '/sobre-o-ceo/';

    /* Foto: usa a imagem enviada ou uma inicial estilizada como reserva. */
    $foto = trim((string) ($ceo['photo'] ?? ''));
    if ($foto !== '') {
        $htmlFoto = '<img src="' . e($foto) . '" alt="' . e($ceo['name'] ?? '') . ', '
            . e($ceo['role'] ?? '') . '" loading="lazy" width="520" height="620">';
    } else {
        $inicial  = mb_strtoupper(mb_substr(trim((string) ($ceo['name'] ?? 'Z')), 0, 1));
        $htmlFoto = '<span class="ceo-initial" aria-hidden="true">' . e($inicial) . '</span>';
    }

    /* Links pessoais. */
    $redes = '';
    foreach ([
        'linkedin'  => ['LinkedIn', (string) ($ceo['linkedin'] ?? '')],
        'instagram' => ['Instagram', (string) ($ceo['instagram'] ?? '')],
    ] as [$rotulo, $endereco]) {
        if (trim($endereco) !== '') {
            $redes .= '<li><a href="' . e($endereco) . '" target="_blank" rel="noopener">' . $rotulo . '</a></li>';
        }
    }
    $emailCeo = trim((string) ($ceo['email'] ?? ''));
    if ($emailCeo !== '') {
        $redes .= '<li><a href="mailto:' . e($emailCeo) . '">' . e($emailCeo) . '</a></li>';
    }

    /* Linha do tempo. */
    $linhaTempo = '';
    foreach ((array) ($ceo['timeline'] ?? []) as $marco) {
        $linhaTempo .= '<li class="timeline-item">'
            . '<span class="timeline-year">' . e($marco['year'] ?? '') . '</span>'
            . '<h3>' . e($marco['title'] ?? '') . '</h3>'
            . '<p>' . e($marco['text'] ?? '') . '</p>'
            . '</li>';
    }

    /* Biografia: cada linha em branco vira um parágrafo. */
    $paragrafos = preg_split('/\R{2,}/', trim((string) ($ceo['bio'] ?? ''))) ?: [];
    $htmlBio    = '';
    foreach ($paragrafos as $paragrafo) {
        if (trim($paragrafo) !== '') {
            $htmlBio .= '<p>' . nl2br(e(trim($paragrafo))) . '</p>';
        }
    }

    /* Dados estruturados: Person ligado à empresa + trilha de navegação. */
    $pessoa = array_filter([
        '@type'       => 'Person',
        '@id'         => $url . '#pessoa',
        'name'        => $ceo['name'] ?? '',
        'jobTitle'    => $ceo['role'] ?? '',
        'description' => $ceo['intro'] ?? '',
        'image'       => $foto !== '' ? zls_url_absoluta($site, $foto) : '',
        'email'       => $emailCeo,
        'worksFor'    => ['@id' => zls_url_base($site) . '/#organizacao'],
        'url'         => $url,
        'sameAs'      => array_values(array_filter([
            (string) ($ceo['linkedin'] ?? ''),
            (string) ($ceo['instagram'] ?? ''),
        ])),
    ], static fn($v) => $v !== '' && $v !== []);

    $grafo = [
        $pessoa,
        [
            '@type'      => 'AboutPage',
            '@id'        => $url,
            'url'        => $url,
            'name'       => $ceo['seoTitle'] ?? '',
            'description' => $ceo['seoDescription'] ?? '',
            'mainEntity' => ['@id' => $url . '#pessoa'],
            'isPartOf'   => ['@id' => zls_url_base($site) . '/#site'],
            'inLanguage' => 'pt-BR',
        ],
        [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => zls_url_base($site) . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $ceo['eyebrow'] ?? 'Sobre o CEO', 'item' => $url],
            ],
        ],
    ];

    return zls_render(zls_view('ceo.html'), [
        'LANG'     => e($site['seo']['language'] ?? 'pt-BR'),
        'SEO_HEAD' => zls_head_seo($site, [
            'title'       => (string) ($ceo['seoTitle'] ?? ''),
            'description' => (string) ($ceo['seoDescription'] ?? ''),
            'url'         => $url,
            'image'       => $foto !== '' ? $foto : (string) ($site['seo']['ogImage'] ?? ''),
        ]),
        'STRUCTURED_DATA' => '<script type="application/ld+json">'
            . zls_jsonld(['@context' => 'https://schema.org', '@graph' => $grafo]) . '</script>',
        'TRACK_HEAD' => zls_rastreio_head($site),
        'TRACK_BODY' => zls_rastreio_body_inicio($site),
        'TRACK_FOOT' => zls_rastreio_body_fim($site),

        'ACCENT'     => e($marca['accent'] ?? '#c2182f'),
        'ACCENT2'    => e($marca['accent2'] ?? '#ff4a5e'),
        'BG'         => e($marca['bg'] ?? '#0c111b'),
        'LOGO'       => zls_html_logo($site),
        'BRAND_NAME' => e($b['name'] ?? ''),
        'NAV'        => zls_html_menu((array) ($site['nav'] ?? [])),
        'WHATSAPP'   => e($whatsapp),
        'PHONE'      => e($b['phone'] ?? ''),
        'EMAIL'      => e($b['email'] ?? ''),
        'ADDRESS'    => e(zls_endereco($site)),

        'CEO_EYEBROW'        => e($ceo['eyebrow'] ?? 'Sobre o CEO'),
        'CEO_HEADLINE'       => e($ceo['headline'] ?? ''),
        'CEO_INTRO'          => e($ceo['intro'] ?? ''),
        'CEO_NAME'           => e($ceo['name'] ?? ''),
        'CEO_ROLE'           => e($ceo['role'] ?? ''),
        'CEO_PHOTO'          => $htmlFoto,
        'CEO_SOCIAL'         => $redes,
        'CEO_STATS'          => zls_html_stats((array) ($ceo['stats'] ?? [])),
        'CEO_BIO'            => $htmlBio,
        'CEO_QUOTE'          => e($ceo['quote'] ?? ''),
        'CEO_TIMELINE_TITLE' => e($ceo['timelineTitle'] ?? ''),
        'CEO_TIMELINE'       => $linhaTempo,
        'CEO_VALUES_TITLE'   => e($ceo['valuesTitle'] ?? ''),
        'CEO_VALUES'         => zls_html_dores((array) ($ceo['values'] ?? [])),
        'CEO_CTA_TITLE'      => e($ceo['ctaTitle'] ?? ''),
        'CEO_CTA_TEXT'       => e($ceo['ctaText'] ?? ''),
        'CEO_CTA_BUTTON'     => e($ceo['ctaButton'] ?? 'Falar no WhatsApp'),

        'FOOTER_ABOUT' => e($site['footer']['about'] ?? ''),
        'FOOTER_LINKS' => zls_html_menu((array) ($site['footer']['links'] ?? [])),
        'SOCIAL'       => zls_html_redes((array) ($b['social'] ?? [])),
        'COPYRIGHT'    => e($site['footer']['copyright'] ?? ''),
        'YEAR'         => date('Y'),
        'CNPJ'         => trim((string) ($b['cnpj'] ?? '')) !== '' ? '· CNPJ ' . e($b['cnpj']) : '',
    ]);
}

function zls_pagina_inicial(array $site): string
{
    $b        = $site['business'] ?? [];
    $marca    = $site['brand'] ?? [];
    $whatsapp = zls_whatsapp($site);

    $nomeLogo    = (string) ($marca['logoText'] ?? '');
    $trechoCor   = (string) ($marca['logoAccent'] ?? '');
    $inicioLogo  = ($trechoCor !== '' && str_ends_with($nomeLogo, $trechoCor))
        ? substr($nomeLogo, 0, -strlen($trechoCor))
        : $nomeLogo;

    $opcoesServico = '';
    foreach ((array) ($site['services']['items'] ?? []) as $servico) {
        $opcoesServico .= '<option value="' . e($servico['title'] ?? '') . '">' . e($servico['title'] ?? '') . '</option>';
    }

    return zls_render(zls_view('index.html'), [
        'LANG'            => e($site['seo']['language'] ?? 'pt-BR'),
        'SEO_HEAD'        => zls_head_seo($site),
        'STRUCTURED_DATA' => zls_dados_estruturados($site),
        'TRACK_HEAD'      => zls_rastreio_head($site),
        'TRACK_BODY'      => zls_rastreio_body_inicio($site),
        'TRACK_FOOT'      => zls_rastreio_body_fim($site),

        'ACCENT'  => e($marca['accent'] ?? '#7c5cff'),
        'ACCENT2' => e($marca['accent2'] ?? '#22d3ee'),
        'BG'      => e($marca['bg'] ?? '#0a0b14'),

        'LOGO'        => zls_html_logo($site),
        'LOGO_MAIN'   => e($inicioLogo),
        'LOGO_ACCENT' => e($trechoCor),
        'NAV'         => zls_html_menu((array) ($site['nav'] ?? [])),
        'WHATSAPP'    => e($whatsapp),
        'PHONE'       => e($b['phone'] ?? ''),
        'EMAIL'       => e($b['email'] ?? ''),
        'ADDRESS'     => e(zls_endereco($site)),

        'HERO_EYEBROW' => e($site['hero']['eyebrow'] ?? ''),
        'HERO_H1'      => e($site['hero']['h1'] ?? ''),
        'HERO_SUB'     => e($site['hero']['sub'] ?? ''),
        'HERO_CTA1'    => e($site['hero']['ctaPrimary'] ?? ''),
        'HERO_CTA2'    => e($site['hero']['ctaSecondary'] ?? ''),
        'HERO_NOTE'    => e($site['hero']['note'] ?? ''),
        'HERO_BADGES'  => zls_html_ticks((array) ($site['hero']['badges'] ?? [])),

        'STATS' => zls_html_stats((array) ($site['stats'] ?? [])),

        'PROBLEMS_TITLE' => e($site['problems']['title'] ?? ''),
        'PROBLEMS_SUB'   => e($site['problems']['sub'] ?? ''),
        'PROBLEMS'       => zls_html_dores((array) ($site['problems']['items'] ?? [])),

        'SERVICES_TITLE' => e($site['services']['title'] ?? ''),
        'SERVICES_SUB'   => e($site['services']['sub'] ?? ''),
        'SERVICES'       => zls_html_servicos((array) ($site['services']['items'] ?? [])),

        'PROCESS_TITLE' => e($site['process']['title'] ?? ''),
        'PROCESS_SUB'   => e($site['process']['sub'] ?? ''),
        'PROCESS'       => zls_html_etapas((array) ($site['process']['steps'] ?? [])),

        'TESTIMONIALS_TITLE' => e($site['testimonials']['title'] ?? ''),
        'TESTIMONIALS_SUB'   => e($site['testimonials']['sub'] ?? ''),
        'TESTIMONIALS'       => zls_html_depoimentos((array) ($site['testimonials']['items'] ?? [])),

        'PLANS_TITLE' => e($site['plans']['title'] ?? ''),
        'PLANS_SUB'   => e($site['plans']['sub'] ?? ''),
        'PLANS_NOTE'  => e($site['plans']['note'] ?? ''),
        'PLANS'       => zls_html_planos((array) ($site['plans']['items'] ?? [])),

        'GUARANTEE_TITLE' => e($site['guarantee']['title'] ?? ''),
        'GUARANTEE_TEXT'  => e($site['guarantee']['text'] ?? ''),
        'GUARANTEE'       => zls_html_ticks((array) ($site['guarantee']['items'] ?? [])),
        'GUARANTEE_ICON'  => zls_icone('shield', 'ico ico-lg'),

        'FAQ_TITLE' => e($site['faq']['title'] ?? ''),
        'FAQ_SUB'   => e($site['faq']['sub'] ?? ''),
        'FAQ'       => zls_html_faq((array) ($site['faq']['items'] ?? [])),

        'CTA_TITLE'  => e($site['cta']['title'] ?? ''),
        'CTA_TEXT'   => e($site['cta']['text'] ?? ''),
        'CTA_BUTTON' => e($site['cta']['button'] ?? ''),
        'CTA_NOTE'   => e($site['cta']['note'] ?? ''),

        'FORM_TITLE'      => e($site['form']['title'] ?? ''),
        'FORM_SUB'        => e($site['form']['sub'] ?? ''),
        'FORM_BUTTON'     => e($site['form']['button'] ?? ''),
        'FORM_PRIVACY'    => e($site['form']['privacy'] ?? ''),
        'FORM_SUCCESS'    => e($site['form']['success'] ?? ''),
        'FORM_ERROR'      => e($site['form']['error'] ?? ''),
        'SERVICE_OPTIONS' => $opcoesServico,

        'FOOTER_ABOUT' => e($site['footer']['about'] ?? ''),
        'FOOTER_LINKS' => zls_html_menu((array) ($site['footer']['links'] ?? [])),
        'SOCIAL'       => zls_html_redes((array) ($b['social'] ?? [])),
        'COPYRIGHT'    => e($site['footer']['copyright'] ?? ''),
        'YEAR'         => date('Y'),
        'CNPJ'         => trim((string) ($b['cnpj'] ?? '')) !== '' ? '· CNPJ ' . e($b['cnpj']) : '',
    ]);
}
