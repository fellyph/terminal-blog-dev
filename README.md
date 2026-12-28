# Terminal Blog Dev

Block theme do blog de Fellyph Cintra, com estética inspirada em terminal, leitura calma nos artigos e foco em conteúdo técnico sobre WordPress, inteligência artificial, PWA e tecnologias web.

## Requisitos

- WordPress 6.6 ou superior (configuração `theme.json` versão 3)
- PHP 8.0 ou superior
- Node.js 22 LTS (22.12 ou superior) e npm 10 para executar os linters

## Visual em pixel art

Instale e ative **Terminal Blog Dev** em **Aparência → Temas**. O tema inclui os modelos de início, busca e Sobre. Se a instalação tiver modelos personalizados no Editor do site, essas versões continuam tendo prioridade. Faça uma cópia antes de restaurar o modelo padrão ou adapte os blocos na versão salva.

A abertura da página de posts tem um cursor piscante no monitor, com pausa e suporte a movimento reduzido. A lista segue a paginação e os posts fixados do WordPress. Ajuste o número de posts por página em **Configurações → Leitura**. As categorias exibem uma ilustração própria nos modos claro e escuro.

O botão de tutoriais procura a tag `tutorial` e depois a categoria `tutoriais`. Se nenhuma delas tiver artigos, o botão leva à lista de artigos recentes. O botão Sobre só aparece quando há uma página pública com o slug `sobre` ou `about`, nessa ordem de preferência.

O WordPress aplica `page-sobre.html` à página com slug `sobre` quando ela usa o modelo padrão. O título, a imagem destacada opcional e o conteúdo vêm da página. Para exibir o retrato ao lado da apresentação, comece com um bloco Grupo contendo uma Imagem e um Parágrafo, nessa ordem. Em telas pequenas, a foto fica acima do texto.

## Uma linguagem para todas as telas

Início, página, categoria, tag, autor e busca usam as mesmas regras de título, lista, data, assunto, paginação, campo de busca e botão. Elas ficam no começo de `assets/css/old-school.css`; `archive.css` e `search.css` só acrescentam o que é próprio de cada tela. As margens laterais vêm de `styles.spacing.padding` em `theme.json`, e cabeçalho, conteúdo e rodapé começam na mesma linha em qualquer largura. O teste `tests/e2e/consistency.spec.ts` compara os estilos calculados entre as telas e falha quando uma delas se afasta das outras. O artigo é a exceção: tem um desenho próprio, descrito a seguir.

## Página de artigo

O artigo usa Space Grotesk no texto e JetBrains Mono em código, tags e nos pequenos rótulos `// neste artigo` e `// leituras relacionadas`. A linguagem de terminal fica no cabeçalho e no rodapé. Tamanhos e cores vêm de `theme.json` e de `styles/blocks/article.json`; `assets/css/article.css` tem o que eles não alcançam, e a paleta de cada modo de cores está em `colors.css`.

Estas partes são montadas por `includes/article.php` e não exigem nada de quem escreve:

- **Tempo de leitura:** cerca de 200 palavras por minuto.
- **Sumário:** lista os H2 quando há pelo menos dois. Um índice do WordPress ou do Rank Math dentro do texto deixa de aparecer, porque repetiria o da página. A partir de 860 px de largura ele fica fixo ao lado do texto até o fim do artigo; em telas menores, fica acima do texto. O clique leva à seção com rolagem suave, menos para quem pede menos movimento.
- **Resumo abaixo do título:** aparece só quando o campo **Resumo** do artigo foi preenchido.
- **Trilha:** usa a categoria principal do Yoast, ou a primeira categoria, e a tag com mais artigos.
- **Perfis do autor:** são os links sociais salvos no rodapé. O texto vem de **Usuários → Perfil → Informações biográficas**.
- **Compartilhar:** abre o compartilhamento do aparelho ou copia o link. O botão do Super Web Share fica fora dos artigos para não haver dois; nas páginas, ele continua.

Para mostrar o nome de um arquivo na barra de um bloco de código, renomeie o bloco na **Visualização em lista** do editor, por exemplo para `functions.php`. Sem nome, a barra mostra a linguagem. Para uma dica ou um aviso, insira o padrão **Dica ou aviso** ou aplique esse estilo a um Grupo.

## Avatar padrão

Quem comenta ou publica sem ter foto no Gravatar aparece como um computador antigo de óculos vermelhos, desenhado em `assets/images/avatar.svg` com uma versão para cada modo de cores. Ele substitui apenas a opção **Pessoa misteriosa**, que é o padrão do WordPress em **Configurações → Discussão**. Se você escolher outra opção nessa tela, o tema respeita a escolha.

## Navegação de contato

