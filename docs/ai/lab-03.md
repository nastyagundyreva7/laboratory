# AI log — лабораторная работа 3

**Фокус:** PHP 8, песочница `sandbox/php-basics`, Symfony 7.4, HTTP и маршрутизация. В Symfony заданы контроллеры главной страницы, здоровья, кабинета, кошелька и API; маршруты объявляются преимущественно PHP Attributes. Дополнительно присутствуют YAML-маршрут `/about` и PHP-конфигурация `/api/info`.

**Проверка:** после `composer install` выполнить `php bin/console about`, `debug:router`, `lint:yaml config`, `php bin/phpunit`. Маршрут health возвращает JSON; неизвестный URL обрабатывается Symfony как 404. Запуск здесь не подтверждён — `vendor/` не входит в архив.
