# Fone Ninja Teste

Sistema de controle de estoque, compras e vendas.

## Stack

- **Backend:** Laravel 13 (PHP 8.3+), API REST
- **Frontend:** Vue 3
- **Banco de dados:** MySQL 8.4

## Estrutura do projeto

```
.
├── backend/    # API Laravel
├── frontend/   # SPA Vue 3
└── docker-compose.yml
```

## Como rodar o projeto (primeira vez)

Pré-requisito: Docker e Docker Compose instalados.

```bash
git clone <url-do-repositorio>
cd fone-ninja-teste
docker compose up -d --build
```

Só isso. Não é preciso rodar `composer install`, `npm install` ou migration manualmente — tudo acontece dentro dos containers:

- O MySQL sobe com o banco `fone_ninja` já criado (variáveis de ambiente no `docker-compose.yml`).
- O container do backend só inicia depois que o MySQL fica saudável (`healthcheck`).
- Ao iniciar, o backend roda `php artisan migrate --force` automaticamente e só então sobe o servidor.
- O frontend é buildado e servido via Nginx.

Depois do `up`, a aplicação estará disponível em:

| Serviço  | URL                    |
| -------- | ---------------------- |
| frontend | http://localhost:5173  |
| backend  | http://localhost:8000  |
| mysql    | localhost:3306         |

Para acompanhar os logs: `docker compose logs -f backend` (ou `frontend`).

Para rodar migrations manualmente (ex.: depois de criar uma nova migration sem reiniciar o container):

```bash
docker compose exec backend php artisan migrate
```

Para resetar o banco do zero (apaga todos os dados):

```bash
docker compose exec backend php artisan migrate:fresh
```

## Rodando localmente (sem Docker)

### Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

### Frontend

```bash
cd frontend
npm install
npm run dev
```

Por padrão o frontend espera a API em `http://localhost:8000/api`. Para apontar para outra URL, defina `VITE_API_URL` em um arquivo `.env` no diretório `frontend/`.

## Testes

### Backend

```bash
cd backend
php artisan test
```

### Frontend

```bash
cd frontend
npm run test
```

## Lint e formatação

### Backend (Laravel Pint)

```bash
cd backend
./vendor/bin/pint
```

### Frontend (ESLint + Prettier)

```bash
cd frontend
npm run lint
npm run format
```

## Funcionalidades

- Cadastro e exclusão (lógica) de produtos
- Registro de compras, com atualização automática de custo médio e estoque
- Registro de vendas, com validação de estoque disponível e cálculo de lucro
- Cancelamento de vendas, com estorno de estoque
- Histórico de compras e vendas
