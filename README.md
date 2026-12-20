<div align="center">
  <h1>🛡️ Voz Segura</h1>
  <p>
    <strong>Canal de denúncias anônimas</strong><br>
    Denuncie sem se identificar. Acompanhe com um protocolo. Administre com segurança.
  </p>
  <p>
    <img src="https://img.shields.io/badge/PHP-8.4-777BB4?style=flat&logo=php&logoColor=white" alt="PHP 8.4">
    <img src="https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat&logo=laravel&logoColor=white" alt="Laravel">
    <img src="https://img.shields.io/badge/Vue-3-4FC08D?style=flat&logo=vue.js&logoColor=white" alt="Vue 3">
    <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql&logoColor=white" alt="MySQL">
    <img src="https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat&logo=bootstrap&logoColor=white" alt="Bootstrap 5">
    <img src="https://img.shields.io/badge/Docker-2496ED?style=flat&logo=docker&logoColor=white" alt="Docker">
    <img src="https://img.shields.io/badge/Nginx-1.27-009639?style=flat&logo=nginx&logoColor=white" alt="Nginx">
  </p>
  <p>
    <img src="https://img.shields.io/github/stars/anderson-oliveira-dev/voz-segura?style=social" alt="Stars">
    <img src="https://img.shields.io/github/forks/anderson-oliveira-dev/voz-segura?style=social" alt="Forks">
  </p>
</div>

---

## 📖 Sobre o projeto

**Voz Segura** é uma aplicação web para **registro de denúncias anônimas** de crimes. O cidadão envia uma denúncia **sem login, sem IP salvo e sem cookie de sessão**, recebe um **protocolo de 8 caracteres** para acompanhar o andamento e pode baixar um **PDF de comprovante**. Um painel administrativo protegido por **HTTP Basic Auth** permite triagem e atualização de status.

- **Problema:** vítimas de violência doméstica ou de crimes em áreas conflagradas não denunciam por medo de represália ou por falta de um canal realmente seguro e anônimo.
- **Público:** mulheres em situação de violência, moradores de áreas de risco, qualquer cidadão que precise denunciar sem se expor.
- **Solução:** canal web anônimo com protocolo de acompanhamento, PDF de comprovante e painel administrativo para triagem e encaminhamento.

---

## 📦 Tecnologias utilizadas

<ul>
  <li><strong>PHP 8.4</strong> (FPM)</li>
  <li><strong>Laravel</strong> (API REST + SPA fallback)</li>
  <li><strong>Vue 3</strong> + <strong>Vue Router</strong> + <strong>Axios</strong></li>
  <li><strong>Bootstrap 5</strong> + <strong>Bootstrap Icons</strong></li>
  <li><strong>Vite</strong> (build de assets)</li>
  <li><strong>DomPDF</strong> (barryvdh/laravel-dompdf) para gerar o comprovante em PDF</li>
  <li><strong>MySQL 8.0</strong></li>
  <li><strong>Nginx</strong> (servidor web)</li>
  <li><strong>Docker</strong> e <strong>Docker Compose</strong></li>
</ul>

---

## ✅ Pré‑requisitos

Antes de começar, certifique‑se de ter instalado em sua máquina:

<ul>
  <li><a href="https://docs.docker.com/get-docker/" target="_blank">Docker</a> (com Docker Desktop ou Docker Engine)</li>
  <li><a href="https://docs.docker.com/compose/install/" target="_blank">Docker Compose</a> (já incluso no Docker Desktop)</li>
  <li><a href="https://git-scm.com/" target="_blank">Git</a></li>
</ul>

---

## 🚀 Como rodar localmente

### 1. Clonar o repositório

```bash
git clone git@github.com:anderson-oliveira-dev/voz-segura.git
cd voz-segura
```

### 2. Configurar o ambiente

```bash
cp .env.example .env
```

O `.env.example` já está alinhado com o `docker-compose.yml` (banco `voz_segura`, user `voz_segura`, senha `secret`). Ajuste apenas o que for necessário — em especial, defina **senhas fortes** para `ADMIN_PASSWORD` e `DB_PASSWORD`:

```bash
# gerar senha forte para o admin
openssl rand -base64 24
```

```env
ADMIN_USER=admin
ADMIN_PASSWORD=coloque-uma-senha-forte-aqui
```

> ⚠️ O `ADMIN_PASSWORD` é a **única barreira** entre o público e o painel administrativo. Em produção, use senha longa e diferente da senha do banco.

### 3. Subir os containers

```bash
docker compose up -d --build
```

Isso irá:

