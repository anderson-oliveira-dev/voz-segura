# Entendimento do projeto — Voz Segura

[← Apresentação do projeto](../README.md)

## 1. O que motivou você a fazer esse projeto?

O problema escolhido foi a **subnotificação de crimes** — em especial a violência doméstica e crimes em áreas conflagradas — causada pela falta de um canal realmente anônimo e seguro para denunciar. Vítimas deixam de denunciar por medo de represália, desconfiança da rede de proteção ou porque os canais tradicionais (delegacias, telefones) exigem identificação ou deixam rastros.

Segundo pesquisas do Fórum Brasileiro de Segurança Pública, a maioria das mulheres vítimas de violência não chega a denunciar a uma autoridade (referência B2). A Lei Maria da Penha (referência B3) reconhece a violência doméstica como problema de segurança pública, mas a rede de proteção ainda depende de a vítima se expor para acioná-la. O Atlas da Violência (referência B5) mostra a concentração de homicídios em áreas conflagradas — onde a desconfiança nas instituições é maior. O Anuário Brasileiro de Segurança Pública (referência B1) e o panorama da OPAS (referência B6) reforçam que a subnotificação é estrutural, não pontual.

A motivação foi construir um canal em que **o anonimato seja arquitetura, não promessa**: sem login, sem IP salvo, sem cookie de sessão. O denunciante recebe um protocolo de 8 caracteres para acompanhar o andamento, e pode baixar um PDF de comprovante — sem que ninguém, nem o servidor, saiba quem ele é. A inspiração conceitual vem da LGPD (referência B4), que trata dados pessoais como algo a ser minimizado, e do princípio de *privacy by design*.

## 2. Qual o impacto social do seu projeto?

**Quem é afetado pelo problema:** vítimas de violência doméstica, moradores de áreas conflagradas, testemunhas de crimes — qualquer pessoa que precise denunciar sem se expor. A pesquisa do FBSP/Datafolha (referência B2) mostra que a maioria das vítimas de violência no Brasil não denuncia; entre os motivos estão medo de represália e desconfiança da rede de proteção.

**O que muda na vida dessas pessoas:** o Voz Segura oferece um caminho de denúncia que não exige identificação nem deixa rastro de IP ou sessão. A pessoa denuncia, recebe um protocolo, acompanha o andamento e baixa um comprovante — tudo sem se expor. Para a equipe de triagem, o painel admin centraliza as denúncias e permite encaminhamento com o texto completo (o PDF administrativo inclui o `content`).

**Como o projeto pode crescer:** a aplicação é uma SPA Laravel + Vue 3, containerizada em Docker Compose, com deploy automatizado via Ansible + GitHub Actions. Pode ser adotada por ONGs, ouvidorias estaduais, associações de bairro ou conselhos tutelares — basta provisionar um VPS e configurar o `.env` (o repositório `voz-segura-ansible` automatiza o provisionamento). O modelo de dados é simples (`reports`: protocolo, categoria, conteúdo, cidade, bairro, status) e pode ser estendido para novas categorias ou campos.

**Como verificar se o impacto está acontecendo:** métricas observáveis — número de denúncias recebidas por período, taxa de transição de status (`recebido` → `encaminhado` → `concluido`), tempo médio entre envio e primeira triagem, distribuição por categoria e região. Em um piloto real, comparar o volume de denúncias recebidas pelo canal com o volume de denúncias presenciais na mesma região e período. Como o projeto é um protótipo de hackathon, o impacto esperado é validar a hipótese de que um canal realmente anônimo aumenta a disposição de denunciar — e fornecer uma base técnica replicável para quem quiser pilotar.

## 3. Como o seu projeto funciona?

**Percurso principal (público):**

1. A pessoa acessa a Home (`/`) — vê a caixa de consulta de protocolo e o botão "Fazer nova denúncia"
2. Clica em "Fazer nova denúncia" → vai para `/denunciar`
3. Preenche categoria (obrigatória), descrição (20–2000 caracteres, obrigatória), cidade e bairro (opcionais)
4. Envia → `POST /api/reports` cria o `Report`, gera o protocolo (`strtoupper(Str::random(8))`) e retorna `{ protocol, status: "recebido" }`
5. O frontend abre uma aba em branco de forma síncrona (antes do `await`, para não ser bloqueado pelo popup blocker) e redireciona essa aba para `/api/reports/{protocol}/pdf` — o PDF de comprovante abre no visualizador nativo do browser
6. A aba original é redirecionada para `/protocolo/{protocol}` — mostra o protocolo em destaque, o status como badge colorido, categoria, local e datas
7. A pessoa pode clicar em "Atualizar" (reconsulta `GET /api/reports/{protocol}`) e em "Gerar PDF" (baixa o comprovante novamente)

**Percurso administrativo:**

