# Site ZlSide — landing page + painel de SEO

Landing page de alta conversão com painel administrativo para editar SEO,
conteúdo, pixels de rastreamento e ver os leads recebidos.

**PHP puro, sem banco de dados, sem Composer, sem passo de build.**
Roda em qualquer plano da Hostec (hospedagem compartilhada com cPanel ou VPS).

---

## Requisitos

| Item | Mínimo |
| --- | --- |
| PHP | 8.0 (testado em 8.4) |
| Extensões | `json`, `mbstring` — ambas já vêm ativas no cPanel |
| Banco de dados | nenhum |
| mod_rewrite | opcional (o site funciona sem) |

---

## Subir na Hostec (cPanel) — passo a passo

1. **Compacte o conteúdo desta pasta** (`site/`) em um `.zip`.
   Compacte os arquivos que estão *dentro* de `site/`, não a pasta em si.

2. No cPanel, abra **Gerenciador de Arquivos** e entre em `public_html`.

3. Se já existir um site lá, faça backup antes: selecione tudo →
   **Compactar** → guarde o `.zip` gerado fora de `public_html`.

4. **Enviar** o seu `.zip` → selecione o arquivo → **Extrair**.

5. Confira se a estrutura ficou assim:

   ```
   public_html/
     index.php
     api.php
     404.php
     .htaccess
     painel/index.php
     sobre-o-ceo/index.php
     css/  js/  img/  inc/  views/  dados/  uploads/
   ```

6. **Permissões de escrita** (Gerenciador de Arquivos → clique com o botão
   direito → *Permissões*):

   | Pasta | Permissão |
   | --- | --- |
   | `dados/` | `755` (se der erro ao salvar, use `775`) |
   | `uploads/` | `755` (ou `775`) |

   O site precisa gravar em `dados/` e em `uploads/`. As outras pastas podem
   ficar como estão.

7. **SSL**: cPanel → *SSL/TLS Status* → **Executar AutoSSL**. Espere ficar verde.

8. Abra o `.htaccess` (Gerenciador de Arquivos → *Editar*) e **descomente** o
   bloco de HTTPS e o de www ou sem-www — escolha **um** dos dois. As linhas
   estão marcadas e comentadas com `#`.

9. Acesse `https://www.zlside.com.br/painel`
   - usuário: `admin`
   - senha: `zlside@painel`

10. **Troque a senha imediatamente** em *Conta e manutenção*.

11. Em *Empresa e contato*, troque o WhatsApp e o e-mail — eles vêm com
    números de exemplo (`5511900000000`). Enquanto não trocar, nenhum botão
    do site leva a lugar nenhum.

---

## O painel

Acesse em `/painel`. As abas:

| Aba | O que faz |
| --- | --- |
| **SEO e metadados** | Título, descrição, palavras-chave, canônica, imagem de compartilhamento. Tem prévia de como o site aparece no Google e contador de caracteres. |
| **Pixels e rastreamento** | GTM, GA4, Google Ads (com rótulo de conversão), Pixel da Meta, TikTok, LinkedIn, Pinterest, Hotjar, Clarity, verificações de domínio e três campos livres para colar qualquer outro script. |
| **Marca e cores** | Logotipo (upload de imagem), cor principal, cor de destaque e cor de fundo. |
| **Empresa e contato** | WhatsApp, e-mail, endereço, horário, regiões atendidas e redes sociais. Alimenta o SEO local. |
| **Topo do site** | Título principal, subtítulo, botões e a barra de números. |
| **Dores, Serviços, Como funciona, Depoimentos, Planos, Garantia, FAQ** | Todo o conteúdo da landing, com adicionar/remover/reordenar itens. |
| **Página do CEO** | Conteúdo de `/sobre-o-ceo/`. |
| **Menu e rodapé** | Links do topo e do rodapé. |
| **Leads** | Todo formulário enviado, com exportação em CSV para Excel. |
| **Conta e manutenção** | Trocar senha e restaurar o conteúdo original. |

`Ctrl+S` salva. O `sitemap.xml` e o `robots.txt` são regravados a cada salvamento.

### Onde colar cada pixel

- **Google Tag Manager** → aba *Pixels* → campo *Google Tag Manager* (`GTM-XXXXXXX`).
  O script vai para o `<head>` e o `<noscript>` para o `<body>`, automaticamente.
- **GA4** → campo *Google Analytics 4* (`G-XXXXXXXXXX`).
- **Google Ads** → *ID de conversão* (`AW-123456789`) e *rótulo da conversão*.
  Com os dois preenchidos, a conversão dispara sozinha quando alguém envia o formulário.
- **Meta (Facebook/Instagram)** → *ID do Pixel*. Dispara `PageView`, `Lead` no
  formulário e `Contact` no clique do WhatsApp.
- **Qualquer outro script** → *Códigos personalizados*, três campos: dentro do
  `<head>`, no início do `<body>` e antes de fechar o `</body>`.

---

## Depois de publicar

1. **Google Search Console** — adicione o domínio, pegue o código de verificação
   e cole em *Pixels e rastreamento → Google Search Console*. Depois envie o
   sitemap: `https://www.zlside.com.br/sitemap.xml`.
2. **Google Meu Negócio** — cadastre a empresa com o mesmo nome, endereço e
   telefone que estão no painel. Divergência entre eles derruba o SEO local.
3. **Imagem de compartilhamento** — troque `/img/og-cover.png` por uma sua em
   1200×630 (aba *SEO*, campo *Imagem de compartilhamento*).
4. **Logotipo** — envie o logotipo em PNG ou SVG com fundo transparente na aba
   *Marca e cores*. Enquanto estiver vazio, o site desenha a marca em texto.
5. **Depoimentos** — os três que vêm prontos são genéricos. Troque por
   depoimentos reais assim que possível: é o que mais move a conversão.

---

## Estrutura dos arquivos

```
index.php              página inicial
sobre-o-ceo/index.php  página do CEO
painel/index.php       painel administrativo
api.php                API (leads, login, salvar, upload, CSV)
404.php                página de erro com a identidade do site

inc/config.php         caminhos e sessão
inc/funcoes.php        leitura/gravação, segurança, sitemap e robots
inc/render.php         montagem do HTML, SEO, dados estruturados e pixels

views/                 modelos HTML (index, ceo, painel, login, 404)
css/  js/  img/        arquivos estáticos
dados/site.default.json  conteúdo original (não é editado pelo painel)
dados/site.json          conteúdo em uso (criado no primeiro acesso)
dados/leads.json         leads recebidos
uploads/                 imagens enviadas pelo painel
```

`dados/site.default.json` é a base. Ao subir uma versão nova do código, os
campos novos entram sozinhos sem apagar o que já foi editado no painel.

---

## Rodar na sua máquina

```bash
cd site
php -S localhost:8000
```

Site em `http://localhost:8000`, painel em `http://localhost:8000/painel`.

---

## Segurança

- Senha guardada com `password_hash` (bcrypt), nunca em texto puro.
- Login bloqueia por 15 minutos após 5 tentativas erradas.
- Sessão com cookie `HttpOnly` + `SameSite`, e `Secure` quando o site está em HTTPS.
- `dados/`, `inc/` e `views/` bloqueados por `.htaccess`.
- `uploads/` não executa PHP e só aceita PNG, JPG, WEBP, SVG e ICO até 5 MB.
- Formulário com campo-isca contra robôs; todo texto é escapado na saída.
- O painel não é indexado (`noindex` no cabeçalho e no `robots.txt`).

> Os campos de *Códigos personalizados* injetam HTML sem filtro — é o que
> permite colar qualquer pixel. Cole apenas código de origem confiável.