<ul>
  <li>Construir a imagem PHP 8.4 com as extensões necessárias e Node 20 (para o Vite).</li>
  <li>Baixar as imagens do Nginx, MySQL 8.0 e phpMyAdmin.</li>
  <li>Subir os quatro containers em segundo plano (<code>app</code>, <code>nginx</code>, <code>mysql</code>, <code>phpmyadmin</code>).</li>
  <li>Iniciar o <strong>php-fpm</strong> e o <strong>Vite dev server</strong> (porta 5173) automaticamente dentro do container <code>app</code>.</li>
</ul>

### 4. Instalar as dependências

```bash
docker compose exec app composer install
docker compose exec app npm install
```

### 5. Gerar a chave da aplicação

```bash
docker compose exec app php artisan key:generate
```

### 6. Executar as migrações

```bash
docker compose exec app php artisan migrate
```

### 7. Acessar a aplicação

Abra o navegador e acesse:
<a href="http://localhost:8080" target="_blank"><strong>http://localhost:8080</strong></a>

Você verá a **Home** do Voz Segura, com a caixa de consulta de protocolo e o botão "Fazer nova denúncia".

> 💡 Em desenvolvimento, os assets são servidos pelo **Vite** na porta **5173**. O `@vite(...)` do Blade aponta para essa porta via `public/hot`. Em produção (`npm run build`), os assets viram arquivos estáticos em `public/build/` e são servidos pelo próprio Nginx — o Vite não roda.

---

## 🧭 Rotas da SPA

| Rota | Componente | Descrição |
|---|---|---|
| `/` | `Home.vue` | Página inicial com busca de protocolo e botão para nova denúncia |
| `/denunciar` | `ReportForm.vue` | Formulário de denúncia (categoria, descrição, cidade/bairro opcionais) |
| `/protocolo/:protocol` | `ReportStatus.vue` | Acompanhamento do status pelo protocolo + download do PDF |
| `/admin` | `AdminReports.vue` | Painel administrativo (Basic Auth via login em memória) |
| `*` | `NotFound.vue` | Página de "não encontrado" |

---

## 🔌 Endpoints da API

| Método | Rota | Descrição | Auth |
|---|---|---|---|
| `GET` | `/api/categories` | Lista de categorias disponíveis | pública |
| `POST` | `/api/reports` | Cria denúncia, retorna `protocol` e `status` | pública |
| `GET` | `/api/reports/{protocol}` | Consulta status pelo protocolo (sem `content`) | pública |
| `GET` | `/api/reports/{protocol}/pdf` | Gera PDF do comprovante (stream inline) | pública |
| `GET` | `/api/admin/reports` | Lista paginada de denúncias (inclui `content`) | Basic Auth |
| `PATCH` | `/api/admin/reports/{protocol}/status` | Atualiza status (`recebido` / `encaminhado` / `concluido`) | Basic Auth |

**Estados do Report:** `recebido` → `encaminhado` → `concluido`
**Categorias:** `violencia_domestica`, `furto`, `roubo`, `trafico`, `outros`

---

## 🔐 Como funciona o anonimato

O requisito central do projeto é: **quem denuncia não pode ser identificado**. Isso é garantido em várias camadas:

| Camada | Como |
|---|---|
| **Sem login** | Rotas públicas não exigem autenticação |
| **Sem IP salvo** | Nenhum log customizado grava `REMOTE_ADDR` ou `X-Forwarded-For`. O Laravel não grava IP por padrão. |
| **Sem cookie de sessão** | `SESSION_DRIVER=array` — nenhum cookie é emitido nas rotas públicas. O teste `test_create_report_does_not_set_any_cookie` garante isso no CI. |
| **Sem rate limit por IP** | O middleware `ThrottleRequests` usa IP como chave de cache — foi intencionalmente omitido para não gravar IP em disco |
| **Protocolo aleatório** | `strtoupper(Str::random(8))` — 36⁸ ≈ 2,8 trilhões de combinações, inviável de enumerar |
| **Content não exposto** | `GET /api/reports/{protocol}` e o PDF público **não** retornam o `content` da denúncia — só metadados. O `content` só aparece no painel admin. |

> **Sobre o PDF público:** inclui protocolo, categoria, status, local (se informado) e datas — **não inclui o texto da denúncia**. Se a vítima compartilhar o protocolo com alguém de confiança, essa pessoa consegue ver o status e baixar o comprovante, mas **não** lê a denúncia. O texto só é visível para quem tem as credenciais do admin.

---

## 🖥️ Painel administrativo

### Acesso

1. Com os containers em execução, abra: **http://localhost:8080/admin**
2. Faça login com as credenciais do `.env` (`ADMIN_USER` / `ADMIN_PASSWORD`)
3. As credenciais ficam **apenas em memória** no navegador (nunca em `localStorage`/`sessionStorage`). Fechar a aba faz o logout automático.

### Funcionalidades

