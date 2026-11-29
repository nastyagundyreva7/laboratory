# Лабораторная №6 — безопасность RUD COIN

Самостоятельный модуль Symfony 7.4 в предметной области RUD COIN. Старые лабораторные не перезаписываются.

## Реализовано
- User: id, уникальный email, хеш пароля, roles, fullName, active, createdAt.
- Вход через authenticator, выход через firewall; регистрация с CSRF.
- Иерархия ROLE_ADMIN > ROLE_MANAGER > ROLE_SALES > ROLE_USER.
- access_control и SalesOrderVoter: VIEW, EDIT, CHANGE_STATUS, DELETE.
- /profile хранит dashboard_period и order_filter в Symfony Session; пароль в Session не записывается.
- CSRF для удаления заказа.
- Модель угроз по восьми категориям находится в docs/threat-model.md.

## Запуск
PHP 8.2+, Composer 2, PDO SQLite:
1. Скопируйте .env.example в .env и задайте APP_SECRET.
2. composer install
3. php bin/console doctrine:database:create --if-not-exists
4. php bin/console doctrine:schema:update --force (только для учебной БД)
5. php bin/console app:create-demo-users — создать учётные записи для USER, SALES, MANAGER и ADMIN (пароль ChangeMe123!; смените его после входа)
6. php bin/console debug:config security
7. php bin/phpunit
8. php -S 127.0.0.1:8000 -t public

Публичная регистрация выдаёт только ROLE_USER. Привилегированные роли назначаются доверенным администратором. Для production используйте миграции вместо schema:update и настройте HTTPS/CSP. Команды Symfony/PHPUnit нужно выполнить локально: они не запускались в GitHub API-среде.