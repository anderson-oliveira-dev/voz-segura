# Voz Segura

**Hackathon de Natal — Papo de Dev RJ · 2026**  
**Tema:** Segurança Pública  
**Participante:** Anderson Matheus de Oliveira Santos
**Área de atuação:** Desenvolvedor Fullstack (Laravel, Vue, React Native)
**Formato da entrega:** Aplicação web (SPA) 
**Pitch:** descritivo completo com prints no documento complementar 
**Perfil para divulgação em caso de premiação:** www.linkedin.com/in/anderson-oliveira-7b4a6020b

## Sobre o projeto

O **Voz Segura** é uma aplicação web para registro de denúncias anônimas de crimes. A pessoa denuncia sem login, sem IP salvo e sem cookie de sessão; recebe um protocolo de 8 caracteres para acompanhar o andamento; e pode baixar um PDF de comprovante. Um painel administrativo protegido por HTTP Basic Auth permite triagem e atualização de status das denúncias.

O problema escolhido: vítimas de violência doméstica e moradores de áreas conflagradas não denunciam por medo de represália ou por falta de um canal realmente seguro e anônimo. As pesquisas do Fórum Brasileiro de Segurança Pública mostram que a maioria das vítimas de violência não chega a uma delegacia (ver bibliografia no documento complementar).

A solução é um canal web em que o anonimato é arquitetura, não slogan: `SESSION_DRIVER=array` (nenhum cookie de sessão emitido), sem middleware de throttle por IP (que gravaria IP em cache), protocolo aleatório de 8 caracteres (36⁸ ≈ 2,8 trilhões de combinações), e PDF público sem o texto da denúncia — apenas metadados.

## Acesso à entrega

- **Aplicação publicada na HostGator:** https://vozsegura.online/
- **Código-fonte:** https://github.com/anderson-oliveira-dev/voz-segura  
- **Infraestrutura (Ansible):** https://github.com/anderson-oliveira-dev/ansible-voz-segura

> Painel administrativo: https://vozsegura.online/admin  
> As credenciais de admin **não** estão neste documento (ver seção "Configuração e variáveis de ambiente"). Para avaliação, use as credenciais enviadas no e-mail de submissão.

## Versão entregue

**Identificação da versão:** commit `[8d614efa0a48da72addf2e70ace7c6a7bb95de40]` no repositório `voz-segura` (branch `main`).

Esta é a versão congelada para avaliação. O repositório e a aplicação permanecem acessíveis e sem alterações de 21 a 25/12/2026, conforme as regras.

Obs.: Se a hash estiver diferente no repositório, é por conta do commit de atualizar documentação.

## Funcionalidades e resultados

**Fluxo público (sem autenticação):**

- Página inicial com consulta de protocolo e botão "Fazer nova denúncia"
- Formulário com categoria (violência doméstica, furto, roubo, tráfico, outros), descrição (20–2000 caracteres), cidade e bairro (opcionais)
- Criação da denúncia via `POST /api/reports`, com geração automática de protocolo de 8 caracteres (`strtoupper(Str::random(8))`)
- Redirecionamento para `/protocolo/{protocol}` após o envio
- Acompanhamento de status pelo protocolo (`recebido` → `encaminhado` → `concluido`)
- Geração automática de PDF de comprovante ao enviar (abre em nova aba, sem bloquear popup)
- Download do PDF a qualquer momento na tela de acompanhamento
- Tema claro/escuro com persistência em `localStorage` (suporte nativo Bootstrap 5.3 via `data-bs-theme`)

**Painel administrativo (HTTP Basic Auth):**

- Login com credenciais em memória (nunca em `localStorage`/`sessionStorage`)
- Listagem paginada de denúncias (protocolo, categoria, local, status, data)
- Modal de detalhes com o texto completo da denúncia
- Alteração de status com confirmação via modal customizado (sem `confirm()` nativo)
- Geração de PDF administrativo com o texto completo (para encaminhamento)
- Logout manual (limpa credenciais da memória)

**Anonimato e privacidade:**

- Nenhum IP é gravado (sem middleware de throttle por IP, sem log customizado de `REMOTE_ADDR`)
- `SESSION_DRIVER=array` — nenhuma resposta pública emite `Set-Cookie` (verificado por teste de feature)
- O endpoint público `GET /api/reports/{protocol}` não retorna o campo `content` — só metadados
- O PDF público **não inclui** o texto da denúncia — só protocolo, categoria, status, local e datas
- O texto completo (`content`) só é visível no painel admin

**Qualidade e infraestrutura:**

