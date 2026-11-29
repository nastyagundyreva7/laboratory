# Threat model RUDCOIN

| Актив | Угроза и сценарий | Защитный механизм | Проверка |
|---|---|---|---|
| Данные пользователей | SQL injection через email/search | Doctrine parameters, PDO/MySQLi prepared statements | Строка `' OR 1=1 --` не меняет структуру запроса |
| Сессия студента | Кража/фиксация сессии | Symfony Session, secure cookie в HTTPS, logout | Проверить cookie flags и инвалидировать сессию при выходе |
| Формы регистрации/обмена | CSRF заставляет браузер отправить POST | CSRF token на HTML и API write methods | Отправить запрос без токена — 403 |
| Контент мероприятий | XSS в названии/описании | Twig autoescape, `textContent`, запрет `|raw` | Строка `<script>` отображается текстом |
| Кошелёк | Broken access control / IDOR | `IsGranted`, `RegistrationVoter`, текущий User из сессии | Студент не может прочитать чужой кошелёк/регистрацию |
| Пароли | Credential leakage | PasswordHasher, хеш в БД, `.env.local` вне Git | Проверить, что пароль не совпадает с сохранённым значением |
| Изображения | Поддельный MIME, double extension, PHP upload | finfo MIME, JPEG/PNG/WebP allowlist, UUID storage key, приватный `var/storage` | Переименованный PHP/HTML в `.jpg` отклоняется |
| Файловая система | Path traversal и удаление чужого файла | Никогда не использовать клиентское имя как путь; доступ manager + CSRF | `../x.php` не влияет на storage key |
| Ошибки приложения | Утечка DSN, stack trace, абсолютных путей | Общие JSON ошибки, серверный лог | В production response нет stack trace/credentials |
| Начисления | Повторное начисление за посещение | Уникальная регистрация, статусный переход, voter, транзакция | Повторное подтверждение возвращает 409 |

## Остаточные риски перед production

- Провести реальный security test на production-подобном окружении и проверить session cookie только через HTTPS.
- Ввести rate limiting на login/register и audit log для начислений.
- Для конкурентных списаний добавить блокировку строки кошелька/транзакционный контроль баланса.
- Установить Nginx deny rules для media storage и проверить, что загруженные файлы не исполняются.
