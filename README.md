# Как запустить проект

```bash
cp .env.review .env
alias sail='sh $([ -f sail ] && echo sail || echo vendor/bin/sail)'
sail up -d
sail composer install
sail npm install
sail npm run build
sail artisan migrate
sail artisan db:seed
```

[проект](http://127.0.0.1/login)

## Тестовые пользователи

- email - dispatcher@example.com, password - password
- email - master@example.com, password - password
- email - master2@example.com, password - password

## Как проверить “гонку”

### Using a Small Script

Create a PHP script `test_concurrent.php` in the project root: