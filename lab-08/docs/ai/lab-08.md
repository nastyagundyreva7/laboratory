# AI log — лабораторная работа №8

Источник: методические указания, раздел «Лабораторная работа 8. REST API, FOSRestBundle, сериализация и OpenAPI», страницы 119–123.

Работа выполнена как продолжение Symfony-проекта предыдущей лабораторной. User представляет клиента, SalesOrder — заказ; Product добавлен для каталога. API вынесен под /api, браузерный интерфейс сохранен.

Реализованы REST endpoints customers, orders, products; DTO и валидация; сериализация по группам; пагинация, фильтрация и сортировка; общий JSON error format; FOSRestBundle View layer; Nelmio OpenAPI/Swagger UI; функциональные тестовые сценарии.

Проверки debug:router, debug:config и phpunit указаны в README, но в среде подготовки не запускались. Не заявляется, что тесты прошли.