1. A equipe acessa `/admin`
2. Uma tela de login interna (não o prompt nativo do browser) pede usuário e senha; as credenciais ficam **apenas em memória** no componente Vue (nunca em `localStorage`/`sessionStorage`)
3. A primeira requisição (`GET /api/admin/reports?per_page=1`) valida as credenciais via HTTP Basic Auth. Se 401, mostra "Credenciais inválidas" — o middleware `AdminBasicAuth` devolve JSON sem `WWW-Authenticate` quando a requisição é JSON (`Accept: application/json`), o que evita o prompt nativo do browser
4. Com credenciais válidas, o painel lista as denúncias paginadas (protocolo, categoria, local, status, data)
5. Ações por linha: **ver detalhes** (modal com o `content` completo), **gerar PDF administrativo** (com o `content`), **alterar status** (select inline com modal de confirmação customizado)
6. Botão "Sair" limpa as credenciais da memória

**Tecnologias e por quê:**

- **Laravel 11** — API REST com validação nativa, route-model binding pelo protocolo (`getRouteKeyName()`), migrations, testes de feature com `RefreshDatabase`
- **Vue 3 + Vue Router + Axios** — SPA sem reload, feedback imediato, roteamento no cliente com fallback no servidor (`SpaController`)
- **Bootstrap 5.3 + Bootstrap Icons** — UI consistente, tema claro/escuro nativo (`data-bs-theme` no `<html>`), sem dependências extras de UI
- **Vite** — build rápido, HMR em dev, manifest com hash em prod
- **MySQL 8.0** — banco relacional simples, com `enum` para status e índices em `protocol` (unique) e `status`
- **barryvdh/laravel-dompdf** — geração de PDF sem depender de Node/Chrome/Puppeteer; funciona bem em Docker
- **Docker Compose** — reprodutibilidade do ambiente (nginx + php-fpm + MySQL 8)
- **Ansible + GitHub Actions** — provisionamento e deploy automatizados no VPS HostGator

**Dados:** o projeto **não usa dados externos**. Todas as denúncias são submetidas pelo próprio usuário (no contexto da avaliação, dados fictícios criados pelo avaliador ou pelos testes de feature com factories). As categorias (`violencia_domestica`, `furto`, `roubo`, `trafico`, `outros`) foram definidas com base em classificações comuns de segurança pública, sem reproduzir dados de ocorrências reais.

**O que já está funcionando:** todo o fluxo público, o painel admin, a geração de PDF (público e administrativo), o tema claro/escuro, os 29 testes de feature, o CI no GitHub Actions, o deploy automatizado via Ansible.

**Limitações atuais:** sem HTTPS no estágio atual (o Basic Auth viaja em base64 legível na rede — HTTPS é pré-requisito para divulgação pública); sem notificação por e-mail/SMS ao denunciante; sem integração com sistemas oficiais; o protocolo é a única credencial do denunciante (se perdido, não há recuperação — por design).

## 4. Faça o pitch do seu projeto

### Voz Segura: um canal para quem não pode se expor

Toda vez que uma mulher vítima de violência doméstica ou um morador de área conflagrada deixa de denunciar, um crime fica invisível. E a invisibilidade é o que perpetua o ciclo. As pesquisas do Fórum Brasileiro de Segurança Pública mostram que a maioria das vítimas de violência no Brasil não chega a uma delegacia — por medo de represália, desconfiança da rede de proteção ou falta de um canal realmente anônimo (B2).

O **Voz Segura** é uma aplicação web que oferece esse canal. Sem login. Sem IP salvo. Sem cookie de sessão. Sem rastro. A pessoa entra, escolhe a categoria, descreve o que aconteceu, envia. Recebe um protocolo de 8 caracteres. Pode acompanhar o andamento pelo protocolo. Pode baixar um PDF de comprovante. E ninguém — nem o servidor — sabe quem ela é.

Do lado administrativo, um painel protegido por HTTP Basic Auth permite que a equipe de triagem veja as denúncias, altere o status (`recebido` → `encaminhado` → `concluido`) e gere um PDF administrativo com o texto completo para encaminhamento à autoridade competente.

O anonimato não é um slogan — é arquitetura. O banco usa `SESSION_DRIVER=array` para não emitir cookie de sessão. Não há middleware de throttle por IP (que gravaria o IP em cache). Os 29 testes de feature verificam que nenhuma resposta pública emite `Set-Cookie`. O PDF público não inclui o texto da denúncia — só metadados — para que compartilhar o protocolo com alguém de confiança não exponha o conteúdo.

Tudo roda em Docker Compose (nginx + php-fpm + MySQL 8) e o deploy é automatizado via Ansible + GitHub Actions. O CI roda os 29 feature tests a cada push com MySQL 8 real. As tecnologias foram escolhidas para reprodutibilidade e manutenção de longo prazo — não para impressionar.

