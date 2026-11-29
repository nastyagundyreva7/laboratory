# AI log — лабораторная работа 2

**Фокус:** MySQL, DDL/DML, связи, CRUD, prepared statements, PDO и MySQLi. Схема адаптирована к `students`, `events`, `registrations`, `wallet_transactions`, `privileges`, `redemptions`; начисление привязано к студенту и основанию. Суммы RUDCOIN — целые числа. `StudentRepositoryInterface` имеет PDO и MySQLi реализации.

**Безопасность:** параметры передаются отдельно от SQL; исключения БД не должны показывать DSN/пароль. Создание регистрации и начисления выполняется транзакционно на Symfony-этапе. SQL seed содержит только тестовые записи; реальные пароли/ключи в Git не помещаются.

**Проверка:** `composer validate`, PHPUnit, запуск `database/migrations/001_schema.sql` и `database/seeds/001_demo_data.sql` в локальной MySQL. Выполнение БД не подтверждено в текущей среде.

**ИИ-архитектор:** «Спроектируй нормализованную MySQL-схему RUDCOIN с FK, уникальной регистрацией студента на мероприятие, индексами истории кошелька и транзакциями начисления/списания».

**ИИ-security:** «Проверь PDO/MySQLi prepared statements, SQL injection, утечки credentials, rollback и обработку ошибок. Предложи патч и негативные тесты».
