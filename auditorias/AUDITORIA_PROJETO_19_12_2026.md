# Auditoria Completa do Projeto Skilla v2

**Data da Auditoria:** 19 de dezembro de 2026  
**Versão do Projeto:** skilla_v2-main  
**Tipo:** Aplicação Laravel 11 (API + Web) - Marketplace de Freelancers

---

## 1. Visão Geral da Arquitetura

### Stack Tecnológico Principal
| Componente | Versão | Descrição |
|------------|--------|-----------|
| **PHP** | ^8.3 | Linguagem principal (requerida) |
| **Laravel Framework** | ^13.8 | Framework backend (Laravel 11+) |
| **Composer** | Latest | Gerenciador de dependências PHP |
| **Node.js** | ^18+ | Runtime JavaScript (para Vite) |
| **NPM/Bun** | Latest | Gerenciador de pacotes frontend |
| **Vite** | ^8.0.0 | Build tool e dev server |
| **Tailwind CSS** | ^4.3.3 | Framework CSS utilitário |
| **SQLite** | Padrão | Banco de dados padrão (configurável) |
| **MySQL/MariaDB/PostgreSQL** | Opcional | Bancos de dados para produção |

### Dependências PHP (composer.json)
```json
{
  "require": {
    "php": "^8.3",
    "doctrine/dbal": "^4.4",           // Para migrações avançadas (enum, etc.)
    "laravel/framework": "^13.8",      // Core do Laravel
    "laravel/tinker": "^3.0",          // REPL para debugging
    "tymon/jwt-auth": "^2.3"           // Autenticação JWT (API)
  },
  "require-dev": {
    "fakerphp/faker": "^1.23",
    "laravel/pail": "^1.2.5",          // Logs em tempo real
    "laravel/pao": "^1.0.6",           // Artisan optimize
    "laravel/pint": "^1.27",           // Code style (PHP CS Fixer)
    "mockery/mockery": "^1.6",
    "nunomaduro/collision": "^8.6",    // Error handling bonito
    "phpunit/phpunit": "^12.5.12"
  }
}
```

### Dependências Frontend (package.json)
```json
{
  "devDependencies": {
    "@tailwindcss/vite": "^4.0.0",      // Plugin Tailwind para Vite
    "concurrently": "^9.0.1",           // Rodar múltiplos processos
    "laravel-vite-plugin": "^3.1",      // Integração Laravel + Vite
    "tailwindcss": "^4.3.3",            // Tailwind CSS v4
    "vite": "^8.0.0"
  },
  "dependencies": {
    "@tailwindcss/cli": "^4.3.3"        // CLI do Tailwind v4
  }
}
```

---

## 2. Requisitos de Sistema

### Obrigatórios
- **PHP 8.3+** (extensões: pdo, pdo_sqlite, mbstring, xml, ctype, json, bcmath, openssl, tokenizer, fileinfo)
- **Composer 2.x**
- **Node.js 18+** e **NPM 9+** (ou Bun)
- **Git** (para versionamento)

### Banco de Dados (escolher um)
| Banco | Driver PHP | Configuração |
|-------|------------|--------------|
| **SQLite** | `pdo_sqlite` | Padrão - arquivo local `database/database.sqlite` |
| **MySQL 8.0+** | `pdo_mysql` | Requer servidor MySQL/MariaDB |
| **PostgreSQL 14+** | `pgsql` | Requer servidor PostgreSQL |
| **SQL Server** | `sqlsrv` | Requer drivers Microsoft |