O cabeçalho padrão não pressupõe que exista uma página de contato. Para adicionar esse destino, publique a página e selecione-a no bloco Navegação do cabeçalho, no Editor do site. Se o cabeçalho já tiver personalizações salvas, edite essa versão da navegação.

Cabeçalhos e rodapés personalizados no Editor do site ficam salvos no banco de dados e têm prioridade sobre `parts/header.html` e `parts/footer.html`. Atualizar o tema ou sua versão não substitui essas partes: para aplicar o novo layout, atualize as versões salvas no Editor do site, preservando o logo, os menus e os links sociais. Essas personalizações também precisam ser transferidas separadamente entre o ambiente local e o site publicado; elas não entram em um commit Git.

O seletor de cabeçalhos oferece três padrões completos: **Cabeçalho padrão** (logo, nome do blog como linha de terminal, menu, busca e cores), **Cabeçalho compacto** (título e menu) e **Cabeçalho com busca** (logo, linha de terminal, pesquisa e menu). Todos incluem o seletor de cores em um bloco Botão nativo e reutilizam o menu do cabeçalho personalizado atual. Sem um menu selecionado, usam uma lista de páginas em vez de escolher um menu de outra área do site. O tema usa o primeiro padrão e exibe a busca depois da lista de artigos na página inicial. O seletor de cores avulso fica na categoria Terminal Blog Dev; a arte ASCII fica em Banners.

O seletor de rodapés oferece **Rodapé padrão** (identidade, menu e redes sociais), **Rodapé compacto** (título e links em uma faixa) e **Rodapé com pixel art** (cena de terminal nas paletas clara e escura). A opção com pixel art é o padrão do tema, com pausa da animação e suporte a movimento reduzido. As três opções reutilizam o menu e os perfis sociais do rodapé personalizado atual. Links inseridos diretamente no bloco Navegação também são preservados. Sem configuração anterior, a navegação usa uma lista de páginas e não cria perfis sociais nem links para páginas legais inexistentes.

Para aplicar o novo rodapé em um site com personalizações salvas: abra **Aparência → Editor → Design → Padrões → Partes do modelo → Rodapé** e escolha uma das novas opções no painel **Design** da parte do modelo. Confira os links e salve. A seleção no editor é necessária mesmo depois de instalar o novo ZIP; o tema preserva as personalizações salvas. Os blocos de título, descrição, menu, redes sociais e crédito continuam editáveis. A pixel art usa um bloco Imagem nativo, sem o seletor de layout que aparecia sobre a antiga decoração em um Grupo vazio.

As sugestões de cabeçalho e rodapé que dependem de blocos não registrados, como conta e carrinho do WooCommerce sem o plugin ativo, são omitidas do editor. Isso inclui dependências em padrões aninhados. Instalar o plugin necessário torna essas opções disponíveis novamente. O filtro afeta apenas as sugestões; não modifica as partes salvas nem as demais categorias. Para conferir a integração com o registro real de blocos, execute `studio wp eval-file /caminho/absoluto/do/tema/tests/header-patterns.php` e `studio wp eval-file /caminho/absoluto/do/tema/tests/footer-patterns.php`.

## Arquivos de artigos

O modelo de arquivo usa a largura ampla do tema, com o nome da categoria ou tag sem prefixo, descrição, pesquisa e artigos organizados por data, título, resumo e categorias. Em telas pequenas, a listagem vira uma coluna com margens laterais e controles de pelo menos 44 px. A pesquisa procura em todo o blog; a listagem e sua paginação herdam a consulta principal do WordPress, preservando os filtros de categoria, tag e data e a quantidade de artigos configurada no site.

A arte padrão das categorias usa quatro quadros de 112 × 72 pixels, com pasta, livros e óculos vermelhos. Os demais arquivos usam a pasta de 64 × 64 pixels. Alguns assuntos têm cena própria, na mesma mesa: Tutoriais, WordPress e Inteligência Artificial, em `archive-topics.svg`, e WordPress Playground, em `archive-playground.svg`. A do Playground aparece quando o slug da tag ou da categoria é `playground` ou `wordpress-playground`. Para um assunto novo, crie outro arquivo em vez de alargar `archive-topics.svg`: o navegador guarda a imagem por até um ano, e uma cena a mais mudaria a posição das outras. A animação dura 1,8 segundo, toca uma vez e fica desativada com a preferência de movimento reduzido. A arte não entra na leitura de tecnologias assistivas. Os rótulos do arquivo usam gettext; o antigo título padrão `Nome Archives` do Yoast também é localizado, preservando títulos SEO personalizados.

