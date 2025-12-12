# Requirements Management and Project Tracking

Symfony application for requirements management and project tracking. Manage projects, their requirements (functional and non-functional), milestones and tasks with an email notification system.

## Requirements

- PHP >= 8.2
- Composer
- PostgreSQL 16 (or any other database supported by Doctrine)
- Symfony CLI (recommended)

## Installation

### 1. Clone the project

```bash
git clone <repository-url>
cd Symfony_Project_Esimed
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure environment

Copy the `.env` file to `.env.local` and configure the variables:

```bash
cp .env .env.local
```

Edit `.env.local` with your settings:

```dotenv
# Database
DATABASE_URL="postgresql://user:password@127.0.0.1:5432/database_name?serverVersion=16&charset=utf8"

# Mailer (optional, for notifications)
MAILER_DSN=smtp://localhost:1025
MAILER_SENDER=noreply@example.com

# Application secret
APP_SECRET=your_secret_here
```

### 4. Create the database

```bash
php bin/console doctrine:database:create
```

### 5. Run migrations

```bash
php bin/console doctrine:migrations:migrate
```

### 6. Load fixtures (test data)

```bash
php bin/console doctrine:fixtures:load
```

## Start the server

### With Symfony CLI (recommended)

```bash
symfony server:start
```

The application will be available at `https://127.0.0.1:8000`

### With PHP built-in server

```bash
php -S 127.0.0.1:8000 -t public
```

## Create a user

Users are created via a console command:

```bash
# Interactive mode (all information will be prompted)
php bin/console app:create-user

# With arguments
php bin/console app:create-user --email=user@example.com --firstName=John --lastName=Doe --password=password
```

## Run tests

### Create the test database

```bash
php bin/console doctrine:database:create --env=test
php bin/console doctrine:migrations:migrate --env=test
php bin/console doctrine:fixtures:load --env=test
```

### Run all tests

```bash
php bin/phpunit
```

### Run a specific test group

```bash
#Full tests
php bin/phpunit tests

# Controller tests
php bin/phpunit tests/Controller/

# API tests
php bin/phpunit tests/Api/

# Service tests
php bin/phpunit tests/Service/

# Form tests
php bin/phpunit tests/Form/
```

## Project structure

```
src/
├── Command/           # Console commands (user creation)
├── Controller/        # Web controllers
├── Entity/            # Doctrine entities (User, Project, Requirement, Milestone, Task)
├── Enum/              # Enumerations (TaskStatus, RequirementType, RequirementCategory)
├── EventSubscriber/   # Subscribers (task workflow, notifications)
├── Factory/           # Foundry factories for tests
├── Form/              # Form types
├── Repository/        # Doctrine repositories
├── Service/           # Business services (calculations, notifications)
└── Twig/              # Twig extensions
```

## REST API

The API is available at `/api`. Swagger documentation is available at `/api/docs`.

### Main endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/projects` | List of projects |
| GET | `/api/projects/{id}` | Project details |
| GET | `/api/projects/{id}/requirements` | Project requirements |
| GET | `/api/requirements/{id}` | Requirement details |
| GET | `/api/projects/{id}/milestones` | Project milestones |
| GET | `/api/milestones/{id}` | Milestone details |
| GET | `/api/milestones/{id}/tasks` | Milestone tasks |
| GET | `/api/tasks/{id}` | Task details |
| POST | `/api/tasks/{id}/start` | Start a task |
| POST | `/api/tasks/{id}/complete` | Complete a task |

## Features

- **Project management**: Full CRUD with responsible person
- **Requirements management**: Functional and non-functional (data, performance, UI, quality, services)
- **Milestone management**: Planned and actual dates, automatic progress calculation
- **Task management**: Workflow (pending → in_progress → completed), task dependencies
- **Dashboard**: Project progress, coverage rate, monthly planning
- **Email notifications**: Assignment and completion of projects/milestones/tasks
- **REST API**: Programmatic access to data and actions
- **Translation**: Interface available in French and English

## Test user

After loading fixtures, a test user is available:

- **Email**: `pierre.dupont@example.com`
- **Password**: `password`

## License

Proprietary
