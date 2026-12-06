# Лабораторная работа №6 — безопасность RUD COIN

Исходники добавлены в rudcoin/lab-06/ как отдельный Symfony 7.4 модуль. Предыдущие лабораторные не перезаписывались.

- [x] User: id, unique email, hashed password, roles, fullName, active, createdAt.
- [x] Регистрация с CSRF, вход через authenticator, выход через firewall.
- [x] Иерархия ролей и access_control.
- [x] SalesOrderVoter: VIEW, EDIT, CHANGE_STATUS, DELETE.
- [x] /profile и сессионные настройки периода/фильтра.
- [x] CSRF для удаления заказа.
- [x] Модель угроз по восьми категориям.
- [x] Unit-тесты voter.

Локальные проверки после composer install и настройки БД:
php bin/console debug:config security
php bin/phpunit

Важно: команды Symfony и PHPUnit не запускались в GitHub API-среде. Перед сдачей выполните их локально и зафиксируйте фактический результат.
