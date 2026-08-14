/* ZlSide — painel de SEO e conteúdo. Sem bibliotecas. */
(function () {
  'use strict';

  var data = null;
  var dirty = false;
  var currentTab = 'seo';

  var $tabs = document.getElementById('tabs');
  var $content = document.getElementById('content');
  var $state = document.getElementById('save-state');

  /* ===================== Definição das abas ===================== */

  var SCHEMA = [
    {
      id: 'seo',
      nav: 'SEO e metadados',
      title: 'SEO e metadados',
      desc: 'É daqui que saem o título do Google, a descrição, as tags sociais, o sitemap e o robots.txt. Salve e o site já sai atualizado.',
      serp: true,
      blocks: [
        {
          card: 'Busca (Google)',
          path: 'seo',
          fields: [
            { k: 'title', l: 'Título da página (title)', t: 'text', counter: 60, help: 'Ideal entre 50 e 60 caracteres. Comece pela marca ou pelo serviço principal.' },
            { k: 'description', l: 'Descrição (meta description)', t: 'textarea', counter: 158, help: 'Entre 120 e 158 caracteres. É o texto que aparece abaixo do título no Google.' },
            { k: 'keywords', l: 'Palavras-chave', t: 'textarea', help: 'Separadas por vírgula. O Google praticamente ignora, mas outros buscadores e ferramentas usam.' },
            { k: 'siteUrl', l: 'Endereço do site', t: 'text', help: 'Sem barra no final. Ex.: https://www.zlside.com.br' },
            { k: 'canonical', l: 'URL canônica', t: 'text', help: 'Deixe vazio para usar o endereço do site automaticamente.' },
            { k: 'robots', l: 'Diretiva robots', t: 'text', help: 'Use "index, follow" para aparecer no Google. "noindex" tira o site da busca.' },
            { k: 'author', l: 'Autor / responsável', t: 'text' },
            { k: 'language', l: 'Idioma da página', t: 'text', help: 'Ex.: pt-BR' }
          ]
        },
        {
          card: 'Compartilhamento (WhatsApp, Instagram, LinkedIn)',
          path: 'seo',
          fields: [
            { k: 'ogImage', l: 'Imagem de compartilhamento', t: 'image', help: 'PNG ou JPG de 1200×630. É a miniatura que aparece quando o link é enviado no WhatsApp.' },
            { k: 'ogImageAlt', l: 'Descrição da imagem', t: 'text' },
            { k: 'locale', l: 'Locale', t: 'text', help: 'Ex.: pt_BR' },
            { k: 'themeColor', l: 'Cor da barra do navegador', t: 'color' }
          ]
        },
        {
          card: 'Sitemap',
          note: 'O sitemap.xml e o robots.txt são regravados sozinhos toda vez que você salva.',
          path: 'seo',
          fields: [
            { k: 'sitemapChangefreq', l: 'Frequência de atualização', t: 'select', options: ['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'] },
            { k: 'sitemapPriority', l: 'Prioridade', t: 'text', help: 'De 0.0 a 1.0.' }
          ]
        }
      ]
    },

    {
      id: 'pixels',
      nav: 'Pixels e rastreamento',
      title: 'Pixels, tags e rastreamento',
      desc: 'Cole aqui os IDs das suas ferramentas. O código é montado e injetado sozinho na página — você não precisa mexer em HTML. Deixe em branco o que não usar.',
      blocks: [
        {
          card: 'Google',
          note: 'Se você usa o Tag Manager para tudo, basta preencher o GTM e deixar o resto vazio.',
          path: 'tracking',
          fields: [
            { k: 'gtmId', l: 'Google Tag Manager', t: 'text', help: 'Formato GTM-XXXXXXX. Instala o script no <head> e o noscript no <body>.' },
            { k: 'ga4Id', l: 'Google Analytics 4', t: 'text', help: 'Formato G-XXXXXXXXXX.' },
            { k: 'googleAdsId', l: 'Google Ads — ID de conversão', t: 'text', help: 'Formato AW-123456789.' },
            { k: 'googleAdsLabel', l: 'Google Ads — rótulo da conversão', t: 'text', help: 'O trecho depois da barra, ex.: AbC-D_efGh12. Dispara a conversão quando o formulário é enviado.' }
          ]
        },
        {
          card: 'Meta (Facebook e Instagram)',
          path: 'tracking',
          fields: [
            { k: 'metaPixelId', l: 'ID do Pixel da Meta', t: 'text', help: 'Só os números, ex.: 1234567890123456. Já dispara PageView, Lead e Contact.' },
            { k: 'facebookDomainVerification', l: 'Verificação de domínio da Meta', t: 'text', help: 'Código da meta tag facebook-domain-verification.' }
          ]
        },
        {
          card: 'Outras plataformas',
          path: 'tracking',
          fields: [
            { k: 'tiktokPixelId', l: 'TikTok Pixel', t: 'text', help: 'ID do pixel (sdkid).' },
            { k: 'linkedinPartnerId', l: 'LinkedIn Insight Tag', t: 'text', help: 'Partner ID.' },
            { k: 'pinterestTagId', l: 'Pinterest Tag', t: 'text' },
            { k: 'hotjarId', l: 'Hotjar', t: 'text', help: 'Só o número do Site ID.' },
            { k: 'clarityId', l: 'Microsoft Clarity', t: 'text', help: 'ID do projeto.' }
          ]
        },
        {
          card: 'Verificação de propriedade',
          note: 'Usado pelo Search Console e pelo Bing para confirmar que o site é seu.',
          path: 'tracking',
          fields: [
            { k: 'googleSiteVerification', l: 'Google Search Console', t: 'text', help: 'Cole só o valor do content da meta tag.' },
            { k: 'bingSiteVerification', l: 'Bing Webmaster Tools', t: 'text' }
          ]
        },
        {
          card: 'Nomes dos eventos de conversão',
          note: 'Se as suas campanhas usam eventos personalizados, ajuste os nomes aqui.',
          path: 'tracking',
          fields: [
            { k: 'leadEventName', l: 'Evento ao enviar o formulário', t: 'text', help: 'Padrão da Meta: Lead.' },
            { k: 'whatsappEventName', l: 'Evento ao clicar no WhatsApp', t: 'text', help: 'Padrão da Meta: Contact.' }
          ]
        },
        {
          card: 'Códigos personalizados',
          note: 'Espaço livre para qualquer script que não esteja na lista acima. O conteúdo entra exatamente como for colado — cole só código de fonte confiável.',
          path: 'tracking',
          fields: [
            { k: 'headScripts', l: 'Dentro do <head>', t: 'textarea', rows: 6, help: 'Tags de verificação, fontes, scripts que precisam carregar cedo.' },
            { k: 'bodyStartScripts', l: 'Logo após abrir o <body>', t: 'textarea', rows: 6, help: 'Noscripts e pixels em imagem.' },
            { k: 'bodyEndScripts', l: 'Antes de fechar o </body>', t: 'textarea', rows: 6, help: 'Chat online, widgets e scripts pesados. É o lugar que menos atrapalha a velocidade do site.' }
          ]
        }
      ]
    },

    {
      id: 'marca',
      nav: 'Marca e cores',
      title: 'Marca e cores',
      desc: 'Muda a identidade do site inteiro: logotipo em texto, cor principal, cor de destaque e fundo.',
      blocks: [
        {
          card: 'Identidade',
          path: 'brand',
          fields: [
            { k: 'logoImage', l: 'Logotipo (imagem)', t: 'image', help: 'PNG ou SVG com fundo transparente, altura mínima de 80px. Enquanto estiver vazio, o site usa o logotipo em texto abaixo.' },
            { k: 'logoText', l: 'Nome no logotipo', t: 'text' },
            { k: 'logoAccent', l: 'Parte colorida do nome', t: 'text', help: 'Trecho final do nome que recebe o gradiente. Ex.: "Side" em ZlSide.' },
            { k: 'accent', l: 'Cor principal', t: 'color' },
            { k: 'accent2', l: 'Cor de destaque', t: 'color' },
            { k: 'bg', l: 'Cor de fundo', t: 'color' }
          ]
        }
      ]
    },

    {
      id: 'negocio',
      nav: 'Empresa e contato',
      title: 'Empresa e contato',
      desc: 'Estes dados alimentam os botões de WhatsApp, o rodapé e os dados estruturados de negócio local que o Google usa para SEO local.',
      blocks: [
        {
          card: 'Dados da empresa',
          path: 'business',
          fields: [
            { k: 'name', l: 'Nome da empresa', t: 'text' },
            { k: 'legalName', l: 'Razão social', t: 'text' },
            { k: 'tagline', l: 'Slogan', t: 'text' },
            { k: 'cnpj', l: 'CNPJ', t: 'text' },
            { k: 'foundingYear', l: 'Ano de fundação', t: 'text' },
            { k: 'priceRange', l: 'Faixa de preço', t: 'select', options: ['$', '$$', '$$$', '$$$$'] }
          ]
        },
        {
          card: 'Contato',
          path: 'business',
          fields: [
            { k: 'whatsapp', l: 'WhatsApp (só números)', t: 'text', help: 'Formato internacional sem símbolos: 5511999999999.' },
            { k: 'whatsappMessage', l: 'Mensagem inicial do WhatsApp', t: 'textarea', help: 'Texto já preenchido quando o cliente clica no botão.' },
            { k: 'phone', l: 'Telefone exibido', t: 'text' },
            { k: 'email', l: 'E-mail', t: 'text' }
          ]
        },
        {
          card: 'Endereço e área de atendimento',
          note: 'Preencher cidade, estado e coordenadas melhora bastante o SEO local.',
          path: 'business',
          fields: [
            { k: 'street', l: 'Rua e número', t: 'text' },
            { k: 'district', l: 'Bairro / região', t: 'text' },
            { k: 'city', l: 'Cidade', t: 'text' },
            { k: 'state', l: 'Estado (UF)', t: 'text' },
            { k: 'postalCode', l: 'CEP', t: 'text' },
            { k: 'country', l: 'País', t: 'text' },
            { k: 'latitude', l: 'Latitude', t: 'text' },
            { k: 'longitude', l: 'Longitude', t: 'text' },
            { k: 'openingHours', l: 'Horário de funcionamento', t: 'text', help: 'Ex.: Mo-Fr 09:00-18:00' },
            { k: 'areaServed', l: 'Regiões atendidas', t: 'lines', help: 'Uma por linha.' }
          ]
        },
        {
          card: 'Redes sociais',
          path: 'business.social',
          fields: [
            { k: 'instagram', l: 'Instagram', t: 'text' },
            { k: 'facebook', l: 'Facebook', t: 'text' },
            { k: 'linkedin', l: 'LinkedIn', t: 'text' },
            { k: 'youtube', l: 'YouTube', t: 'text' },
            { k: 'tiktok', l: 'TikTok', t: 'text' }
          ]
        }
      ]
    },

    {
      id: 'topo',
      nav: 'Topo do site',
      title: 'Topo do site (hero)',
      desc: 'O primeiro bloco da página. É o que mais pesa na conversão: promessa clara, prova e um botão só.',
      blocks: [
        {
          card: 'Chamada principal',
          path: 'hero',
          fields: [
            { k: 'eyebrow', l: 'Etiqueta acima do título', t: 'text' },
            { k: 'h1', l: 'Título principal (H1)', t: 'textarea', counter: 80, help: 'Prometa um resultado, não um serviço.' },
            { k: 'sub', l: 'Subtítulo', t: 'textarea' },
            { k: 'ctaPrimary', l: 'Texto do botão principal', t: 'text' },
            { k: 'ctaSecondary', l: 'Texto do botão secundário', t: 'text' },
            { k: 'note', l: 'Observação abaixo dos botões', t: 'text', help: 'Reduz o atrito: "sem custo", "sem compromisso".' },
            { k: 'badges', l: 'Selos de destaque', t: 'lines', help: 'Um por linha.' }
          ]
        },
        {
          card: 'Barra de números',
          note: 'Números concretos aumentam a credibilidade. Use dados que você consiga sustentar.',
          path: 'stats',
          list: { label: 'Número', fields: [
            { k: 'value', l: 'Número', t: 'text' },
            { k: 'label', l: 'Descrição', t: 'text' }
          ] }
        }
      ]
    },

    {
      id: 'dores',
      nav: 'Dores do cliente',
      title: 'Dores do cliente',
      desc: 'A seção que faz o visitante pensar "é exatamente o meu problema". Quanto mais específico, melhor converte.',
      blocks: [
        { card: 'Cabeçalho', path: 'problems', fields: [
          { k: 'title', l: 'Título', t: 'text' },
          { k: 'sub', l: 'Subtítulo', t: 'textarea' }
        ] },
        { card: 'Dores', path: 'problems.items', list: { label: 'Dor', fields: [
          { k: 'icon', l: 'Ícone', t: 'select', options: ['clock', 'repeat', 'eye', 'chart', 'bot', 'brush', 'megaphone', 'shield', 'check'] },
          { k: 'title', l: 'Título', t: 'text' },
          { k: 'text', l: 'Texto', t: 'textarea' }
        ] } }
      ]
    },

    {
      id: 'servicos',
      nav: 'Serviços',
      title: 'Serviços',
      desc: 'Cada serviço vira um cartão na página e um item de dados estruturados Service para o Google.',
      blocks: [
        { card: 'Cabeçalho', path: 'services', fields: [
          { k: 'title', l: 'Título', t: 'text' },
          { k: 'sub', l: 'Subtítulo', t: 'textarea' }
        ] },
        { card: 'Lista de serviços', path: 'services.items', list: { label: 'Serviço', fields: [
          { k: 'title', l: 'Nome do serviço', t: 'text' },
          { k: 'slug', l: 'Âncora (slug)', t: 'text', help: 'Só letras minúsculas e hífens. Vira o link #âncora da seção.' },
          { k: 'icon', l: 'Ícone', t: 'select', options: ['bot', 'brush', 'megaphone', 'chart', 'clock', 'repeat', 'eye', 'shield', 'check'] },
          { k: 'tag', l: 'Etiqueta', t: 'text', help: 'Ex.: "Mais vendido". Deixe vazio para não exibir.' },
          { k: 'text', l: 'Descrição', t: 'textarea' },
          { k: 'bullets', l: 'O que está incluso', t: 'lines', help: 'Um item por linha.' }
        ] } }
      ]
    },

    {
      id: 'processo',
      nav: 'Como funciona',
      title: 'Como funciona',
      desc: 'Mostrar o processo derruba a objeção do "e depois que eu contrato, o que acontece?".',
      blocks: [
        { card: 'Cabeçalho', path: 'process', fields: [
          { k: 'title', l: 'Título', t: 'text' },
          { k: 'sub', l: 'Subtítulo', t: 'textarea' }
        ] },
        { card: 'Etapas', path: 'process.steps', list: { label: 'Etapa', fields: [
          { k: 'n', l: 'Número', t: 'text' },
          { k: 'title', l: 'Título', t: 'text' },
          { k: 'text', l: 'Texto', t: 'textarea' }
        ] } }
      ]
    },

    {
      id: 'depoimentos',
      nav: 'Depoimentos',
      title: 'Depoimentos',
      desc: 'Prova social. Use depoimentos reais e, sempre que possível, com nome e segmento do cliente.',
      blocks: [
        { card: 'Cabeçalho', path: 'testimonials', fields: [
          { k: 'title', l: 'Título', t: 'text' },
          { k: 'sub', l: 'Subtítulo', t: 'textarea' }
        ] },
        { card: 'Depoimentos', path: 'testimonials.items', list: { label: 'Depoimento', fields: [
          { k: 'name', l: 'Nome', t: 'text' },
          { k: 'role', l: 'Cargo / segmento / cidade', t: 'text' },
          { k: 'text', l: 'Depoimento', t: 'textarea' },
          { k: 'rating', l: 'Nota (1 a 5)', t: 'number' }
        ] } }
      ]
    },

    {
      id: 'planos',
      nav: 'Planos',
      title: 'Planos',
      desc: 'Três opções costumam converter melhor que uma. Destaque a do meio.',
      blocks: [
        { card: 'Cabeçalho', path: 'plans', fields: [
          { k: 'title', l: 'Título', t: 'text' },
          { k: 'sub', l: 'Subtítulo', t: 'textarea' },
          { k: 'note', l: 'Observação abaixo dos planos', t: 'textarea' }
        ] },
        { card: 'Planos', path: 'plans.items', list: { label: 'Plano', fields: [
          { k: 'name', l: 'Nome', t: 'text' },
          { k: 'pitch', l: 'Frase de posicionamento', t: 'text' },
          { k: 'price', l: 'Preço', t: 'text' },
          { k: 'period', l: 'Período', t: 'text', help: 'Ex.: /mês. Deixe vazio se não usar.' },
          { k: 'features', l: 'Itens inclusos', t: 'lines' },
          { k: 'cta', l: 'Texto do botão', t: 'text' },
          { k: 'highlight', l: 'Destacar como mais escolhido', t: 'bool' }
        ] } }
      ]
    },

    {
      id: 'garantia',
      nav: 'Garantia',
      title: 'Garantia',
      desc: 'Tirar o risco do cliente é o que faz ele preencher o formulário hoje em vez de "pensar".',
      blocks: [
        { card: 'Garantia', path: 'guarantee', fields: [
          { k: 'title', l: 'Título', t: 'text' },
          { k: 'text', l: 'Texto', t: 'textarea' },
          { k: 'items', l: 'Itens', t: 'lines' }
        ] }
      ]
    },

    {
      id: 'faq',
      nav: 'Perguntas frequentes',
      title: 'Perguntas frequentes',
      desc: 'Além de derrubar objeções, esta seção gera dados estruturados FAQPage — o que pode render espaço extra no resultado do Google.',
      blocks: [
        { card: 'Cabeçalho', path: 'faq', fields: [
          { k: 'title', l: 'Título', t: 'text' },
          { k: 'sub', l: 'Subtítulo', t: 'textarea' }
        ] },
        { card: 'Perguntas', path: 'faq.items', list: { label: 'Pergunta', fields: [
          { k: 'q', l: 'Pergunta', t: 'text' },
          { k: 'a', l: 'Resposta', t: 'textarea', help: 'Responda de forma completa: o Google usa esse texto direto no resultado.' }
        ] } }
      ]
    },

    {
      id: 'conversao',
      nav: 'Chamada e formulário',
      title: 'Chamada final e formulário',
      desc: 'O fechamento da página e o formulário que gera os leads que aparecem na aba Leads.',
      blocks: [
        { card: 'Chamada final', path: 'cta', fields: [
          { k: 'title', l: 'Título', t: 'textarea' },
          { k: 'text', l: 'Texto', t: 'textarea' },
          { k: 'button', l: 'Texto do botão', t: 'text' },
          { k: 'note', l: 'Observação', t: 'text' }
        ] },
        { card: 'Formulário', path: 'form', fields: [
          { k: 'title', l: 'Título', t: 'text' },
          { k: 'sub', l: 'Subtítulo', t: 'text' },
          { k: 'button', l: 'Texto do botão', t: 'text' },
          { k: 'success', l: 'Mensagem de sucesso', t: 'text' },
          { k: 'error', l: 'Mensagem de erro', t: 'text' },
          { k: 'privacy', l: 'Aviso de privacidade (LGPD)', t: 'textarea' }
        ] }
      ]
    },

    {
      id: 'navegacao',
      nav: 'Menu e rodapé',
      title: 'Menu e rodapé',
      desc: 'Links do topo e do rodapé. Use âncoras (#servicos) para rolar dentro da página.',
      blocks: [
        { card: 'Menu do topo', path: 'nav', list: { label: 'Link', fields: [
          { k: 'label', l: 'Texto', t: 'text' },
          { k: 'href', l: 'Destino', t: 'text' }
        ] } },
        { card: 'Rodapé', path: 'footer', fields: [
          { k: 'about', l: 'Texto sobre a empresa', t: 'textarea' },
          { k: 'copyright', l: 'Direitos autorais', t: 'text' }
        ] },
        { card: 'Links do rodapé', path: 'footer.links', list: { label: 'Link', fields: [
          { k: 'label', l: 'Texto', t: 'text' },
          { k: 'href', l: 'Destino', t: 'text' }
        ] } }
      ]
    },

    {
      id: 'ceo',
      nav: 'Página do CEO',
      title: 'Página “Sobre o CEO”',
      desc: 'Conteúdo da página /sobre-o-ceo/. Ela usa as mesmas cores do site e gera os dados estruturados Person, que ajudam o Google a associar você à marca.',
      blocks: [
        {
          card: 'SEO da página',
          path: 'ceo',
          fields: [
            { k: 'seoTitle', l: 'Título no Google', t: 'text', counter: 60 },
            { k: 'seoDescription', l: 'Descrição no Google', t: 'textarea', counter: 158 }
          ]
        },
        {
          card: 'Apresentação',
          path: 'ceo',
          fields: [
            { k: 'photo', l: 'Foto', t: 'image', help: 'Foto vertical (proporção 4:5), a partir de 800px de largura. Sem foto, o site mostra a inicial do nome.' },
            { k: 'name', l: 'Nome', t: 'text' },
            { k: 'role', l: 'Cargo', t: 'text' },
            { k: 'eyebrow', l: 'Etiqueta acima do título', t: 'text' },
            { k: 'headline', l: 'Título da página (H1)', t: 'textarea', counter: 80 },
            { k: 'intro', l: 'Texto de abertura', t: 'textarea' },
            { k: 'linkedin', l: 'LinkedIn', t: 'text' },
            { k: 'instagram', l: 'Instagram', t: 'text' },
            { k: 'email', l: 'E-mail pessoal', t: 'text' }
          ]
        },
        {
          card: 'Números',
          path: 'ceo.stats',
          list: { label: 'Número', fields: [
            { k: 'value', l: 'Número', t: 'text' },
            { k: 'label', l: 'Descrição', t: 'text' }
          ] }
        },
        {
          card: 'História',
          note: 'Separe os parágrafos deixando uma linha em branco entre eles.',
          path: 'ceo',
          fields: [
            { k: 'timelineTitle', l: 'Título da seção', t: 'text' },
            { k: 'bio', l: 'Texto da trajetória', t: 'textarea', rows: 10 },
            { k: 'quote', l: 'Frase de destaque', t: 'textarea' }
          ]
        },
        {
          card: 'Linha do tempo',
          path: 'ceo.timeline',
          list: { label: 'Marco', fields: [
            { k: 'year', l: 'Ano', t: 'text' },
            { k: 'title', l: 'Título', t: 'text' },
            { k: 'text', l: 'Texto', t: 'textarea' }
          ] }
        },
        {
          card: 'Valores',
          path: 'ceo',
          fields: [{ k: 'valuesTitle', l: 'Título da seção', t: 'text' }]
        },
        {
          card: 'Lista de valores',
          path: 'ceo.values',
          list: { label: 'Valor', fields: [
            { k: 'icon', l: 'Ícone', t: 'select', options: ['shield', 'chart', 'bot', 'brush', 'megaphone', 'clock', 'repeat', 'eye', 'check'] },
            { k: 'title', l: 'Título', t: 'text' },
            { k: 'text', l: 'Texto', t: 'textarea' }
          ] }
        },
        {
          card: 'Chamada final',
          path: 'ceo',
          fields: [
            { k: 'ctaTitle', l: 'Título', t: 'text' },
            { k: 'ctaText', l: 'Texto', t: 'textarea' },
            { k: 'ctaButton', l: 'Texto do botão', t: 'text' }
          ]
        }
      ]
    },

    { id: 'leads', nav: 'Leads', title: 'Leads recebidos', desc: 'Todo formulário enviado no site cai aqui. Exporte em CSV para importar no seu CRM.', custom: 'leads' },
    { id: 'conta', nav: 'Conta e manutenção', title: 'Conta e manutenção', desc: 'Troque a senha do painel e restaure o conteúdo original se precisar.', custom: 'conta' }
  ];

  /* ======================== Utilidades ========================= */

  function el(tag, attrs, children) {
    var node = document.createElement(tag);
    if (attrs) {
      Object.keys(attrs).forEach(function (key) {
        if (key === 'class') node.className = attrs[key];
        else if (key === 'text') node.textContent = attrs[key];
        else if (key.slice(0, 2) === 'on') node.addEventListener(key.slice(2), attrs[key]);
        else if (attrs[key] != null && attrs[key] !== false) node.setAttribute(key, attrs[key]);
      });
    }
    (children || []).forEach(function (child) {
      if (child) node.appendChild(typeof child === 'string' ? document.createTextNode(child) : child);
    });
    return node;
  }

  function get(path) {
    return path.split('.').reduce(function (obj, key) {
      return obj == null ? undefined : obj[key];
    }, data);
  }

  function set(path, value) {
    var keys = path.split('.');
    var last = keys.pop();
    var target = keys.reduce(function (obj, key) { return obj[key]; }, data);
    target[last] = value;
    markDirty();
  }

  function markDirty() {
    dirty = true;
    $state.className = 'save-state is-dirty';
    $state.textContent = 'Alterações não salvas';
  }

  function setState(text, cls) {
    $state.className = 'save-state' + (cls ? ' ' + cls : '');
    $state.textContent = text;
  }

  function api(url, options) {
    return fetch(url, options).then(function (res) {
      if (res.status === 401) {
        window.location.reload();
        throw new Error('sessão expirada');
      }
      return res.json().then(function (body) {
        if (!res.ok || body.ok === false) throw new Error(body.error || 'Falha na requisição.');
        return body;
      });
    });
  }

  function post(url, body) {
    return api(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(body || {})
    });
  }

  /* ====================== Campos do form ======================= */

  function counterFor(input, label, max) {
    var badge = el('span', { class: 'counter' });
    label.appendChild(badge);
    var update = function () {
      var len = input.value.length;
      badge.textContent = len + '/' + max;
      badge.className = 'counter' + (len > max ? ' is-over' : len > max * 0.9 ? ' is-warn' : '');
    };
    input.addEventListener('input', update);
    update();
  }

  function buildField(path, def) {
    var value = get(path);
    var label = el('label', { for: 'f-' + path.replace(/\./g, '-') }, [el('span', { text: def.l })]);
    var wrap = el('div', { class: 'field' }, [label]);
    var input;

    var onInput = function (e) { set(path, e.target.value); };

    switch (def.t) {
      case 'textarea':
        input = el('textarea', { id: label.getAttribute('for'), rows: def.rows || 3, oninput: onInput });
        input.value = value == null ? '' : value;
        break;

      case 'lines':
        input = el('textarea', {
          id: label.getAttribute('for'),
          rows: Math.max(3, (Array.isArray(value) ? value.length : 0) + 1),
          oninput: function (e) {
            set(path, e.target.value.split('\n').map(function (s) { return s.trim(); }).filter(Boolean));
          }
        });
        input.value = Array.isArray(value) ? value.join('\n') : '';
        break;

      case 'select':
        input = el('select', { id: label.getAttribute('for'), onchange: onInput },
          def.options.map(function (opt) {
            var o = el('option', { value: opt, text: opt });
            if (opt === value) o.selected = true;
            return o;
          })
        );
        break;

      case 'bool':
        input = el('input', { id: label.getAttribute('for'), type: 'checkbox' });
        input.checked = !!value;
        input.style.width = '20px';
        input.style.height = '20px';
        input.addEventListener('change', function (e) { set(path, e.target.checked); });
        break;

      case 'number':
        input = el('input', { id: label.getAttribute('for'), type: 'number', min: '1', max: '5', oninput: function (e) { set(path, Number(e.target.value)); } });
        input.value = value == null ? '' : value;
        break;

      case 'color':
        var picker = el('input', { type: 'color', 'aria-label': def.l });
        var text = el('input', { id: label.getAttribute('for'), type: 'text' });
        picker.value = /^#[0-9a-f]{6}$/i.test(value || '') ? value : '#7c5cff';
        text.value = value == null ? '' : value;
        picker.addEventListener('input', function (e) { text.value = e.target.value; set(path, e.target.value); });
        text.addEventListener('input', function (e) {
          set(path, e.target.value);
          if (/^#[0-9a-f]{6}$/i.test(e.target.value)) picker.value = e.target.value;
        });
        input = el('div', { class: 'field-color' }, [picker, text]);
        break;

      case 'image':
        var preview = el('img', { alt: '', src: value || '/img/favicon.svg' });
        var urlInput = el('input', { id: label.getAttribute('for'), type: 'text' });
        urlInput.value = value == null ? '' : value;
        urlInput.addEventListener('input', function (e) {
          set(path, e.target.value);
          if (e.target.value) preview.src = e.target.value;
        });
        var file = el('input', { type: 'file', accept: 'image/*', 'aria-label': 'Enviar imagem' });
        file.style.maxWidth = '215px';
        file.addEventListener('change', function () {
          var chosen = file.files && file.files[0];
          if (!chosen) return;
          var reader = new FileReader();
          reader.onload = function () {
            setState('Enviando imagem…');
            post('/api.php?r=upload', { dataUrl: reader.result, name: chosen.name.replace(/\.[^.]+$/, '') })
              .then(function (res) {
                urlInput.value = res.url;
                preview.src = res.url;
                set(path, res.url);
                setState('Imagem enviada. Não esqueça de salvar.', 'is-dirty');
              })
              .catch(function (err) { setState(err.message, 'is-err'); });
          };
          reader.readAsDataURL(chosen);
        });
        input = el('div', { class: 'field-image' }, [preview, urlInput, file]);
        break;

      default:
        input = el('input', { id: label.getAttribute('for'), type: 'text', oninput: onInput });
        input.value = value == null ? '' : value;
    }

    wrap.appendChild(input);
    if (def.help) wrap.appendChild(el('p', { class: 'field-help', text: def.help }));
    if (def.counter && (def.t === 'text' || def.t === 'textarea')) counterFor(input, label, def.counter);
    return wrap;
  }

  /* ======================== Repetidores ======================== */

  function blankItem(fields) {
    var item = {};
    fields.forEach(function (f) {
      item[f.k] = f.t === 'lines' ? [] : f.t === 'bool' ? false : f.t === 'number' ? 5 : '';
    });
    return item;
  }

  function buildRepeater(path, config) {
    var list = get(path) || [];
    var container = el('div', { class: 'repeater' });

    list.forEach(function (item, index) {
      var head = el('div', { class: 'item-head' }, [
        el('span', { class: 'item-title', text: config.label + ' ' + (index + 1) }),
        el('button', {
          class: 'btn btn-icon', type: 'button', title: 'Mover para cima', 'aria-label': 'Mover para cima',
          onclick: function () { move(path, index, -1); }
        }, ['↑']),
        el('button', {
          class: 'btn btn-icon', type: 'button', title: 'Mover para baixo', 'aria-label': 'Mover para baixo',
          onclick: function () { move(path, index, 1); }
        }, ['↓']),
        el('button', {
          class: 'btn btn-icon', type: 'button', title: 'Remover', 'aria-label': 'Remover',
          onclick: function () {
            if (!window.confirm('Remover este item?')) return;
            get(path).splice(index, 1);
            markDirty();
            renderTab(currentTab);
          }
        }, ['×'])
      ]);

      var body = el('div', { class: 'grid-2' },
        config.fields.map(function (def) { return buildField(path + '.' + index + '.' + def.k, def); })
      );
      container.appendChild(el('div', { class: 'item' }, [head, body]));
    });

    if (!list.length) container.appendChild(el('p', { class: 'field-help', text: 'Nenhum item ainda.' }));

    container.appendChild(el('button', {
      class: 'btn btn-ghost btn-sm', type: 'button',
      onclick: function () {
        get(path).push(blankItem(config.fields));
        markDirty();
        renderTab(currentTab);
      }
    }, ['+ Adicionar ' + config.label.toLowerCase()]));

    return container;
  }

  function move(path, index, delta) {
    var list = get(path);
    var target = index + delta;
    if (target < 0 || target >= list.length) return;
    var moved = list.splice(index, 1)[0];
    list.splice(target, 0, moved);
    markDirty();
    renderTab(currentTab);
  }

  /* ==================== Prévia do resultado ==================== */

  function buildSerp() {
    var card = el('div', { class: 'card' });
    card.appendChild(el('h3', { text: 'Prévia no Google' }));
    card.appendChild(el('p', { class: 'card-note', text: 'Aproximação de como o site aparece no resultado de busca. O Google pode reescrever o título.' }));

    var url = el('p', { class: 'serp-url' });
    var title = el('p', { class: 'serp-title' });
    var desc = el('p', { class: 'serp-desc' });
    card.appendChild(el('div', { class: 'serp' }, [url, title, desc]));

    var refresh = function () {
      var seo = data.seo;
      url.textContent = (seo.siteUrl || '').replace(/^https?:\/\//, '') + ' › ';
      title.textContent = (seo.title || '').slice(0, 62) + (seo.title.length > 62 ? '…' : '');
      desc.textContent = (seo.description || '').slice(0, 165) + (seo.description.length > 165 ? '…' : '');
    };
    refresh();
    card.addEventListener('input', refresh, true);
    document.addEventListener('input', refresh);
    return card;
  }

  /* ====================== Abas especiais ====================== */

  function renderLeads(target) {
    target.appendChild(el('p', { class: 'loading', text: 'Carregando leads…' }));
    api('/api.php?r=leads').then(function (res) {
      target.innerHTML = '';
      var actions = el('div', { class: 'card' }, [
        el('h3', { text: res.leads.length + ' lead(s) recebido(s)' }),
        el('p', { class: 'card-note', text: 'O arquivo CSV abre direto no Excel e no Google Planilhas.' }),
        el('a', { class: 'btn btn-primary btn-sm', href: '/api.php?r=leads.csv' }, ['Baixar CSV'])
      ]);
      target.appendChild(actions);

      if (!res.leads.length) {
        target.appendChild(el('div', { class: 'card' }, [el('p', { class: 'empty', text: 'Nenhum lead ainda. Assim que alguém preencher o formulário do site, aparece aqui.' })]));
        return;
      }

      var head = el('tr', {}, ['Data', 'Nome', 'WhatsApp', 'E-mail', 'Empresa', 'Interesse', 'Mensagem'].map(function (h) {
        return el('th', { text: h });
      }));
      var rows = res.leads.map(function (lead) {
        var when = new Date(lead.at);
        return el('tr', {}, [
          el('td', { text: isNaN(when) ? lead.at : when.toLocaleString('pt-BR') }),
          el('td', { text: lead.name }),
          el('td', {}, [el('a', { href: 'https://wa.me/55' + String(lead.phone).replace(/\D/g, ''), target: '_blank', rel: 'noopener', text: lead.phone })]),
          el('td', {}, [lead.email ? el('a', { href: 'mailto:' + lead.email, text: lead.email }) : document.createTextNode('—')]),
          el('td', { text: lead.company || '—' }),
          el('td', { text: lead.service || '—' }),
          el('td', { text: lead.message || '—' })
        ]);
      });
      target.appendChild(el('div', { class: 'table-wrap' }, [
        el('table', {}, [el('thead', {}, [head]), el('tbody', {}, rows)])
      ]));
    }).catch(function (err) {
      target.innerHTML = '';
      target.appendChild(el('p', { class: 'feedback', text: err.message }));
    });
  }

  function renderConta(target) {
    var feedback = el('p', { class: 'feedback' });
    var current = el('input', { type: 'password', id: 'pw-current', autocomplete: 'current-password' });
    var next = el('input', { type: 'password', id: 'pw-next', autocomplete: 'new-password' });

    var card = el('div', { class: 'card' }, [
      el('h3', { text: 'Trocar a senha do painel' }),
      el('p', { class: 'card-note', text: 'Use pelo menos 8 caracteres. Troque a senha inicial no primeiro acesso.' }),
      el('div', { class: 'grid-2' }, [
        el('div', { class: 'field' }, [el('label', { for: 'pw-current' }, [el('span', { text: 'Senha atual' })]), current]),
        el('div', { class: 'field' }, [el('label', { for: 'pw-next' }, [el('span', { text: 'Nova senha' })]), next])
      ]),
      el('button', {
        class: 'btn btn-primary btn-sm', type: 'button',
        onclick: function () {
          post('/api.php?r=password', { current: current.value, next: next.value })
            .then(function () {
              feedback.className = 'feedback is-ok';
              feedback.textContent = 'Senha alterada.';
              current.value = next.value = '';
            })
            .catch(function (err) {
              feedback.className = 'feedback';
              feedback.textContent = err.message;
            });
        }
      }, ['Salvar nova senha']),
      feedback
    ]);

    var reset = el('div', { class: 'card' }, [
      el('h3', { text: 'Restaurar conteúdo original' }),
      el('p', { class: 'card-note', text: 'Volta todos os textos, cores e SEO para o conteúdo que veio na instalação. Os leads não são apagados.' }),
      el('button', {
        class: 'btn btn-danger btn-sm', type: 'button',
        onclick: function () {
          if (!window.confirm('Isso apaga todas as suas edições de conteúdo e SEO. Continuar?')) return;
          post('/api.php?r=reset').then(function () { window.location.reload(); });
        }
      }, ['Restaurar conteúdo original'])
    ]);

    target.appendChild(card);
    target.appendChild(reset);
  }

  /* ========================= Renderização ====================== */

  function renderTabs() {
    $tabs.innerHTML = '';
    SCHEMA.forEach(function (tab) {
      $tabs.appendChild(el('li', {}, [
        el('button', {
          type: 'button',
          class: tab.id === currentTab ? 'is-active' : '',
          onclick: function () { currentTab = tab.id; renderTabs(); renderTab(tab.id); $content.focus(); }
        }, [tab.nav])
      ]));
    });
  }

  function renderTab(id) {
    var tab = SCHEMA.filter(function (t) { return t.id === id; })[0];
    if (!tab) return;
    $content.innerHTML = '';
    $content.appendChild(el('header', { class: 'panel-head' }, [
      el('h2', { text: tab.title }),
      el('p', { text: tab.desc })
    ]));

    if (tab.custom === 'leads') return renderLeads($content);
    if (tab.custom === 'conta') return renderConta($content);
    if (tab.serp) $content.appendChild(buildSerp());

    (tab.blocks || []).forEach(function (block) {
      var card = el('div', { class: 'card' }, [el('h3', { text: block.card })]);
      if (block.note) card.appendChild(el('p', { class: 'card-note', text: block.note }));

      if (block.list) {
        card.appendChild(buildRepeater(block.path, block.list));
      } else {
        card.appendChild(el('div', { class: 'grid-2' },
          block.fields.map(function (def) { return buildField(block.path + '.' + def.k, def); })
        ));
      }
      $content.appendChild(card);
    });
  }

  /* =========================== Salvar ========================== */

  function save() {
    var button = document.getElementById('btn-save');
    button.disabled = true;
    setState('Salvando…');
    post('/api.php?r=site', data)
      .then(function () {
        dirty = false;
        setState('Salvo. O site já está com o conteúdo novo.', 'is-ok');
      })
      .catch(function (err) { setState(err.message, 'is-err'); })
      .finally(function () { button.disabled = false; });
  }

  document.getElementById('btn-save').addEventListener('click', save);

  document.getElementById('btn-logout').addEventListener('click', function () {
    post('/api.php?r=logout').then(function () { window.location.reload(); });
  });

  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
      e.preventDefault();
      save();
    }
  });

  window.addEventListener('beforeunload', function (e) {
    if (!dirty) return;
    e.preventDefault();
    e.returnValue = '';
  });

  /* ============================ Início ========================= */

  api('/api.php?r=site')
    .then(function (res) {
      data = res.site;
      setState('Tudo salvo');
      renderTabs();
      renderTab(currentTab);
    })
    .catch(function (err) {
      $content.innerHTML = '';
      $content.appendChild(el('p', { class: 'feedback', text: err.message }));
    });
})();
