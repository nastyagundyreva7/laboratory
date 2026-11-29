# План отката RUDCOIN

1. Зафиксировать текущий release SHA и время инцидента; остановить дальнейший deploy.
2. Переключить приложение на предыдущий проверенный release/tag через release symlink или `git checkout <known-good-sha>`; не делать force push.
3. Перед любыми изменениями схемы создать резервную копию MySQL (`mysqldump --single-transaction --routines --triggers rudcoin > rudcoin-before-rollback.sql`). Проверить размер и доступность файла.
4. Предпочитать backward-compatible миграции. Если схема уже изменилась несовместимо, восстановить резервную копию в отдельную БД и переключить `DATABASE_URL` после проверки; не запускать автоматический `doctrine:migrations:execute --down` без анализа потери данных.
5. Восстановить совместимую версию `var/storage/media` из резервной копии. Не удалять файлы до подтверждения целостности Media.
6. Выполнить `APP_ENV=prod APP_DEBUG=0 php bin/console cache:clear` и перезапустить PHP-FPM.
7. Проверить `/health`, вход, кошелёк, список мероприятий, API `/api/events` и просмотр медиа.
8. Записать причину, затронутые данные, SHA до/после и результаты проверки; повторный deploy разрешать после исправления blocker.
