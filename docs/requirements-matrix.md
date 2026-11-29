# Матрица требований 12 лабораторных

| Работа | Реализация в проекте | Проверка/статус |
|---|---|---|
| 01 | Чистый PHP, Composer PSR-4, HTTP front controller, доменные классы, расчёт RDC | PHPUnit подготовлен; запуск после composer install |
| 02 | MySQL DDL, FK, PDO, MySQLi, repository interface, seeds | SQL scripts; требуется локальная MySQL |
| 03 | PHP basics sandbox, Symfony 7.4, controllers, routes attributes/YAML/PHP | Symfony CLI checks после установки vendor |
| 04 | HTML/CSS sandbox, Twig base/inheritance, StudentType, validation, CSRF | lint:twig/YAML и функциональные тесты |
| 05 | Doctrine entities, repositories, migration, fixtures, wallet aggregation | schema validate и migration на чистой БД |
| 06 | Security, password hashing, roles, session, CSRF | access matrix tests требуется расширить |
| 07 | DI services, coin calculator, wallet service, profitability | Unit tests добавлены |
| 08 | FOSRestBundle, JSON API, Nelmio OpenAPI config | 8 API сценариев + 20 negative route tests; расширить авторизованные CRUD сценарии |
| 09 | JS file preview, Flysystem, server MIME/size/dimensions/SHA-256 | thumbnail 400×400, MIME/size/dimensions, CSRF delete; требуется ручная проверка |
| 10 | AJAX/fetch, DOM, JSON API | ручная проверка в браузере |
| 11 | Nginx, deploy scripts, health, rollback, checklist | целевой deploy не запускался |
| 12 | единый RUDCOIN MVP, security/QA/DevOps review | 18 unit + 25 integration + 29 functional/API тестов подготовлены; composer check и DB-прогон требуют локального запуска |

**Честный статус:** исходный код и документация собраны; автоматические Symfony-команды и PHPUnit не могут считаться пройденными без установки Composer-зависимостей и запуска с MySQL.
