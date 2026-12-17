# 🦁 ZooSystem Management

Sistema completo de gerenciamento de zoológico desenvolvido com **Laravel 13**, **PHP 8.4**, **PostgreSQL 16**, **Redis 7**, **Vite** e **Docker**. Construído originalmente sob o rigor técnico do **Módulo B (Tecnologias Web)** da seletiva estadual **São Paulo Skills (SENAI/FIESP)**, o projeto entrega um painel administrativo restrito com controle de inatividade, gestão de espécies/mídias e uma **API RESTful pública** paginada para portais de turismo.

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-4169E1?style=flat-square&logo=postgresql&logoColor=white)
![Redis](https://img.shields.io/badge/Redis-7-DC382D?style=flat-square&logo=redis&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=flat-square&logo=docker&logoColor=white)
![PestPHP](https://img.shields.io/badge/Tests-10%20passed%20(36%20assertions)-16A34A?style=flat-square)

---

## 🎯 Critérios da seletiva São Paulo Skills

A prova da **Seletiva Estadual São Paulo Skills (Modalidade Tecnologias Web — SENAI/FIESP)** exige entregas de nível de produção sob alta pressão e critérios objetivos de avaliação, totalizando **50 pontos** distribuídos em:

| Subcritério | Pontuação |
| :--- | :---: |
| Gerenciamento dos animais | 17.25 |
| Acesso ao painel administrativo | 7.00 |
| Cadastro de usuário | 6.50 |
| Visualização e filtro de dados | 5.00 |
| Acesso público (API REST) | 4.75 |
| Busca dos animais (API REST) | 4.00 |
| Banco de dados | 3.00 |
| Configuração do projeto | 2.50 |

O sistema também respeita integralmente a estrutura relacional fornecida pelo script SQL original (`public/script.sql`), sem alterar as tabelas de domínio existentes.

---

## ✨ Funcionalidades

### 🔐 Gerenciamento de Usuários e Autenticação
* **Página Inicial:** Apresentação com acesso rápido aos fluxos de login (*Acessar*) e cadastro (*Cadastrar*).
* **Cadastro (`/register`):** Validação *server-side* completa (nome até 100 caracteres, e-mail válido e único até 50 caracteres, senha mascarada com botão de visualização e confirmação de senha de até 16 caracteres) e criptografia segura no banco.
* **Login (`/login`):** Autenticação protegida por sessão com redirecionamento automático para o painel quando já autenticado.
* **Controle de Inatividade:** Monitoramento no cliente com disparo automático de modal (*"Você ainda está por aí?"*) após 1 minuto sem atividade, exibindo timer regressivo de 10 segundos para confirmar permanência ou encerrar a sessão com segurança.

### 🐾 Painel Administrativo (`/animals`)
* **Listagem e Ordenação:** Exibição tabular com nome, nome científico, visitas, categoria, status de operação e risco de extinção — ordenada por status (*Em exposição*, *Fora de exibição*, *Em adaptação*) e ordem alfabética.
* **Legenda Visual de Risco:** Cores distintas para *Criticamente em perigo* (`CR` - vermelho), *Em perigo* (`EN` - laranja), *Vulnerável* (`VU` - amarelo) e *Seguro* (`LC` - verde).
* **Filtros Dinâmicos:** Pesquisa combinada por nome/nome científico, categoria, risco de extinção e status de operação.
* **Cadastro (`/animals/new`) e Edição (`/animals/edit/{id}`):**
  * Selects populados diretamente do banco de dados.
  * Upload de até 5 imagens por animal organizadas por *slug* (`animals/{nome-do-animal}/`).
  * Remoção seletiva e adição de novas fotos na edição utilizando UUIDs para evitar colisão de nomes.
  * Edição restrita aos campos permitidos pelas regras de negócio (descrição, tamanho, peso, status e imagens).
* **Visualização em Modal:** Carrossel de fotos com incremento automático no contador de visitas (`+1`).
* **Remoção Segura (Arquivamento):** Exige confirmação, registra o animal em `excluded_animals`, altera o status para fora de exibição e move os arquivos físicos para `animals/excluded_animals/{slug}`.

### 🌐 API RESTful Pública
* **Listagem Paginada (`GET /animals.json`):**
  * Exclui automaticamente animais *Fora de exibição*.
  * Suporta ordenação por visitas (`sort_by=asc|desc`) e filtros por `min_size`, `max_size`, `min_weight`, `max_weight`, `category_id` e acrônimo de risco (`risk=CR|EN|VU|LC`).
  * Retorna payload padronizado com `data` e `pagination`.
* **Busca por Nome Comum (`GET /animals.json/{nome-comum}`):**
  * Retorna detalhes completos, medidas, classificação alimentar, risco de extinção e URLs das imagens (`pictures`).
  * Incrementa automaticamente o contador de visitas.
  * Adiciona o campo `notice` (`"Este animal está criticamente ameaçado de extinção"`) para espécies em risco crítico (`CR`).

---

## 🛠️ Stack e Arquitetura Docker

O ambiente é **100% dockerizado** com separação de responsabilidades entre contêineres e isolamento de volumes nomeados (`vendor_data`, `node_modules_data` e `pgsql_data`) para alta performance no Windows/Linux:

| Serviço | Imagem / Runtime | Responsabilidade | Porta (Host) |
| :--- | :--- | :--- | :---: |
| **`app`** | `PHP 8.4 FPM` + OPcache + PCov | Executa Laravel 13, Artisan, Composer e testes PestPHP | Interna (`9000`) |
| **`nginx`** | `nginx:1.27-alpine` | Servidor web, arquivos estáticos e proxy FastCGI | `8000` |
| **`node`** | `node:22-slim` (glibc) | Compilação de assets (Vite/SASS) e Hot-Reload (HMR) | `5173` |
| **`pgsql`** | `postgres:16-alpine` | Bancos `zoosystem` (dev) e `zoosystem_testing` (testes) | `5433` |
| **`redis`** | `redis:7-alpine` | Cache, sessões e filas em memória | Interna (`6379`) |

---

## 🚀 Passo a Passo para Inicialização

### Pré-requisitos
* **Docker** e **Docker Compose** instalados.
* **Git** para clonar o repositório.

### 1. Clone o repositório
```bash
git clone https://github.com/SEU_USUARIO/ZooSystem-Management_SP-Skills.git
cd ZooSystem-Management_SP-Skills
```

### 2. Configure as variáveis de ambiente
Crie o arquivo `.env` a partir do exemplo:
```bash
cp .env.example .env
```
Certifique-se de que as variáveis abaixo estejam configuradas corretamente no `.env`:
```env
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=pgsql
DB_PORT=5432
DB_DATABASE=zoosystem
DB_USERNAME=laravel
DB_PASSWORD=secret
```

### 3. Suba os contêineres e construa as imagens
```bash
docker compose up -d --build
```
> Na primeira subida, o script `docker/pgsql/init-db.sh` importa automaticamente `public/script.sql`, criando as tabelas de domínio e os bancos `zoosystem` e `zoosystem_testing`.

### 4. Instale as dependências PHP e gere a chave da aplicação
```bash
docker compose exec app composer install
docker compose exec app php artisan key:generate
```

### 5. Execute as migrations do Laravel
```bash
docker compose exec app php artisan migrate
```

### 6. Configure o symlink de storage e as permissões de upload
```bash
docker compose exec app rm -rf public/storage
docker compose exec app php artisan storage:link
docker compose exec -u root app chown -R laravel:www-data storage bootstrap/cache
docker compose exec -u root app chmod -R 775 storage bootstrap/cache
```

### 7. Gere o build dos assets front-end (Vite)
```bash
docker compose exec node npm run build
```

### 8. Limpe o cache de configuração (opcional, recomendado)
```bash
docker compose exec app php artisan config:clear
```

### 9. Acesse a aplicação
* **Sistema Web:** [http://localhost:8000](http://localhost:8000)
* **Vite Dev Server (HMR):** `http://localhost:5173`
* **PostgreSQL (clientes externos):** Host `127.0.0.1` | Porta `5433` | Banco `zoosystem` | Usuário `laravel` | Senha `secret`

---

## 🧪 Testes Automatizados (PestPHP)

O projeto conta com suíte de testes de arquitetura e fluxos críticos de autenticação executada sobre o banco isolado **`zoosystem_testing`**:

```bash
docker compose exec app php artisan test
```

### Resultado Atual
```text
   PASS  Tests\Feature\Auth\LoginTest
  ✓ renders the login view for unauthenticated users                             1.51s
  ✓ redirects authenticated users to the dashboard page                          0.25s
  ✓ authenticates user and redirects to dashboard page with valid credentials    0.22s
  ✓ fails authentication with invalid credentials and shows error message        0.41s
  ✓ validates required fields for email and password with dataset "missing emai… 0.22s
  ✓ validates required fields for email and password with dataset "missing pass… 0.20s

   PASS  Tests\Feature\Auth\RegisterTest
  ✓ renders the registration view for unauthenticated users                      0.28s
  ✓ creates a new user and redirects to login with success message               0.24s

   PASS  Tests\Feature\SystemArchitectureTest
  ✓ ensures that environment variables and database connections are isolated     0.17s
  ✓ renders the landing page with the fundamental navigation elements            0.25s

  Tests:    10 passed (36 assertions)
  Duration: 4.05s
```

*(Para gerar relatório de cobertura de código com a extensão PCov já pré-instalada: `docker compose exec app ./vendor/bin/pest --coverage`)*

---

## 👨‍💻 Autor

Desenvolvido por **Kauã Andrade Silva** — Desenvolvedor Full Stack Web | Técnico em Desenvolvimento de Sistemas (SENAI São Paulo) .