Voz Segura é pequeno no escopo e grande no propósito: dar a quem denuncia a certeza de que a denúncia não vai custar a vida.

**Prints do pitch** (salvos em `docs/imagens/`):

![Home do Voz Segura no tema claro](imagens/01-home-light.png)

*Figura 1 — Home: consulta de protocolo e botão "Fazer nova denúncia". O anonimato é anunciado no rodapé ("Nenhum IP ou cookie de sessão é registrado").*

![Home no tema escuro](imagens/02-home-dark.png)

*Figura 2 — Tema escuro: alternância via `data-bs-theme` no `<html>`, preferência persistida em `localStorage`.*

![Formulário de denúncia](imagens/03-formulario.png)

*Figura 3 — Formulário de denúncia: categoria, descrição (20–2000 caracteres), cidade e bairro opcionais. Validação client-side e server-side.*

![Tela de acompanhamento do protocolo](imagens/04-protocolo.png)

*Figura 4 — Após o envio: protocolo em destaque, status atual como badge, botão "Gerar PDF" e "Atualizar". A denúncia foi registrada e o PDF de comprovante abriu em nova aba.*

![PDF de comprovante público](imagens/05-pdf-publico.png)

*Figura 5 — PDF público: protocolo em destaque, categoria, status, local (se informado) e datas. O texto da denúncia **não** aparece — só metadados.*

![Painel administrativo — login](imagens/06-admin-login.png)

*Figura 6 — Login do painel administrativo: tela interna em Vue (não o prompt nativo do browser). As credenciais ficam apenas em memória.*

![Painel administrativo — listagem](imagens/07-admin-lista.png)

*Figura 7 — Painel admin: listagem paginada com protocolo, categoria, local, status e data. Ações por linha: ver detalhes (olho), gerar PDF (documento), alterar status (select).*

![Modal de detalhes](imagens/08-admin-detalhes.png)

*Figura 8 — Modal de detalhes: o texto completo da denúncia, visível apenas no painel admin.*

![Confirmação de alteração de status](imagens/09-confirmar.png)

*Figura 9 — Modal de confirmação customizado (Bootstrap Modal via Vue), substituindo o `confirm()` nativo do browser.*

![Protocolo com status atualizado](imagens/10-protocolo-atualizado.png)

*Figura 10 — O mesmo protocolo após a triagem: status atualizado para "Encaminhado" e visível na consulta pública.*

![PDF administrativo](imagens/11-pdf-admin.png)

*Figura 11 — PDF administrativo: inclui o texto completo da denúncia, para encaminhamento à autoridade competente. Diferente do PDF público (Figura 5).*

![DevTools mostrando ausência de Set-Cookie](imagens/12-devtools-sem-cookie.png)

*Figura 12 — Prova de anonimato: no DevTools → Network, a resposta `POST /api/reports` não contém `Set-Cookie`. Nenhum cookie de sessão é emitido para rotas públicas.*

## Bibliografia

> As datas de acesso devem ser preenchidas com a data da consulta (21/12/2026). Os números citados no texto (ex.: "maioria das vítimas não denuncia") são afirmações das fontes — não resultados observados no projeto.

### B1 — Anuário Brasileiro de Segurança Pública

- **Autor ou instituição:** Fórum Brasileiro de Segurança Pública (FBSP)
- **Publicação:** 2024 (edição mais recente consultada)
- **Link ou identificação da fonte:** https://forumseguranca.org.br/anuario-brasileiro-seguranca-publica/
- **Data de acesso:** 21/12/2026
- **Informação utilizada:** contexto geral sobre segurança pública no Brasil; dados de violência e letalidade
- **Onde foi utilizada:** Pergunta 1 (motivação), seção "Sobre o projeto" do README

### B2 — Visível e Invisível: A Vitimização de Mulheres no Brasil

- **Autor ou instituição:** Fórum Brasileiro de Segurança Pública + Datafolha
- **Publicação:** 2024 (5ª edição)
- **Link ou identificação da fonte:** https://publicacoes.forumseguranca.org.br/items/7c9f57aa-e7d6-4d96-8f11-768fe85a2084
- **Data de acesso:** 21/12/2026
- **Informação utilizada:** dados sobre subnotificação de violência contra a mulher; motivos para não denunciar (medo de represália, desconfiança da rede de proteção)
- **Onde foi utilizada:** Perguntas 1 e 2 (motivação e impacto social); seção "Sobre o projeto" do README

### B3 — Lei Maria da Penha (Lei 11.340/2006)

- **Autor ou instituição:** Presidência da República — Casa Civil
- **Publicação:** 2006
- **Link ou identificação da fonte:** https://www.planalto.gov.br/ccivil_03/_ato2004-2006/2006/lei/l11340.htm
- **Data de acesso:** 21/12/2026
- **Informação utilizada:** reconhecimento legal da violência doméstica como problema de segurança pública
- **Onde foi utilizada:** Pergunta 1 (motivação)

