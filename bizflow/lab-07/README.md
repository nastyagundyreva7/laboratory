# Лабораторная работа №7 — сервисы и Dependency Injection

Отдельный модуль BizFlow на Symfony 7.4, созданный на основе структуры и Security-модуля лабораторной №6. Предыдущие лабораторные не изменяются.

## Реализовано
- PricingService, OrderService, DashboardService, OrderNumberGenerator.
- DiscountPolicyInterface и политики Regular (5%), Volume (10% от 10 позиций), VIP (15%).
- Выбор максимальной применимой скидки, ограничение business.max_discount = 30%.
- OrderStatus и централизованные разрешенные переходы.
- Constructor injection, autowiring, tagged iterator.
- Явная настройка PricingService в config/services.yaml.
- Контроллер заказов делегирует смену статуса и удаление OrderService.
- Unit-тесты скидок, расчета, округления, переходов статусов и генератора.

## Запуск
Требуются PHP 8.2+, Composer 2 и PDO SQLite (либо настроенная Doctrine БД).

```bash
composer validate
composer install
cp .env.example .env
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:schema:update --force
php bin/console app:create-demo-users
php bin/console about
php bin/console lint:yaml config
php bin/console lint:twig templates
php bin/console debug:container
php bin/console debug:container PricingService
php bin/phpunit
php -S 127.0.0.1:8000 -t public
```

Откройте /login, затем /dashboard и /orders. Пароль демопользователей ChangeMe123! предназначен только для локального учебного запуска.

## Архитектурные решения
Контроллер отвечает за HTTP и авторизацию, сервисы — за бизнес-правила и сохранение. Политики скидок реализуют единый контракт и подключаются контейнером по тегу app.discount_policy. PricingService выбирает максимальную применимую скидку, не складывает политики и ограничивает ее конфигурационным пределом. Денежные суммы рассчитываются целыми числами в копейках, float не используется. OrderService — единственная точка изменения статуса заказа.

## Проверки
Команды Symfony/PHPUnit не исполнялись в GitHub API-среде. После установки зависимостей выполните их локально; фактический вывод контейнера сохраните в docs/lab07-container.txt.