### Opcionais para Produção
- **Redis** (phpredis extension) - Cache, filas, sessões
- **Supervisor** - Gerenciar queue workers
- **Nginx/Apache** - Web server
- **SSL/TLS** - Certificados (Let's Encrypt recomendado)

---

## 3. Estrutura do Banco de Dados (Modelos Eloquent)

### Tabelas Principais (20 modelos identificados)

| Modelo | Tabela | Descrição | Chave Primária |
|--------|--------|-----------|----------------|
| `User` | `users` | Usuários base (auth web) | `id` (bigInt) |
| `Perfil` | `perfis` | Perfis cliente/freelancer (auth API) | `id` (UUID) |
| `Job` | `trabalhos` | Vagas/Projetos publicados | `id` (UUID) |
| `Category` | `categorias` | Categorias de trabalho | `id` (UUID) |
| `Skill` | `habilidades` | Skills/tags técnicas | `id` (UUID) |
| `Proposal` | `propostas` | Propostas de freelancers | `id` (UUID) |
| `Contract` | `Contracts` | Contratos formalizados | `id` (UUID) |
| `Wallet` | `carteiras` | Carteiras digitais | `id` (UUID) |
| `WalletTransaction` | `transacoes_carteiras` | Movimentações financeiras | `id` (UUID) |
| `EscrowTransaction` | `transacoes_escrow` | Transações de garantia | `id` (UUID) |
| `Review` | `avaliacoes` | Avaliações pós-contrato | `id` (UUID) |
| `Message` | `mensagens` | Mensagens do chat | `id` (UUID) |
| `Conversation` | `conversas` | Salas de conversa | `id` (UUID) |
| `Notification` | `notificacoes` | Notificações do sistema | `id` (UUID) |
| `Dispute` | `disputas` | Disputas de contratos | `id` (UUID) |
| `Highlight` | `destaques` | Destaques de perfis | `id` (UUID) |
| `JobAttachment` | `trabalho_anexos` | Anexos de vagas | `id` (UUID) |
| `PortfolioItem` | `itens_portfolio` | Portfólio do freelancer | `id` (UUID) |
| `SavedJob` | `saved_jobs` | Vagas salvas | `id` (bigInt) |
| `Provincia` | `provincias` | Províncias/Estados | `id` (UUID) |
| `Log` | `logs` | Logs genéricos | `id` (bigInt) |

### Relacionamentos Principais
- **User/Perfil** → 1:N com Jobs, Proposals, Wallet, Messages, etc.
- **Job** → N:M com Skills (tabela `trabalho_habilidades`)
- **Job** → 1:N com Proposals, Attachments, Deliverables, ScreeningQuestions
- **Proposal** → 1:1 com Contract (quando aceita)
- **Contract** → 1:N com EscrowTransactions, Reviews, Disputes, Conversations
- **Wallet** → 1:N com WalletTransactions
- **Conversation** → 1:N com Messages

---

## 4. Autenticação e Autorização

### Guards Configurados (`config/auth.php`)
```php
'guards' => [
    'web' => ['driver' => 'session', 'provider' => 'users'],  // User model
    'api' => ['driver' => 'jwt', 'provider' => 'users'],      // Perfil model (JWT)
],
'providers' => [
    'users' => ['driver' => 'eloquent', 'model' => App\Models\Perfil::class],
],
```

### Middleware Personalizados (`bootstrap/app.php`)
| Middleware | Classe | Função |
|------------|--------|--------|
| `jwt.cookie` | `JwtMiddleware` | Autenticação via cookie JWT |
| `jwt.auth` | `JwtMiddleware` | Autenticação via header JWT |
| `role` | `RoleMiddleware` | Verificação de role (cliente/freelancer) |
| `no-cache` | `NoCache` | Headers anti-cache para páginas autenticadas |

### JWT Config (`config/jwt.php`)
- **Algoritmo:** HS256 (padrão)
- **TTL:** 1440 min (24h)
- **Refresh TTL:** 20160 min (14 dias)
- **Blacklist:** Habilitada
- **Secret:** Via `JWT_SECRET` no `.env`

---

## 5. Rotas Principais

### Web Routes (`routes/web.php`)
- **Públicas:** `/`, `/escolher-funcao`, `/login`, `/registar/cliente`, `/registar/freelancer`
- **Auth:** `POST /registar`, `POST /login`, `POST /logout`, `POST /refresh-token`
- **Cliente (protegido):** `/painel/cliente`, `/api/cliente/dashboard`
- **Freelancer (protegido):** `/painel/freelancer`, `/api/freelancer/dashboard`, `/jobs`, `/proposals`, `/mensagens`, `/carteira`, `/perfil`, `/creditos`
- **Carteira/Escrow:** `/carteira/*`, `/creditos/*`, `/contratos/{id}/escrow/*`

### API Routes (`routes/api.php`)
- **Jobs:** `GET/POST /api/jobs`, `PATCH /publish`, `POST /skills`
- **Wallet:** `GET /balance`, `POST /deposit`
- **Proposals:** `POST /send`, `POST /{id}/accept`
- **Contracts:** `PATCH /submit`, `PATCH /approve`, `POST /dispute`
- **Reviews:** `POST /reviews`
- **Chat:** `POST /send`, `GET /{id}/messages`
- **Notifications:** `GET /`, `PATCH /{id}/read`
- **Highlights:** `POST /highlight`

---

## 6. Serviços de Negócio (App/Services)

| Service | Responsabilidade |
|---------|------------------|
| `WalletService` | Gestão de carteiras e saldos |
| `ReviewService` | Sistema de avaliações |
| `ProposalService` | Lógica de propostas |
| `ProfileServices` | Gestão de perfis |
| `NotificationService` | Notificações push/email |
| `JobService` | CRUD e lógica de vagas |
| `IbanService` | Validação IBAN |
| `HighlightService` | Destaques de perfis |
| `EscrowService` | Garantia de pagamentos |
| `CreditService` | Sistema de créditos |
| `CounterService` | Contadores/estatísticas |
| `ContractService` | Ciclo de vida de contratos |
| `ChatService` | Mensageria |

---

## 7. Configuração de Ambiente (.env)

### Variáveis Obrigatórias
```bash
APP_NAME="Skilla"
APP_ENV=local
APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx  # php artisan key:generate
APP_DEBUG=true
APP_URL=http://localhost:8000

# Banco de Dados (SQLite padrão)
DB_CONNECTION=sqlite
# DB_DATABASE=database/database.sqlite

# Ou MySQL
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=skilla
# DB_USERNAME=root
# DB_PASSWORD=

# JWT
JWT_SECRET=xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx  # php artisan jwt:secret

# Mail (opcional)
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@skilla.com"
MAIL_FROM_NAME="Skilla"

# Redis (opcional - para filas/cache)
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Queue
QUEUE_CONNECTION=database  # ou redis
```

---

## 8. Passos para Instalação e Execução

### 1. Clonar e Entrar no Projeto
```bash
cd skilla_v2-main
```

### 2. Instalar Dependências PHP
```bash
composer install
```

### 3. Configurar Ambiente
```bash
cp .env.example .env  # Se existir, senão criar manualmente
php artisan key:generate
php artisan jwt:secret
```

### 4. Configurar Banco de Dados

**Opção A: SQLite (Desenvolvimento - Padrão)**
```bash
# Criar arquivo SQLite
touch database/database.sqlite
# Ou no Windows PowerShell:
New-Item -ItemType File -Path database/database.sqlite -Force
```

**Opção B: MySQL/PostgreSQL**
- Criar banco de dados
- Atualizar `.env` com credenciais

### 5. Executar Migrações
```bash
php artisan migrate
```

### 6. (Opcional) Seeders - Dados Iniciais
```bash
php artisan db:seed  # Se existirem seeders
```

### 7. Instalar Dependências Frontend
```bash
npm install
# ou
bun install
```

### 8. Build Assets (Produção)
```bash
npm run build
```

### 9. Desenvolvimento (Tudo Junto)
```bash
composer run dev
# Inicia: php artisan serve + queue:listen + pail + npm run dev
```

### 10. Servidor Separado (Alternativo)
```bash
# Terminal 1 - Laravel
php artisan serve

# Terminal 2 - Queue Worker
php artisan queue:listen --tries=1 --timeout=0

# Terminal 3 - Logs (Pail)
php artisan pail --timeout=0

# Terminal 4 - Vite (Hot Reload)
npm run dev
```

---

## 9. Comandos Úteis (Artisan)

| Comando | Descrição |
|---------|-----------|
| `php artisan migrate` | Executar migrações pendentes |
| `php artisan migrate:fresh --seed` | Resetar BD e popular |
| `php artisan queue:work` | Processar filas (produção) |
| `php artisan queue:listen` | Processar filas (desenvolvimento) |
| `php artisan schedule:work` | Executar agendador |
| `php artisan storage:link` | Link symbolic storage/public |
| `php artisan config:clear` | Limpar cache de config |
| `php artisan route:list` | Listar todas as rotas |
| `php artisan test` | Executar testes (PHPUnit) |
| `./vendor/bin/pint` | Corrigir code style |

---

## 10. Problemas e Pendências Identificados

### ⚠️ Críticos
1. **Sem pasta `database/migrations`** - Migrações não existem no projeto. Serão necessárias para criar as 20+ tabelas.
2. **Sem arquivo `.env.example`** - Template de configuração ausente.
3. **Sem Seeders** - Dados iniciais (categorias, skills, províncias) não populados.
4. **`resources/js/app.js` vazio** - Frontend JS não implementado (apenas `//`).
5. **Dois modelos de usuário** - `User` (web/session) e `Perfil` (API/JWT) podem causar confusão.

### ⚠️ Importantes
6. **Tabela `Contracts` com C maiúsculo** - Pode causar problemas em sistemas case-sensitive (Linux).
7. **`SavedJob` usa `User` mas auth API usa `Perfil`** - Inconsistência de relacionamento.
8. **Sem testes implementados** - Apenas `ExampleTest.php` padrão.
9. **Sem `database/factories`** - Factories para testes/seeders ausentes.
10. **Views misturadas** - Pastas `teste_previa` sugerem protótipos não integrados.

### 📋 Recomendações
1. **Criar migrações** baseadas nos 20 modelos Eloquent
2. **Criar `.env.example`** com todas as variáveis documentadas
3. **Implementar Seeders** para: Categorias, Skills, Provincias, Roles
4. **Unificar modelo de usuário** ou documentar claramente a separação
5. **Implementar frontend JS** (Alpine.js, Vue, React ou vanilla)
6. **Adicionar testes** (Feature + Unit) para endpoints críticos
7. **Configurar CI/CD** (GitHub Actions, GitLab CI)
8. **Documentar API** (Swagger/OpenAPI via `darkaonline/l5-swagger`)

---

## 11. Estrutura de Pastas Principais

```
skilla_v2-main/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # 15 Controllers
│   │   ├── Middleware/        # 5 Middlewares customizados
│   │   └── Requests/          # 3 Form Requests
│   ├── Models/                # 20 Models Eloquent
│   ├── Services/              # 13 Services de negócio
│   ├── Traits/                # HasUuid
│   └── Providers/
├── bootstrap/
│   └── app.php                # Configuração Laravel 11+
├── config/                    # 13 arquivos de config
├── database/                  # VAZIO - precisa migrations/seeders/factories
├── public/                    # Entry point
├── resources/
│   ├── css/app.css            # Tailwind v4 import
│   ├── js/app.js              # VAZIO
│   └── views/                 # Blade templates (7 pastas + 3 arquivos)
├── routes/
│   ├── web.php                # 227 linhas - Rotas web
│   ├── api.php                # 53 linhas - Rotas API
│   └── console.php
├── tests/                     # Apenas ExampleTests
├── vendor/                    # (gitignored) - composer install
├── node_modules/              # (gitignored) - npm install
├── composer.json / .lock
├── package.json / .lock
├── vite.config.js
├── artisan
├── phpunit.xml
└── README.md                  # (não encontrado)
```

---

## 12. Checklist de Pronto para Produção

- [ ] PHP 8.3+ instalado com extensões necessárias
- [ ] Composer 2.x instalado
- [ ] Node.js 18+ e NPM instalados
- [ ] `composer install` executado
- [ ] `npm install` executado
- [ ] `.env` configurado com `APP_KEY` e `JWT_SECRET`
- [ ] Banco de dados criado e configurado
- [ ] `php artisan migrate` executado com sucesso
- [ ] `php artisan db:seed` executado (quando seeders existirem)
- [ ] `npm run build` executado (assets de produção)
- [ ] `php artisan storage:link` executado
- [ ] Queue worker configurado (Supervisor/systemd)
- [ ] Scheduler configurado (cron `* * * * * php artisan schedule:run`)
- [ ] SSL/HTTPS configurado
- [ ] Logs rotacionados configurados
- [ ] Backup de banco automatizado
- [ ] Monitoramento (Laravel Pulse, Sentry, etc.)

---

## 13. Próximos Passos Recomendados

1. **Imediato:** Criar migrações para todas as 20 tabelas
2. **Curto prazo:** Criar `.env.example`, Seeders, Factories
3. **Médio prazo:** Implementar frontend JS, Testes automatizados
4. **Longo prazo:** Documentação API, CI/CD, Observabilidade

---

*Documento gerado automaticamente via auditoria de código em 19/12/2026*