# AI log — лабораторная работа 11

**Фокус:** production deployment. `deploy/` содержит конфигурацию Nginx с DocumentRoot на `app/public`, pre-deploy gate, deploy script, проверку health, production env, миграции, cache clear/warmup и rollback. В `.gitignore` исключены `.env.local`, `vendor`, `var`, uploads.

**Проверка:** `composer validate`, `composer audit`, YAML/Twig lint, schema validate, PHPUnit, `APP_ENV=prod APP_DEBUG=0 php bin/console cache:clear`. Не считать deploy готовым до выполнения полного pre-deploy script на целевом сервере.
