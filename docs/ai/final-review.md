# Финальное ревью RUDCOIN

## Использованные роли
Product Analyst; Software Architect; Backend Developer; Database Engineer; QA Engineer; Security Engineer; DevOps Engineer; Code Reviewer. Роли использованы как структура документированного ревью и checklist; автономное выполнение внешних агентов не заявляется.

## Основные риски, выявленные при статическом просмотре
- Нужна проверка всех Symfony-конфигураций после `composer install` на реальном окружении.
- В проект добавлены 18 unit, 25 integration/domain и 29 functional/API тестов; API сценарии авторизованного CRUD всё ещё можно расширять.
- Генерацию thumbnails и удаление физического файла Media необходимо завершить/проверить перед сдачей.
- Проверить транзакционные границы начисления и списания на MySQL; `WalletService` вызывается внутри Doctrine transaction при redemption.
- Демо-пароли допустимы только в локальной фикстуре и не должны использоваться в production.

## Исправления, включённые в проект
- Секреты и локальные файлы исключены через `.gitignore`; `.env` не содержит production credentials.
- Используются prepared statements в PDO/MySQLi, CSRF для HTML POST, password hasher, role hierarchy, whitelist сортировки, random storage key и серверная MIME-проверка.
- Деньги и RUDCOIN хранятся целыми числами; история кошелька — отдельными операциями.

## Отклонённые решения
- Не переносить Supabase publishable key и не подключать PHP напрямую к исходной Supabase БД.
- Не менять публичный GitHub Pages репозиторий `rudcoins`.
- Не заменять RUDCOIN предметной областью клиентов/заказов BizFlow.

## Результат composer check
Не запускался в текущей среде: Composer, vendor dependencies и MySQL отсутствуют. Не отмечать как пройденный до запуска на машине студента.