### B4 — Lei Geral de Proteção de Dados Pessoais (Lei 13.709/2018)

- **Autor ou instituição:** Presidência da República — Casa Civil
- **Publicação:** 2018
- **Link ou identificação da fonte:** https://www.planalto.gov.br/ccivil_03/_ato2015-2018/2018/lei/l13709.htm
- **Data de acesso:** 21/12/2026
- **Informação utilizada:** princípios de minimização e proteção de dados pessoais; base conceitual para o desenho de anonimato do projeto
- **Onde foi utilizada:** Pergunta 1 (motivação); decisões de design de anonimato

### B5 — Atlas da Violência

- **Autor ou instituição:** Instituto de Pesquisa Econômica Aplicada (IPEA) + Fórum Brasileiro de Segurança Pública
- **Publicação:** 2024
- **Link ou identificação da fonte:** https://www.ipea.gov.br/atlasviolencia/
- **Data de acesso:** 21/12/2026
- **Informação utilizada:** concentração de homicídios em áreas conflagradas; contexto sobre vulnerabilidade territorial
- **Onde foi utilizada:** Pergunta 1 (motivação)

### B6 — Violência contra a mulher (tema)

- **Autor ou instituição:** Organização Pan-Americana da Saúde (OPAS/OMS)
- **Publicação:** página temática (atualizada periodicamente)
- **Link ou identificação da fonte:** https://www.paho.org/pt/topics/violence-against-women
- **Data de acesso:** 21/12/2026
- **Informação utilizada:** panorama internacional sobre violência contra a mulher e suas consequências
- **Onde foi utilizada:** Pergunta 1 (motivação)

### B7 — HTTP Basic Authentication

- **Autor ou instituição:** OWASP Foundation
- **Publicação:** OWASP Cheat Sheet Series (atualizada continuamente)
- **Link ou identificação da fonte:** https://cheatsheetseries.owasp.org/cheatsheets/Web_Service_Security_Cheat_Sheet.html
- **Data de acesso:** 21/12/2026
- **Informação utilizada:** características e limitações do HTTP Basic Auth (codificação em Base64 nos cabeçalhos HTTP); recomendação de uso obrigatório sobre TLS/HTTPS e restrições de segurança
- **Onde foi utilizada:** Pergunta 3 (funcionamento); seção "Limitações e próximos passos" do README

### B8 — Documentação do Laravel

- **Autor ou instituição:** Laravel LLC
- **Publicação:** documentação oficial (versão 11)
- **Link ou identificação da fonte:** https://laravel.com/docs
- **Data de acesso:** 21/12/2026
- **Informação utilizada:** referência técnica para rotas, middleware, validação, testes de feature
- **Onde foi utilizada:** Pergunta 3 (funcionamento)

### B9 — Documentação do Vue 3

- **Autor ou instituição:** Vue.js Team
- **Publicação:** documentação oficial (versão 3)
- **Link ou identificação da fonte:** https://vuejs.org/
- **Data de acesso:** 21/12/2026
- **Informação utilizada:** referência técnica para Composition API, roteamento, diretivas
- **Onde foi utilizada:** Pergunta 3 (funcionamento)

### B10 — Documentação do Bootstrap 5.3

- **Autor ou instituição:** Bootstrap Team
- **Publicação:** documentação oficial (versão 5.3)
- **Link ou identificação da fonte:** https://getbootstrap.com/docs/5.3/
- **Data de acesso:** 21/12/2026
- **Informação utilizada:** referência técnica para tema claro/escuro (`data-bs-theme`), componentes (modal, toast, badges)
- **Onde foi utilizada:** Pergunta 3 (funcionamento); Figura 2 do pitch

### B11 — barryvdh/laravel-dompdf

- **Autor ou instituição:** Barry vd. Heuvel
- **Publicação:** repositório GitHub (biblioteca open source)
- **Link ou identificação da fonte:** https://github.com/barryvdh/laravel-dompdf
- **Data de acesso:** 21/12/2026
- **Informação utilizada:** referência técnica para geração de PDF no Laravel sem dependência de Node/Chrome
- **Onde foi utilizada:** Pergunta 3 (funcionamento)

### B12 — Set-Cookie (cabeçalho HTTP)

- **Autor ou instituição:** MDN Web Docs (Mozilla)
- **Publicação:** documentação técnica (atualizada periodicamente)
- **Link ou identificação da fonte:** https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Set-Cookie
- **Data de acesso:** 21/12/2026
- **Informação utilizada:** referência técnica para o mecanismo de cookie de sessão e por que sua ausência é evidência de anonimato
- **Onde foi utilizada:** Pergunta 3 (funcionamento); Figura 12 do pitch