- **Listagem paginada** de denúncias (protocolo, categoria, local, status, data de criação).
- **Filtro por status** e **busca** na tabela.
- **Ver detalhes** — modal com o `content` completo da denúncia.
- **Gerar PDF** — comprovante administrativo **com** o `content` incluído.
- **Alterar status** — select inline com confirmação via modal customizado.
- **Logout** — botão "Sair" limpa as credenciais da memória.

### Como funciona o Basic Auth no SPA

O browser não carrega headers customizados em navegação top-level. Por isso, o `AdminReports.vue` monta o header `Authorization: Basic base64(user:pass)` manualmente em cada requisição via `basicAuthHeader()`. O middleware `AdminBasicAuth` valida o header e — quando a requisição é JSON (`Accept: application/json`), como no Axios — devolve **401 JSON sem `WWW-Authenticate`** para não disparar o prompt nativo do browser. Quando a requisição é navegação direta (`curl`, abrir a URL na barra de endereços), mantém o `WWW-Authenticate` para permitir o prompt nativo.

---

## 📄 Geração de PDF

O PDF do comprovante é gerado com **`barryvdh/laravel-dompdf`** (não depende de Chrome/Node/Puppeteer — funciona bem em Docker).

- **Público:** `GET /api/reports/{protocol}/pdf` → `resources/views/pdf/report.blade.php` (sem `content`).
- **Admin (opcional):** `GET /api/admin/reports/{report}/pdf` → `resources/views/pdf/admin-report.blade.php` (com `content`, protegido por Basic Auth, consumido via Axios com `responseType: 'blob'`).

**Fluxo após enviar uma denúncia:** o `ReportForm.vue` abre uma aba em branco de forma **síncrona** (antes do `await`) para contornar o popup blocker, e depois redireciona essa aba para o PDF. O usuário é redirecionado na aba original para `/protocolo/{protocol}`.

---

## 🎨 Tema claro/escuro

O toggle no header alterna `data-bs-theme` no `<html>` (suporte nativo do Bootstrap 5.3+). A preferência é salva em `localStorage` sob a chave `voz-segura-theme`. Na primeira visita, segue o `prefers-color-scheme` do sistema operacional.

---

## 🛠️ Comandos úteis

<table>
  <tr>
    <th>Ação</th>
    <th>Comando</th>
  </tr>
  <tr>
    <td>Executar Artisan</td>
    <td><code>docker compose exec app php artisan &lt;comando&gt;</code></td>
  </tr>
  <tr>
    <td>Executar Composer</td>
    <td><code>docker compose exec app composer &lt;comando&gt;</code></td>
  </tr>
  <tr>
    <td>Executar npm</td>
    <td><code>docker compose exec app npm &lt;comando&gt;</code></td>
  </tr>
  <tr>
    <td>Acessar o container PHP</td>
    <td><code>docker compose exec app bash</code></td>
  </tr>
  <tr>
    <td>Rodar os testes</td>
    <td><code>docker compose exec app php artisan test</code></td>
  </tr>
  <tr>
    <td>Acessar o MySQL</td>
    <td><code>docker compose exec mysql mysql -u voz_segura -p</code> (senha <code>secret</code>)</td>
  </tr>
  <tr>
    <td>Parar os containers</td>
    <td><code>docker compose down</code></td>
  </tr>
  <tr>
    <td>Parar e remover volumes (⚠️ apaga dados)</td>
    <td><code>docker compose down -v</code></td>
  </tr>
  <tr>
    <td>Logs de todos os serviços</td>
    <td><code>docker compose logs -f</code></td>
  </tr>
  <tr>
    <td>Logs só do app (Vite + php-fpm)</td>
    <td><code>docker compose logs -f app</code></td>
  </tr>
  <tr>
    <td>Rebuild limpo (após mudar Dockerfile)</td>
    <td><code>docker compose up -d --build --force-recreate</code></td>
  </tr>
  <tr>
    <td>Limpar cache do Laravel</td>
    <td><code>docker compose exec app php artisan optimize:clear</code></td>
  </tr>
</table>

---

## 📁 Estrutura de diretórios relevante