- 29 testes de feature cobrindo fluxo público, fluxo admin, anonimato, PDF, Basic Auth e validações
- CI no GitHub Actions: roda os 29 testes com MySQL 8 real a cada push/PR na `main`
- Build do Vite validado em job separado no CI
- Deploy automatizado via GitHub Actions → Ansible → VPS HostGator
- Docker Compose (nginx + php-fpm + MySQL 8) para desenvolvimento e produção

## Tecnologias utilizadas

- **PHP 8.4** (FPM) + **Laravel 11**
- **Vue 3** + **Vue Router** + **Axios** (SPA)
- **Bootstrap 5.3** + **Bootstrap Icons**
- **Vite** (build de assets)
- **MySQL 8.0**
- **barryvdh/laravel-dompdf** (geração de PDF sem Node/Chrome)
- **Nginx** (servidor web)
- **Docker** + **Docker Compose**
- **Ansible** (provisionamento e deploy)
- **GitHub Actions** (CI e deploy)

## Como executar e testar

### Opção 1 — Acessar a aplicação publicada (mais rápido)

1. Acesse https://vozsegura.online
2. Clique em **"Fazer nova denúncia"**, preencha e envie
3. Anote o protocolo retornado
4. Você é redirecionado para `/protocolo/{protocol}` e um PDF abre em nova aba
5. Acesse https://vozsegura.online/admin e faça login com as credenciais enviadas no e-mail de submissão
6. Altere o status de uma denúncia e volte ao protocolo para ver o novo status

### Opção 2 — Executar localmente com Docker

Pré-requisitos: Docker + Docker Compose + Git.

```bash
git clone https://github.com/anderson-oliveira-dev/voz-segura.git
cd voz-segura

cp .env.example .env
# edite .env se quiser trocar ADMIN_PASSWORD (default: veja .env.example)

docker compose up -d --build

docker compose exec app composer install
docker compose exec app npm install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```
Acesse http://localhost:8080.

docker compose exec app php artisan test

### Opção 3 — Rodar os testes localmente sem Docker

Pré-requisitos: PHP 8.4 + Composer + Node 20 + MySQL 8.

```bash
git clone https://github.com/anderson-oliveira-dev/voz-segura.git
cd voz-segura
cp .env.example .env
composer install
php artisan key:generate
# configure o banco no .env
php artisan migrate
php artisan test
```

## Percurso para avaliação

Sequência curta para o avaliador conferir o resultado principal:

1. Abrir a Home em https://vozsegura.online — deve ver a caixa de consulta de protocolo e o botão "Fazer nova denúncia"
2. Enviar uma denúncia fictícia (ex.: categoria "furto", descrição com mais de 20 caracteres) — o formulário é autoexplicativo
3. Anotar o protocolo exibido na tela seguinte e confirmar que o PDF abriu em nova aba
4. Clicar em "Atualizar" na tela de protocolo — o status deve permanecer "Recebido"
5. Acessar `/admin` e fazer login com as credenciais do e-mail de submissão
6. Alterar o status da denúncia para "Encaminhado" — deve aparecer o modal de confirmação (customizado, não nativo do browser)
7. Voltar ao protocolo e clicar em "Atualizar" — o status deve ser "Encaminhado"
8. Abrir o botão de PDF no admin (ícone de documento na linha) — o PDF administrativo mostra o texto completo da denúncia (diferente do PDF público, que não mostra)
9. Verificar o anonimato (opcional, DevTools): abrir Network, enviar uma denúncia e confirmar que a resposta `POST /api/reports` não tem cabeçalho `Set-Cookie`

Diferenciação de dados: todas as denúncias exibidas na aplicação são fictícias, criadas pelo avaliador (ou por testes de feature com factories). Não há dados reais de pessoas, ocorrências ou estatísticas.

## Configuração e variáveis de ambiente

O projeto usa um arquivo `.env` (Laravel) — modelo em `.env.example`. As variáveis relevantes:

| Variável | Finalidade | Obrigatória | Valor de exemplo |
|---|---|---|---|
| `APP_NAME` | Nome da aplicação | sim | `Voz Segura` |
| `APP_ENV` | Ambiente | sim | `production` |
| `APP_KEY` | Chave de criptografia do Laravel | sim (gerada com `php artisan key:generate`) | `base64:...` |
| `APP_DEBUG` | Modo debug | sim | `false` em produção |
| `APP_URL` | URL pública | sim | `http://localhost:8080` ou `https://vozsegura.online` |
| `ADMIN_USER` | Usuário do Basic Auth | sim | `admin` |
| `ADMIN_PASSWORD` | Senha do Basic Auth | sim | **(enviada no e-mail de submissão)** |
| `DB_CONNECTION` | Driver do banco | sim | `mysql` |
| `DB_HOST` | Host do MySQL | sim | `mysql` (Docker) ou IP do host |
| `DB_PORT` | Porta do MySQL | sim | `3306` |
| `DB_DATABASE` | Nome do banco | sim | `voz_segura` |
| `DB_USERNAME` | Usuário do MySQL | sim | `voz_segura` |
| `DB_PASSWORD` | Senha do MySQL | sim | **(enviada no e-mail de submissão)** |
| `SESSION_DRIVER` | Driver de sessão | sim | `array` (não troque — requisito de anonimato) |
| `CACHE_STORE` | Driver de cache | não | `file` |
| `QUEUE_CONNECTION` | Driver de filas | não | `sync` |
| `LOG_CHANNEL` | Canal de log | não | `daily` |
| `LOG_LEVEL` | Nível de log | não | `warning` |

