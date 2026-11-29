# Перенос предметной области с сайта RUDCOIN

Источник сценариев: публичный репозиторий `nastyagundyreva7/rudcoins` (исходные `app.js`, `db-client.js`, `events.json`, `index.html`, `style.css`). Репозиторий сайта и его GitHub Pages не изменяются.

| Исходный сценарий/данные | PHP/MySQL модель | Поведение |
|---|---|---|
| `rud_register`: email `@rudn.ru`, ФИО, группа, пароль | `User` + `RegistrationController` | Пароль хешируется Symfony PasswordHasher, роль по умолчанию ROLE_USER |
| `rud_login`, `rud_restore`, `rud_logout` | Symfony Security firewall/session | Вход, сессия и выход через Symfony |
| `events` / `events.json` | `Event` | Категория, тема, дата, базовая награда |
| `rud_register_event` | `Registration` | Уникальная регистрация студента на мероприятие |
| `confirm_event_attendance` | `EventController::confirm` + `WalletService` | Менеджер подтверждает посещение; операция начисления фиксируется в кошельке |
| `rud_wallet` | `WalletTransactionRepository` | Баланс = сумма целочисленных операций; история отдельно |
| `request_redemption` | `Privilege`, `Redemption`, `WalletService::spend` | Проверка баланса и списание в рамках транзакции |
| `rud_admin_list_students`, `rud_admin_delete_student` | `StudentController`, `AdminController` | Список, поиск, сортировка, удаление с CSRF |
| Привилегии Vibes 100, футболка РУДН 200, карта 70, блокнот 35 | `Privilege` | Те же названия и стоимости из исходного интерфейса |
| `app.js`/`db-client.js` Supabase client | Doctrine ORM + MySQL | PHP-версия не зависит от Supabase и не переносит ключ Supabase в серверный проект |

## Категории и демонстрационные мероприятия

В фикстурах отражены названия и категории из исходного `events.json`: «Забег Дружбы», «День программиста», «Велозаезд», «Универсиада РУДН-ОН», «ВШУ: формула твоей карьеры», «День рождения кафедры ЦМ», научно-образовательные и профессиональные мастер-классы, «Цифровизация университета». Даты оставлены в демонстрационных данных; для реального использования каталог следует актуализировать.

## Отличия переноса

- Supabase Auth/RPC заменены на Symfony Security, сущности и сервисы.
- Клиентский publishable key исходного сайта не используется в новом проекте; service-role секреты не копируются.
- Баланс не хранится редактируемым числом: он вычисляется по журналу операций, что сохраняет историю начислений и списаний.
- Подтверждение участия отделено от регистрации, чтобы монеты начислялись после проверки посещения.
