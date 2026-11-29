# RUDCOIN — 12 лабораторных работ

Единый сквозной проект по методичке. Предметная область — цифровая экосистема РУДН: студент регистрируется на мероприятие, после подтверждения посещения получает RUDCOIN, видит баланс и историю, затем обменивает монеты на университетские привилегии. Исходный сайт `nastyagundyreva7/rudcoins` и GitHub Pages не изменяются.

## Состав проекта

- `plain-php/` — лабораторные 1–2: PHP, Composer PSR-4, front controller, MySQL, PDO и MySQLi.
- `sandbox/` — вводные практикумы PHP, HTML/CSS и JavaScript.
- `app/` — единое Symfony 7.4 приложение, развиваемое в лабораторных 3–12.
- `docs/ai/` — отдельный журнал по каждой лабораторной и финальное ревью.
- `docs/source-mapping.md` — перенос сценариев с исходного RUDCOIN на MySQL/Symfony.
- `docs/security/`, `docs/deployment/`, `deploy/` — threat model, production checklist, Nginx и rollback.

## Требования

PHP 8.4+, Composer 2, MySQL 8, Git; расширения PHP: `pdo_mysql`, `mysqli`, `intl`, `mbstring`, `fileinfo`, `gd`. Symfony CLI не обязателен: для локальной демонстрации используется встроенный PHP server.

## Первый запуск на Windows

1. Установить/запустить MySQL 8.
2. Открыть PowerShell в распакованной папке и выполнить один раз `./setup.ps1`. Скрипт спросит имя пользователя и пароль MySQL, установит Composer-зависимости, создаст основную и тестовую БД (`rudcoin`, `rudcoin_test`), выполнит миграции и загрузит демонстрационные данные в основную БД.
3. Запустить `START-RUDCOIN.bat` или `./run-lab.ps1 -Lab 12`.
4. Открыть `http://127.0.0.1:8000`.

Демо-аккаунты локальной фикстуры:
- `student@rudn.ru` / `Student123!`
- `manager@rudn.ru` / `Manager123!`
- `sales@rudn.ru` / `Sales123!`
- `admin@rudn.ru` / `Admin123!`

Фикстуры предназначены только для локальной демонстрации; не использовать эти пароли в production. При повторном `doctrine:fixtures:load` тестовая БД очищается и наполняется заново.

## Запуск отдельной лабораторной

`./run-lab.ps1 -Lab 01` … `./run-lab.ps1 -Lab 12`. При наличии локальной Git-истории скрипт переключается на соответствующий тег. Лабораторные 1–2 запускаются на `http://127.0.0.1:8080`, Symfony-версия — на `http://127.0.0.1:8000`.

## Проверки методички

После `setup.ps1` отдельная тестовая БД `rudcoin_test` готова для Doctrine integration tests. В `app/`:

```powershell
composer validate
composer audit
php bin/console about
php bin/console lint:yaml config
php bin/console lint:twig templates
php bin/console doctrine:schema:validate
php bin/console debug:router
php bin/phpunit
composer check
```

В `plain-php/`: `composer validate`, `php -l public/index.php`, `vendor/bin/phpunit`. Текущий набор Symfony-тестов: 18 unit, 25 integration/domain и 29 functional/API; integration suite использует `rudcoin_test`.

**Честный статус:** PHP-файлы прошли синтаксическую проверку `php -l`, Composer JSON и YAML-конфигурации проверены на корректный формат. В среде сборки Composer и MySQL отсутствовали, поэтому Symfony-команды, `composer audit`, миграции и PHPUnit здесь не запускались. Не считать их пройденными до выполнения на локальной машине.

## GitHub

Целевой репозиторий — `nastyagundyreva7/laboratory`, исходный сайт `nastyagundyreva7/rudcoins` не трогать. Скрипт `publish-to-github.ps1` отправляет текущую ветку в отдельную ветку `rudcoins-labs` и публикует теги `lab-01`…`lab-12`. Для push потребуется авторизация GitHub на компьютере (Git Credential Manager).

GitHub Pages не исполняет PHP. PHP-приложение хранится в GitHub, но запускается локальным PHP-сервером или на PHP-хостинге.
