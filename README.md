# DevLeens — Plataforma de Avaliação de Desenvolvedores Open Source

DevLeens é uma ferramenta estratégica desenvolvida para ajudar o CTO e sua equipe a buscar, avaliar e organizar os melhores desenvolvedores open source a partir de dados da API pública do GitHub.

## 🌍 Demonstração Online (Deploy)
A aplicação está hospedada e disponível para testes no Render:
👉 **[https://dev-leens.onrender.com](https://dev-leens.onrender.com)**

---

## 🛠️ Stack Tecnológica

A aplicação foi construída sobre as seguintes bases técnicas:
- **Laravel 13** (PHP 8.5)
- **PostgreSQL** (Rodando em container via Laravel Sail)
- **Livewire 3** (Com Volt para componentes reativos e dinâmicos)
- **Alpine.js** (Interações lightweight no lado do cliente)
- **Tailwind CSS v4** (Sistema de design premium e customizado)
- **Laravel Breeze** (Autenticação base)
- **Pest PHP 4** (Suíte completa de testes automatizados)

---

## 🚀 Instalação e Configuração Local (do Zero)

Para rodar a aplicação localmente utilizando o ambiente do Docker com **Laravel Sail**, siga os passos abaixo:

### 1. Clonar o repositório
```bash
git clone <url-do-repositorio> dev-leens
cd dev-leens
```

### 2. Configurar o arquivo de ambiente
Copie as variáveis do arquivo de exemplo para o arquivo `.env`:
```bash
cp .env.example .env
```

### 3. Iniciar os containers do Laravel Sail
Inicialize o ambiente no Docker em background:
```bash
./vendor/bin/sail up -d
```

### 4. Instalar as dependências do Composer
Baixe e instale as dependências PHP:
```bash
./vendor/bin/sail composer install
```

### 5. Configurar a chave da aplicação
Gere a chave criptográfica única do projeto:
```bash
./vendor/bin/sail artisan key:generate
```

### 6. Executar as Migrations e os Seeders
Execute a migração do banco de dados PostgreSQL e seede os usuários de demonstração e teste:
```bash
./vendor/bin/sail artisan migrate --seed
```

### 7. Configurar o GITHUB_TOKEN (Recomendado)
A API pública do GitHub possui um limite rígido de 60 requisições por hora para chamadas não autenticadas (Rate Limit). Para evitar bloqueios ao realizar buscas:
1. Acesse suas configurações no GitHub: **Settings > Developer settings > Personal access tokens > Tokens (classic)**.
2. Gere um novo token clássico (não é necessário conceder nenhuma permissão de escopo especial para consultas públicas).
3. No seu arquivo `.env`, adicione a linha correspondente ao token:
   ```env
   GITHUB_TOKEN=seu_personal_access_token_aqui
   ```

### 8. Instalar dependências do NPM e compilar assets
```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

---

## 🔑 Credenciais e Primeiro Acesso

Após inicializar a aplicação, você poderá acessá-la em seu navegador em:
👉 **[http://localhost](http://localhost)** (ou porta correspondente configurada no seu host)

Os seeders criam por padrão dois usuários para teste de diferentes papéis de acesso:

| Nome | E-mail | Senha | Papel (Role) | Permissões |
| :--- | :--- | :--- | :--- | :--- |
| **CTO DevLeens** | `cto@devleens.com` | `password` | `CTO / Administrador` | Acesso total à busca, CRM de avaliações e gerência completa de usuários. |
| **Recruiter DevLeens** | `recruiter@devleens.com` | `password` | `Recrutador` | Acesso à busca e CRM de avaliações (vê apenas as próprias avaliações). |

---

## 📊 Regra de Negócio: Fórmula do Score (0–100)

A métrica de score do desenvolvedor visa guiar a triagem rápida de talentos de forma objetiva. Ela é dividida em quatro sub-scores ponderados, somando no máximo 100 pontos:

1. **Comunidade (Até 30 pontos)**: Mede a relevância social usando uma escala logarítmica com base em seguidores:
   $$\text{Score} = \min(30, \text{round}(\log_{10}(\text{seguidores} + 1) \times 10))$$
   - *Exemplo*: 0 segs = 0 pts \| 9 segs = 10 pts \| 99 segs = 20 pts \| 999+ segs = 30 pts.
2. **Entrega Open Source (Até 30 pontos)**: Mede o volume de produção do desenvolvedor no GitHub de forma linear sobre repositórios públicos, limitados a 60:
   $$\text{Score} = \min(30, \text{round}((\min(\text{repositórios}, 60) / 60) \times 30))$$
   - *Exemplo*: 10 repos = 5 pts \| 30 repos = 15 pts \| 60+ repos = 30 pts.
3. **Completude do Perfil (Até 20 pontos)**: Pontua a qualidade de preenchimento dos dados do perfil. Concede +4 pontos para cada um dos seguintes campos ativos: `name`, `bio`, `company`, `location` e `blog`.
4. **Contato e Confiança (Até 20 pontos)**: Pontua a facilidade de contatar o profissional. Concede +5 pontos para cada um dos campos: `company`, `blog` e `email` preenchidos. Soma +5 pontos adicionais se houver um link de perfil ativo (`html_url`).

### Rótulos de Classificação
- **Elite**: Score $\ge$ 85
- **Forte**: Score entre 70 e 84
- **Promissor**: Score entre 55 e 69
- **Em observação**: Score $<$ 55

---

## 🧪 Rodando os Testes Automatizados

A suíte de testes do projeto foi construída com **Pest PHP** e cobre tanto o fluxo de interface (Livewire) quanto o cálculo preciso da fórmula de score (testes unitários).

Para rodar todos os testes no container:
```bash
./vendor/bin/sail artisan test --compact
```

---

## 🛡️ Controle de Acesso e Gestão de Equipe (RBAC)

O acesso à listagem e ao painel estratégico de desenvolvedores é estritamente controlado para garantir a segurança dos dados e a gestão de recursos da API:
1. **Primeiro Acesso**: O primeiro usuário que se registrar na rota `/register` é promovido automaticamente ao papel de **CTO (Administrador)**.
2. **Novos Registros**: Todos os usuários registrados posteriormente via formulário público recebem a permissão de **Recrutador** e nascem com o status de **Não Autorizado (`is_authorized = false`)**.
3. **Página de Pendência**: Ao tentar acessar qualquer área restrita, um Recrutador desautorizado é redirecionado automaticamente para a página amigável de **Acesso Pendente (`/waiting-authorization`)**.
4. **Gerenciamento Interno**: O CTO possui uma aba dedicada chamada **"Gerenciar Usuários"** no painel principal, onde pode:
   - Visualizar toda a equipe de recrutadores cadastrada no sistema.
   - Autorizar ou revogar (suspender/reativar) o acesso de qualquer usuário a qualquer momento.
   - Alterar o papel de qualquer colaborador (promover a CTO ou rebaixar a Recrutador).
   - Cadastrar novos usuários diretamente do painel fornecendo nome, e-mail e senha inicial temporária.

---

## ☁️ Deploy em Produção (Render)

A aplicação foi implantada no **Render** (Web Service + Banco de Dados PostgreSQL Gerenciado) utilizando a seguinte configuração:

### Passos de Configuração do Deploy no Render:
1. **Criação do Banco de Dados**: Criada uma instância do PostgreSQL no Render.
2. **Criação do Web Service**:
   - **Environment**: Docker. O Render lê a imagem Docker do projeto ou constrói via buildpack PHP.
   - **Environment Variables**:
     - `APP_ENV=production`
     - `APP_DEBUG=false`
     - `APP_KEY=base64:...` (chave de produção única)
     - `DB_CONNECTION=pgsql`
     - `DB_HOST=dpg-xxx-a.render.com` (host do banco do Render)
     - `DB_PORT=5432`
     - `DB_DATABASE=dev_leens_db`
     - `DB_USERNAME=dev_leens_user`
     - `DB_PASSWORD=sua_senha_aqui`
     - `GITHUB_TOKEN=seu_github_token`
3. **Comandos de Build & Start**:
   - O Render executa a inicialização do container.
   - No deploy inicial, a migração foi disparada no console: `php artisan migrate --force` e o seed das contas base de teste: `php artisan db:seed --force`.
