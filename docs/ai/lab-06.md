# AI log — лабораторная работа 6

**Фокус:** аутентификация, авторизация, роли, сессии и безопасность. User реализует Symfony UserInterface и PasswordAuthenticatedUserInterface; password hasher задан в security.yaml. Роли ROLE_USER, ROLE_SALES, ROLE_MANAGER, ROLE_ADMIN и иерархия; управление студентами — менеджерская зона, подтверждение посещения/начисление — менеджерская операция, кошелёк — только авторизованному пользователю. CSRF включён для POST-форм. `RegistrationVoter` разделяет просмотр, подтверждение и отмену регистрации; threat model фиксирует XSS, SQL injection, CSRF, IDOR, upload и session risks.

**Проверка:** `debug:config security`, PHPUnit; проверить guest/user/manager/admin доступы, чужой кошелёк, поддельный CSRF, logout и хранение только хеша пароля. Фикстуры предназначены только для локального test environment.