Para conferir a integração com consultas reais, paginação, estado vazio, acessibilidade e títulos SEO, execute `studio wp eval-file /caminho/absoluto/do/tema/tests/archive.php`. O teste usa os artigos da instalação local sem criar nem alterar conteúdo. Modelos de arquivo personalizados no Editor do site continuam tendo prioridade; para usar este layout, insira o padrão **Arquivo de artigos** no modelo salvo.

## Idioma e traduções

Os textos decorativos e de interface têm português brasileiro como padrão e suporte a gettext nos patterns PHP. O tema mantém os prompts, colchetes, sublinhados e nomes de arquivo da identidade visual, com rótulos como `ARTIGOS_RECENTES`, `[LER_ARTIGO]` e `[PRÓXIMA]`. Comandos reais, marcas, identificadores e URLs são preservados.

Rótulos conhecidos de versões anteriores, como `[ABOUT_ME.SH]`, `LOADING_FILE` e `search_query>`, também são localizados ao carregar os modelos salvos. Isso mantém o Editor do site e o frontend consistentes sem sobrescrever personalizações no banco. Textos de artigos, código, navegação e blocos de plugins não são traduzidos por substituição global. Nos arquivos HTML e nos metadados da pixel art, o português serve de alternativa estática.

O catálogo de tradução e as instruções estão em [`languages/`](languages/README.md). Para os textos nativos do WordPress, mantenha o idioma do site em **Português do Brasil**, em **Configurações → Geral**.

## Desenvolvimento

```bash
nvm use
npm ci
npm run build:css
npm run lint:css
npm run lint:js
npm run check:css
```

O TypeScript fica fixado em 5.3.3 para manter compatibilidade com o parser usado pelo ESLint do WordPress. A validação de JavaScript não depende da instalação global do TypeScript.

Edite os arquivos CSS sem o sufixo `.min` em `assets/css/` e execute `npm run build:css` antes de testar no navegador. Os arquivos minificados são versionados e usados no site; `npm run check:css` verifica se estão atualizados. O empacotamento com `npm run plugin-zip` também executa essa compilação.

Os estilos pequenos do tema, a navegação e os estilos compatíveis do Gravatar e Super Web Share são incluídos no HTML pelo WordPress. Isso evita requisições bloqueantes sem remover os estilos dos plugins. Nos artigos, a folha de estilos principal é carregada antes da primeira pintura para estabilizar o título, os metadados e os blocos de código. Nas demais páginas, ela permanece assíncrona, com alternativa para navegadores sem JavaScript. As dimensões do logo e a estrutura inicial da navegação ficam disponíveis antes dele. O limite de CSS inline mantém espaço para os estilos dos blocos, e um limite definido como zero continua sendo respeitado. Scripts de consentimento e analytics mantêm a ordem original.

## Testes no navegador e Core Web Vitals

O GitHub Actions testa o Terminal Blog Dev em cada pull request. Para reproduzir localmente depois de `npm ci`, execute os comandos abaixo.

```bash
npx playwright install chromium
npm run test:e2e
npm run test:vitals
```

Os testes PHP também rodam sem instalar nada, em um WordPress temporário. Informe nomes de arquivos para rodar só alguns, e escolha as versões com `PHP_VERSION` e `WP_VERSION`:

```bash
npm run lint:php
npm run test:wordpress
WP_VERSION=6.6 PHP_VERSION=8.0 npm run test:wordpress -- search structure
```

O teste `structure` confere se modelos, padrões, partes, imagens e versões que dependem uns dos outros existem e combinam. Ele também aponta sobras: estilos sem marcação, variáveis de CSS sem uso e padrões internos que nenhum modelo chama. No GitHub, os testes PHP rodam nas versões mínimas declaradas em `style.css` e nas atuais, e o tema empacotado fica disponível para download em cada execução de **Theme tests**.

A suíte `test:e2e` também abre todos os padrões e modelos no editor para encontrar blocos inválidos e passa o axe em onze páginas, nos temas claro e escuro. O arquivo `article.spec.ts` cobre a página de artigo: medidas em 375, 768 e 1280 px, sumário, copiar, compartilhar, barra de progresso e troca de cores. A suíte também verifica as demais páginas do tema, incluindo paginação, links, leituras relacionadas, comentários e o arquivo de autor em telas pequenas.

Em `test:vitals`, o Playwright abre a home, um artigo, uma categoria e a página Sobre em uma instalação temporária do WordPress Playground. Em cada página, alterna o tema de cores por clique ou toque e volta com o teclado. O pacote `web-vitals` mede o carregamento, a estabilidade visual e a resposta às interações.