**Credenciais reais** (`ADMIN_PASSWORD`, `DB_PASSWORD`, `APP_KEY`) **não** estão neste repositório nem neste documento. Foram enviadas no corpo do e-mail de submissão, junto com a URL da aplicação, para que a organização possa testar o painel admin.

Se você for executar localmente, defina `ADMIN_PASSWORD` no `.env` e no `docker-compose.yml` antes de subir os containers (o middleware `AdminBasicAuth` lê de `config/voz-segura.php`, que por sua vez lê de `ADMIN_USER`/`ADMIN_PASSWORD`).

## Organização do projeto

```text
voz-segura/
├── README.md                          (este arquivo)
├── docs/
│   ├── perguntas-projeto.md           (4 perguntas + pitch + bibliografia)
│   └── imagens/                       (prints usados no pitch)
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ReportController.php        (rotas públicas: store, show, pdf, categories)
│   │   │   ├── AdminReportController.php   (rotas admin: index, updateStatus, pdf)
│   │   │   └── SpaController.php           (fallback da SPA)
│   │   └── Middleware/
│   │       └── AdminBasicAuth.php          (valida ADMIN_USER/ADMIN_PASSWORD)
│   └── Models/
│       └── Report.php                      (protocolo no creating, route key = protocol)
├── config/
│   └── voz-segura.php                      (admin_user / admin_password)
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
│   │   ├── directives/tooltip.js
│   │   ├── services/api.js
│   │   ├── views/
│   │   │   ├── Home.vue
│   │   │   ├── ReportForm.vue
│   │   │   ├── ReportStatus.vue
│   │   │   ├── AdminReports.vue
│   │   │   └── NotFound.vue
│   │   ├── router/index.js
│   │   ├── App.vue
│   │   └── app.js
│   ├── images/background.jpeg
│   └── views/
│       ├── master.blade.php
│       └── pdf/
│           ├── report.blade.php
│           └── admin-report.blade.php
├── routes/
│   ├── api.php
│   └── web.php
├── tests/Feature/
│   ├── ReportApiTest.php                   (13 testes)
│   └── AdminReportApiTest.php              (12 testes)
├── docker/
│   ├── nginx/default.conf
│   └── php/Dockerfile
├── docker-compose.yml
├── .github/workflows/                      (CI e feature tests)
├── .env.example
└── ...arquivos padrão do Laravel
```

## Documentação complementar

Consulte o documento de entendimento do projeto, com as respostas às quatro perguntas obrigatórias (motivação, impacto social, funcionamento e pitch) e a bibliografia com as fontes que fundamentam as informações apresentadas.

## Limitações e próximos passos
### Limitações atuais:

- Não há envio de notificação (e-mail, SMS) ao denunciante ou à equipe de triagem — o acompanhamento é manual pelo protocolo

- O painel admin usa HTTP Basic Auth (simples, mas sem 2FA nem trilha de auditoria das ações)

- A aplicação roda em HTTP (sem HTTPS) no estágio atual — o Basic Auth viaja em base64 legível na rede; HTTPS é pré-requisito antes de divulgação pública

- O protocolo é a única credencial do denunciante; se perdido, não há recuperação (por design — não guardamos e-mail/telefone)

- Sem integração com sistemas oficiais de segurança pública; o encaminhamento é manual

### Próximos passos:

- Integração com uma API pública de dados de segurança (ex.: SINESP, dados abertos estaduais) para enriquecer o painel admin com contexto (mapa de ocorrências, séries temporais)

- Segundo fator opcional para o denunciante: um "token de acesso" gerado junto com o protocolo, exigido para baixar o PDF público (evita que quem só tem o protocolo baixe o comprovante)

- Trilha de auditoria das ações administrativas (quem alterou o quê, quando)

- Notificações por e-mail (opcional, com consentimento explícito) para atualizações de status

- Rate limit sem IP: usar identificador efêmero ou prova de trabalho (proof of work) para mitigar abuso sem gravar IP