# Лабораторная работа №8 — REST API, сериализация и OpenAPI

Работа продолжает Symfony-приложение предыдущей лабораторной. Сущность User выступает клиентом, SalesOrder — заказом; добавлен Product для каталога. Существующий веб-интерфейс и авторизация сохранены.

## Реализовано
- FOSRestBundle: View layer и JSON-представление;
- NelmioApiDocBundle / Swagger UI: `/api/doc`;
- DTO + Symfony Validator;
- serialization groups для клиентов, заказов и продуктов (пароль и роли не выдаются);
- единый JSON-формат ошибок без stack trace;
- защита API ролью ROLE_SALES;
- пагинация page/limit, поиск search, фильтр status, сортировка sort;
- 17 функциональных сценариев доступа и негативных запросов.

## API
| Метод | Endpoint | Назначение |
|---|---|---|
| GET | /api/customers | Список клиентов |
| GET | /api/customers/{id} | Клиент |
| POST | /api/customers | Создать клиента |
| PATCH | /api/customers/{id} | Изменить клиента |
| GET | /api/orders | Список заказов |
| GET | /api/orders/{id} | Заказ |
| POST | /api/orders | Создать заказ |
| PATCH | /api/orders/{id}/status | Изменить статус |
| GET | /api/products | Каталог продуктов |
| GET | /api/products/{id} | Продукт |

Списки имеют формат `data` + `meta` (page, limit, total); limit ограничен 1–100. Для создания клиента обязательны email, fullName и password (не менее 10 символов). Для заказа — customerId и amountCoins.

Допустимые значения sort:
- customers: id_asc, id_desc, name_asc, name_desc;
- orders: created_asc, created_desc, amount_asc, amount_desc;
- products: name_asc, name_desc, price_asc, price_desc.

## Запуск
1. Скопируйте `.env.example` в `.env.local`, настройте DATABASE_URL и APP_SECRET.
2. Выполните `composer install`.
3. Обновите схему: `php bin/console doctrine:schema:update --force`.
4. Создайте пользователя с ролью ROLE_SALES или выше.
5. Запустите сервер: `php -S 127.0.0.1:8000 -t public`.
6. Откройте `http://127.0.0.1:8000/api/doc`.

## Самопроверка
```bash
php bin/console debug:router
php bin/console debug:config fos_rest
php bin/console debug:config nelmio_api_doc
php bin/phpunit
```
Тесты добавлены, но не запускались в среде подготовки: выполнение требует Composer, PHP-окружения и настроенной БД. Их прохождение не заявляется.