O resumo do Actions mostra a mediana de três visitas independentes por página e perfil (desktop e celular emulado). O teste falha se faltar uma métrica ou se uma mediana ultrapassar os [limites recomendados](https://web.dev/articles/vitals) de 2.500 ms para LCP, 200 ms para INP ou 0,1 para CLS. São medições de laboratório com conteúdo de teste, sem limitação artificial de CPU ou rede. A experiência dos visitantes em produção deve ser avaliada separadamente pelo percentil 75 dos dados de campo.

## Descoberta por agentes

O tema acrescenta os links HTTP `service-desc` (índice da REST API do próprio site) e `service-doc` (referência oficial da REST API do WordPress) à página inicial, preservando os cabeçalhos `Link` existentes.

Requisições anônimas `GET` ou `HEAD` para a página inicial, o índice do blog e posts ou páginas públicos podem negociar `Accept: text/markdown`. HTML continua sendo o padrão, inclusive quando tem preferência igual ou maior no cabeçalho. O Markdown é produzido a partir do mesmo template usado pelo HTML, mantendo o conteúdo de `<main>`, títulos, links, listas, tabelas simples e blocos de código. A extensão PHP DOM é necessária; sem ela, o tema mantém HTML. Páginas protegidas por senha, prévias, conteúdo não publicado, tipos de post de plugins e sessões autenticadas mantêm a representação original.

As duas representações recebem `Vary: Accept`; as respostas Markdown também recebem cabeçalhos para impedir seu armazenamento em cache. Um cache de página completa que responde antes de carregar o tema precisa encaminhar as requisições Markdown ao WordPress e respeitar `Vary: Accept`. Após publicar, limpe o cache e confirme que alternar entre HTML e Markdown na mesma URL devolve os tipos corretos. Para desativar a negociação em uma integração incompatível, use o filtro `terminal_blog_dev_markdown_enabled` com `__return_false`.

O primeiro bloco de pesquisa de cada página recebe os atributos declarativos WebMCP `toolname="search_blog"`, `tooldescription`, `toolparamdescription` e `toolautosubmit`. A ação continua sendo a pesquisa GET do WordPress: o agente informa o assunto, a página abre os resultados e o estado vazio existente permite tentar outra pesquisa. Outros blocos de pesquisa da mesma página não registram ferramentas duplicadas. Navegadores sem essa API continuam usando o formulário normalmente. O tema não altera ferramentas oferecidas pelos plugins.

Verificação local, com PHP DOM, PHP CGI (`php-cgi`), Node.js e os arquivos de uma instalação do WordPress disponíveis:

```bash
npm run test:agent-readiness
npm run check:css
```

Se o tema estiver fora de uma instalação, defina `WP_TEST_CORE_DIR` com o caminho do WordPress. Os testes usam suas APIs de HTML e URL, sem carregar a configuração, os plugins ou o banco de dados. Cobrem preferências de mídia, conteúdo protegido, preservação de código, marcação da pesquisa e respostas CGI `GET`/`HEAD`, sem abrir um servidor. Defina `PHP_CGI` se o executável CGI tiver outro caminho. No navegador com WebMCP, confirme `search_blog` no painel Application → WebMCP do DevTools, execute uma pesquisa e verifique a navegação, a recuperação sem resultados e a ausência de duplicação. Confira também a categoria Agentic browsing do Lighthouse quando disponível.

## Prévia de pull requests

O workflow `PR Preview` adiciona um botão à descrição dos pull requests deste repositório. Ao abrir a prévia, o WordPress Playground instala e ativa o tema da branch do pull request em um ambiente temporário no navegador.

O Blueprint abre a página inicial com seis posts de demonstração em português, divididos entre WordPress, inteligência artificial e desenvolvimento web. Os artigos incluem resumos, datas, autor, seis tags e blocos nativos de parágrafo, título, lista, citação e código. O conteúdo está em [`.github/playground/posts.xml`](.github/playground/posts.xml), no formato de exportação do WordPress (WXR).

O tema e o WXR são carregados do mesmo commit do pull request. O Blueprint remove o conteúdo inicial do Playground antes da importação e entra como administrador para permitir a edição dos exemplos. Esses dados existem apenas na prévia; instalar ou ativar o tema em outro site não cria posts.

O tema funciona diretamente com os arquivos versionados, sem etapa de compilação. A integração usa o `GITHUB_TOKEN` fornecido pelo GitHub; não é necessário cadastrar um segredo. Esta configuração atende a branches do próprio repositório. Para prévias de pull requests vindos de forks, use os dois workflows descritos no [guia do WordPress Playground](https://developer.wordpress.org/playground/handbook/guides/github-action-pr-preview/).

## Licença

GPL-2.0-or-later. As fontes Space Grotesk e JetBrains Mono, em `assets/fonts/`, usam a SIL Open Font License 1.1.