```bash
voz-segura/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ReportController.php          # rotas públicas (store, show, pdf, categories)
│   │   │   ├── AdminReportController.php     # rotas admin (index, updateStatus, pdf)
│   │   │   └── SpaController.php             # fallback da SPA (evita closure no route:cache)
│   │   └── Middleware/
│   │       └── AdminBasicAuth.php            # valida ADMIN_USER/ADMIN_PASSWORD
│   └── Models/
│       └── Report.php                         # protocolo gerado no creating(), route key = protocol
├── config/
│   └── voz-segura.php                         # admin_user / admin_password (evita env() em runtime)
├── database/
│   ├── migrations/..._create_reports_table.php
│   └── factories/ReportFactory.php
├── resources/
│   ├── js/
│   │   ├── components/
│   │   │   ├── ToastContainer.vue
│   │   │   ├── ConfirmDialog.vue
│   │   │   └── ThemeToggle.vue
│   │   ├── composables/
│   │   │   ├── useToast.js
│   │   │   ├── useConfirm.js
│   │   │   └── useTheme.js
│   │   ├── directives/
│   │   │   └── tooltip.js
│   │   ├── services/
│   │   │   └── api.js                         # instância Axios (baseURL: /api)
│   │   ├── views/
│   │   │   ├── Home.vue
│   │   │   ├── ReportForm.vue
│   │   │   ├── ReportStatus.vue
│   │   │   ├── AdminReports.vue
│   │   │   └── NotFound.vue
│   │   ├── router/index.js
│   │   ├── App.vue
│   │   └── app.js
│   ├── images/
│   │   └── home-bg.jpg                        # background da Home (blur + véu via CSS)
│   └── views/
│       ├── master.blade.php                   # shell da SPA
│       └── pdf/
│           ├── report.blade.php               # PDF público (sem content)
│           └── admin-report.blade.php         # PDF admin (com content)
├── routes/
│   ├── api.php                                # /api/* (stateless)
│   └── web.php                                # fallback da SPA via SpaController
├── tests/
│   └── Feature/
│       ├── ReportApiTest.php                  # fluxo público + PDF (13 testes)
│       └── AdminReportApiTest.php             # fluxo admin (12 testes)
├── docker/
│   ├── nginx/default.conf                     # try_files para a SPA + fastcgi_pass app:9000
│   └── php/Dockerfile                         # PHP 8.4 + Node 20 (dev: php-fpm + Vite)
├── docker-compose.yml                         # app, nginx, mysql, phpmyadmin (dev)
└── .env.example
```

---

## 🧪 Testes

O projeto tem **29 testes de feature** cobrindo os fluxos críticos:

```bash
docker compose exec app php artisan test
```

Esperado:

```
PASS  Tests\Feature\ReportApiTest           (13 testes)
PASS  Tests\Feature\AdminReportApiTest      (12 testes)
```

**O que está coberto:**

- Fluxo público: criar denúncia, consultar por protocolo, validação (min/max/whitelist), 404 para protocolo inexistente
- **Anonimato:** `POST /api/reports`, `GET /api/reports/{protocol}` e `GET /api/reports/{protocol}/pdf` **não** devolvem `Set-Cookie`
- **Regressão do `status: null`:** o `store()` retorna `status: 'recebido'` (default do model, não do banco)
- **Segurança do PDF:** o PDF público **não** contém o `content` da denúncia
- **Basic Auth:** 401 sem credenciais, 401 com senha errada, 401 sem `WWW-Authenticate` em JSON (evita prompt nativo), 200 com credenciais válidas
- **Admin:** paginação, `content` presente na listagem, atualização de status, 422 em status inválido

---

## 🌐 Deploy em produção

O deploy é feito via **Ansible**, em um repositório separado:
<a href="https://github.com/anderson-oliveira-dev/voz-segura-ansible" target="_blank"><strong>anderson-oliveira-dev/voz-segura-ansible</strong></a>

Em produção:

- **Nginx** é o único serviço exposto (porta 80).
- **MySQL** não expõe porta para o host — acessível apenas pela rede interna Docker.
- **Vite não roda** — `npm run build` gera `public/build/` estático, servido pelo Nginx.
- **`APP_DEBUG=false`**, **`LOG_LEVEL=warning`** — sem stack trace vazando.
- **`SESSION_DRIVER=array`** — sem cookies de sessão.
- **HTTPS é pré-requisito** antes de divulgar o sistema publicamente (o Basic Auth viaja em base64 legível em HTTP).

---

## 🔐 Segurança

- **Anonimato:** sem login, sem IP salvo, `SESSION_DRIVER=array`, protocolo aleatório de 8 chars
- **Admin:** HTTP Basic Auth (middleware `admin.basic`); credenciais em memória no SPA (sem `localStorage`)
- **PDF público:** não inclui o `content` da denúncia
- **`content`:** só exposto no painel admin
- **CSRF:** rotas `/api/*` são stateless (sem `VerifyCsrfToken`) — o Basic Auth protege o admin; as rotas públicas são idempotentes no sentido de não precisarem de sessão
- **Sem rate limit por IP:** intencional — o `ThrottleRequests` gravaria IP em cache, violando o requisito
- **`.env` de produção:** vive fora do Git (`files/.env.production` no projeto Ansible)

---

## 🤝 Contribuição

Sinta‑se à vontade para abrir <a href="https://github.com/anderson-oliveira-dev/voz-segura/issues">issues</a> ou pull requests caso encontre problemas ou tenha sugestões de melhoria.

<div align="center"> <strong>Feito com cuidado para quem precisa ser ouvido sem se expor. 🛡️</strong> </div>